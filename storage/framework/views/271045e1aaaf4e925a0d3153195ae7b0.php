<?php $__env->startSection('title', 'Dashboard - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- 1. EMPAT KARTU INFORMASI UTAMA (PERIODE HARI BERJALAN) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Kartu 1: Penjualan (Harian) -->
        <a href="<?php echo e(route('transactions.index', ['start_date' => now()->toDateString(), 'end_date' => now()->toDateString()])); ?>"
           class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-emerald-300 transition duration-150 flex flex-col justify-between group">
            <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                <span class="group-hover:text-emerald-800 transition">Penjualan</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="my-2.5">
                <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Rp <?php echo e(number_format($todayRevenue, 0, ',', '.')); ?>

                </div>
            </div>
            <div class="text-xs text-slate-500 flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-slate-500">Hari ini: <strong class="text-emerald-700"><?php echo e($todayCylinders); ?></strong> tabung</span>
                <span class="text-[11px] font-medium text-slate-400"><?php echo e(now()->translatedFormat('d M Y')); ?></span>
            </div>
        </a>

        <!-- Kartu 2: Biaya Operasional (Harian) -->
        <a href="<?php echo e(route('expenses.index')); ?>"
           class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-amber-300 transition duration-150 flex flex-col justify-between group">
            <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                <span class="group-hover:text-amber-800 transition">Biaya Operasional</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="my-2.5">
                <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Rp <?php echo e(number_format($todayExpense, 0, ',', '.')); ?>

                </div>
            </div>
            <div class="text-xs text-slate-500 flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-slate-500">Tercatat hari ini</span>
                <span class="text-[11px] font-medium text-slate-400">Kelola pengeluaran &rarr;</span>
            </div>
        </a>

        <!-- Kartu 3: Laba Bersih Usaha (Harian) -->
        <a href="<?php echo e(route('transactions.index')); ?>"
           class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-blue-300 transition duration-150 flex flex-col justify-between group">
            <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                <span class="group-hover:text-blue-800 transition">Laba Bersih Usaha</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <i data-lucide="coins" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="my-2.5">
                <div class="text-xl sm:text-2xl font-black <?php echo e($todayNetProfit >= 0 ? 'text-emerald-700' : 'text-red-600'); ?> tracking-tight">
                    Rp <?php echo e(number_format($todayNetProfit, 0, ',', '.')); ?>

                </div>
            </div>
            <div class="text-xs text-slate-500 flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-[11px] text-slate-500">Penjualan - (HPP + Biaya)</span>
                <span class="text-[11px] font-bold <?php echo e($todayNetProfit >= 0 ? 'text-emerald-700' : 'text-red-600'); ?>">Hari ini</span>
            </div>
        </a>

        <!-- Kartu 4: STOK TABUNG (FISIK REAL-TIME) -->
        <a href="<?php echo e(route('inventory.index')); ?>"
           class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-teal-300 transition duration-150 flex flex-col justify-between group">
            <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                <span class="font-bold text-slate-700 group-hover:text-teal-800 transition">Stok Tabung</span>
                <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
            </div>
            
            <!-- Dua Bagian Kecil Rapi: Tabung Isi & Tabung Kosong -->
            <div class="grid grid-cols-2 gap-3 my-2 bg-slate-50 rounded-xl p-2.5 border border-slate-100">
                <!-- Sisi Kiri: Tabung Isi (Siap Jual) -->
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-500 block">Tabung Isi</span>
                    <div class="text-lg font-black text-emerald-700 leading-tight mt-0.5">
                        <?php echo e($inventory->filled_stock); ?> <span class="text-xs font-semibold text-slate-500">tabung</span>
                    </div>
                    <span class="text-[10px] text-emerald-600 font-medium">Siap Dijual</span>
                </div>

                <!-- Sisi Kanan: Tabung Kosong (Tersedia) -->
                <div class="border-l border-slate-200 pl-3">
                    <span class="text-[10px] uppercase font-bold text-slate-500 block">Tabung Kosong</span>
                    <div class="text-lg font-black text-slate-800 leading-tight mt-0.5">
                        <?php echo e($inventory->empty_stock); ?> <span class="text-xs font-semibold text-slate-500">tabung</span>
                    </div>
                    <span class="text-[10px] text-slate-500 font-medium">Tersedia</span>
                </div>
            </div>

            <div class="text-xs text-slate-500 flex items-center justify-between pt-1 border-t border-slate-100">
                <span>Total Fisik: <?php echo e($inventory->total_physical_cylinders); ?> tabung</span>
                <?php if($inventory->damaged_stock > 0): ?>
                <span class="text-red-600 font-semibold text-[11px]"><?php echo e($inventory->damaged_stock); ?> bocor</span>
                <?php endif; ?>
            </div>
        </a>

    </div>

    <!-- 2. BARIS GRAFIK PERTAMA: PENDAPATAN MINGGUAN (BATANG HORIZONTAL) & DONUT PENGELUARAN -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        
        <!-- BAGIAN A: GRAFIK HORIZONTAL BATANG PENDAPATAN (7 Kolom pada Desktop) -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Pendapatan Mingguan</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-black border border-emerald-200">
                            Rp <?php echo e(number_format($weeklyTotalRevenue, 0, ',', '.')); ?>

                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Data pendapatan harian Minggu <?php echo e($selectedWeek); ?> (Tgl <?php echo e($weekStartDay); ?> - <?php echo e($weekEndDay); ?> <?php echo e($startDate->translatedFormat('F Y')); ?>)
                    </p>
                </div>

                <!-- Dropdown Filter: Minggu & Bulan -->
                <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-1.5 text-xs">
                    <!-- Dropdown Minggu -->
                    <select name="week" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 font-bold text-slate-700 outline-none hover:bg-slate-100">
                        <?php for($w = 1; $w <= $maxWeeks; $w++): ?>
                            <option value="<?php echo e($w); ?>" <?php if($selectedWeek === $w): echo 'selected'; endif; ?>>Minggu <?php echo e($w); ?></option>
                        <?php endfor; ?>
                    </select>

                    <!-- Dropdown Bulan -->
                    <select name="month" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 font-bold text-slate-700 outline-none hover:bg-slate-100">
                        <?php for($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo e($m); ?>" <?php if($selectedMonth === $m): echo 'selected'; endif; ?>>
                                <?php echo e(\Carbon\Carbon::createFromDate(null, $m, 1)->translatedFormat('F')); ?>

                            </option>
                        <?php endfor; ?>
                    </select>

                    <!-- Hidden Year -->
                    <input type="hidden" name="year" value="<?php echo e($selectedYear); ?>">
                </form>
            </div>

            <!-- Canvas Horizontal Bar Chart Pendapatan -->
            <div class="h-64 sm:h-72 relative w-full">
                <canvas id="weeklyRevenueHorizontalChart"></canvas>
            </div>
        </div>

        <!-- BAGIAN B: GRAFIK DONUT PENGELUARAN (5 Kolom pada Desktop) -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                <!-- Judul dan Total Pengeluaran Sejajar di Baris yang Sama -->
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Pengeluaran</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-800 text-xs font-black border border-slate-200">
                        Total: Rp <?php echo e(number_format($totalWeeklyExpenses, 0, ',', '.')); ?>

                    </span>
                </div>

                <!-- Dropdown Filter: Minggu & Bulan untuk Pengeluaran -->
                <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-1.5 text-xs">
                    <select name="week" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 font-bold text-slate-700 outline-none hover:bg-slate-100">
                        <?php for($w = 1; $w <= $maxWeeks; $w++): ?>
                            <option value="<?php echo e($w); ?>" <?php if($selectedWeek === $w): echo 'selected'; endif; ?>>Minggu <?php echo e($w); ?></option>
                        <?php endfor; ?>
                    </select>
                    <select name="month" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 font-bold text-slate-700 outline-none hover:bg-slate-100">
                        <?php for($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo e($m); ?>" <?php if($selectedMonth === $m): echo 'selected'; endif; ?>>
                                <?php echo e(\Carbon\Carbon::createFromDate(null, $m, 1)->translatedFormat('F')); ?>

                            </option>
                        <?php endfor; ?>
                    </select>
                    <input type="hidden" name="year" value="<?php echo e($selectedYear); ?>">
                </form>
            </div>

            <!-- Canvas Donut Chart Pengeluaran -->
            <div class="h-64 sm:h-72 relative flex items-center justify-center w-full">
                <?php if($totalWeeklyExpenses > 0): ?>
                    <canvas id="expenseDonutChart"></canvas>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center text-center p-6 text-slate-400">
                        <i data-lucide="receipt" class="w-10 h-10 mb-2 stroke-1"></i>
                        <p class="font-bold text-xs text-slate-600">Belum ada pengeluaran pada minggu ini</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Minggu <?php echo e($selectedWeek); ?> (Tgl <?php echo e($weekStartDay); ?> - <?php echo e($weekEndDay); ?> <?php echo e($startDate->translatedFormat('F')); ?>)</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- 3. GRAFIK PENJUALAN BULANAN (BARIS SENDIRI MEMANJANG PENUH) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Penjualan LPG 3 Kg Bulanan</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-800 text-xs font-black border border-teal-200">
                        Total: <?php echo e($monthlyTotalCylinders); ?> Tabung
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Volume penyaluran tabung fisik per tanggal dari tanggal 1 sampai akhir bulan <?php echo e($startDate->translatedFormat('F Y')); ?>

                </p>
            </div>

            <a href="<?php echo e(route('transactions.index')); ?>" class="text-xs text-[#1b5e20] hover:underline font-extrabold">
                Lihat Laporan Lengkap &rarr;
            </a>
        </div>

        <!-- Canvas Bar Chart Penjualan Harian Memanjang Penuh -->
        <div class="h-64 sm:h-72 relative w-full">
            <canvas id="monthlySalesVolumeChart"></canvas>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // 1. GRAFIK A: HORIZONTAL BAR CHART PENDAPATAN MINGGUAN (indexAxis: 'y')
        const revCtx = document.getElementById('weeklyRevenueHorizontalChart');
        if (revCtx) {
            new Chart(revCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($weeklyDaysLabels, 15, 512) ?>,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: <?php echo json_encode($weeklyDailyRevenues, 15, 512) ?>,
                        backgroundColor: '#1b5e20',
                        hoverBackgroundColor: '#2e7d32',
                        borderRadius: 6,
                        maxBarThickness: 22,
                    }]
                },
                options: {
                    indexAxis: 'y', // Orientasi Horizontal Batang sesuai spesifikasi & referensi
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const val = context.raw || 0;
                                    return 'Pendapatan: Rp ' + Number(val).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            grid: { display: false },
                            ticks: { 
                                font: { size: 11, weight: '600' }, 
                                color: '#334155' 
                            }
                        },
                        x: {
                            beginAtZero: true,
                            suggestedMax: 5000000, // Batas maksimal skala Rp 5.000.000, membesar otomatis jika lebih
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                stepSize: 1000000, // Interval Rp 1.000.000
                                font: { size: 10 },
                                color: '#64748b',
                                callback: function(val) {
                                    if (val === 0) return 'Rp 0';
                                    if (val >= 1000000) return 'Rp ' + (val / 1000000) + ' Jt';
                                    if (val >= 1000) return 'Rp ' + (val / 1000) + ' Rb';
                                    return 'Rp ' + val;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 2. GRAFIK B: DONUT CHART PENGELUARAN
        const expCtx = document.getElementById('expenseDonutChart');
        if (expCtx) {
            new Chart(expCtx, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($expenseChartLabels, 15, 512) ?>,
                    datasets: [{
                        data: <?php echo json_encode($expenseChartValues, 15, 512) ?>,
                        backgroundColor: [
                            '#1b5e20', // Gaji Karyawan (Hijau Tua)
                            '#0284c7', // Sewa Armada & Bensin/UJ (Biru)
                            '#eab308', // Beban Listrik (Kuning)
                            '#f97316'  // Operasional Toko (Oranye)
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                font: { size: 11, weight: '600' },
                                color: '#334155',
                                padding: 12
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const val = context.raw || 0;
                                    return ' ' + context.label + ': Rp ' + Number(val).toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. GRAFIK C: BAR CHART PENJUALAN LPG 3 KG BULANAN (SKALA DEFAULT 250 TABUNG)
        const volCtx = document.getElementById('monthlySalesVolumeChart');
        if (volCtx) {
            new Chart(volCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($monthlyDaysLabels, 15, 512) ?>,
                    datasets: [{
                        label: 'Volume Penjualan',
                        data: <?php echo json_encode($monthlyDailyCylinders, 15, 512) ?>,
                        backgroundColor: '#0ea5e9',
                        hoverBackgroundColor: '#0284c7',
                        borderRadius: 4,
                        maxBarThickness: 32,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const val = context.raw || 0;
                                    return 'Volume Terjual: ' + val + ' Tabung';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 10, weight: '600' }, color: '#64748b' }
                        },
                        y: {
                            beginAtZero: true,
                            suggestedMax: 250, // Batas maksimal default 250 tabung, membesar jika penjualan > 250
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                stepSize: 50, // Interval angka kelipatan 50: 0, 50, 100, 150, 200, 250
                                font: { size: 10 },
                                color: '#64748b',
                                callback: function(val) {
                                    return val + ' Tbg';
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/dashboard.blade.php ENDPATH**/ ?>