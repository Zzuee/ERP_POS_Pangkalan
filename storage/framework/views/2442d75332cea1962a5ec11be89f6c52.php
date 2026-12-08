<?php $__env->startSection('title', 'Biaya Operasional Pangkalan - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{
    expCategory: 'gaji',
    expName: 'Gaji Mingguan Karyawan - Bang Salman',
    expAmount: 350000,
    expNotes: 'Honor jaga kasir & bongkar muat DO LPG 3 Kg'
}">

    <!-- 1. Header Banner Biaya Operasional -->
    <div class="map-status-banner px-0.5 py-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-[#1b5e20]">BIAYA OPERASIONAL PANGKALAN</h1>
            <p class="text-xs font-semibold text-[#1b5e20]">Pencatatan &amp; Tabel Pengeluaran Operasional Pangkalan LPG 3 Kg (Gaji, Sewa Armada, Bensin/UJ, Listrik &amp; Operasional)</p>
        </div>
        <div class="px-4 py-2.5 rounded-xl bg-[#1b5e20] border border-[#144718] text-white text-right shadow-sm">
            <div class="text-[10px] font-bold uppercase text-emerald-100">Total Biaya Operasional Tercatat</div>
            <div class="text-base sm:text-lg font-black">Rp <?php echo e(number_format($totalExpenses, 0, ',', '.')); ?></div>
        </div>
    </div>

    <!-- 2. Ringkasan 5 Pos Kategori (Klik untuk Filter Tabel) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <?php $__currentLoopData = $categoryLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('expenses.index', ['expense_category' => $categoryFilter === $key ? null : $key])); ?>"
            class="bg-white rounded-2xl border <?php echo e($categoryFilter === $key ? 'border-[#1b5e20] ring-2 ring-emerald-200' : 'border-[#C5D6B8]'); ?> p-3.5 shadow-sm hover:border-[#1b5e20] transition">
            <div class="text-[10px] font-bold uppercase text-slate-500"><?php echo e($label); ?></div>
            <div class="text-sm sm:text-base font-black text-[#1F2937] mt-1">
                Rp <?php echo e(number_format($expensesByCategory[$key] ?? 0, 0, ',', '.')); ?>

            </div>
            <div class="text-[10px] text-[#1b5e20] font-semibold mt-0.5">
                <?php echo e($categoryFilter === $key ? 'Sedang difilter (klik reset)' : 'Klik untuk filter'); ?>

            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- 3. Modul Pembukuan & Tabel Pengeluaran Operasional -->
    <div class="bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 border-b border-gray-100 pb-4">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-[#1F2937]">Tabel &amp; Pencatatan Biaya Operasional</h2>
                <p class="text-xs text-gray-500">Acuan Pembukuan Riil: Gaji (Bang Salman &amp; Bang Cilik), Sewa Mobil (Pak Haji Umar), Bensin/UJ, Listrik &amp; Operasional LPG 3 Kg</p>
            </div>
            <?php if(auth()->user()->isPemilik()): ?>
            <div class="bg-[#EBF1E5] border border-[#C5D6B8] rounded-xl px-4 py-2 text-right">
                <div class="text-[10px] font-bold uppercase text-[#3D550C]">Rumus Otomatis Laba Bersih</div>
                <div class="text-xs font-extrabold text-[#1F2937]">
                    Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?> (Omzet) - [Rp <?php echo e(number_format($totalHpp, 0, ',', '.')); ?> (HPP) + Rp <?php echo e(number_format($totalExpenses, 0, ',', '.')); ?> (Biaya)] =
                    <span class="text-[#3D550C] font-black">Rp <?php echo e(number_format($netProfit, 0, ',', '.')); ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Form Tambah Pengeluaran Harian/Mingguan dengan Preset Tombol Cepat -->
        <div class="bg-[#F4F6F0] rounded-2xl p-4 border border-[#DDE6D5] space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-xs font-extrabold text-[#3D550C] uppercase">Isi Cepat Pos Pengeluaran Rutin (1-Klik):</span>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="expCategory='gaji'; expName='Gaji Mingguan Karyawan - Bang Salman'; expAmount=350000; expNotes='Honor kasir & jaga pangkalan'"
                        class="px-2.5 py-1.5 rounded-lg bg-white border border-[#C5D6B8] text-xs font-bold hover:bg-[#3D550C] hover:text-white transition">
                        Gaji Bang Salman
                    </button>
                    <button type="button" @click="expCategory='gaji'; expName='Gaji Mingguan Karyawan - Bang Cilik'; expAmount=300000; expNotes='Honor angkut tabung LPG 3 Kg'"
                        class="px-2.5 py-1.5 rounded-lg bg-white border border-[#C5D6B8] text-xs font-bold hover:bg-[#3D550C] hover:text-white transition">
                        Gaji Bang Cilik
                    </button>
                    <button type="button" @click="expCategory='sewa_armada'; expName='Biaya Sewa Mobil Pick-Up - Pak Haji Umar'; expAmount=250000; expNotes='Sewa mobil armada operasional'"
                        class="px-2.5 py-1.5 rounded-lg bg-white border border-[#C5D6B8] text-xs font-bold hover:bg-[#3D550C] hover:text-white transition">
                        Sewa Mobil H. Umar
                    </button>
                    <button type="button" @click="expCategory='transport_bensin'; expName='Bensin Mobil & Motor Operasional'; expAmount=120000; expNotes='BBM pengantaran tabung LPG 3 Kg'"
                        class="px-2.5 py-1.5 rounded-lg bg-white border border-[#C5D6B8] text-xs font-bold hover:bg-[#3D550C] hover:text-white transition">
                        Bensin Mobil/Motor
                    </button>
                    <button type="button" @click="expCategory='transport_bensin'; expName='Uang Jalan (UJ ke PT / Agen)'; expAmount=75000; expNotes='Uang jalan sopir & bongkar muat ke PT'"
                        class="px-2.5 py-1.5 rounded-lg bg-white border border-[#C5D6B8] text-xs font-bold hover:bg-[#3D550C] hover:text-white transition">
                        Uang Jalan (UJ ke PT)
                    </button>
                    <button type="button" @click="expCategory='listrik'; expName='Token Beban Listrik Pangkalan'; expAmount=105000; expNotes='Token listrik PLN bulanan/mingguan'"
                        class="px-2.5 py-1.5 rounded-lg bg-white border border-[#C5D6B8] text-xs font-bold hover:bg-[#3D550C] hover:text-white transition">
                        Beban Listrik
                    </button>
                    <button type="button" @click="expCategory='operasional'; expName='Alokasi Target Perlengkapan Usaha'; expAmount=100000; expNotes='Tabungan target perlengkapan usaha pangkalan'"
                        class="px-2.5 py-1.5 rounded-lg bg-white border border-[#C5D6B8] text-xs font-bold hover:bg-[#3D550C] hover:text-white transition">
                        Target Perlengkapan Usaha
                    </button>
                </div>
            </div>

            <form method="POST" action="<?php echo e(route('expenses.store')); ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end pt-1">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="expense_date" value="<?php echo e(now()->toDateString()); ?>" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-xs font-bold outline-none touch-target">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Biaya</label>
                    <select name="category" x-model="expCategory"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-xs font-bold outline-none touch-target">
                        <option value="gaji">Gaji Karyawan</option>
                        <option value="sewa_armada">Sewa Armada (H. Umar)</option>
                        <option value="transport_bensin">Bensin &amp; Uang Jalan (UJ)</option>
                        <option value="listrik">Beban Listrik</option>
                        <option value="operasional">Operasional / Perlengkapan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pengeluaran *</label>
                    <input type="text" name="expense_name" x-model="expName" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-xs font-bold outline-none touch-target">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nominal (Rp) *</label>
                    <input type="number" name="amount" x-model="expAmount" min="1000" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2.5 text-xs font-extrabold text-[#3D550C] outline-none touch-target">
                </div>
                <div>
                    <input type="hidden" name="notes" :value="expNotes">
                    <button type="submit"
                        class="w-full rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white font-extrabold py-2.5 px-4 text-xs shadow-sm transition touch-target">
                        + Catat Pengeluaran
                    </button>
                </div>
            </form>
        </div>

        <?php if($categoryFilter): ?>
        <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-2.5 text-xs">
            <span>Menampilkan kategori: <strong class="uppercase"><?php echo e($categoryLabels[$categoryFilter] ?? $categoryFilter); ?></strong></span>
            <a href="<?php echo e(route('expenses.index')); ?>" class="font-extrabold text-[#1b5e20] hover:underline">Tampilkan Semua Kategori</a>
        </div>
        <?php endif; ?>

        <!-- Tabel Daftar Pengeluaran Operasional -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-[#F4F6F0] text-gray-700 font-bold border-b border-[#DDE6D5]">
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Kategori</th>
                        <th class="py-2.5 px-3">Pos Pengeluaran</th>
                        <th class="py-2.5 px-3">Catatan</th>
                        <th class="py-2.5 px-3 text-right">Nominal (Rp)</th>
                        <?php if(auth()->user()->isPemilik()): ?>
                        <th class="py-2.5 px-3 text-center">Hapus</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[#F9FBF7]">
                        <td class="py-2.5 px-3 font-semibold text-gray-600 whitespace-nowrap"><?php echo e($exp->expense_date->format('d/m/Y')); ?></td>
                        <td class="py-2.5 px-3 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#EBF1E5] text-[#3D550C] text-[10px] font-extrabold uppercase">
                                <?php echo e($categoryLabels[$exp->category] ?? $exp->category); ?>

                            </span>
                        </td>
                        <td class="py-2.5 px-3 font-bold text-[#1F2937]"><?php echo e($exp->expense_name); ?></td>
                        <td class="py-2.5 px-3 text-xs text-gray-500"><?php echo e($exp->notes ?? '-'); ?></td>
                        <td class="py-2.5 px-3 text-right font-extrabold text-red-700 whitespace-nowrap">
                            Rp <?php echo e(number_format($exp->amount, 0, ',', '.')); ?>

                        </td>
                        <?php if(auth()->user()->isPemilik()): ?>
                        <td class="py-2.5 px-3 text-center">
                            <form method="POST" action="<?php echo e(route('expenses.destroy', $exp)); ?>" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800 p-1">
                                    <i data-lucide="trash-2" class="w-4 h-4 inline"></i>
                                </button>
                            </form>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="<?php echo e(auth()->user()->isPemilik() ? 6 : 5); ?>" class="py-6 text-center text-gray-400 italic">
                            Belum ada data pengeluaran biaya operasional tercatat.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div>
            <?php echo e($expenses->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/expenses/index.blade.php ENDPATH**/ ?>