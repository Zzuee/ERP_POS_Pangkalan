<?php $__env->startSection('title', 'Dashboard Mitra LPG 3 Kg - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $chartSeriesData = [
        'labels' => $daysLabels,
        'penjualan' => $resellerDailySold,
        'pembelian' => $customerDailyPurchases,
        'penjualan_total' => $resellerRangeTotalSold,
        'pembelian_total' => $customerRangeTotalQty,
    ];
    $maxBookingQty = max(0, min(10, (int) $availableSubsidyQuotaForBooking));
?>

<div class="space-y-6" x-data="{
        chartTab: 'penjualan',
        showBookingModal: false,
        bookingQty: <?php echo e($maxBookingQty > 0 ? 1 : 0); ?>,
        mitraPrice: <?php echo e((int) $mitraUnitPrice); ?>,
        maxBookingQty: <?php echo e($maxBookingQty); ?>,
        openBookingModal() {
            this.bookingQty = this.maxBookingQty > 0 ? Math.min(this.bookingQty || 1, this.maxBookingQty) : 0;
            this.showBookingModal = true;
        },
        formatRupiah(n) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(n) || 0));
        }
    }">

    <!-- 1. Header Portal Mitra LPG 3 Kg -->
    <div class="map-status-banner rounded-2xl p-5 sm:p-6 bg-gradient-to-br from-[#1b5e20] to-[#144718] text-white shadow-md">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                    <span>Status Akun: Mitra LPG 3 Kg (Harga Khusus Rp <?php echo e(number_format($mitraUnitPrice, 0, ',', '.')); ?>/Tabung)</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                    Halo, <?php echo e($user->name); ?>!
                </h1>
                <p class="text-xs sm:text-sm text-emerald-100/90 max-w-2xl">
                    Kelola stok warung LPG 3 Kg Anda, ajukan restok ke Pangkalan Aziz Barokah (kuota maks. <?php echo e($maxDailyQuota); ?> tabung/hari), pantau grafik aktivitas, dan catat penjualan harian Anda.
                </p>
                <?php if($customer): ?>
                <div class="flex flex-wrap items-center gap-2 pt-1 text-[11px] font-semibold text-emerald-100">
                    <span class="px-2.5 py-1 rounded-lg bg-white/10 border border-white/15 font-mono">NIK: <?php echo e($customer->nik); ?></span>
                    <span class="px-2.5 py-1 rounded-lg bg-white/10 border border-white/15"><?php echo e($customer->category_label); ?></span>
                    <span class="px-2.5 py-1 rounded-lg <?php echo e($customer->verification_status === 'terverifikasi' ? 'bg-emerald-500/30 text-white' : 'bg-red-500/40 text-white'); ?>">
                        Status: <?php echo e(ucfirst($customer->verification_status)); ?>

                    </span>
                </div>
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 shrink-0">
                <div class="rounded-xl bg-white/10 border border-white/20 p-3.5 text-center backdrop-blur-sm">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-100">Kuota Hari Ini</div>
                    <div class="text-2xl font-black mt-0.5"><?php echo e($remainingQuotaToday); ?></div>
                    <div class="text-[10px] text-emerald-100/80">dari <?php echo e($maxDailyQuota); ?> Tabung/Hari</div>
                </div>
                <div class="rounded-xl bg-white/10 border border-white/20 p-3.5 text-center backdrop-blur-sm">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-100">Total Dibeli</div>
                    <div class="text-2xl font-black mt-0.5"><?php echo e($totalCylindersAllTime); ?></div>
                    <div class="text-[10px] text-emerald-100/80"><?php echo e($totalTransactionsCount); ?> Transaksi</div>
                </div>
                <div class="rounded-xl bg-white/10 border border-white/20 p-3.5 text-center backdrop-blur-sm">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-100">Tagihan Casbon</div>
                    <div class="text-lg sm:text-xl font-black mt-1 <?php echo e($unpaidCasbonAmount > 0 ? 'text-amber-300' : 'text-white'); ?>">
                        Rp <?php echo e(number_format($unpaidCasbonAmount, 0, ',', '.')); ?>

                    </div>
                    <div class="text-[10px] text-emerald-100/80"><?php echo e($unpaidCasbonCount); ?> nota</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kartu Tunggal: Status Stok Warung LPG 3 Kg Mitra + Aksi Restok / Pesan -->
    <div class="bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base sm:text-lg font-extrabold text-[#1F2937] flex items-center gap-2">
                        <i data-lucide="package-check" class="w-5 h-5 text-[#1b5e20]"></i>
                        <span>Status Stok &amp; Pemesanan LPG 3 Kg Mitra</span>
                    </h2>
                    <?php
                        $badgeClasses = match ($mitraLpgStock['status']) {
                            'aman' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'menipis' => 'bg-amber-100 text-amber-800 border-amber-200',
                            default => 'bg-red-100 text-red-700 border-red-200',
                        };
                    ?>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?php echo e($badgeClasses); ?>">
                        <?php echo e($mitraLpgStock['status_label']); ?>

                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-600 font-medium">
                    <?php echo e($mitraLpgStock['message']); ?>.
                    <?php if($pendingSubsidizedQty > 0): ?>
                        <span class="text-amber-700 font-bold">(<?php echo e($pendingSubsidizedQty); ?> tabung sedang menunggu konfirmasi pangkalan).</span>
                    <?php endif; ?>
                </p>
                <div class="grid grid-cols-3 gap-3 pt-2 max-w-xl">
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                        <div class="text-[10px] font-bold uppercase text-slate-500">Total Dibeli</div>
                        <div class="text-lg sm:text-xl font-black text-slate-900"><?php echo e($mitraLpgStock['bought']); ?> <span class="text-xs font-bold text-slate-500">Tbg</span></div>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                        <div class="text-[10px] font-bold uppercase text-slate-500">Terjual Kembali</div>
                        <div class="text-lg sm:text-xl font-black text-slate-900"><?php echo e($mitraLpgStock['sold']); ?> <span class="text-xs font-bold text-slate-500">Tbg</span></div>
                    </div>
                    <div class="rounded-xl bg-[#EBF1E5] border border-[#C5D6B8] p-3">
                        <div class="text-[10px] font-bold uppercase text-[#1b5e20]">Sisa Stok Warung</div>
                        <div class="text-lg sm:text-xl font-black text-[#1b5e20]"><?php echo e($mitraLpgStock['remaining']); ?> <span class="text-xs font-bold">Tbg</span></div>
                    </div>
                </div>
            </div>

            <div class="lg:w-72 rounded-2xl bg-[#F4F6F0] border border-[#DDE6D5] p-4 space-y-3 shrink-0">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-slate-600">Harga Khusus Mitra:</span>
                    <span class="font-black text-base text-[#1b5e20]">Rp <?php echo e(number_format($mitraUnitPrice, 0, ',', '.')); ?></span>
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-600">
                    <span>Sisa Jatah Booking (Hari Ini):</span>
                    <strong class="text-slate-900"><?php echo e($availableSubsidyQuotaForBooking); ?> Tabung</strong>
                </div>
                <button type="button" @click="openBookingModal()"
                    :disabled="maxBookingQty <= 0"
                    :class="maxBookingQty <= 0 ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-[#1b5e20] hover:bg-[#144718] text-white shadow-sm'"
                    class="w-full rounded-xl py-3 px-4 font-extrabold text-xs sm:text-sm transition flex items-center justify-center gap-2 touch-target">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    <span><?php echo e($mitraLpgStock['remaining'] <= 2 ? 'Restok LPG 3 Kg Sekarang' : 'Pesan / Booking LPG 3 Kg'); ?></span>
                </button>
                <?php if($maxBookingQty <= 0): ?>
                <p class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-2.5 py-2 leading-snug">
                    Kuota harian <?php echo e($maxDailyQuota); ?> tabung hari ini sudah terpakai penuh atau sedang dalam antrean pesanan. Reset otomatis besok pukul 00:00 WIB.
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 3. Grafik Aktivitas 7 Hari Auto-Reset + Filter Tanggal & Form Catat Penjualan Harian -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Kiri: Grafik 2-Tab (Penjualan Kembali & Pembelian Stok) + Filter Tanggal -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#1F2937] flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 text-[#1b5e20]"></i>
                        <span>Grafik Aktivitas LPG 3 Kg (Jendela 7 Hari)</span>
                    </h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        Menampilkan rentang <strong><?php echo e(\Carbon\Carbon::parse($chartStartDate)->translatedFormat('d M Y')); ?></strong> s/d <strong><?php echo e(\Carbon\Carbon::parse($chartEndDate)->translatedFormat('d M Y')); ?></strong> (otomatis dibatasi maksimal 7 hari).
                    </p>
                </div>

                <!-- 2-Tab Switcher -->
                <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200 self-start">
                    <button type="button"
                        @click="chartTab = 'penjualan'; window.switchMitraChart && window.switchMitraChart('penjualan')"
                        :class="chartTab === 'penjualan' ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 rounded-lg text-xs font-extrabold transition">
                        Penjualan Kembali
                    </button>
                    <button type="button"
                        @click="chartTab = 'pembelian'; window.switchMitraChart && window.switchMitraChart('pembelian')"
                        :class="chartTab === 'pembelian' ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 rounded-lg text-xs font-extrabold transition">
                        Pembelian Stok
                    </button>
                </div>
            </div>

            <!-- Filter Tanggal Terintegrasi (Maks 7 Hari) -->
            <form method="GET" action="<?php echo e(route('mitra.dashboard')); ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 items-end bg-slate-50 rounded-xl p-3 border border-slate-200">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-600 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="<?php echo e($chartStartDate); ?>"
                        class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs font-bold outline-none focus:border-[#1b5e20]">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-600 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="<?php echo e($chartEndDate); ?>"
                        class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs font-bold outline-none focus:border-[#1b5e20]">
                </div>
                <button type="submit" class="rounded-lg bg-[#1b5e20] hover:bg-[#144718] text-white font-extrabold py-2 px-3 text-xs transition touch-target">
                    Terapkan
                </button>
                <a href="<?php echo e(route('mitra.dashboard')); ?>" class="rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold py-2 px-3 text-xs text-center transition touch-target">
                    Reset 7 Hari
                </a>
            </form>

            <!-- Ringkasan Singkat Tab Aktif -->
            <div class="grid grid-cols-3 gap-3 text-xs">
                <div class="rounded-xl bg-[#EBF1E5] border border-[#C5D6B8] p-3">
                    <div class="text-[10px] font-bold uppercase text-[#1b5e20]" x-text="chartTab === 'penjualan' ? 'Total Terjual (Rentang)' : 'Total Dibeli (Rentang)'"></div>
                    <div class="text-lg font-black text-[#1b5e20]" x-text="(chartTab === 'penjualan' ? <?php echo e($resellerRangeTotalSold); ?> : <?php echo e($customerRangeTotalQty); ?>) + ' Tabung'"></div>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-500">Keaktifan Mitra</div>
                    <div class="text-sm font-black text-slate-900 mt-0.5"><?php echo e($resellerActivityStatus); ?></div>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-500">Terjual 30 Hari</div>
                    <div class="text-lg font-black text-slate-900"><?php echo e($resellerTotalSold30Days); ?> <span class="text-xs font-bold">Tbg</span></div>
                </div>
            </div>

            <div class="h-64 w-full">
                <canvas id="mitraActivityChart"></canvas>
            </div>
        </div>

        <!-- Kanan: Form Catat Penjualan Harian LPG 3 Kg Mitra -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-4">
            <div class="border-b border-gray-100 pb-3">
                <h2 class="text-base font-extrabold text-[#1F2937] flex items-center gap-2">
                    <i data-lucide="notebook-pen" class="w-5 h-5 text-[#1b5e20]"></i>
                    <span>Catat Penjualan Harian LPG 3 Kg</span>
                </h2>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Catat penjualan ke konsumen sekitar agar sisa stok warung otomatis terhitung (<strong class="text-[#1b5e20]">Sisa Stok: <?php echo e($mitraLpgStock['remaining']); ?> Tbg</strong>).
                </p>
            </div>

            <form method="POST" action="<?php echo e(route('mitra.reseller-sales.store')); ?>" class="space-y-3">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Jual *</label>
                        <input type="date" name="sale_date" value="<?php echo e(now()->toDateString()); ?>" max="<?php echo e(now()->toDateString()); ?>" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-bold focus:border-[#1b5e20] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Jumlah Terjual (Tbg) *</label>
                        <input type="number" name="quantity_sold" min="1" max="<?php echo e(max(1, $mitraLpgStock['remaining'])); ?>" value="1" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-extrabold text-[#1b5e20] focus:border-[#1b5e20] outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Harga Jual Warung / Tabung (Opsional)</label>
                    <input type="number" name="selling_price" min="0" step="500" placeholder="Contoh: 21000 atau 22000"
                        class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-semibold focus:border-[#1b5e20] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Pembeli / Keterangan</label>
                    <input type="text" name="notes" placeholder="Contoh: Pembeli warga sekitar RT 03"
                        class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs focus:border-[#1b5e20] outline-none">
                </div>

                <button type="submit"
                    <?php echo e($mitraLpgStock['remaining'] <= 0 ? 'disabled' : ''); ?>

                    class="w-full rounded-xl <?php echo e($mitraLpgStock['remaining'] <= 0 ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-[#1b5e20] hover:bg-[#144718] text-white shadow-sm'); ?> font-extrabold py-3 px-4 text-xs sm:text-sm transition flex items-center justify-center gap-2 touch-target">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Simpan Catatan Penjualan Harian</span>
                </button>
            </form>

            <!-- Daftar Catatan Penjualan Terakhir -->
            <div class="pt-2 border-t border-gray-100 space-y-2">
                <h3 class="text-xs font-extrabold text-slate-700 uppercase">Catatan Penjualan Kembali (Rentang Terpilih)</h3>
                <div class="divide-y divide-gray-100 max-h-56 overflow-y-auto">
                    <?php $__empty_1 = true; $__currentLoopData = $recentResellerSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="py-2 flex items-center justify-between gap-2 text-xs">
                        <div>
                            <div class="font-extrabold text-slate-900">
                                LPG 3 Kg &bull; <?php echo e($rs->quantity_sold); ?> Tabung
                                <?php if($rs->selling_price): ?>
                                    <span class="text-[#1b5e20]">@ Rp <?php echo e(number_format($rs->selling_price, 0, ',', '.')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="text-[11px] text-slate-500">
                                <?php echo e(\Carbon\Carbon::parse($rs->sale_date)->translatedFormat('d M Y')); ?>

                                <?php if($rs->notes): ?> &bull; <?php echo e($rs->notes); ?> <?php endif; ?>
                            </div>
                        </div>
                        <form method="POST" action="<?php echo e(route('mitra.reseller-sales.destroy', $rs)); ?>" onsubmit="return confirm('Hapus catatan penjualan ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="px-2 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[10px] font-bold">
                                Hapus
                            </button>
                        </form>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="py-3 text-xs text-slate-400 italic text-center">Belum ada catatan penjualan kembali pada rentang tanggal ini.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Riwayat Pembelian Pangkalan & Status Pesanan / Booking -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Riwayat Pembelian -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#1F2937]">Riwayat Pembelian LPG 3 Kg Saya</h2>
                    <p class="text-[11px] text-slate-500">Tersinkron dengan rentang filter tanggal (<?php echo e($chartStartDate); ?> s/d <?php echo e($chartEndDate); ?>).</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#EBF1E5] text-[#1b5e20] text-xs font-extrabold"><?php echo e($transactions->total()); ?> Transaksi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-500 uppercase text-[10px]">
                            <th class="py-2 pr-3">No. Struk &amp; Tanggal</th>
                            <th class="py-2 px-2">Qty LPG 3 Kg</th>
                            <th class="py-2 px-2">Total (Rp 19.000/Tbg)</th>
                            <th class="py-2 px-2">Metode</th>
                            <th class="py-2 pl-2 text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 pr-3">
                                <div class="font-mono font-extrabold text-[#1b5e20]"><?php echo e($tx->invoice_number); ?></div>
                                <div class="text-[11px] text-slate-500"><?php echo e(\Carbon\Carbon::parse($tx->transaction_date)->translatedFormat('d M Y H:i')); ?></div>
                            </td>
                            <td class="py-2.5 px-2 font-black text-slate-900"><?php echo e($tx->filled_cylinders_out); ?> Tabung</td>
                            <td class="py-2.5 px-2 font-extrabold text-slate-800">Rp <?php echo e(number_format($tx->total_amount, 0, ',', '.')); ?></td>
                            <td class="py-2.5 px-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?php echo e($tx->payment_method === 'casbon' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'); ?>">
                                    <?php echo e(strtoupper($tx->payment_method)); ?>

                                </span>
                            </td>
                            <td class="py-2.5 pl-2 text-right">
                                <a href="<?php echo e(route('transactions.receipt.pdf', $tx)); ?>" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px]">
                                    <i data-lucide="file-down" class="w-3.5 h-3.5"></i>
                                    <span>PDF</span>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400 italic">Tidak ada transaksi pembelian pada rentang tanggal ini.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div>
                <?php echo e($transactions->links()); ?>

            </div>
        </div>

        <!-- Status Pesanan / Booking -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#1F2937]">Status Pesanan / Booking Saya</h2>
                    <p class="text-[11px] text-slate-500">Daftar pengajuan restok LPG 3 Kg ke Pangkalan.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-extrabold"><?php echo e($bookings->count()); ?></span>
            </div>

            <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="py-3 flex items-start justify-between gap-3 text-xs">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="font-mono font-extrabold text-[#1b5e20]"><?php echo e($bk->booking_code); ?></span>
                            <?php
                                $bkBadge = match ($bk->status) {
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'disetujui' => 'bg-blue-100 text-blue-800',
                                    'selesai' => 'bg-emerald-100 text-emerald-800',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                            ?>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?php echo e($bkBadge); ?>"><?php echo e($bk->status); ?></span>
                        </div>
                        <div class="font-bold text-slate-800">
                            LPG 3 Kg &times; <?php echo e($bk->quantity); ?> Tabung &mdash; Rp <?php echo e(number_format($bk->total_estimate, 0, ',', '.')); ?>

                        </div>
                        <div class="text-[11px] text-slate-500">
                            <?php echo e($bk->created_at?->translatedFormat('d M Y H:i')); ?>

                            <?php if($bk->notes): ?> &bull; <?php echo e($bk->notes); ?> <?php endif; ?>
                        </div>
                        <?php if($bk->admin_notes): ?>
                        <div class="text-[11px] text-blue-700 font-semibold">Catatan Admin: <?php echo e($bk->admin_notes); ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if($bk->status === 'pending'): ?>
                    <form method="POST" action="<?php echo e(route('mitra.bookings.cancel', $bk)); ?>" onsubmit="return confirm('Batalkan pesanan ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold shrink-0">
                            Batalkan
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="py-6 text-center text-slate-400 italic text-xs">Belum ada riwayat pesanan / booking LPG 3 Kg.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Pengajuan Pesanan / Restok LPG 3 Kg -->
    <div x-show="showBookingModal" x-cloak
        class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="showBookingModal = false" class="bg-white rounded-2xl max-w-md w-full p-5 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h3 class="text-base font-extrabold text-[#1F2937]">Pesan / Restok LPG 3 Kg</h3>
                    <p class="text-[11px] text-slate-500">Harga khusus Mitra: Rp <?php echo e(number_format($mitraUnitPrice, 0, ',', '.')); ?> / Tabung</p>
                </div>
                <button type="button" @click="showBookingModal = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form method="POST" action="<?php echo e(route('mitra.bookings.store')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div class="rounded-xl bg-[#F4F6F0] border border-[#DDE6D5] p-3 text-xs flex items-center justify-between">
                    <span>Sisa Jatah Kuota Booking (Hari Ini):</span>
                    <strong class="text-[#1b5e20]"><?php echo e($availableSubsidyQuotaForBooking); ?> Tabung</strong>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jumlah Pesanan (Tabung LPG 3 Kg) *</label>
                    <input type="number" name="quantity" x-model.number="bookingQty" min="1" :max="maxBookingQty" required
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm font-black text-[#1b5e20] focus:border-[#1b5e20] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Pengambilan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Contoh: Diambil sore jam 16.00 bawa tabung kosong"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-xs focus:border-[#1b5e20] outline-none">
                </div>

                <div class="rounded-xl bg-[#EBF1E5] border border-[#C5D6B8] p-3 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700">Estimasi Total Bayar:</span>
                    <span class="text-base font-black text-[#1b5e20]" x-text="formatRupiah((bookingQty || 0) * mitraPrice)"></span>
                </div>

                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button" @click="showBookingModal = false"
                        class="px-4 py-2.5 rounded-xl border border-gray-300 text-xs font-bold text-gray-700">
                        Batal
                    </button>
                    <button type="submit" :disabled="maxBookingQty <= 0"
                        class="px-5 py-2.5 rounded-xl bg-[#1b5e20] hover:bg-[#144718] text-white text-xs font-extrabold shadow-sm">
                        Kirim Pesanan ke Pangkalan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('mitraActivityChart');
        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        const chartData = <?php echo json_encode($chartSeriesData, 15, 512) ?>;
        const makeConfig = (tab) => {
            const isPenjualan = tab === 'penjualan';
            return {
                label: isPenjualan ? 'Terjual Kembali (Tabung)' : 'Pembelian Stok LPG 3 Kg (Tabung)',
                data: isPenjualan ? chartData.penjualan : chartData.pembelian,
                backgroundColor: isPenjualan ? '#1b5e20' : '#0284c7',
                borderRadius: 6,
            };
        };

        const initialDataset = makeConfig('penjualan');
        const mitraChart = new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [initialDataset],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'bottom' },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                },
            },
        });

        window.switchMitraChart = (tab) => {
            mitraChart.data.datasets = [makeConfig(tab)];
            mitraChart.update();
        };
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/customer/dashboard.blade.php ENDPATH**/ ?>