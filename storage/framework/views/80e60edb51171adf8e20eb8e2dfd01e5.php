<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Pangkalan Aziz Barokah - Pengelolaan LPG 3 Kg'); ?></title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        pangkalan: {
                            green: '#2e7d32',
                            greenDark: '#1b5e20',
                            greenLight: '#4caf50',
                            bg: '#e2e8f0',
                            surface: '#ffffff',
                            border: '#cbd5e1',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            background-color: #e2e8f0;
            color: #0f172a;
        }
        .touch-target {
            min-height: 44px;
            min-width: 44px;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-[#1b5e20] selection:text-white"
      x-data="{ 
          sidebarOpen: false, 
          userDropdown: false 
      }"
      @keydown.escape.window="sidebarOpen = false; userDropdown = false">

    <?php if(auth()->guard()->check()): ?>
    <!-- 1. HEADER DAN IDENTITAS USAHA (HIJAU TUA SESUAI SPESIFIKASI) -->
    <header class="sticky top-0 z-30 bg-[#1b5e20] border-b border-[#144718] shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            
            <!-- BAGIAN KIRI ATAS: Toggle Menu, Logo ELPIJI & Identitas Usaha -->
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Tombol Hamburger Menu untuk Toggle Navigasi Samping -->
                <button type="button" 
                        @click="sidebarOpen = !sidebarOpen"
                        class="relative p-2 -ml-1 rounded-xl text-emerald-100 hover:text-white hover:bg-[#144718] transition focus:outline-none touch-target flex items-center justify-center"
                        title="Buka / Tutup Navigasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <?php if(! auth()->user()->isMitra() && ($pendingBookingsCount ?? 0) > 0): ?>
                        <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[10px] font-black flex items-center justify-center shadow">
                            <?php echo e($pendingBookingsCount); ?>

                        </span>
                    <?php endif; ?>
                </button>

                <!-- Logo Asli ELPIJI & Identitas Usaha Pangkalan Aziz Barokah -->
                <a href="<?php echo e(route(auth()->user()->homeRouteName())); ?>" class="flex items-center gap-2.5 sm:gap-3 group focus:outline-none">
                    <img src="<?php echo e(asset('images/elpiji-logo.png')); ?>" 
                         alt="Logo ELPIJI" 
                         class="h-10 sm:h-11 w-auto object-contain shrink-0 drop-shadow-sm">
                    
                    <div class="flex flex-col justify-center leading-tight">
                        <span class="text-xs font-semibold text-emerald-200 tracking-wider">Pangkalan</span>
                        <span class="text-base sm:text-lg font-black text-white tracking-tight">Aziz Barokah</span>
                    </div>
                </a>
            </div>

            <!-- BAGIAN KANAN ATAS: Notifikasi Pesanan Masuk & Ikon Akun Pengguna -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <?php if(! auth()->user()->isMitra()): ?>
                <a href="<?php echo e(route('bookings.index')); ?>"
                   title="Pesanan Masuk"
                   class="relative p-2 rounded-xl text-emerald-100 hover:text-white hover:bg-[#144718] transition touch-target flex items-center justify-center">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <?php if(($pendingBookingsCount ?? 0) > 0): ?>
                        <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[10px] font-black flex items-center justify-center shadow">
                            <?php echo e($pendingBookingsCount); ?>

                        </span>
                    <?php endif; ?>
                </a>
                <?php endif; ?>

                <div class="relative" @click.away="userDropdown = false">
                    <button type="button" 
                            @click="userDropdown = !userDropdown"
                            class="p-0.5 rounded-full ring-2 ring-emerald-300/50 hover:ring-white transition duration-150 focus:outline-none touch-target flex items-center justify-center bg-white/10"
                            title="Menu Akun">
                        <img src="<?php echo e(asset('images/user-icon.png')); ?>" 
                             alt="Akun Pengguna" 
                             class="w-9 h-9 sm:w-10 sm:h-10 rounded-full object-contain">
                    </button>

                <!-- Popup / Dropdown Menu Ringkas (Muncul Tanpa Berpindah Halaman) -->
                <div x-show="userDropdown" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                     class="absolute right-0 mt-2.5 w-60 rounded-2xl bg-white border border-slate-200 shadow-xl py-2 z-50 text-xs">
                    
                    <!-- Informasi Akun -->
                    <div class="px-4 py-2.5 border-b border-slate-100">
                        <div class="font-extrabold text-sm text-slate-900 leading-snug"><?php echo e(auth()->user()->name); ?></div>
                        <div class="text-[11px] text-slate-500 capitalize mt-0.5">Role: <span class="font-bold text-slate-700"><?php echo e(auth()->user()->role); ?></span></div>
                        <div class="text-[10px] text-emerald-700 font-bold uppercase mt-1"><?php echo e(auth()->user()->pangkalan_name); ?></div>
                    </div>

                    <!-- Wadah Menu Akun yang Mudah Dikembangkan -->
                    <div class="py-1">
                        <a href="<?php echo e(route('profile.index')); ?>" 
                           class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-slate-50 font-semibold transition">
                            <i data-lucide="settings" class="w-4 h-4 text-slate-400"></i>
                            <span>Pengaturan Profil Akun</span>
                        </a>
                    </div>

                    <!-- Tombol Keluar Sesi -->
                    <div class="border-t border-slate-100 pt-1">
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" 
                                    class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-red-600 hover:bg-red-50 font-bold transition">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span>Keluar dari Aplikasi</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- PANEL NAVIGASI SAMPING KIRI DENGAN ANIMASI SLIDE -->
    <!-- Backdrop Overlay -->
    <div x-show="sidebarOpen" x-cloak
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40"></div>

    <!-- Panel Konten Navigasi Vertikal (Hanya 4 Menu Utama) -->
    <aside x-show="sidebarOpen" x-cloak
           x-transition:enter="transition ease-out duration-250 transform"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200 transform"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           class="fixed top-0 left-0 bottom-0 w-72 sm:w-80 bg-white border-r border-slate-200 shadow-2xl z-50 flex flex-col justify-between overflow-y-auto">
        
        <div>
            <!-- Header Panel Navigasi -->
            <div class="h-16 px-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-2.5">
                    <img src="<?php echo e(asset('images/elpiji-logo.png')); ?>" alt="Logo" class="h-8 w-auto">
                    <span class="font-extrabold text-sm text-slate-900 tracking-tight">Menu Navigasi</span>
                </div>
                <button type="button" @click="sidebarOpen = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigasi Disesuaikan Peran (Pemilik, Admin, Mitra) -->
            <nav class="p-4 space-y-2 text-xs sm:text-sm font-bold">
                <?php if(auth()->user()->isMitra()): ?>
                    <a href="<?php echo e(route('mitra.dashboard')); ?>" 
                       class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('mitra.dashboard') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 <?php echo e(request()->routeIs('mitra.dashboard') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                        <span>Dashboard Mitra</span>
                    </a>

                    <a href="<?php echo e(route('profile.index')); ?>" 
                       class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('profile.index') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <i data-lucide="settings" class="w-5 h-5 <?php echo e(request()->routeIs('profile.index') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                        <span>Pengaturan Profil Akun</span>
                    </a>
                <?php else: ?>
                    <?php if(auth()->user()->isPemilik()): ?>
                        <!-- Dashboard Utama (Khusus Pemilik) -->
                        <a href="<?php echo e(route('dashboard')); ?>" 
                           class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('dashboard', 'dashboard.home') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                            <i data-lucide="layout-dashboard" class="w-5 h-5 <?php echo e(request()->routeIs('dashboard', 'dashboard.home') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                            <span>Dashboard Utama</span>
                        </a>
                    <?php endif; ?>

                    <!-- 1. Catat Penjualan (POS) -->
                    <a href="<?php echo e(route('transactions.pos')); ?>" 
                       class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('transactions.pos') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <i data-lucide="shopping-cart" class="w-5 h-5 <?php echo e(request()->routeIs('transactions.pos') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                        <span>Catat Penjualan (POS)</span>
                    </a>

                    <!-- 2. Pesanan Masuk (Booking Customer & Mitra) -->
                    <a href="<?php echo e(route('bookings.index')); ?>" 
                       class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('bookings.index') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <span class="flex items-center gap-3.5">
                            <i data-lucide="bell-ring" class="w-5 h-5 <?php echo e(request()->routeIs('bookings.index') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                            <span>Pesanan Masuk</span>
                        </span>
                        <?php if(($pendingBookingsCount ?? 0) > 0): ?>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-black <?php echo e(request()->routeIs('bookings.index') ? 'bg-white text-[#1b5e20]' : 'bg-red-600 text-white'); ?>">
                                <?php echo e($pendingBookingsCount); ?>

                            </span>
                        <?php endif; ?>
                    </a>

                    <!-- 3. Daftarkan Pelanggan -->
                    <a href="<?php echo e(route('customers.create')); ?>" 
                       class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('customers.create') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <i data-lucide="user-plus" class="w-5 h-5 <?php echo e(request()->routeIs('customers.create') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                        <span>Daftarkan Pelanggan</span>
                    </a>

                    <!-- 3. Laporan Penjualan & Logbook -->
                    <a href="<?php echo e(route('transactions.index')); ?>" 
                       class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('transactions.index') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <i data-lucide="file-spreadsheet" class="w-5 h-5 <?php echo e(request()->routeIs('transactions.index') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                        <span>Laporan Penjualan & Logbook</span>
                    </a>

                    <!-- 4. Atur Stok -->
                    <a href="<?php echo e(route('inventory.index')); ?>" 
                       class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('inventory.index') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <i data-lucide="package-check" class="w-5 h-5 <?php echo e(request()->routeIs('inventory.index') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                        <span>Atur Stok</span>
                    </a>

                    <!-- 5. Biaya Operasional -->
                    <a href="<?php echo e(route('expenses.index')); ?>" 
                       class="flex items-center gap-3.5 px-4 py-3.5 rounded-xl transition <?php echo e(request()->routeIs('expenses.index') ? 'bg-[#1b5e20] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <i data-lucide="wallet" class="w-5 h-5 <?php echo e(request()->routeIs('expenses.index') ? 'text-white' : 'text-[#1b5e20]'); ?>"></i>
                        <span>Biaya Operasional</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Footer Panel Navigasi -->
        <div class="p-4 border-t border-slate-100 bg-slate-50 text-[11px] text-slate-500 text-center">
            <p class="font-bold text-slate-700">Pangkalan Aziz Barokah</p>
            <p>Sistem Operasional LPG 3 Kg</p>
        </div>
    </aside>
    <?php endif; ?>

    <!-- KONTEN UTAMA HALAMAN -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <?php if(session('success')): ?>
        <div x-data="{ show: true }" x-show="show" class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-900 shadow-sm flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-xs sm:text-sm font-semibold">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span><?php echo e(session('success')); ?></span>
            </div>
            <button @click="show = false" class="text-emerald-700 hover:text-emerald-950 p-1">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
        <div x-data="{ show: true }" x-show="show" class="rounded-xl bg-red-50 border border-red-200 p-4 text-red-900 shadow-sm flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-xs sm:text-sm font-semibold">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600 shrink-0"></i>
                <span><?php echo e(session('error')); ?></span>
            </div>
            <button @click="show = false" class="text-red-700 hover:text-red-950 p-1">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <?php endif; ?>

        <?php if(session('quota_alert')): ?>
        <div x-data="{ show: true }" x-show="show" class="rounded-xl bg-red-600 text-white p-4 shadow-md flex items-start justify-between gap-3">
            <div class="flex items-start gap-2.5 text-xs sm:text-sm font-bold">
                <i data-lucide="octagon-alert" class="w-5 h-5 text-white shrink-0 mt-0.5"></i>
                <span><?php echo e(session('quota_alert')); ?></span>
            </div>
            <button @click="show = false" class="text-white/80 hover:text-white p-1 shrink-0">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
        <div x-data="{ show: true }" x-show="show" class="rounded-xl bg-red-50 border border-red-300 p-4 text-red-900 shadow-sm flex items-start justify-between gap-3">
            <div class="flex items-start gap-2.5 text-xs sm:text-sm font-semibold">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                <div>
                    <div class="font-extrabold">Periksa kembali data yang diinput:</div>
                    <ul class="list-disc pl-4 mt-1 space-y-0.5 text-xs">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
            <button @click="show = false" class="text-red-700 hover:text-red-950 p-1 shrink-0">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- FOOTER BERSIH -->
    <footer class="border-t border-slate-300 bg-white py-4 text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2 font-semibold text-slate-700">
                <img src="<?php echo e(asset('images/elpiji-logo.png')); ?>" alt="ELPIJI" class="h-4 w-auto">
                <span>Pangkalan Aziz Barokah &bull; Sistem Pengelolaan LPG 3 Kg</span>
            </div>
            <p class="text-slate-400">Jl. Surya Kencana Pamulang, Tangerang Selatan</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/layouts/map.blade.php ENDPATH**/ ?>