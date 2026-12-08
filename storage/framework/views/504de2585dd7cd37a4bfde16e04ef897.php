<?php $__env->startSection('title', 'Atur Stok Tabung LPG 3 Kg - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{
    doQty: 180,
    emptyReturn: 45
}">

    <!-- 1. MONITORING 3 STATUS STOK FISIK TABUNG (ZERO DISCREPANCY) -->
    <div class="map-status-banner px-0.5 py-1 text-white space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-[#1b5e20]">MANAJEMEN STOK FISIK TABUNG LPG 3 KG</h1>
                <p class="text-xs font-semibold text-[#1b5e20]">Pemantauan Zero Discrepancy (Isi, Kosong, Bocor/Afkir), Pasokan DO Agen &amp; Stok Opname Fisik</p>
            </div>
            <div class="px-3.5 py-2 rounded-xl bg-[#1b5e20] border border-[#144718] text-white text-xs font-extrabold shadow-sm flex items-center gap-1.5">
                <i data-lucide="package" class="w-4 h-4 text-emerald-200"></i>
                <span>Total Aset Tabung Fisik: <?php echo e($inventory->total_physical_cylinders); ?> Tabung</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <!-- Status 1: Tabung Isi -->
            <div class="bg-white/95 text-[#1F2937] rounded-xl p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs font-extrabold uppercase text-[#3D550C]">1. Tabung Isi (Siap Jual)</div>
                    <div class="text-2xl sm:text-3xl font-black text-[#3D550C] mt-1"><?php echo e($inventory->filled_stock); ?></div>
                    <div class="text-[11px] text-gray-500">Tabung Gas 3 Kg</div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-[#EBF1E5] text-[#3D550C] flex items-center justify-center">
                    <i data-lucide="package-check" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Status 2: Tabung Kosong -->
            <div class="bg-white/95 text-[#1F2937] rounded-xl p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs font-extrabold uppercase text-gray-600">2. Tabung Kosong (Rolling)</div>
                    <div class="text-2xl sm:text-3xl font-black text-[#1F2937] mt-1"><?php echo e($inventory->empty_stock); ?></div>
                    <div class="text-[11px] text-gray-500">Siap Tukar DO Agen</div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-700 flex items-center justify-center">
                    <i data-lucide="refresh-cw" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Status 3: Tabung Bocor / Afkir -->
            <div class="bg-white/95 text-[#1F2937] rounded-xl p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs font-extrabold uppercase text-red-600">3. Tabung Bocor / Afkir</div>
                    <div class="text-2xl sm:text-3xl font-black text-red-600 mt-1"><?php echo e($inventory->damaged_stock); ?></div>
                    <div class="text-[11px] text-gray-500">Valve Rusak / Retur Agen</div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">
                    <i data-lucide="alert-octagon" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Harga Jual HET -->
            <div class="bg-white/95 text-[#1F2937] rounded-xl p-4 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs font-extrabold uppercase text-amber-700">Harga LPG 3 Kg</div>
                    <div class="text-xl sm:text-2xl font-black text-[#1F2937] mt-1">Rp <?php echo e(number_format($inventory->unit_price, 0, ',', '.')); ?></div>
                    <?php if(auth()->user()->isPemilik()): ?>
                        <div class="text-[11px] text-emerald-700 font-bold">HPP Agen: Rp <?php echo e(number_format($inventory->hpp_price, 0, ',', '.')); ?></div>
                    <?php else: ?>
                        <div class="text-[11px] text-slate-500 font-semibold">Harga dasar Mitra</div>
                    <?php endif; ?>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                    <i data-lucide="tag" class="w-6 h-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. GRID FORM PASOKAN DO AGEN (150-250 TABUNG) & STOK OPNAME FISIK -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        <!-- Kiri: Input Pasokan Delivery Order (DO) dari Agen Pertamina -->
        <div class="bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold text-[#1F2937]">Input Pasokan Delivery Order (DO) Agen</h2>
                    <p class="text-xs text-gray-500">Alokasi pasokan reguler Agen Pertamina (150 &ndash; 250 tabung per siklus DO)</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-[#EBF1E5] text-[#3D550C] text-xs font-bold">Bongkar Muat DO</span>
            </div>

            <form method="POST" action="<?php echo e(route('inventory.receive-do')); ?>" class="space-y-3.5">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Pilih Cepat Kuota DO Agen (150 - 250 Tabung)</label>
                    <div class="grid grid-cols-4 gap-2 mb-2">
                        <button type="button" @click="doQty = 150" :class="doQty == 150 ? 'bg-[#3D550C] text-white' : 'bg-[#F4F6F0] text-gray-700'" class="py-2 rounded-lg text-xs font-extrabold border border-[#C5D6B8]">150 Tbg</button>
                        <button type="button" @click="doQty = 180" :class="doQty == 180 ? 'bg-[#3D550C] text-white' : 'bg-[#F4F6F0] text-gray-700'" class="py-2 rounded-lg text-xs font-extrabold border border-[#C5D6B8]">180 Tbg</button>
                        <button type="button" @click="doQty = 200" :class="doQty == 200 ? 'bg-[#3D550C] text-white' : 'bg-[#F4F6F0] text-gray-700'" class="py-2 rounded-lg text-xs font-extrabold border border-[#C5D6B8]">200 Tbg</button>
                        <button type="button" @click="doQty = 250" :class="doQty == 250 ? 'bg-[#3D550C] text-white' : 'bg-[#F4F6F0] text-gray-700'" class="py-2 rounded-lg text-xs font-extrabold border border-[#C5D6B8]">250 Tbg</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tabung Isi Masuk (DO)</label>
                        <input type="number" name="do_quantity" x-model="doQty" min="1" max="500" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm font-extrabold text-[#3D550C] focus:border-[#3D550C] outline-none touch-target">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Kosong Diangkut Agen</label>
                        <input type="number" name="empty_returned_to_agent" x-model="emptyReturn" min="0" max="500" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm font-bold focus:border-[#3D550C] outline-none touch-target">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Retur Tabung Bocor</label>
                        <input type="number" name="damaged_returned_to_agent" value="0" min="0" max="100"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm font-bold focus:border-[#3D550C] outline-none touch-target">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Surat Jalan / DO Agen *</label>
                        <input type="text" name="do_reference" value="DO-PTM/<?php echo e(now()->format('Y/m')); ?>/<?php echo e(rand(100, 999)); ?>" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-mono font-bold focus:border-[#3D550C] outline-none touch-target">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Bongkar Muat</label>
                        <input type="text" name="notes" placeholder="Sopir Agen / Kondisi segel..."
                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs focus:border-[#3D550C] outline-none touch-target">
                    </div>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white font-extrabold py-3 px-4 text-xs sm:text-sm shadow-sm transition flex items-center justify-center gap-2 touch-target">
                    <i data-lucide="truck" class="w-4 h-4"></i>
                    <span>TERIMA PASOKAN DO & PERBARUI SALDO TABUNG</span>
                </button>
            </form>
        </div>

        <!-- Kanan: Stok Opname Fisik (Isi, Kosong, Bocor/Afkir) & Ubah Harga -->
        <div class="bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold text-[#1F2937]">Stok Opname Fisik & Harga LPG 3 Kg</h2>
                    <p class="text-xs text-gray-500">Koreksi fisik tabung isi, kosong, tabung bocor/afkir & harga jual</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold">Audit Fisik</span>
            </div>

            <form method="POST" action="<?php echo e(route('inventory.update-stock')); ?>" class="space-y-3.5">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tabung Isi</label>
                        <input type="number" name="filled_stock" value="<?php echo e($inventory->filled_stock); ?>" min="0" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm font-extrabold text-[#3D550C] focus:border-[#3D550C] outline-none touch-target">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tabung Kosong</label>
                        <input type="number" name="empty_stock" value="<?php echo e($inventory->empty_stock); ?>" min="0" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm font-extrabold text-gray-800 focus:border-[#3D550C] outline-none touch-target">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-red-700 mb-1">Bocor / Afkir</label>
                        <input type="number" name="damaged_stock" value="<?php echo e($inventory->damaged_stock); ?>" min="0" required
                            class="w-full rounded-xl border border-red-300 bg-red-50/40 px-3 py-2.5 text-sm font-extrabold text-red-700 focus:border-red-600 outline-none touch-target">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Harga Jual Pangkalan (Rp)</label>
                        <input type="number" name="unit_price" value="<?php echo e((int) $inventory->unit_price); ?>"
                            <?php echo e(auth()->user()->isPemilik() ? '' : 'readonly'); ?>

                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm font-extrabold <?php echo e(auth()->user()->isPemilik() ? 'bg-white' : 'bg-gray-100 text-gray-500'); ?> outline-none touch-target">
                    </div>
                    <?php if(auth()->user()->isPemilik()): ?>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">HPP Tebus Agen (Rp)</label>
                        <input type="number" name="hpp_price" value="<?php echo e((int) $inventory->hpp_price); ?>"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm font-extrabold bg-white outline-none touch-target">
                    </div>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Keterangan Stok Opname / Kerusakan Valve</label>
                    <input type="text" name="notes" placeholder="Contoh: 1 tabung karet valve bocor saat dicek di gudang..."
                        class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs focus:border-[#3D550C] outline-none touch-target">
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-[#445E1B] hover:bg-[#3D550C] text-white font-extrabold py-3 px-4 text-xs sm:text-sm shadow-sm transition flex items-center justify-center gap-2 touch-target">
                    <i data-lucide="check-square" class="w-4 h-4"></i>
                    <span>SIMPAN STOK OPNAME & HARGA PANGKALAN</span>
                </button>
            </form>
        </div>
    </div>

    <!-- 3. RIWAYAT PASOKAN DO & STOK OPNAME TERAKHIR -->
    <div class="bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-3">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-[#1F2937]">Riwayat Pasokan DO &amp; Stok Opname Terakhir</h2>
                <p class="text-xs text-gray-500">Rekam jejak 10 perubahan stok fisik tabung LPG 3 Kg terakhir</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#EBF1E5] text-[#3D550C] text-xs font-extrabold"><?php echo e($inventoryHistory->count()); ?> Entri</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F4F6F0] text-gray-700 font-bold border-b border-[#DDE6D5]">
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Referensi DO / Opname</th>
                        <th class="py-2.5 px-3 text-center">Masuk DO</th>
                        <th class="py-2.5 px-3 text-center">Tabung Isi</th>
                        <th class="py-2.5 px-3 text-center">Kosong</th>
                        <th class="py-2.5 px-3 text-center">Bocor/Afkir</th>
                        <th class="py-2.5 px-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $inventoryHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[#F9FBF7]">
                        <td class="py-2.5 px-3 font-semibold text-gray-600 whitespace-nowrap"><?php echo e(\Carbon\Carbon::parse($hist->date)->format('d/m/Y')); ?></td>
                        <td class="py-2.5 px-3 font-mono font-bold text-[#1b5e20] whitespace-nowrap"><?php echo e($hist->do_reference ?? '-'); ?></td>
                        <td class="py-2.5 px-3 text-center font-extrabold text-emerald-700"><?php echo e($hist->do_incoming > 0 ? '+' . $hist->do_incoming : '-'); ?></td>
                        <td class="py-2.5 px-3 text-center font-black text-slate-900"><?php echo e($hist->filled_stock); ?></td>
                        <td class="py-2.5 px-3 text-center font-bold text-slate-700"><?php echo e($hist->empty_stock); ?></td>
                        <td class="py-2.5 px-3 text-center font-bold text-red-600"><?php echo e($hist->damaged_stock); ?></td>
                        <td class="py-2.5 px-3 text-gray-600"><?php echo e($hist->notes ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="py-6 text-center text-gray-400">Belum ada riwayat perubahan stok.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/inventory/index.blade.php ENDPATH**/ ?>