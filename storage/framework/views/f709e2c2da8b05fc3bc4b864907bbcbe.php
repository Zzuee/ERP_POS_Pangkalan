<?php $__env->startSection('title', 'Laporan Penjualan & Logbook Agen - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-5">

    <!-- Top Header & One-Click Export Bar -->
    <div class="map-status-banner px-0.5 py-1 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-[#1b5e20]">LAPORAN PENJUALAN & LOGBOOK AGEN PERTAMINA</h1>
            <p class="text-xs font-semibold text-[#1b5e20] mt-0.5">
                <?php if(auth()->user()->isPemilik()): ?>
                    Rekapitulasi transaksi terverifikasi NIK (16 Digit), perhitungan Laba Bersih otomatis &amp; ekspor satu klik
                <?php else: ?>
                    Rekapitulasi transaksi terverifikasi NIK (16 Digit), status pembayaran &amp; cetak struk resmi
                <?php endif; ?>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Kotak Informasi Total Aset Tabung Fisik di Pojok Kanan Atas -->
            <div class="px-3.5 py-2.5 rounded-xl bg-[#1b5e20] border border-[#144718] text-white text-xs font-extrabold shadow-sm flex items-center gap-2">
                <i data-lucide="package" class="w-4 h-4 text-emerald-200"></i>
                <span>Total Aset Tabung Fisik: <?php echo e($inventory->total_physical_cylinders); ?> Tabung</span>
            </div>

            <?php if(auth()->user()->isPemilik()): ?>
            <a href="<?php echo e(route('transactions.export.excel', ['start_date' => $startDate, 'end_date' => $endDate, 'category' => $category])); ?>"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#3D550C] hover:bg-lime-50 text-xs font-extrabold shadow-sm transition touch-target">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-700"></i>
                <span>Ekspor Excel (.xlsx) Logbook Agen</span>
            </a>
            <a href="<?php echo e(route('transactions.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate, 'category' => $category])); ?>"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-extrabold shadow-sm transition touch-target">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Unduh Rekap PDF</span>
            </a>
            <?php else: ?>
            <div class="px-3.5 py-2 rounded-xl bg-black/25 border border-white/15 text-xs text-lime-100">
                <i data-lucide="lock" class="w-3.5 h-3.5 inline mr-1"></i>
                Ekspor Excel/PDF Resmi Agen khusus akun <strong>Pemilik Pangkalan</strong>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ringkasan Periode (Khusus Pemilik menampilkan HPP, Biaya, & Laba Bersih; Admin hanya operasional) -->
    <?php if(auth()->user()->isPemilik()): ?>
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
        <div class="bg-white rounded-xl border border-[#DDE6D5] p-3.5 shadow-sm">
            <div class="text-[11px] font-bold text-gray-500 uppercase">Unit Tersalurkan</div>
            <div class="text-lg font-black text-[#3D550C] mt-1"><?php echo e($totalCylindersOut); ?> Unit</div>
            <div class="text-[11px] text-gray-500">Kosong Masuk: <?php echo e($totalEmptyIn); ?> Tbg</div>
        </div>

        <div class="bg-white rounded-xl border border-[#DDE6D5] p-3.5 shadow-sm">
            <div class="text-[11px] font-bold text-gray-500 uppercase">Pendapatan Penjualan</div>
            <div class="text-lg font-black text-[#1F2937] mt-1">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></div>
            <div class="text-[11px] text-gray-500">Harga HET Rp <?php echo e(number_format($inventory->unit_price, 0, ',', '.')); ?></div>
        </div>

        <div class="bg-white rounded-xl border border-[#DDE6D5] p-3.5 shadow-sm">
            <div class="text-[11px] font-bold text-gray-500 uppercase">HPP Tebus Agen</div>
            <div class="text-lg font-black text-gray-700 mt-1">Rp <?php echo e(number_format($totalHpp, 0, ',', '.')); ?></div>
            <div class="text-[11px] text-emerald-700 font-bold">Laba Kotor: Rp <?php echo e(number_format($totalRevenue - $totalHpp, 0, ',', '.')); ?></div>
        </div>

        <div class="bg-white rounded-xl border border-[#DDE6D5] p-3.5 shadow-sm">
            <div class="text-[11px] font-bold text-gray-500 uppercase">Biaya Operasional</div>
            <div class="text-lg font-black text-amber-700 mt-1">Rp <?php echo e(number_format($totalExpenses, 0, ',', '.')); ?></div>
            <div class="text-[11px] text-amber-800">Piutang/Casbon: Rp <?php echo e(number_format($totalCasbon, 0, ',', '.')); ?></div>
        </div>

        <div class="bg-[#EBF1E5] rounded-xl border-2 border-[#3D550C] p-3.5 shadow-sm col-span-2 lg:col-span-1">
            <div class="text-[11px] font-extrabold text-[#3D550C] uppercase">Laba Bersih Periode</div>
            <div class="text-lg font-black <?php echo e($netProfit >= 0 ? 'text-[#3D550C]' : 'text-red-600'); ?> mt-1">
                Rp <?php echo e(number_format($netProfit, 0, ',', '.')); ?>

            </div>
            <div class="text-[10px] font-semibold text-gray-600">Pendapatan - (HPP + Operasional)</div>
        </div>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="bg-white rounded-xl border border-[#DDE6D5] p-3.5 shadow-sm">
            <div class="text-[11px] font-bold text-gray-500 uppercase">Unit Tersalurkan</div>
            <div class="text-lg font-black text-[#3D550C] mt-1"><?php echo e($totalCylindersOut); ?> Unit</div>
            <div class="text-[11px] text-gray-500">Tabung Kosong Masuk: <?php echo e($totalEmptyIn); ?> Tbg</div>
        </div>

        <div class="bg-white rounded-xl border border-[#DDE6D5] p-3.5 shadow-sm">
            <div class="text-[11px] font-bold text-gray-500 uppercase">Total Penjualan Tercatat</div>
            <div class="text-lg font-black text-[#1F2937] mt-1">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></div>
            <div class="text-[11px] text-gray-500">Rekap transaksi periode terpilih</div>
        </div>

        <div class="bg-white rounded-xl border border-[#DDE6D5] p-3.5 shadow-sm">
            <div class="text-[11px] font-bold text-gray-500 uppercase">Piutang / Casbon</div>
            <div class="text-lg font-black text-amber-700 mt-1">Rp <?php echo e(number_format($totalCasbon, 0, ',', '.')); ?></div>
            <div class="text-[11px] text-gray-500">Perlu pelunasan kasir</div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Filter Logbook -->
    <form method="GET" action="<?php echo e(route('transactions.index')); ?>" class="bg-white rounded-2xl border border-[#C5D6B8] p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="<?php echo e($startDate); ?>"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-semibold focus:border-[#3D550C] outline-none touch-target">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="<?php echo e($endDate); ?>"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-semibold focus:border-[#3D550C] outline-none touch-target">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Subsidi</label>
                <select name="category" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-semibold focus:border-[#3D550C] outline-none touch-target">
                    <option value="">Semua Kategori</option>
                    <option value="rumah_tangga" <?php if($category === 'rumah_tangga'): echo 'selected'; endif; ?>>Rumah Tangga</option>
                    <option value="usaha_mikro" <?php if($category === 'usaha_mikro'): echo 'selected'; endif; ?>>Usaha Mikro</option>
                    <option value="mitra" <?php if($category === 'mitra'): echo 'selected'; endif; ?>>Mitra</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Metode Bayar</label>
                <select name="payment_method" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-semibold focus:border-[#3D550C] outline-none touch-target">
                    <option value="">Semua Metode</option>
                    <option value="tunai" <?php if($paymentMethod === 'tunai'): echo 'selected'; endif; ?>>Tunai (Lunas)</option>
                    <option value="casbon" <?php if($paymentMethod === 'casbon'): echo 'selected'; endif; ?>>Casbon / Piutang</option>
                    <option value="qris" <?php if($paymentMethod === 'qris'): echo 'selected'; endif; ?>>QRIS / Transfer</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Cari NIK / Nama / Nota</label>
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="NIK 16 digit / Nama..."
                    class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-semibold focus:border-[#3D550C] outline-none touch-target">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white font-extrabold py-2.5 px-3 text-xs transition touch-target">
                    Filter Data
                </button>
                <a href="<?php echo e(route('transactions.index')); ?>" class="rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 px-3 text-xs flex items-center justify-center touch-target">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- Tabel Logbook Sesuai Acuan "Logbook_januari_tanpa_password" -->
    <div class="bg-white rounded-2xl border border-[#DDE6D5] shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 bg-[#F4F6F0] border-b border-[#DDE6D5] flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-extrabold text-[#1F2937]">Tabel Register Logbook Penyaluran LPG 3 Kg</h2>
                <p class="text-[11px] text-gray-500">Format standar pelaporan Pangkalan Aziz Barokah ke Agen Resmi Pertamina</p>
            </div>
            <span class="text-xs font-bold text-[#3D550C]">Total Baris: <?php echo e($transactions->total()); ?> Transaksi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#3D550C] text-white font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Tanggal & Nota</th>
                        <th class="py-3 px-3">NIK (16 Digit)</th>
                        <th class="py-3 px-3">Nama Konsumen & Alamat</th>
                        <th class="py-3 px-3">Kategori Subsidi</th>
                        <th class="py-3 px-3 text-center">Qty Tabung</th>
                        <th class="py-3 px-3 text-right">Nominal Bayar</th>
                        <th class="py-3 px-3 text-center">Status Verifikasi</th>
                        <th class="py-3 px-3 text-center">Struk / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[#F9FBF7]">
                        <td class="py-3 px-3 font-bold text-gray-500"><?php echo e($transactions->firstItem() + $idx); ?></td>
                        <td class="py-3 px-3 whitespace-nowrap">
                            <div class="font-bold text-[#1F2937]"><?php echo e($tx->transaction_date->format('d/m/Y H:i')); ?></div>
                            <div class="text-[11px] font-mono text-gray-500"><?php echo e($tx->invoice_number); ?></div>
                        </td>
                        <td class="py-3 px-3 font-mono font-bold text-[#1F2937] whitespace-nowrap">
                            <?php echo e($tx->customer->nik ?? '-'); ?>

                        </td>
                        <td class="py-3 px-3">
                            <div class="font-bold text-[#1F2937]"><?php echo e($tx->customer->name ?? '-'); ?></div>
                            <div class="text-[11px] text-gray-500 max-w-xs truncate"><?php echo e($tx->customer->address ?? '-'); ?></div>
                        </td>
                        <td class="py-3 px-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold <?php echo e($tx->customer?->isReseller() ? 'bg-indigo-100 text-indigo-800' : (($tx->customer?->category === 'usaha_mikro') ? 'bg-blue-100 text-blue-800' : 'bg-lime-100 text-[#3D550C]')); ?>">
                                <?php echo e($tx->customer?->category_label ?? 'Rumah Tangga'); ?>

                            </span>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <div class="text-[11px] font-bold text-slate-700"><?php echo e($tx->product_name); ?></div>
                            <span class="font-black text-sm text-[#3D550C]"><?php echo e($tx->filled_cylinders_out); ?> <?php echo e($tx->product_unit); ?></span>
                            <?php if($tx->empty_cylinders_in > 0): ?>
                                <span class="text-[10px] text-gray-500 block">(Kembali: <?php echo e($tx->empty_cylinders_in); ?>)</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-3 text-right whitespace-nowrap">
                            <div class="font-extrabold text-[#1F2937]">Rp <?php echo e(number_format($tx->total_amount, 0, ',', '.')); ?></div>
                            <?php if($tx->payment_method === 'casbon'): ?>
                                <span class="inline-block px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-extrabold text-[10px]">CASBON / PIUTANG</span>
                            <?php else: ?>
                                <span class="text-[10px] uppercase text-emerald-700 font-bold"><?php echo e($tx->payment_method); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <?php if($tx->subsidy_verified): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">
                                    Terverifikasi MAP
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[10px] font-bold">
                                    Pending
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="<?php echo e(route('transactions.receipt', $tx)); ?>" target="_blank"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#EBF1E5] hover:bg-[#3D550C] text-[#3D550C] hover:text-white font-bold transition"
                                    title="Cetak Struk">
                                    Print
                                </a>
                                <a href="<?php echo e(route('transactions.receipt.pdf', $tx)); ?>"
                                    class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-700 hover:text-white font-bold transition"
                                    title="Unduh PDF">
                                    PDF
                                </a>
                                <?php if($tx->payment_method === 'casbon'): ?>
                                <form method="POST" action="<?php echo e(route('transactions.settle-casbon', $tx)); ?>" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold transition" title="Tandai Casbon Lunas">
                                        Lunasi
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="py-8 text-center text-gray-400">Tidak ada transaksi pada rentang filter yang dipilih.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($transactions->hasPages()): ?>
        <div class="p-4 border-t border-gray-100">
            <?php echo e($transactions->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/transactions/index.blade.php ENDPATH**/ ?>