<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductBooking;
use App\Models\ResellerSale;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    /**
     * Resolve single primary LPG 3 Kg product.
     */
    private function resolveLpgProduct(): ?Product
    {
        return Product::where('code', 'LPG-3KG')->first()
            ?? Product::where('is_subsidized', true)->first();
    }

    /**
     * Dashboard Mitra LPG 3 Kg:
     * - Ringkasan Status Akun, Sisa Kuota Mingguan & Info Pangkalan
     * - Kartu Tunggal Status Stok Warung LPG 3 Kg Mitra + Restok / Booking (Rp 19.000/Tabung)
     * - Grafik 7 Hari Auto-Reset (Tab Penjualan Kembali & Pembelian Stok) + Filter Tanggal
     * - Catat Penjualan Harian LPG 3 Kg & Riwayat Pembelian + Status Pesanan
     */
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $customer = $user->customer;
        $inventory = Inventory::current();
        $lpgProduct = $this->resolveLpgProduct();

        // Rentang tanggal grafik & riwayat (default 7 hari terakhir)
        $rangeEnd = Carbon::today()->endOfDay();
        $rangeStart = Carbon::today()->subDays(6)->startOfDay();

        if ($request->filled('start_date')) {
            try {
                $rangeStart = Carbon::parse($request->input('start_date'))->startOfDay();
            } catch (\Throwable $e) {
                $rangeStart = Carbon::today()->subDays(6)->startOfDay();
            }
        }

        if ($request->filled('end_date')) {
            try {
                $rangeEnd = Carbon::parse($request->input('end_date'))->endOfDay();
            } catch (\Throwable $e) {
                $rangeEnd = Carbon::today()->endOfDay();
            }
        }

        // Batas jendela tampilan 7 hari (auto-reset transaksi > 7 hari)
        $maxSpanDays = 6;

        if ($rangeStart->gt($rangeEnd)) {
            [$rangeStart, $rangeEnd] = [$rangeEnd->copy()->startOfDay(), $rangeStart->copy()->endOfDay()];
        }

        if ($rangeStart->copy()->startOfDay()->diffInDays($rangeEnd->copy()->startOfDay()) > $maxSpanDays) {
            $rangeStart = $rangeEnd->copy()->subDays($maxSpanDays)->startOfDay();
        }

        $chartStartDate = $rangeStart->toDateString();
        $chartEndDate = $rangeEnd->toDateString();

        $daysLabels = [];
        $dateKeys = [];
        $cursor = $rangeStart->copy()->startOfDay();
        $endDay = $rangeEnd->copy()->startOfDay();
        while ($cursor->lte($endDay)) {
            $dateKeys[] = $cursor->toDateString();
            $daysLabels[] = $cursor->translatedFormat('d M');
            $cursor->addDay();
        }

        // Keaktifan pangkalan pada rentang tanggal terpilih (opsional untuk info pangkalan)
        $pangkalanTxRange = Transaction::whereBetween('transaction_date', [$rangeStart, $rangeEnd])->get();
        $pangkalanGrouped = $pangkalanTxRange->groupBy(fn (Transaction $t) => Carbon::parse($t->transaction_date)->toDateString());
        $pangkalanDailySales = [];
        foreach ($dateKeys as $dk) {
            $pangkalanDailySales[] = $pangkalanGrouped->has($dk)
                ? (int) $pangkalanGrouped->get($dk)->sum('filled_cylinders_out')
                : 0;
        }
        $pangkalanTotal7Days = (int) $pangkalanTxRange->sum('filled_cylinders_out');

        $lastDoInventory = Inventory::where('do_incoming', '>', 0)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();

        // Nilai default
        $usedQuotaToday = 0;
        $maxDailyQuota = 10;
        $remainingQuotaToday = 10;
        $pendingSubsidizedQty = 0;
        $availableSubsidyQuotaForBooking = 10;
        $totalTransactionsCount = 0;
        $totalCylindersAllTime = 0;
        $unpaidCasbonCount = 0;
        $unpaidCasbonAmount = 0.0;
        $customerDailyPurchases = array_fill(0, count($dateKeys), 0);
        $customerTotal7Days = 0;
        $customerActiveDays7 = 0;
        $customerRangeTotalQty = 0;

        $resellerDailySold = array_fill(0, count($dateKeys), 0);
        $resellerRangeTotalSold = 0;
        $mitraLpgStock = [
            'bought' => 0,
            'sold' => 0,
            'remaining' => 0,
            'status' => 'habis',
            'status_label' => 'Stok Habis',
            'message' => 'Stok habis — segera restok LPG 3 Kg di pangkalan',
        ];
        $resellerTotalSold7Days = 0;
        $resellerTotalSold30Days = 0;
        $resellerActivityStatus = 'Pasif / Belum Aktif';
        $resellerActivityColor = 'slate';
        $resellerActivityDesc = 'Belum ada aktivitas penjualan atau pengambilan stok LPG 3 Kg tercatat.';
        $recentResellerSales = collect();
        $transactions = Transaction::whereRaw('1 = 0')->paginate(10);
        $bookings = collect();

        if ($customer) {
            $usedQuotaToday = $customer->usedQuotaToday();
            $maxDailyQuota = $customer->effective_daily_quota;
            $remainingQuotaToday = $customer->remainingQuotaToday();
            $pendingSubsidizedQty = $customer->pendingSubsidizedBookingQty();
            $availableSubsidyQuotaForBooking = $customer->availableSubsidyQuotaForBooking();

            $allCustomerTx = Transaction::where('customer_id', $customer->id)->get();
            $totalTransactionsCount = $allCustomerTx->count();
            $totalCylindersAllTime = (int) $allCustomerTx->sum('filled_cylinders_out');

            $casbonTx = $allCustomerTx->where('payment_method', 'casbon');
            $unpaidCasbonCount = $casbonTx->count();
            $unpaidCasbonAmount = (float) $casbonTx->sum(fn (Transaction $t) => max(0, (float) $t->total_amount - (float) $t->paid_amount));

            // Pembelian LPG 3 Kg mitra pada rentang tanggal terpilih
            $customerTxRange = Transaction::where('customer_id', $customer->id)
                ->whereBetween('transaction_date', [$rangeStart, $rangeEnd])
                ->get();
            $customerTxGrouped = $customerTxRange->groupBy(fn (Transaction $t) => Carbon::parse($t->transaction_date)->toDateString());

            $customerDailyPurchases = [];
            foreach ($dateKeys as $dk) {
                $qty = $customerTxGrouped->has($dk)
                    ? (int) $customerTxGrouped->get($dk)->sum('filled_cylinders_out')
                    : 0;
                $customerDailyPurchases[] = $qty;
                if ($qty > 0) {
                    $customerActiveDays7++;
                }
            }
            $customerTotal7Days = (int) array_sum($customerDailyPurchases);
            $customerRangeTotalQty = (int) $customerTxRange->sum('filled_cylinders_out');

            // Penjualan harian kembali (warung mitra) pada rentang tanggal terpilih
            $resellerSalesCollection = ResellerSale::where('customer_id', $customer->id)
                ->whereBetween('sale_date', [$chartStartDate, $chartEndDate])
                ->orderByDesc('sale_date')
                ->orderByDesc('id')
                ->get();

            $resellerRangeTotalSold = (int) $resellerSalesCollection->sum('quantity_sold');
            $recentResellerSales = $resellerSalesCollection->take(15);

            $resellerSalesGrouped = $resellerSalesCollection->groupBy(fn (ResellerSale $s) => Carbon::parse($s->sale_date)->toDateString());
            $resellerDailySold = [];
            foreach ($dateKeys as $dk) {
                $resellerDailySold[] = $resellerSalesGrouped->has($dk)
                    ? (int) $resellerSalesGrouped->get($dk)->sum('quantity_sold')
                    : 0;
            }
            $resellerTotalSold7Days = (int) array_sum($resellerDailySold);
            $resellerTotalSold30Days = (int) ResellerSale::where('customer_id', $customer->id)
                ->whereDate('sale_date', '>=', Carbon::today()->subDays(29)->toDateString())
                ->sum('quantity_sold');

            // Sisa stok warung LPG 3 Kg = Total Dibeli di Pangkalan - Total Terjual Kembali
            $soldAllTime = (int) ResellerSale::where('customer_id', $customer->id)->sum('quantity_sold');
            $rem = max(0, $totalCylindersAllTime - $soldAllTime);

            if ($rem === 0) {
                $status = 'habis';
                $statusLabel = 'Stok Habis';
                $message = 'Stok warung habis — silakan pesan restok LPG 3 Kg di pangkalan';
            } elseif ($rem <= 2) {
                $status = 'menipis';
                $statusLabel = 'Stok Menipis';
                $message = 'Stok menipis — disarankan segera restok di pangkalan';
            } else {
                $status = 'aman';
                $statusLabel = 'Stok Aman';
                $message = 'Stok LPG 3 Kg tersedia untuk dijual kembali';
            }

            $mitraLpgStock = [
                'bought' => $totalCylindersAllTime,
                'sold' => $soldAllTime,
                'remaining' => $rem,
                'status' => $status,
                'status_label' => $statusLabel,
                'message' => $message,
            ];

            $lastPurchaseDate = Transaction::where('customer_id', $customer->id)->max('transaction_date');
            $lastResaleDate = ResellerSale::where('customer_id', $customer->id)->max('sale_date');

            $latestActivity = collect([$lastPurchaseDate, $lastResaleDate])
                ->filter()
                ->map(fn ($d) => Carbon::parse($d))
                ->sortDesc()
                ->first();

            if ($latestActivity) {
                $daysSince = $latestActivity->startOfDay()->diffInDays(Carbon::today());
                if ($daysSince <= 7) {
                    $resellerActivityStatus = 'Aktif';
                    $resellerActivityColor = 'emerald';
                    $resellerActivityDesc = 'Aktivitas penjualan & pengambilan stok LPG 3 Kg berjalan rutin dalam 7 hari terakhir.';
                } elseif ($daysSince <= 14) {
                    $resellerActivityStatus = 'Mulai Menurun';
                    $resellerActivityColor = 'amber';
                    $resellerActivityDesc = "Terakhir aktif {$daysSince} hari lalu. Disarankan memperbarui catatan atau stok.";
                } else {
                    $resellerActivityStatus = 'Pasif / Belum Aktif';
                    $resellerActivityColor = 'red';
                    $resellerActivityDesc = "Sudah {$daysSince} hari tidak ada pengambilan stok atau catatan penjualan.";
                }
            }

            $transactions = Transaction::with(['user', 'product'])
                ->where('customer_id', $customer->id)
                ->whereBetween('transaction_date', [$rangeStart, $rangeEnd])
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString();

            $bookings = ProductBooking::with(['product', 'handler'])
                ->where('customer_id', $customer->id)
                ->orderByDesc('id')
                ->limit(15)
                ->get();
        }

        $mitraUnitPrice = (float) ($inventory->unit_price ?: 19000);

        return view('customer.dashboard', compact(
            'user',
            'customer',
            'lpgProduct',
            'mitraUnitPrice',
            'daysLabels',
            'chartStartDate',
            'chartEndDate',
            'pangkalanDailySales',
            'pangkalanTotal7Days',
            'lastDoInventory',
            'usedQuotaToday',
            'maxDailyQuota',
            'remainingQuotaToday',
            'pendingSubsidizedQty',
            'availableSubsidyQuotaForBooking',
            'totalTransactionsCount',
            'totalCylindersAllTime',
            'unpaidCasbonCount',
            'unpaidCasbonAmount',
            'customerDailyPurchases',
            'customerTotal7Days',
            'customerActiveDays7',
            'customerRangeTotalQty',
            'resellerDailySold',
            'resellerRangeTotalSold',
            'mitraLpgStock',
            'resellerTotalSold7Days',
            'resellerTotalSold30Days',
            'resellerActivityStatus',
            'resellerActivityColor',
            'resellerActivityDesc',
            'recentResellerSales',
            'transactions',
            'bookings'
        ));
    }

    /**
     * Mitra mengajukan pemesanan / restok LPG 3 Kg (Rp 19.000/tabung).
     */
    public function storeBooking(Request $request): RedirectResponse
    {
        $user = $request->user();
        $customer = $user->customer;

        if (! $customer) {
            return back()->with('error', 'Profil data NIK Mitra belum terhubung ke akun Anda. Hubungi Admin Pangkalan.');
        }

        if ($customer->verification_status === 'diblokir') {
            return back()->with('error', 'Akun Mitra Anda berstatus DIBLOKIR dan tidak dapat mengajukan pesanan.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $product = $this->resolveLpgProduct();
        if (! $product) {
            return back()->with('error', 'Produk LPG 3 Kg belum tersedia di sistem.');
        }

        $qty = (int) $validated['quantity'];
        $inventory = Inventory::current();

        if ((int) $inventory->filled_stock < $qty) {
            return back()->with('error', 'Stok LPG 3 Kg di pangkalan saat ini sedang belum mencukupi untuk jumlah pesanan Anda. Silakan kurangi jumlah pesanan atau hubungi Admin Pangkalan.');
        }

        $availableQuota = $customer->availableSubsidyQuotaForBooking();
        $pendingQty = $customer->pendingSubsidizedBookingQty();
        if ($availableQuota <= 0 || $qty > $availableQuota) {
            $pendingNote = $pendingQty > 0 ? " (terdapat {$pendingQty} tabung pada pesanan aktif)" : '';

            return back()->with(
                'error',
                "Pesanan LPG 3 Kg melebihi sisa kuota harian Mitra Anda{$pendingNote}. Sisa kuota tersedia hari ini: {$availableQuota} tabung (Maks {$customer->effective_daily_quota} tabung/hari)."
            );
        }

        $unitPrice = (float) ($inventory->unit_price ?: 19000);

        $booking = ProductBooking::create([
            'booking_code' => ProductBooking::generateBookingCode(),
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => $qty,
            'unit_price' => $unitPrice,
            'total_estimate' => $qty * $unitPrice,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with(
            'success',
            "Pesanan {$booking->booking_code} (LPG 3 Kg x {$qty} Tabung) berhasil dikirim! Menunggu konfirmasi Admin."
        );
    }

    /**
     * Mitra membatalkan pesanan pending miliknya sendiri.
     */
    public function cancelBooking(Request $request, ProductBooking $booking): RedirectResponse
    {
        $user = $request->user();

        if (! $user->customer_id || $booking->customer_id !== $user->customer_id) {
            abort(403, 'Anda tidak berhak membatalkan pesanan milik mitra lain.');
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', "Pesanan {$booking->booking_code} tidak dapat dibatalkan karena berstatus " . strtoupper($booking->status) . '.');
        }

        $booking->status = 'dibatalkan';
        $booking->save();

        return back()->with('success', "Pesanan {$booking->booking_code} berhasil dibatalkan.");
    }

    /**
     * Mitra mencatat penjualan harian LPG 3 Kg ke konsumen sekitar.
     */
    public function storeResellerSale(Request $request): RedirectResponse
    {
        $user = $request->user();
        $customer = $user->customer;

        if (! $customer || ! $customer->isReseller()) {
            return back()->with('error', 'Fitur pencatatan penjualan harian khusus untuk akun Mitra LPG 3 Kg yang dibuat oleh Admin Pangkalan.');
        }

        $validated = $request->validate([
            'sale_date' => ['required', 'date', 'before_or_equal:today'],
            'quantity_sold' => ['required', 'integer', 'min:1', 'max:100'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $product = $this->resolveLpgProduct();
        $totalBought = (int) Transaction::where('customer_id', $customer->id)->sum('filled_cylinders_out');
        $totalSold = (int) ResellerSale::where('customer_id', $customer->id)->sum('quantity_sold');
        $remainingStock = max(0, $totalBought - $totalSold);

        if ((int) $validated['quantity_sold'] > $remainingStock) {
            return back()->with(
                'error',
                "Stok LPG 3 Kg di warung Anda tidak mencukupi (Sisa stok: {$remainingStock} Tabung). Silakan restok terlebih dahulu di pangkalan."
            );
        }

        ResellerSale::create([
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'product_id' => $product?->id,
            'sale_date' => $validated['sale_date'],
            'quantity_sold' => (int) $validated['quantity_sold'],
            'selling_price' => $validated['selling_price'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with(
            'success',
            "Catatan penjualan LPG 3 Kg sebanyak {$validated['quantity_sold']} Tabung berhasil disimpan."
        );
    }

    public function destroyResellerSale(Request $request, ResellerSale $resellerSale): RedirectResponse
    {
        $user = $request->user();

        if (! $user->customer_id || $resellerSale->customer_id !== $user->customer_id) {
            abort(403, 'Anda tidak berhak menghapus catatan penjualan milik mitra lain.');
        }

        $resellerSale->delete();

        return back()->with('success', 'Catatan penjualan harian mitra berhasil dihapus.');
    }
}
