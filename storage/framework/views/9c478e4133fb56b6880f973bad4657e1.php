<?php $__env->startSection('title', 'Daftarkan Pelanggan (Registrasi Cepat NIK) - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

    <!-- Form Registrasi NIK 16 Digit -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-4"
        x-data="{
            nik: '<?php echo e(old('nik')); ?>',
            no_kk: '<?php echo e(old('no_kk')); ?>',
            category: '<?php echo e(old('category', 'rumah_tangga')); ?>',
            canResell: <?php echo e(old('can_resell') ? 'true' : 'false'); ?>,
            createAccount: <?php echo e(old('create_login_account') ? 'true' : 'false'); ?>

        }">
        <div class="flex items-center gap-3 border-b border-gray-100 pb-3">
            <div class="w-11 h-11 rounded-xl bg-[#EBF1E5] text-[#3D550C] flex items-center justify-center shrink-0">
                <i data-lucide="user-plus" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-extrabold text-[#1F2937]">Daftarkan Pelanggan Subsidi Tepat LPG</h1>
                <p class="text-xs text-gray-500">Pencatatan identitas KTP (16 digit NIK) untuk validasi jatah kuota mingguan</p>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('customers.store')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-gray-700 mb-1">NIK KTP (Wajib 16 Digit) *</label>
                    <input type="text" name="nik" x-model="nik" maxlength="16" pattern="\d{16}" required
                        placeholder="367406xxxxxxxxxx"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-3 text-sm font-mono font-bold focus:border-[#3D550C] outline-none touch-target">
                    <div class="text-[11px] mt-1" :class="nik.length === 16 ? 'text-emerald-700 font-bold' : 'text-gray-500'">
                        Digit terinput: <span x-text="nik.length"></span>/16 digit
                    </div>
                    <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-[11px] text-red-600 font-bold mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-gray-700 mb-1">Nomor Kartu Keluarga (16 Digit - Opsional)</label>
                    <input type="text" name="no_kk" x-model="no_kk" maxlength="16"
                        placeholder="367406xxxxxxxxxx"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-3 text-sm font-mono focus:border-[#3D550C] outline-none touch-target">
                    <?php $__errorArgs = ['no_kk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-[11px] text-red-600 font-bold mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-gray-700 mb-1">Nama Lengkap Sesuai KTP / Nama Usaha *</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required
                    placeholder="Contoh: Ibu Siti Aminah / Warung Makan Barokah"
                    class="w-full rounded-xl border border-gray-300 px-3.5 py-3 text-sm font-semibold focus:border-[#3D550C] outline-none touch-target">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-gray-700 mb-1">Kategori Penerima Subsidi *</label>
                    <select name="category" x-model="category"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-3 text-sm font-bold focus:border-[#3D550C] outline-none touch-target">
                        <option value="rumah_tangga">Rumah Tangga (Maks 2 Tabung/Minggu)</option>
                        <option value="usaha_mikro">Usaha Mikro / UMKM (Maks 15 Tabung/Minggu)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-gray-700 mb-1">No. HP / WhatsApp (Opsional)</label>
                    <input type="text" name="phone" value="<?php echo e(old('phone')); ?>"
                        placeholder="0812xxxxxxxx"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-3 text-sm focus:border-[#3D550C] outline-none touch-target">
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-gray-700 mb-1">Alamat Lengkap (RT/RW & Kelurahan)</label>
                <textarea name="address" rows="2"
                    placeholder="Jl. Surya Kencana RT 002/RW 004, Pamulang Barat, Tangerang Selatan"
                    class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none"><?php echo e(old('address', 'Jl. Surya Kencana RT 002/RW 004, Pamulang, Tangerang Selatan')); ?></textarea>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-gray-700 mb-1">Keterangan Usaha / Catatan Verifikasi</label>
                <input type="text" name="notes" value="<?php echo e(old('notes')); ?>"
                    placeholder="Contoh: Warga RT 002 / Pedagang Gorengan & Kopi"
                    class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none touch-target">
            </div>

            <!-- Khusus Admin/Pemilik: Opsi Akun Mitra Pembelian Jumlah Banyak / Dijual Lagi -->
            <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-4 space-y-3">
                <label class="flex items-start gap-2.5 cursor-pointer text-xs">
                    <input type="checkbox" name="can_resell" value="1" x-model="canResell"
                        @change="if (canResell) { createAccount = true; }"
                        class="mt-0.5 rounded border-blue-300 text-[#1b5e20] focus:ring-0">
                    <div>
                        <span class="font-extrabold text-slate-900">Tipe Mitra Pangkalan (Jual Lagi &mdash; Kuota 10 Tabung/Hari)</span>
                        <p class="text-[11px] text-slate-600 mt-0.5">Centang jika pendaftar adalah Mitra resmi pengecer LPG 3 Kg (terpisah dari Usaha Mikro) dengan batas <strong>10 tabung/hari</strong> dan harga khusus Mitra Rp 19.000/tabung.</p>
                    </div>
                </label>

                <label class="flex items-start gap-2.5 cursor-pointer text-xs pt-1 border-t border-blue-200/70">
                    <input type="checkbox" name="create_login_account" value="1" x-model="createAccount"
                        class="mt-0.5 rounded border-blue-300 text-[#1b5e20] focus:ring-0">
                    <div>
                        <span class="font-extrabold text-slate-900">Buatkan Akun Login Portal Mitra Sekaligus</span>
                        <p class="text-[11px] text-slate-600 mt-0.5">Membuatkan username &amp; password agar Mitra dapat masuk ke Dashboard Mitra LPG 3 Kg.</p>
                    </div>
                </label>

                <div x-show="createAccount" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Username Login Mitra *</label>
                        <input type="text" name="account_username" value="<?php echo e(old('account_username')); ?>" :required="createAccount"
                            minlength="3" pattern="[A-Za-z0-9_-]+"
                            placeholder="contoh: warung_barokah"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold focus:border-[#1b5e20] outline-none">
                        <p class="text-[10px] text-slate-500 mt-1">Minimal 3 karakter, tanpa spasi (huruf, angka, _ atau -).</p>
                        <?php $__errorArgs = ['account_username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-[11px] text-red-600 font-bold mt-0.5"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Kata Sandi Awal *</label>
                        <input type="text" name="account_password" value="<?php echo e(old('account_password', 'password123')); ?>" :required="createAccount"
                            minlength="6"
                            placeholder="Minimal 6 karakter"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold focus:border-[#1b5e20] outline-none">
                        <p class="text-[10px] text-slate-500 mt-1">Minimal 6 karakter.</p>
                        <?php $__errorArgs = ['account_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-[11px] text-red-600 font-bold mt-0.5"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="submit" name="redirect_to_pos" value="1"
                    class="flex-1 rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white font-extrabold py-3.5 px-4 text-xs sm:text-sm shadow-md transition flex items-center justify-center gap-2 touch-target">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                    <span>SIMPAN & LANGSUNG TRANSAKSI KASIR</span>
                </button>
                <button type="submit" name="redirect_to_pos" value="0"
                    class="rounded-xl bg-[#EBF1E5] hover:bg-[#DFEAD5] text-[#3D550C] border border-[#C5D6B8] font-extrabold py-3.5 px-4 text-xs sm:text-sm transition flex items-center justify-center gap-2 touch-target">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan ke Master Data</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Kanan: Ketentuan Kuota Subsidi & Pelanggan Terbaru -->
    <div class="lg:col-span-5 space-y-4">
        <div class="map-status-banner rounded-2xl p-5 space-y-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider flex items-center gap-2 text-[#1b5e20]">
                <i data-lucide="shield-check" class="w-5 h-5 text-[#1b5e20]"></i>
                <span class="text-[#1b5e20]">Aturan Kuota Subsidi Tepat LPG</span>
            </h2>
            <div class="text-xs space-y-2">
                <div class="bg-black/40 rounded-xl p-3 border border-white/20">
                    <div class="font-extrabold text-white">1. Konsumen Rumah Tangga</div>
                    <p class="mt-0.5 text-lime-50">Maksimal pembelian <strong>2 tabung / minggu</strong> per NIK KTP terverifikasi.</p>
                </div>
                <div class="bg-black/40 rounded-xl p-3 border border-white/20">
                    <div class="font-extrabold text-white">2. Konsumen Usaha Mikro (UMKM)</div>
                    <p class="mt-0.5 text-lime-50">Maksimal pembelian <strong>15 tabung / minggu</strong> untuk usaha kuliner</p>
                </div>
                <div class="bg-black/40 rounded-xl p-3 border border-white/20">
                    <div class="font-extrabold text-white">3. Mitra Pangkalan (Jual Lagi)</div>
                    <p class="mt-0.5 text-lime-50">Maksimal pembelian <strong>10 tabung / hari</strong> dengan harga khusus Mitra Rp 19.000/tabung.</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#DDE6D5] p-4 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-xs sm:text-sm font-extrabold text-[#1F2937]">Pelanggan Baru Terdaftar</h3>
                <a href="<?php echo e(route('customers.index')); ?>" class="text-xs font-bold text-[#3D550C] hover:underline">Semua Pelanggan &rarr;</a>
            </div>
            <div class="divide-y divide-gray-100">
                <?php $__currentLoopData = $recentCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="py-2.5 flex items-center justify-between gap-2 text-xs">
                    <div>
                        <div class="font-bold text-[#1F2937]"><?php echo e($rc->name); ?></div>
                        <div class="font-mono text-[11px] text-gray-500">NIK: <?php echo e($rc->nik); ?></div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?php echo e($rc->isReseller() ? 'bg-indigo-100 text-indigo-800' : ($rc->category === 'usaha_mikro' ? 'bg-blue-100 text-blue-800' : 'bg-lime-100 text-[#3D550C]')); ?>">
                        <?php echo e($rc->category_label); ?> (<?php echo e($rc->effective_quota); ?>/<?php echo e($rc->isReseller() ? 'hari' : 'mgg'); ?>)
                    </span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/customers/create.blade.php ENDPATH**/ ?>