<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryExpenseController extends Controller
{
    /**
     * Menu 4: Atur Stok Tabung LPG 3 Kg (DO Agen & Stok Opname Fisik)
     */
    public function index(): View
    {
        $inventory = Inventory::current();
        $inventoryHistory = Inventory::orderByDesc('date')->orderByDesc('id')->limit(10)->get();

        return view('inventory.index', compact(
            'inventory',
            'inventoryHistory'
        ));
    }

    /**
     * Menu 5: Pengeluaran Biaya Operasional Pangkalan (Menu Terpisah)
     */
    public function expensesIndex(Request $request): View
    {
        $inventory = Inventory::current();

        $categoryFilter = $request->input('expense_category');
        $expensesQuery = Expense::orderByDesc('expense_date')->orderByDesc('id');
        if ($categoryFilter && array_key_exists($categoryFilter, Expense::categoryLabels())) {
            $expensesQuery->where('category', $categoryFilter);
        }
        $expenses = $expensesQuery->paginate(12)->withQueryString();

        $allTransactions = Transaction::all();
        $totalRevenue = (float) $allTransactions->sum('total_amount');
        $totalHpp = (float) $allTransactions->sum(fn (Transaction $t) => $t->filled_cylinders_out * ($t->hpp_per_unit ?: $inventory->hpp_price));
        $totalExpenses = (float) Expense::sum('amount');
        $netProfit = $totalRevenue - ($totalHpp + $totalExpenses);

        $categoryLabels = Expense::categoryLabels();
        $expensesByCategory = [
            'gaji' => (float) Expense::where('category', 'gaji')->sum('amount'),
            'sewa_armada' => (float) Expense::where('category', 'sewa_armada')->sum('amount'),
            'transport_bensin' => (float) Expense::where('category', 'transport_bensin')->sum('amount'),
            'listrik' => (float) Expense::where('category', 'listrik')->sum('amount'),
            'operasional' => (float) Expense::where('category', 'operasional')->sum('amount'),
        ];

        return view('expenses.index', compact(
            'inventory',
            'expenses',
            'categoryFilter',
            'categoryLabels',
            'totalRevenue',
            'totalHpp',
            'totalExpenses',
            'netProfit',
            'expensesByCategory'
        ));
    }

    /**
     * Input Pasokan Delivery Order (DO) dari Agen Pertamina (Standar 150 - 250 Tabung)
     */
    public function receiveDo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'do_quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'empty_returned_to_agent' => ['required', 'integer', 'min:0', 'max:500'],
            'damaged_returned_to_agent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'do_reference' => ['required', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $current = Inventory::current();
        $doQty = (int) $validated['do_quantity'];
        $emptyReturned = (int) $validated['empty_returned_to_agent'];
        $damagedReturned = (int) ($validated['damaged_returned_to_agent'] ?? 0);

        $newFilled = (int) $current->filled_stock + $doQty;
        $newEmpty = max(0, (int) $current->empty_stock - $emptyReturned);
        $newDamaged = max(0, (int) $current->damaged_stock - $damagedReturned);

        Inventory::create([
            'date' => now()->toDateString(),
            'filled_stock' => $newFilled,
            'empty_stock' => $newEmpty,
            'damaged_stock' => $newDamaged,
            'unit_price' => $current->unit_price,
            'hpp_price' => $current->hpp_price,
            'do_incoming' => $doQty,
            'do_reference' => $validated['do_reference'],
            'notes' => $validated['notes'] ?? "Penerimaan Pasokan DO Agen ({$doQty} Tabung Isi masuk, {$emptyReturned} Tabung Kosong ditukar)",
        ]);

        Product::where('is_subsidized', true)->update(['stock' => $newFilled]);

        return back()->with('success', "Pasokan DO Agen ({$validated['do_reference']}) sebanyak {$doQty} tabung berhasil dicatat! Saldo Tabung Isi sekarang: {$newFilled} tabung.");
    }

    /**
     * Stok Opname Fisik & Pelaporan Tabung Bocor/Afkir + Ubah Harga LPG 3 Kg
     */
    public function updateStockAndPrice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'filled_stock' => ['required', 'integer', 'min:0'],
            'empty_stock' => ['required', 'integer', 'min:0'],
            'damaged_stock' => ['required', 'integer', 'min:0'],
            'unit_price' => ['nullable', 'numeric', 'min:15000', 'max:50000'],
            'hpp_price' => ['nullable', 'numeric', 'min:12000', 'max:45000'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $current = Inventory::current();
        $user = $request->user();

        $unitPrice = ($user && $user->isPemilik() && isset($validated['unit_price']))
            ? (float) $validated['unit_price']
            : (float) $current->unit_price;

        $hppPrice = ($user && $user->isPemilik() && isset($validated['hpp_price']))
            ? (float) $validated['hpp_price']
            : (float) $current->hpp_price;

        Inventory::create([
            'date' => now()->toDateString(),
            'filled_stock' => (int) $validated['filled_stock'],
            'empty_stock' => (int) $validated['empty_stock'],
            'damaged_stock' => (int) $validated['damaged_stock'],
            'unit_price' => $unitPrice,
            'hpp_price' => $hppPrice,
            'do_incoming' => 0,
            'do_reference' => 'OPNAME-' . now()->format('Ymd-Hi'),
            'notes' => $validated['notes'] ?? 'Penyesuaian Stok Opname Fisik / Pencatatan Tabung Bocor',
        ]);

        Product::where('is_subsidized', true)->update([
            'stock' => (int) $validated['filled_stock'],
            'price' => $unitPrice,
        ]);

        return back()->with('success', 'Data stok fisik tabung (Isi, Kosong, Bocor/Afkir) & harga berhasil diperbarui (Zero Discrepancy).');
    }

    /**
     * Simpan Pengeluaran Operasional Baru (Hanya Pemilik)
     */
    public function storeExpense(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'expense_date' => ['required', 'date'],
            'category' => ['required', 'in:gaji,transport_bensin,sewa_armada,listrik,operasional'],
            'expense_name' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Expense::create($validated);

        return back()->with('success', "Pengeluaran operasional '{$validated['expense_name']}' sebesar Rp " . number_format((float) $validated['amount'], 0, ',', '.') . ' berhasil dicatat.');
    }

    /**
     * Hapus Pengeluaran Operasional (Hanya Pemilik)
     */
    public function destroyExpense(Expense $expense): RedirectResponse
    {
        $name = $expense->expense_name;
        $expense->delete();

        return back()->with('success', "Data pengeluaran '{$name}' berhasil dihapus.");
    }
}
