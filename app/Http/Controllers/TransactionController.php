<?php

namespace App\Http\Controllers;

use App\Exports\LogbookTransactionsExport;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductBooking;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class TransactionController extends Controller
{
    /**
     * Modul Kasir Cepat (Single-Screen Checkout <= 15 Detik)
     */
    public function create(Request $request): View
    {
        $inventory = Inventory::current();

        // Preload customers with daily (Mitra) or 7-day rolling (Rumah Tangga / Usaha Mikro) quota usage
        $customers = Customer::orderBy('name')->get()->map(function (Customer $c) {
            $used = $c->usedCurrentPeriodQuota();
            $max = $c->effective_quota;
            $remaining = $c->remainingCurrentPeriodQuota();

            return [
                'id' => $c->id,
                'nik' => $c->nik,
                'no_kk' => $c->no_kk,
                'name' => $c->name,
                'address' => $c->address,
                'category' => $c->category,
                'category_label' => $c->category_label,
                'is_reseller' => $c->isReseller(),
                'quota_period' => $c->quota_period,
                'quota_period_label' => $c->quota_period_label,
                'weekly_quota' => $max,
                'used_quota' => $used,
                'used_7days' => $used,
                'remaining_quota' => $remaining,
                'verification_status' => $c->verification_status,
            ];
        });

        $pendingBookings = ProductBooking::with(['customer', 'product'])
            ->where('status', 'pending')
            ->orderByDesc('id')
            ->limit(3)
            ->get();
        $pendingBookingsCount = ProductBooking::where('status', 'pending')->count();
        $approvedBookingsCount = ProductBooking::where('status', 'disetujui')->count();

        $recentTransactions = Transaction::with(['customer', 'user', 'product'])
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $lastTransaction = null;
        if (session('last_transaction_id')) {
            $lastTransaction = Transaction::with(['customer', 'user', 'product'])->find(session('last_transaction_id'));
        } elseif ($request->filled('receipt_id')) {
            $lastTransaction = Transaction::with(['customer', 'user', 'product'])->find($request->integer('receipt_id'));
        }

        return view('transactions.pos', compact(
            'inventory',
            'customers',
            'pendingBookings',
            'pendingBookingsCount',
            'approvedBookingsCount',
            'recentTransactions',
            'lastTransaction'
        ));
    }

    /**
     * Simpan transaksi LPG 3 Kg dengan Validasi Kuota 7 Hari & DB Transaction Stok Fisik
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'filled_cylinders_out' => ['required', 'integer', 'min:1', 'max:15'],
            'empty_cylinders_in' => ['required', 'integer', 'min:0', 'max:15'],
            'payment_method' => ['required', 'in:tunai,casbon,qris'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $customer = Customer::findOrFail($validated['customer_id']);
        $product = Product::where('code', 'LPG-3KG')->first() ?? Product::where('is_subsidized', true)->first();

        $qtyOut = (int) $validated['filled_cylinders_out'];
        $qtyEmptyIn = (int) $validated['empty_cylinders_in'];

        // 1. Cek status verifikasi pelanggan
        if ($customer->verification_status === 'diblokir') {
            return back()
                ->withInput()
                ->with('quota_alert', "Transaksi Ditolak! NIK {$customer->nik} ({$customer->name}) berstatus DIBLOKIR pada daftar Subsidi Tepat LPG.");
        }

        // 2. Validasi Kuota: Mitra 10 tabung/hari, Rumah Tangga maks 2/minggu, Usaha Mikro maks 15/minggu
        if ($customer->isReseller()) {
            $maxDailyQuota = $customer->effective_daily_quota;
            $usedToday = $customer->usedQuotaToday();
            $remainingQuota = max(0, $maxDailyQuota - $usedToday);

            if (($usedToday + $qtyOut) > $maxDailyQuota) {
                return back()
                    ->withInput()
                    ->with(
                        'quota_alert',
                        "PERINGATAN KUOTA MITRA! NIK {$customer->nik} ({$customer->name} - Mitra Maks {$maxDailyQuota} Tabung/Hari) telah membeli {$usedToday} tabung hari ini. Sisa kuota hari ini: {$remainingQuota} tabung (Permintaan: {$qtyOut} tabung)."
                    );
            }
        } else {
            $maxWeeklyQuota = $customer->category === 'usaha_mikro'
                ? max(15, (int) $customer->weekly_quota)
                : min(2, (int) ($customer->weekly_quota ?: 2));

            $usedLast7Days = $customer->usedQuotaLast7Days();
            $remainingQuota = max(0, $maxWeeklyQuota - $usedLast7Days);

            if (($usedLast7Days + $qtyOut) > $maxWeeklyQuota) {
                $categoryText = $customer->category === 'usaha_mikro' ? 'Usaha Mikro (Maks 15 Tabung/Minggu)' : 'Rumah Tangga (Maks 2 Tabung/Minggu)';

                return back()
                    ->withInput()
                    ->with(
                        'quota_alert',
                        "PERINGATAN KUOTA SUBSIDI TEPAT! NIK {$customer->nik} ({$customer->name} - {$categoryText}) telah membeli {$usedLast7Days} tabung dalam 7 hari terakhir. Sisa kuota minggu ini: {$remainingQuota} tabung (Permintaan: {$qtyOut} tabung)."
                    );
            }
        }

        // 3. Eksekusi DB Transaction: Simpan Transaksi + Update Saldo Stok Tabung Fisik LPG 3 Kg
        try {
            $transaction = DB::transaction(function () use ($customer, $product, $qtyOut, $qtyEmptyIn, $validated) {
                $inventory = Inventory::orderByDesc('date')->orderByDesc('id')->lockForUpdate()->first();
                if (! $inventory) {
                    $inventory = Inventory::current();
                }

                if ($inventory->filled_stock < $qtyOut) {
                    throw new \RuntimeException(
                        "Stok tabung isi tidak mencukupi! Stok tersedia: {$inventory->filled_stock} tabung, permintaan: {$qtyOut} tabung."
                    );
                }

                $lockedProduct = $product ? Product::whereKey($product->id)->lockForUpdate()->first() : null;
                $basePrice = (float) ($inventory->unit_price ?: 19000);
                // Mitra / Jual Lagi tetap Rp 19.000, Rumah Tangga Rp 20.000 (+Rp 1.000)
                $unitPrice = $customer->isReseller() ? $basePrice : ($basePrice + 1000);
                $hppPrice = (float) ($inventory->hpp_price ?: 16000);

                // Kurangi filled_stock & tambah empty_stock secara simultan
                $inventory->filled_stock = max(0, (int) $inventory->filled_stock - $qtyOut);
                $inventory->empty_stock = (int) $inventory->empty_stock + $qtyEmptyIn;
                $inventory->date = now()->toDateString();
                $inventory->save();

                if ($lockedProduct) {
                    $lockedProduct->stock = $inventory->filled_stock;
                    $lockedProduct->price = $basePrice;
                    $lockedProduct->save();
                }

                $totalAmount = $qtyOut * $unitPrice;
                $paidAmount = $validated['payment_method'] === 'casbon'
                    ? (float) ($validated['paid_amount'] ?? 0)
                    : max($totalAmount, (float) ($validated['paid_amount'] ?? $totalAmount));

                return Transaction::create([
                    'invoice_number' => Transaction::generateInvoiceNumber(),
                    'customer_id' => $customer->id,
                    'user_id' => Auth::id(),
                    'product_id' => $lockedProduct?->id,
                    'transaction_date' => now(),
                    'filled_cylinders_out' => $qtyOut,
                    'empty_cylinders_in' => $qtyEmptyIn,
                    'unit_price' => $unitPrice,
                    'hpp_per_unit' => $hppPrice,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'payment_method' => $validated['payment_method'],
                    'subsidy_verified' => true,
                    'notes' => $validated['notes'] ?? 'Transaksi Kasir MAP - Subsidi Tepat Terverifikasi',
                ]);
            });

            return redirect()
                ->route('transactions.pos')
                ->with('success', "Transaksi {$transaction->invoice_number} ({$customer->name} - {$qtyOut} Tabung LPG 3 Kg) berhasil disimpan! Stok otomatis diperbarui.")
                ->with('last_transaction_id', $transaction->id);
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('quota_alert', $e->getMessage());
        }
    }

    /**
     * Menu Khusus: Daftar Pesanan Masuk & Booking Customer (Pemilik & Admin)
     */
    public function bookingsIndex(Request $request): View
    {
        $statusFilter = $request->input('status');
        $search = trim((string) $request->input('search', ''));

        $query = ProductBooking::with(['customer', 'product', 'handler']);

        if ($statusFilter === 'closed') {
            $query->whereIn('status', ['ditolak', 'dibatalkan']);
        } elseif ($statusFilter && in_array($statusFilter, ['pending', 'disetujui', 'selesai', 'ditolak', 'dibatalkan'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%");
                    })
                    ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'disetujui' THEN 1 ELSE 2 END")
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $pendingCount = ProductBooking::where('status', 'pending')->count();
        $approvedCount = ProductBooking::where('status', 'disetujui')->count();
        $completedCount = ProductBooking::where('status', 'selesai')->count();
        $closedCount = ProductBooking::whereIn('status', ['ditolak', 'dibatalkan'])->count();

        return view('bookings.index', compact(
            'bookings',
            'statusFilter',
            'search',
            'pendingCount',
            'approvedCount',
            'completedCount',
            'closedCount'
        ));
    }

    /**
     * Laporan Penjualan & Logbook Agen Pertamina
     */
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());
        $category = $request->input('category');
        $paymentMethod = $request->input('payment_method');
        $search = $request->input('search');

        $query = Transaction::with(['customer', 'user', 'product'])
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        if ($category === 'mitra') {
            $query->whereHas('customer', fn ($q) => $q->where('can_resell', true));
        } elseif ($category && in_array($category, ['rumah_tangga', 'usaha_mikro'], true)) {
            $query->whereHas('customer', fn ($q) => $q->where('can_resell', false)->where('category', $category));
        }

        if ($paymentMethod && in_array($paymentMethod, ['tunai', 'casbon', 'qris'], true)) {
            $query->where('payment_method', $paymentMethod);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('nik', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%")
                            ->orWhere('address', 'like', "%{$search}%");
                    });
            });
        }

        $filteredTransactions = (clone $query)->orderByDesc('transaction_date')->orderByDesc('id')->get();
        $transactions = $query->orderByDesc('transaction_date')->orderByDesc('id')->paginate(15)->withQueryString();

        $inventory = Inventory::current();

        // Ringkasan Metrik Periode Terpilih
        $totalCylindersOut = (int) $filteredTransactions->sum('filled_cylinders_out');
        $totalEmptyIn = (int) $filteredTransactions->sum('empty_cylinders_in');
        $totalRevenue = (float) $filteredTransactions->sum('total_amount');
        $totalHpp = (float) $filteredTransactions->sum(fn (Transaction $t) => $t->filled_cylinders_out * ($t->hpp_per_unit ?: $inventory->hpp_price));
        $totalExpenses = (float) Expense::whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate)
            ->sum('amount');

        $netProfit = $totalRevenue - ($totalHpp + $totalExpenses);
        $totalCasbon = (float) $filteredTransactions->where('payment_method', 'casbon')->sum('total_amount');
        $pendingBookingsCount = ProductBooking::where('status', 'pending')->count();

        return view('transactions.index', compact(
            'transactions',
            'inventory',
            'startDate',
            'endDate',
            'category',
            'paymentMethod',
            'search',
            'totalCylindersOut',
            'totalEmptyIn',
            'totalRevenue',
            'totalHpp',
            'totalExpenses',
            'netProfit',
            'totalCasbon',
            'pendingBookingsCount'
        ));
    }

    /**
     * Konfirmasi / Ubah Status Pesanan Booking dari Customer (Pemilik & Admin)
     */
    public function updateBookingStatus(Request $request, ProductBooking $booking): RedirectResponse
    {
        if (in_array($booking->status, ['selesai', 'dibatalkan'], true)) {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah statusnya.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,selesai,ditolak'],
            'admin_notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['status'] === 'selesai') {
            try {
                DB::transaction(function () use ($booking, $validated) {
                    $booking->load(['product', 'customer']);
                    $product = Product::whereKey($booking->product_id)->lockForUpdate()->firstOrFail();
                    $qty = (int) $booking->quantity;

                    if ($product->is_subsidized) {
                        $inventory = Inventory::orderByDesc('date')->orderByDesc('id')->lockForUpdate()->first()
                            ?? Inventory::current();

                        if ($inventory->filled_stock < $qty) {
                            throw new \RuntimeException(
                                "Stok tabung isi LPG 3 Kg tidak mencukupi (tersedia: {$inventory->filled_stock}, pesanan: {$qty})."
                            );
                        }

                        $customer = $booking->customer;
                        if ($customer) {
                            $usedPeriod = $customer->usedCurrentPeriodQuota();
                            $maxQuota = $customer->effective_quota;
                            $periodWord = $customer->isReseller() ? 'hari ini' : '7 hari terakhir';
                            if (($usedPeriod + $qty) > $maxQuota) {
                                throw new \RuntimeException(
                                    "Kuota {$customer->category_label} {$customer->name} tidak mencukupi (terpakai {$periodWord}: {$usedPeriod}/{$maxQuota}, pesanan: {$qty})."
                                );
                            }
                        }

                        $inventory->filled_stock = max(0, (int) $inventory->filled_stock - $qty);
                        $inventory->empty_stock = (int) $inventory->empty_stock + $qty;
                        $inventory->date = now()->toDateString();
                        $inventory->save();

                        $product->stock = $inventory->filled_stock;
                        $product->save();

                        $hppPerUnit = (float) ($inventory->hpp_price ?: 16000);
                    } else {
                        if ($product->stock < $qty) {
                            throw new \RuntimeException(
                                "Stok {$product->name} tidak mencukupi (tersedia: {$product->stock} {$product->unit})."
                            );
                        }

                        $product->stock = max(0, (int) $product->stock - $qty);
                        $product->save();

                        $hppPerUnit = round((float) $booking->unit_price * 0.85, 2);
                    }

                    $alreadyExists = Transaction::where('booking_id', $booking->id)->exists();
                    if (! $alreadyExists) {
                        Transaction::create([
                            'invoice_number' => Transaction::generateInvoiceNumber(),
                            'customer_id' => $booking->customer_id,
                            'user_id' => Auth::id(),
                            'product_id' => $product->id,
                            'booking_id' => $booking->id,
                            'transaction_date' => now(),
                            'filled_cylinders_out' => $qty,
                            'empty_cylinders_in' => $product->is_subsidized ? $qty : 0,
                            'unit_price' => $booking->unit_price,
                            'hpp_per_unit' => $hppPerUnit,
                            'total_amount' => $booking->total_estimate,
                            'paid_amount' => $booking->total_estimate,
                            'payment_method' => 'tunai',
                            'subsidy_verified' => $product->is_subsidized,
                            'notes' => "Realisasi Booking {$booking->booking_code} - {$product->name}",
                        ]);
                    }

                    $booking->status = 'selesai';
                    if (array_key_exists('admin_notes', $validated)) {
                        $booking->admin_notes = $validated['admin_notes'];
                    }
                    $booking->handled_by = Auth::id();
                    $booking->save();
                });

                return back()->with('success', "Pesanan {$booking->booking_code} selesai diproses! Stok produk & riwayat transaksi otomatis diperbarui.");
            } catch (\RuntimeException $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        $booking->status = $validated['status'];
        if (array_key_exists('admin_notes', $validated)) {
            $booking->admin_notes = $validated['admin_notes'];
        }
        $booking->handled_by = Auth::id();
        $booking->save();

        return back()->with('success', "Status pesanan {$booking->booking_code} diperbarui menjadi " . strtoupper($booking->status) . '.');
    }

    /**
     * Lunasi transaksi Casbon / Piutang
     */
    public function settleCasbon(Transaction $transaction): RedirectResponse
    {
        $transaction->payment_method = 'tunai';
        $transaction->paid_amount = $transaction->total_amount;
        $transaction->notes = trim(($transaction->notes ?? '') . ' [LUNAS TUNAI ' . now()->format('d/m H:i') . ']');
        $transaction->save();

        return back()->with('success', "Piutang/Casbon nota {$transaction->invoice_number} ({$transaction->customer->name}) telah dilunasi.");
    }

    /**
     * Tampilan Cetak Struk Nota (Browser Print)
     */
    public function receipt(Transaction $transaction): View
    {
        if (Auth::user()->isCustomer() && $transaction->customer_id !== Auth::user()->customer_id) {
            abort(403, 'Anda hanya dapat melihat struk transaksi milik Anda sendiri.');
        }

        $transaction->load(['customer', 'user', 'product']);

        return view('transactions.receipt', compact('transaction'));
    }

    /**
     * Unduh Struk Nota PDF (Barryvdh/Laravel-DomPDF)
     */
    public function receiptPdf(Transaction $transaction): Response
    {
        if (Auth::user()->isCustomer() && $transaction->customer_id !== Auth::user()->customer_id) {
            abort(403, 'Anda hanya dapat mengunduh struk transaksi milik Anda sendiri.');
        }

        $transaction->load(['customer', 'user', 'product']);

        $pdf = Pdf::loadView('transactions.receipt_pdf', compact('transaction'))
            ->setPaper([0, 0, 260, 520], 'portrait');

        return $pdf->download('Struk-' . $transaction->invoice_number . '.pdf');
    }

    /**
     * Ekspor Laporan Logbook Bulanan ke Excel (.xlsx) sesuai format Agen Pertamina
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $category = $request->input('category');

        $filename = 'Logbook_Agen_Pertamina_Pangkalan_Aziz_Barokah_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new LogbookTransactionsExport($startDate, $endDate, $category), $filename);
    }

    /**
     * Ekspor Laporan Logbook Bulanan ke PDF (Barryvdh/Laravel-DomPDF)
     */
    public function exportPdf(Request $request): Response
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());
        $category = $request->input('category');

        $query = Transaction::with(['customer', 'user'])
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->orderBy('transaction_date', 'asc');

        if ($category === 'mitra') {
            $query->whereHas('customer', fn ($q) => $q->where('can_resell', true));
        } elseif ($category && in_array($category, ['rumah_tangga', 'usaha_mikro'], true)) {
            $query->whereHas('customer', fn ($q) => $q->where('can_resell', false)->where('category', $category));
        }

        $transactions = $query->get();
        $inventory = Inventory::current();

        $totalCylindersOut = (int) $transactions->sum('filled_cylinders_out');
        $totalEmptyIn = (int) $transactions->sum('empty_cylinders_in');
        $totalRevenue = (float) $transactions->sum('total_amount');
        $totalHpp = (float) $transactions->sum(fn (Transaction $t) => $t->filled_cylinders_out * ($t->hpp_per_unit ?: $inventory->hpp_price));
        $totalExpenses = (float) Expense::whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate)
            ->sum('amount');
        $netProfit = $totalRevenue - ($totalHpp + $totalExpenses);

        $pdf = Pdf::loadView('transactions.report_pdf', compact(
            'transactions',
            'startDate',
            'endDate',
            'category',
            'totalCylindersOut',
            'totalEmptyIn',
            'totalRevenue',
            'totalHpp',
            'totalExpenses',
            'netProfit'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Logbook_LPG3Kg_Aziz_Barokah_' . now()->format('Ymd') . '.pdf');
    }
}
