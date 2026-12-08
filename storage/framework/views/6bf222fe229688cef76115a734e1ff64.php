<?php $__env->startSection('title', 'Profil Saya & Pengaturan Pangkalan - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto space-y-5">

    <div class="map-status-banner rounded-2xl p-5 text-white flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white text-[#3D550C] flex items-center justify-center font-black text-xl shadow-sm">
                <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

            </div>
            <div>
                <h1 class="text-lg font-extrabold"><?php echo e($user->name); ?></h1>
                <?php if($user->isMitra()): ?>
                    <p class="text-xs text-lime-100">
                        Status Akun: <strong class="uppercase">Mitra LPG 3 Kg</strong>
                        &bull; <?php echo e($user->pangkalan_name); ?>

                    </p>
                <?php else: ?>
                    <p class="text-xs text-lime-100"><?php echo e($user->pangkalan_name); ?> &bull; Peran: <strong class="uppercase"><?php echo e($user->role); ?></strong></p>
                <?php endif; ?>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm touch-target">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                <span>Keluar Sesi</span>
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-4">
        <h2 class="text-base font-extrabold text-[#1F2937] border-b border-gray-100 pb-3">
            <?php echo e($user->isMitra() ? 'Pengaturan Profil & Keamanan Akun Mitra LPG 3 Kg' : 'Pengaturan Profil & Keamanan Akun M.A.P'); ?>

        </h2>

        <form method="POST" action="<?php echo e(route('profile.update')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">
                        <?php echo e($user->isMitra() ? 'Nama Lengkap / Usaha Mitra *' : 'Nama Pengguna / Operator *'); ?>

                    </label>
                    <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm font-semibold focus:border-[#3D550C] outline-none touch-target">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Username Login</label>
                    <input type="text" value="<?php echo e($user->username); ?>" readonly
                        class="w-full rounded-xl border border-gray-200 bg-gray-100 px-3.5 py-2.5 text-sm font-mono text-gray-500 touch-target">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php if($user->isMitra()): ?>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">NIK KTP Terdaftar</label>
                    <input type="text" value="<?php echo e($user->customer->nik ?? '-'); ?>" readonly
                        class="w-full rounded-xl border border-gray-200 bg-gray-100 px-3.5 py-2.5 text-sm font-mono text-gray-500 touch-target">
                </div>
                <?php else: ?>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pangkalan Resmi</label>
                    <input type="text" name="pangkalan_name" value="<?php echo e(old('pangkalan_name', $user->pangkalan_name)); ?>"
                        <?php echo e($user->isPemilik() ? '' : 'readonly'); ?>

                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm font-bold <?php echo e($user->isPemilik() ? 'bg-white' : 'bg-gray-100 text-gray-500'); ?> outline-none touch-target">
                </div>
                <?php endif; ?>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none touch-target">
                </div>
            </div>

            <?php if($user->isMitra() && $user->customer): ?>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="2"
                    class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none"><?php echo e(old('address', $user->customer->address)); ?></textarea>
            </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi Baru (Kosongkan jika tetap)</label>
                    <input type="password" name="new_password" placeholder="Minimal 6 karakter"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none touch-target">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="new_password_confirmation" placeholder="Ulangi kata sandi baru"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none touch-target">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-3 rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white text-xs sm:text-sm font-extrabold shadow-sm transition touch-target">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/profile/index.blade.php ENDPATH**/ ?>