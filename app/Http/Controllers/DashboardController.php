<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $inventory = Inventory::current();

        // 1. Filter Periode: Tahun, Bulan, dan Minggu
        $selectedYear = (int) $request->input('year', now()->year);
        $selectedMonth = (int) $request->input('month', now()->month);

        $startDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->startOfDay();
        $daysInMonth = $startDate->daysInMonth;
        $endDate = Carbon::createFromDate($selectedYear, $selectedMonth, $daysInMonth)->endOfDay();

        // Tentukan jumlah minggu pada bulan yang dipilih (maksimal 5 minggu)
        $maxWeeks = ($daysInMonth <= 28) ? 4 : 5;

        // Default minggu: jika bulan & tahun berjalan, gunakan minggu tanggal hari ini
        $defaultWeek = 1;
        if ($selectedYear === now()->year && $selectedMonth === now()->month) {
            $defaultWeek = (int) ceil(now()->day / 7);
            if ($defaultWeek > $maxWeeks) {
                $defaultWeek = $maxWeeks;
            }
        }

        $selectedWeek = (int) $request->input('week', $defaultWeek);
        if ($selectedWeek < 1) {
            $selectedWeek = 1;
        }
        if ($selectedWeek > $maxWeeks) {
            $selectedWeek = $maxWeeks;
        }

        // Rentang tanggal untuk minggu yang dipilih (1-7, 8-14, 15-21, 22-28, 29-akhir)
        $weekStartDay = ($selectedWeek - 1) * 7 + 1;
        $weekEndDay = min($selectedWeek * 7, $daysInMonth);

        $weekStartDate = Carbon::createFromDate($selectedYear, $selectedMonth, $weekStartDay)->startOfDay();
        $weekEndDate = Carbon::createFromDate($selectedYear, $selectedMonth, $weekEndDay)->endOfDay();

        // 2. Transaksi sebulan penuh untuk grafik volume bulanan
        $monthTransactions = Transaction::whereBetween('transaction_date', [$startDate, $endDate])->get();

        $dailyTransactionsGrouped = $monthTransactions->groupBy(function (Transaction $tx) {
            return Carbon::parse($tx->transaction_date)->day;
        });

        // Data Grafik Penjualan LPG 3 Kg Bulanan (Full-Width di Bawah)
        $monthlyDaysLabels = [];
        $monthlyDailyCylinders = [];
        $monthAbbr = $startDate->translatedFormat('M');

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $monthlyDaysLabels[] = $day . ' ' . $monthAbbr;
            if ($dailyTransactionsGrouped->has($day)) {
                $monthlyDailyCylinders[] = (int) $dailyTransactionsGrouped->get($day)->sum('filled_cylinders_out');
            } else {
                $monthlyDailyCylinders[] = 0;
            }
        }
        $monthlyTotalCylinders = (int) $monthTransactions->sum('filled_cylinders_out');

        // 3. Data Grafik Pendapatan Mingguan (Horizontal Bar Chart)
        $weeklyDaysLabels = [];
        $weeklyDailyRevenues = [];
        $weeklyTotalRevenue = 0;

        for ($day = $weekStartDay; $day <= $weekEndDay; $day++) {
            $dateObj = Carbon::createFromDate($selectedYear, $selectedMonth, $day);
            $weeklyDaysLabels[] = $dateObj->translatedFormat('D, d M');

            $rev = 0;
            if ($dailyTransactionsGrouped->has($day)) {
                $rev = (float) $dailyTransactionsGrouped->get($day)->sum('total_amount');
            }
            $weeklyDailyRevenues[] = $rev;
            $weeklyTotalRevenue += $rev;
        }

        // 4. Data Grafik Donut Pengeluaran (Rentang Minggu Terpilih)
        $weeklyExpenses = Expense::whereBetween('expense_date', [
            $weekStartDate->toDateString(),
            $weekEndDate->toDateString()
        ])->get();

        $expenseCategories = [
            'gaji' => (float) $weeklyExpenses->where('category', 'gaji')->sum('amount'),
            'armada_bensin' => (float) $weeklyExpenses->whereIn('category', ['sewa_armada', 'transport_bensin'])->sum('amount'),
            'listrik' => (float) $weeklyExpenses->where('category', 'listrik')->sum('amount'),
            'operasional' => (float) $weeklyExpenses->where('category', 'operasional')->sum('amount'),
        ];

        $expenseChartLabels = [
            'Gaji Karyawan',
            'Sewa Armada & Bensin/UJ',
            'Beban Listrik Pangkalan',
            'Operasional Toko & Perlengkapan',
        ];
        $expenseChartValues = array_values($expenseCategories);
        $totalWeeklyExpenses = (float) array_sum($expenseChartValues);

        // 5. Perhitungan 4 Kartu Informasi Utama (Reset Harian / Tanggal Hari Ini)
        // Kartu 1: Total Pendapatan Penjualan Hari Ini
        $todayRevenue = (float) Transaction::whereDate('transaction_date', Carbon::today())->sum('total_amount');
        $todayCylinders = (int) Transaction::whereDate('transaction_date', Carbon::today())->sum('filled_cylinders_out');

        // Kartu 2: Total Biaya Operasional Hari Ini
        $todayExpense = (float) Expense::whereDate('expense_date', Carbon::today())->sum('amount');

        // Kartu 3: Laba Bersih Usaha Hari Ini
        // Formula: Penjualan Hari Ini - (HPP Tabung Hari Ini + Biaya Operasional Hari Ini)
        $todayTransactions = Transaction::whereDate('transaction_date', Carbon::today())->get();
        $todayHpp = (float) $todayTransactions->sum(fn (Transaction $t) => $t->filled_cylinders_out * ($t->hpp_per_unit ?: $inventory->hpp_price));
        $todayNetProfit = $todayRevenue - ($todayHpp + $todayExpense);

        // Kartu 4: Stok Tabung (Akumulatif fisik real-time dari model Inventory)

        return view('dashboard', compact(
            'inventory',
            'selectedYear',
            'selectedMonth',
            'selectedWeek',
            'maxWeeks',
            'weekStartDay',
            'weekEndDay',
            'startDate',
            // Grafik Penjualan LPG Bulanan
            'monthlyDaysLabels',
            'monthlyDailyCylinders',
            'monthlyTotalCylinders',
            // Grafik Pendapatan Mingguan (Horizontal Bar)
            'weeklyDaysLabels',
            'weeklyDailyRevenues',
            'weeklyTotalRevenue',
            // Grafik Donut Pengeluaran
            'expenseChartLabels',
            'expenseChartValues',
            'totalWeeklyExpenses',
            // 4 Kartu Informasi (Harian)
            'todayRevenue',
            'todayCylinders',
            'todayExpense',
            'todayHpp',
            'todayNetProfit'
        ));
    }
}
