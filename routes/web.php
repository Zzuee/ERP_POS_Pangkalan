<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryExpenseController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Guest / Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Authenticated Routes (3 Role: Pemilik, Admin, Mitra)
Route::middleware(['auth'])->group(function () {
    // Shared Routes (Profil, Logout, & Struk Transaksi)
    Route::get('/profil', [AuthController::class, 'profile'])->name('profile.index');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/struk/{transaction}', [TransactionController::class, 'receipt'])->name('transactions.receipt');
    Route::get('/struk/{transaction}/pdf', [TransactionController::class, 'receiptPdf'])->name('transactions.receipt.pdf');

    // 1. Khusus Role Pemilik (Dashboard Utama, Hapus Pengeluaran & Pelanggan, Ekspor Resmi)
    Route::middleware(['role:pemilik'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.home');

        Route::delete('/pengeluaran/{expense}', [InventoryExpenseController::class, 'destroyExpense'])->name('expenses.destroy');
        Route::delete('/pelanggan/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        Route::get('/laporan/export/excel', [TransactionController::class, 'exportExcel'])->name('transactions.export.excel');
        Route::get('/laporan/export/pdf', [TransactionController::class, 'exportPdf'])->name('transactions.export.pdf');
    });

    // 2. Role Pemilik & Admin (4 Menu Operasional Pangkalan)
    Route::middleware(['role:pemilik,admin'])->group(function () {
        // Menu 1: Catat Penjualan (POS)
        Route::get('/kasir', [TransactionController::class, 'create'])->name('transactions.pos');
        Route::post('/kasir', [TransactionController::class, 'store'])->name('transactions.store');

        // AJAX / Fetch Endpoints for Instant NIK Search & Quick Add Customer
        Route::get('/api/customers/search', [CustomerController::class, 'searchApi'])->name('api.customers.search');
        Route::post('/api/customers/quick-store', [CustomerController::class, 'quickStoreApi'])->name('api.customers.quick-store');

        // Menu 2: Daftarkan Pelanggan (Registrasi Cepat NIK & Pembuatan Akun Mitra Jual Lagi)
        Route::get('/pelanggan/daftar', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/pelanggan', [CustomerController::class, 'store'])->name('customers.store');

        // Menu 3: Laporan Penjualan & Logbook
        Route::get('/laporan', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/laporan/{transaction}/lunasi-casbon', [TransactionController::class, 'settleCasbon'])->name('transactions.settle-casbon');

        // Menu Pesanan Masuk (Konfirmasi Booking Customer)
        Route::get('/pesanan', [TransactionController::class, 'bookingsIndex'])->name('bookings.index');
        Route::patch('/booking/{booking}/status', [TransactionController::class, 'updateBookingStatus'])->name('bookings.update-status');

        // Menu 4: Atur Stok Tabung LPG 3 Kg
        Route::get('/stok-pengeluaran', [InventoryExpenseController::class, 'index'])->name('inventory.index');
        Route::post('/stok-pengeluaran/do', [InventoryExpenseController::class, 'receiveDo'])->name('inventory.receive-do');
        Route::post('/stok-pengeluaran/opname', [InventoryExpenseController::class, 'updateStockAndPrice'])->name('inventory.update-stock');

        // Menu 5: Pengeluaran Biaya Operasional Pangkalan
        Route::get('/pengeluaran', [InventoryExpenseController::class, 'expensesIndex'])->name('expenses.index');
        Route::post('/pengeluaran', [InventoryExpenseController::class, 'storeExpense'])->name('expenses.store');

        // Master Data Pelanggan & Kuota Subsidi
        Route::get('/pelanggan/kuota', [CustomerController::class, 'index'])->name('customers.index');
        Route::put('/pelanggan/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    });

    // 3. Khusus Role Mitra (Portal Mitra UMKM, Stok Warung LPG 3 Kg, Booking & Penjualan Harian)
    Route::middleware(['role:mitra'])->prefix('mitra')->name('mitra.')->group(function () {
        Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
        Route::post('/bookings', [CustomerPortalController::class, 'storeBooking'])->name('bookings.store');
        Route::patch('/bookings/{booking}/cancel', [CustomerPortalController::class, 'cancelBooking'])->name('bookings.cancel');
        Route::post('/reseller-sales', [CustomerPortalController::class, 'storeResellerSale'])->name('reseller-sales.store');
        Route::delete('/reseller-sales/{resellerSale}', [CustomerPortalController::class, 'destroyResellerSale'])->name('reseller-sales.destroy');
    });
});
