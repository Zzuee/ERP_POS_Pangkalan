<?php $__env->startSection('title', 'Hak Data Pelanggan & Kuota Subsidi - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-5" x-data="{ editingCustomer: null }">

    <!-- Top Banner -->
    <div class="map-status-banner rounded-2xl p-5 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-extrabold uppercase mb-1">
                Subsidi Tepat LPG - M.A.P
            </div>
            <h1 class="text-lg sm:text-xl font-extrabold tracking-tight">HAK DATA PELANGGAN & MONITORING KUOTA SUBSIDI</h1>
            <p class="text-xs text-lime-100 mt-0.5">
                Total <?php echo e($totalCustomers); ?> NIK Terdaftar (<?php echo e($totalRumahTangga); ?> Rumah Tangga &bull; <?php echo e($totalUsahaMikro); ?> Usaha Mikro &bull; <?php echo e($totalMitra); ?> Mitra)
            </p>
        </div>
        <a href="<?php echo e(route('customers.create')); ?>"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#3D550C] hover:bg-lime-50 text-xs font-extrabold shadow-sm transition touch-target">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>+ Daftarkan NIK Baru</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="<?php echo e(route('customers.index')); ?>" class="bg-white rounded-2xl border border-[#C5D6B8] p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1">Cari NIK (16 Digit) / No. KK / Nama / Alamat</label>
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Ketik NIK 16 digit atau nama konsumen..."
                    class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-xs font-semibold focus:border-[#3D550C] outline-none touch-target">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Subsidi</label>
                <select name="category" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-semibold focus:border-[#3D550C] outline-none touch-target">
                    <option value="">Semua Kategori</option>
                    <option value="rumah_tangga" <?php if($category === 'rumah_tangga'): echo 'selected'; endif; ?>>Rumah Tangga (2 Tbg/Mgg)</option>
                    <option value="usaha_mikro" <?php if($category === 'usaha_mikro'): echo 'selected'; endif; ?>>Usaha Mikro (15 Tbg/Mgg)</option>
                    <option value="mitra" <?php if($category === 'mitra'): echo 'selected'; endif; ?>>Mitra (10 Tbg/Hari)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white font-extrabold py-2.5 px-3 text-xs transition touch-target">
                    Cari NIK
                </button>
                <a href="<?php echo e(route('customers.index')); ?>" class="rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 px-3 text-xs flex items-center justify-center touch-target">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- Tabel Master Pelanggan & Kuota 7 Hari -->
    <div class="bg-white rounded-2xl border border-[#DDE6D5] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#3D550C] text-white font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-3">NIK (16 Digit) & No. KK</th>
                        <th class="py-3 px-3">Nama Pelanggan & Alamat</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Pemakaian Kuota (Hari Ini / 7 Hari)</th>
                        <th class="py-3 px-3 text-center">Status Verifikasi</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $used = $cust->usedCurrentPeriodQuota();
                        $maxQ = $cust->effective_quota;
                        $remQ = $cust->remainingCurrentPeriodQuota();
                        $pct = min(100, round(($used / max(1, $maxQ)) * 100));
                    ?>
                    <tr class="hover:bg-[#F9FBF7]">
                        <td class="py-3 px-3 whitespace-nowrap">
                            <div class="font-mono font-extrabold text-[#1F2937] text-xs">NIK: <?php echo e($cust->nik); ?></div>
                            <div class="font-mono text-[11px] text-gray-500">KK: <?php echo e($cust->no_kk ?? '-'); ?></div>
                        </td>
                        <td class="py-3 px-3">
                            <div class="font-extrabold text-[#1F2937] text-xs sm:text-sm"><?php echo e($cust->name); ?></div>
                            <div class="text-[11px] text-gray-500 max-w-xs"><?php echo e($cust->address); ?></div>
                            <?php if($cust->notes): ?>
                                <div class="text-[10px] text-[#3D550C] font-semibold mt-0.5"><?php echo e($cust->notes); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold <?php echo e($cust->isReseller() ? 'bg-indigo-100 text-indigo-800' : ($cust->category === 'usaha_mikro' ? 'bg-blue-100 text-blue-800' : 'bg-lime-100 text-[#3D550C]')); ?>">
                                <?php echo e($cust->category_label); ?>

                            </span>
                            <?php if($cust->user): ?>
                            <div class="mt-1 flex flex-wrap items-center gap-1">
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-mono font-bold">
                                    {{ $cust->user->username }}
                                </span>
                            </div>
                            <?php endif; ?>
                            <div class="text-[10px] text-gray-500 mt-1">Batas: <?php echo e($maxQ); ?> tabung/<?php echo e(strtolower($cust->quota_period_label)); ?></div>
                        </td>
                        <td class="py-3 px-3 min-w-[180px]">
                            <div class="flex items-center justify-between text-xs font-extrabold mb-1">
                                <span>Terpakai (<?php echo e($cust->isReseller() ? 'Hari Ini' : '7 Hari'); ?>): <?php echo e($used); ?>/<?php echo e($maxQ); ?> Tbg</span>
                                <span class="<?php echo e($remQ > 0 ? 'text-emerald-700' : 'text-red-600'); ?>">
                                    <?php echo e($remQ > 0 ? "Sisa {$remQ} Tbg" : 'KUOTA HABIS'); ?>

                                </span>
                            </div>
                            <div class="w-full h-2.5 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full rounded-full <?php echo e($remQ === 0 ? 'bg-red-600' : ($used > 0 ? 'bg-amber-500' : 'bg-[#7FB800]')); ?>"
                                    style="width: <?php echo e(max(8, $pct)); ?>%"></div>
                            </div>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <?php if($cust->verification_status === 'terverifikasi'): ?>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">Terverifikasi</span>
                            <?php elseif($cust->verification_status === 'diblokir'): ?>
                                <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-800 text-[10px] font-extrabold">Diblokir</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button"
                                    @click="editingCustomer = <?php echo e(Js::from($cust)); ?>"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#EBF1E5] hover:bg-[#3D550C] text-[#3D550C] hover:text-white font-bold transition">
                                    Ubah Kuota/Data
                                </button>
                                <?php if(auth()->user()->isPemilik()): ?>
                                <form method="POST" action="<?php echo e(route('customers.destroy', $cust)); ?>" class="inline"
                                    onsubmit="return confirm('Hapus data <?php echo e(addslashes($cust->name)); ?>? Tindakan ini tidak dapat dibatalkan.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-700 hover:text-white font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400">Data pelanggan tidak ditemukan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($customers->hasPages()): ?>
        <div class="p-4 border-t border-gray-100">
            <?php echo e($customers->links()); ?>

        </div>
        <?php endif; ?>
    </div>

    <!-- Modal Edit Pelanggan & Kuota Subsidi -->
    <div x-show="editingCustomer" x-cloak
        class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="editingCustomer = null"
            class="bg-white rounded-2xl border-2 border-[#3D550C] max-w-lg w-full p-5 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-base font-extrabold text-[#1F2937]">Ubah Hak Data Pelanggan & Kuota Subsidi</h3>
                <button type="button" @click="editingCustomer = null" class="text-gray-400 hover:text-gray-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <template x-if="editingCustomer">
                <form method="POST" :action="`<?php echo e(url('/pelanggan')); ?>/${editingCustomer.id}`" class="space-y-3.5">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NIK (16 Digit)</label>
                            <input type="text" name="nik" x-model="editingCustomer.nik" maxlength="16" required
                                class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nomor KK</label>
                            <input type="text" name="no_kk" x-model="editingCustomer.no_kk" maxlength="16"
                                class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-mono">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pelanggan</label>
                        <input type="text" name="name" x-model="editingCustomer.name" required
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-bold">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Kategori</label>
                            <select name="category" x-model="editingCustomer.category"
                                @change="if (!editingCustomer.can_resell) { editingCustomer.weekly_quota = (editingCustomer.category === 'usaha_mikro' ? 15 : 2); }"
                                class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-bold">
                                <option value="rumah_tangga">Rumah Tangga</option>
                                <option value="usaha_mikro">Usaha Mikro</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Kuota (Hari/Minggu)</label>
                            <input type="number" name="weekly_quota" x-model="editingCustomer.weekly_quota" min="1" max="15" required
                                class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-extrabold text-[#3D550C]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Status Subsidi</label>
                            <select name="verification_status" x-model="editingCustomer.verification_status"
                                class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs font-bold">
                                <option value="terverifikasi">Terverifikasi</option>
                                <option value="pending">Pending</option>
                                <option value="diblokir">Diblokir</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Lengkap</label>
                        <input type="text" name="address" x-model="editingCustomer.address"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Catatan</label>
                        <input type="text" name="notes" x-model="editingCustomer.notes"
                            class="w-full rounded-xl border border-gray-300 px-3 py-2 text-xs">
                    </div>

                    <div class="rounded-xl bg-blue-50 border border-blue-200 p-3 space-y-2">
                        <label class="flex items-center gap-2 text-xs font-bold text-slate-800 cursor-pointer">
                            <input type="hidden" name="can_resell" value="0">
                            <input type="checkbox" name="can_resell" value="1" x-model="editingCustomer.can_resell"
                                @change="if (editingCustomer.can_resell) { editingCustomer.weekly_quota = 10; }"
                                class="rounded border-blue-300 text-[#1b5e20]">
                            <span>Aktifkan sebagai Mitra LPG 3 Kg (Kuota 10 Tabung/Hari)</span>
                        </label>
                        <template x-if="!editingCustomer.user">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 border-t border-blue-200/70">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Buat Username Login Mitra (Opsional)</label>
                                    <input type="text" name="account_username" minlength="3" pattern="[A-Za-z0-9_-]+" placeholder="username_mitra (tanpa spasi)"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Password Awal (Min. 6 Karakter)</label>
                                    <input type="text" name="account_password" minlength="6" placeholder="Minimal 6 karakter"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                </div>
                            </div>
                        </template>
                        <template x-if="editingCustomer.user">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 border-t border-blue-200/70 items-center">
                                <div class="text-[11px] text-slate-700">
                                    Akun Login Aktif: <strong class="font-mono text-[#1b5e20]" x-text="'@' + editingCustomer.user.username"></strong>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Reset Kata Sandi Mitra (Opsional)</label>
                                    <input type="text" name="reset_password" minlength="6" placeholder="Isi min. 6 karakter untuk ganti sandi"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="editingCustomer = null"
                            class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-700">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white text-xs font-extrabold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/customers/index.blade.php ENDPATH**/ ?>