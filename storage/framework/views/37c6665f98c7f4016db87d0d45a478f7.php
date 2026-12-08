<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Pangkalan Aziz Barokah</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #0d2810;
            background-image: 
            radial-gradient(ellipse 90% 80% at 75% 10%, rgba(85, 145, 65, 0.6) 0%, transparent 60%),
            radial-gradient(ellipse 70% 60% at 20% 90%, rgba(20, 60, 25, 0.8) 0%, transparent 70%),
            radial-gradient(circle at 50% 50%, #173d17 0%, #0d2810 100%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
        }
        .glass-input {
            background: rgba(0, 0, 0, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }
        .glass-input:focus {
            border-color: rgba(255, 255, 255, 0.45);
            background: rgba(0, 0, 0, 0.28);
            outline: none;
        }
        .glass-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ffffff;
            transition: all 0.2s ease;
        }
        .glass-btn:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-8 lg:p-12 overflow-x-hidden selection:bg-emerald-500 selection:text-white">

    <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center"
         x-data="{
             identity: '<?php echo e(old('identity', 'aziz')); ?>',
             password: 'password123',
             showPassword: false,
             showForgotModal: false
         }"
         @keydown.escape.window="showForgotModal = false">

        <!-- SISI KIRI: Ilustrasi Tabung Gas & Teks Judul Besar -->
        <div class="lg:col-span-7 flex flex-col items-center lg:items-start text-center lg:text-left space-y-6">
            <!-- Gambar 4 Tabung LPG 3Kg -->
            <div class="relative w-72 sm:w-80 lg:w-96 flex items-center justify-center">
                <img src="<?php echo e(asset('images/lpg-cylinders.png')); ?>" 
                     alt="Tabung LPG 3 Kg Pangkalan Aziz Barokah" 
                     class="w-full h-auto object-contain drop-shadow-[0_20px_30px_rgba(0,0,0,0.5)]">
            </div>

            <!-- Teks Judul Sesuai Desain Acuan -->
            <h1 class="max-w-md w-full text-center -translate-x-7 text-xl sm:text-2xl lg:text-[30px] font-black text-white tracking-wide leading-snug uppercase">
                PENGELOLAAN STOK<br>
                DAN<br>
                TRANSAKSI LPG 3 KG<br>
                <span class="whitespace-nowrap">PANGKALAN AZIZ BAROKAH</span>
            </h1>
        </div>

        <!-- SISI KANAN: Glassmorphism Card Sign In -->
        <div class="lg:col-span-5 w-full max-w-md mx-auto">
            <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-5">
                
                <!-- Heading -->
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Sign in</h2>
                    <p class="text-xs sm:text-sm text-emerald-100/75 mt-1 font-medium">Good to see you again.</p>
                </div>

                <!-- Notifikasi Error Jika Login Gagal -->
                <?php if($errors->any()): ?>
                <div class="rounded-xl bg-red-500/20 border border-red-400/40 p-3 text-red-100 text-xs font-semibold backdrop-blur-sm">
                    <?php echo e($errors->first()); ?>

                </div>
                <?php endif; ?>

                <!-- Form Login -->
                <form method="POST" action="<?php echo e(route('login.submit')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <!-- Email address / Username -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-emerald-100/90">Email address / Username</label>
                        <input type="text" 
                               name="identity" 
                               x-model="identity" 
                               required 
                               autofocus
                               placeholder="you@studio.com"
                               class="glass-input w-full rounded-xl px-4 py-3 text-sm placeholder-white/35 transition">
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-emerald-100/90">Password</label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" 
                                   name="password" 
                                   x-model="password" 
                                   required
                                   placeholder="••••••••"
                                   class="glass-input w-full rounded-xl px-4 py-3 pr-11 text-sm placeholder-white/35 transition">
                            <button type="button" 
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-white/50 hover:text-white transition">
                                <!-- Eye Icon -->
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <!-- Eye Off Icon -->
                                <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember me & Forgot password -->
                    <div class="flex items-center justify-between text-xs text-emerald-100/90 pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" checked class="rounded border-white/20 bg-white/10 text-emerald-600 focus:ring-0">
                            <span>Remember me</span>
                        </label>
                        <button type="button" @click="showForgotModal = true" class="hover:text-white transition text-[11px] underline">
                            Forgot password?
                        </button>
                    </div>

                    <!-- Tombol Sign In Putih Khas Desain -->
                    <button type="submit"
                            class="w-full bg-white hover:bg-emerald-50 text-[#143c17] font-extrabold py-3.5 px-4 rounded-xl shadow-lg transition duration-150 flex items-center justify-center gap-2 text-sm mt-2">
                        <span>Sign in</span>
                        <span>&rarr;</span>
                    </button>
                </form>

                <!-- Informasi Akses Akun Mitra -->
                <div class="pt-1">
                    <p class="text-[11px] text-center text-emerald-100/75 leading-relaxed bg-white/5 border border-white/10 rounded-xl px-3.5 py-2.5">
                        Akun login <strong class="text-white">Mitra Pangkalan LPG 3 Kg</strong> didaftarkan dan diverifikasi secara resmi oleh <strong class="text-white">Admin Pangkalan</strong>.
                    </p>
                </div>

                <!-- Divider: Pintasan Cepat 3 Role Demo -->
                <div class="relative flex items-center justify-center pt-1">
                    <div class="border-t border-white/15 w-full"></div>
                    <span class="bg-transparent px-3 text-[10px] text-emerald-100/60 uppercase tracking-wider font-semibold whitespace-nowrap">
                        Isi Cepat Akun Demo (3 Role)
                    </span>
                    <div class="border-t border-white/15 w-full"></div>
                </div>

                <div class="grid grid-cols-3 gap-2 pt-1 text-[11px] font-bold">
                    <button type="button" @click="identity = 'aziz'; password = 'password123'" class="glass-btn rounded-xl py-2.5 px-2 text-center text-white">
                        Pemilik
                    </button>
                    <button type="button" @click="identity = 'admin'; password = 'password123'" class="glass-btn rounded-xl py-2.5 px-2 text-center text-white">
                        Admin
                    </button>
                    <button type="button" @click="identity = 'hendra'; password = 'password123'" class="glass-btn rounded-xl py-2.5 px-2 text-center text-white">
                        Mitra
                    </button>
                </div>

                <!-- Footer Teks Bawah -->
                <div class="text-center space-y-1 pt-2">
                    <p class="text-[11px] text-emerald-100/70">
                        Pertamina GAS &bull; <strong class="text-white">Subsidi Tepat LPG</strong>
                    </p>
                    <p class="text-[10px] text-emerald-100/50">
                        Pangkalan &mdash; Pamulang, Tangerang Selatan
                    </p>
                </div>

            </div>
        </div>

        <!-- Modal Informasi Reset Kata Sandi -->
        <div x-show="showForgotModal" x-cloak
            class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
            <div @click.away="showForgotModal = false"
                class="glass-card rounded-2xl max-w-md w-full p-6 text-white space-y-4">
                <div class="flex items-center justify-between border-b border-white/15 pb-3">
                    <h3 class="text-base font-extrabold">Bantuan Lupa Kata Sandi</h3>
                    <button type="button" @click="showForgotModal = false" class="text-white/70 hover:text-white text-lg font-bold">&times;</button>
                </div>
                <div class="text-xs text-emerald-100/90 space-y-2 leading-relaxed">
                    <p>Untuk menjaga keamanan data Subsidi Tepat LPG 3 Kg, pemulihan kata sandi dilakukan secara terverifikasi:</p>
                    <ul class="list-disc pl-4 space-y-1">
                        <li><strong class="text-white">Akun Mitra:</strong> Hubungi <strong class="text-white">Admin Pangkalan</strong> atau Pemilik untuk reset kata sandi melalui menu Master Data Pelanggan.</li>
                        <li><strong class="text-white">Akun Admin / Kasir:</strong> Hubungi Pemilik Pangkalan (<strong class="text-white">Bapak H. Aziz</strong>).</li>
                        <li>Jika masih login, Anda dapat mengganti sandi langsung lewat menu <strong class="text-white">Pengaturan Profil Akun</strong>.</li>
                    </ul>
                </div>
                <div class="flex justify-end pt-1">
                    <button type="button" @click="showForgotModal = false"
                        class="px-4 py-2 rounded-xl bg-white text-[#143c17] font-extrabold text-xs shadow">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
<?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/auth/login.blade.php ENDPATH**/ ?>