<?php $__env->startSection('title', 'Catat Penjualan (Kasir Cepat POS) - Pangkalan Aziz Barokah'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="posKasirApp()" x-init="initPos()" class="space-y-5">

    <!-- Top Mini Status Banner MAP -->
    <div class="map-status-banner px-0.5 py-1 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-white text-[#1b5e20] flex items-center justify-center font-black shadow-sm border border-slate-200">
                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-extrabold tracking-tight text-[#1b5e20]">Kasir Cepat Subsidi Tepat LPG</h1>
                <p class="text-xs font-semibold text-[#1b5e20]">Target Layanan &le; 15 Detik/Pembeli &bull; Transaksi Murni LPG 3 Kg &amp; Validasi Otomatis Kuota NIK</p>
            </div>
        </div>
        <div class="flex items-center gap-4 text-right">
            <div class="bg-[#1b5e20] px-3.5 py-2 rounded-xl border border-[#144718] shadow-sm">
                <div class="text-[11px] text-white font-medium">Stok Siap Jual</div>
                <div class="text-sm sm:text-base font-extrabold text-white"><?php echo e($inventory->filled_stock); ?> Isi | <?php echo e($inventory->empty_stock); ?> Kosong</div>
            </div>
            <div class="bg-white text-[#1b5e20] px-3.5 py-2 rounded-xl shadow-sm border border-slate-200">
                <div class="text-[10px] font-bold uppercase text-slate-500">HET LPG 3 Kg</div>
                <div class="text-sm sm:text-base font-black text-[#1b5e20]" x-text="formatRupiah(unitPrice)">Rp <?php echo e(number_format($inventory->unit_price, 0, ',', '.')); ?></div>
            </div>
        </div>
    </div>

    <!-- Banner Notifikasi Pesanan Masuk (Booking Customer & Mitra) -->
    <?php if($pendingBookingsCount > 0 || $approvedBookingsCount > 0): ?>
    <div class="rounded-2xl border <?php echo e($pendingBookingsCount > 0 ? 'border-amber-300 bg-amber-50' : 'border-blue-200 bg-blue-50'); ?> p-4 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl <?php echo e($pendingBookingsCount > 0 ? 'bg-amber-500 text-white' : 'bg-blue-600 text-white'); ?> flex items-center justify-center shrink-0">
                <i data-lucide="bell-ring" class="w-5 h-5"></i>
            </div>
            <div class="space-y-1 text-xs">
                <div class="font-extrabold text-sm <?php echo e($pendingBookingsCount > 0 ? 'text-amber-950' : 'text-blue-950'); ?>">
                    <?php if($pendingBookingsCount > 0): ?>
                        Ada <?php echo e($pendingBookingsCount); ?> Pesanan Masuk Menunggu Konfirmasi!
                    <?php else: ?>
                        Ada <?php echo e($approvedBookingsCount); ?> Pesanan Disetujui Siap Diserahkan
                    <?php endif; ?>
                </div>
                <?php if($pendingBookings->isNotEmpty()): ?>
                <div class="flex flex-wrap gap-x-4 gap-y-1 text-[11px] text-amber-900">
                    <?php $__currentLoopData = $pendingBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span>&bull; <strong><?php echo e($pb->customer->name ?? '-'); ?></strong>: <?php echo e($pb->product->name ?? '-'); ?> (<?php echo e($pb->quantity); ?> <?php echo e($pb->product->unit ?? 'unit'); ?>)</span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <a href="<?php echo e(route('bookings.index')); ?>"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1b5e20] hover:bg-[#144718] text-white text-xs font-extrabold shadow-sm transition shrink-0 touch-target">
            <span>Buka Pesanan Masuk</span>
            <span>&rarr;</span>
        </a>
    </div>
    <?php endif; ?>

    <!-- Main Single-Screen Checkout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- KIRI (7 Kolom): Pencarian Cepat NIK 16 Digit / Nama Pelanggan -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#C5D6B8] p-4 sm:p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold text-[#1F2937] flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#3D550C] text-white text-xs flex items-center justify-center font-bold">1</span>
                        <span>Cari NIK (16 Digit) atau Nama Pelanggan</span>
                    </h2>
                    <p class="text-xs text-gray-500 ml-8">Ketik minimal 2 karakter NIK/Nama atau klik pelanggan di bawah</p>
                </div>
                <button type="button" @click="openQuickAddModal()"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-[#7FB800] hover:bg-[#6EA300] text-white text-xs font-extrabold shadow-sm transition touch-target">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>+ Quick Add NIK Baru</span>
                </button>
            </div>

            <!-- Instant Search Input Box -->
            <div class="relative">
                <input type="text" x-model="searchQuery" @input.debounce.200ms="searchCustomers()"
                    placeholder="Ketik 16 digit NIK KTP atau Nama Konsumen (Contoh: 367406... / Siti / Warung)..."
                    class="w-full rounded-xl border-2 border-[#C5D6B8] bg-[#F9FBF7] pl-11 pr-24 py-3.5 text-sm font-semibold text-[#1F2937] focus:border-[#3D550C] focus:bg-white outline-none transition touch-target">
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#3D550C]">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>
                <button type="button" x-show="searchQuery.length > 0" @click="searchQuery = ''; filterLocalCustomers()"
                    class="absolute right-3 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg bg-gray-200 hover:bg-gray-300 text-xs font-bold text-gray-700">
                    Reset
                </button>
            </div>

            <!-- Filter Cepat Kategori Subsidi -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button type="button" @click="categoryFilter = 'all'; filterLocalCustomers()"
                    :class="categoryFilter === 'all' ? 'bg-[#3D550C] text-white' : 'bg-[#F4F6F0] text-gray-700 hover:bg-[#EBF1E5]'"
                    class="px-3 py-2 rounded-lg font-bold transition touch-target">
                    Semua Pelanggan (<span x-text="allCustomers.length"></span>)
                </button>
                <button type="button" @click="categoryFilter = 'rumah_tangga'; filterLocalCustomers()"
                    :class="categoryFilter === 'rumah_tangga' ? 'bg-[#3D550C] text-white' : 'bg-[#F4F6F0] text-gray-700 hover:bg-[#EBF1E5]'"
                    class="px-3 py-2 rounded-lg font-bold transition touch-target">
                    Rumah Tangga (Maks 2/Mgg)
                </button>
                <button type="button" @click="categoryFilter = 'usaha_mikro'; filterLocalCustomers()"
                    :class="categoryFilter === 'usaha_mikro' ? 'bg-[#3D550C] text-white' : 'bg-[#F4F6F0] text-gray-700 hover:bg-[#EBF1E5]'"
                    class="px-3 py-2 rounded-lg font-bold transition touch-target">
                    Usaha Mikro (Maks 15/Mgg)
                </button>
                <button type="button" @click="categoryFilter = 'mitra'; filterLocalCustomers()"
                    :class="categoryFilter === 'mitra' ? 'bg-indigo-700 text-white' : 'bg-[#F4F6F0] text-gray-700 hover:bg-[#EBF1E5]'"
                    class="px-3 py-2 rounded-lg font-bold transition touch-target">
                    Mitra (Maks 10/Hari)
                </button>
            </div>

            <!-- Daftar Pelanggan Hasil Pencarian -->
            <div class="space-y-2 max-h-[380px] overflow-y-auto pr-1">
                <template x-for="cust in filteredCustomers" :key="cust.id">
                    <div @click="selectCustomer(cust)"
                        :class="{
                            'border-[#3D550C] bg-[#EBF1E5] ring-2 ring-[#3D550C]/30': selectedCustomer && selectedCustomer.id === cust.id,
                            'border-red-300 bg-red-50/60': cust.remaining_quota === 0 && (!selectedCustomer || selectedCustomer.id !== cust.id),
                            'border-gray-200 bg-white hover:bg-[#F6FAF2]': cust.remaining_quota > 0 && (!selectedCustomer || selectedCustomer.id !== cust.id)
                        }"
                        class="rounded-xl border-2 p-3.5 cursor-pointer transition flex flex-col sm:flex-row sm:items-center justify-between gap-2 touch-target">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-extrabold text-sm text-[#1F2937]" x-text="cust.name"></span>
                                <span :class="cust.is_reseller ? 'bg-indigo-100 text-indigo-800 border-indigo-200' : (cust.category === 'usaha_mikro' ? 'bg-blue-100 text-blue-800 border-blue-200' : 'bg-lime-100 text-[#3D550C] border-lime-300')"
                                    class="px-2 py-0.5 rounded-full text-[10px] font-extrabold border"
                                    x-text="cust.category_label"></span>
                            </div>
                            <div class="text-xs font-mono font-semibold text-gray-600 mt-0.5">
                                NIK: <span x-text="cust.nik"></span>
                            </div>
                            <div class="text-[11px] text-gray-500 truncate max-w-md" x-text="cust.address"></div>
                        </div>

                        <!-- Badge Status Kuota 7 Hari -->
                        <div class="text-left sm:text-right shrink-0">
                            <template x-if="cust.remaining_quota > 0">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-900 text-xs font-extrabold">
                                    Sisa Kuota: <span x-text="cust.remaining_quota"></span>/<span x-text="cust.weekly_quota"></span> Tbg
                                </span>
                            </template>
                            <template x-if="cust.remaining_quota === 0">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-600 text-white text-xs font-extrabold">
                                    KUOTA HABIS (<span x-text="cust.used_7days"></span>/<span x-text="cust.weekly_quota"></span>)
                                </span>
                            </template>
                            <div class="text-[10px] text-gray-500 mt-1">
                                <span x-text="cust.is_reseller ? 'Hari Ini:' : '7 Hari Terakhir:'"></span>
                                <strong x-text="cust.used_7days"></strong> tabung
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Jika NIK belum ditemukan -->
                <div x-show="filteredCustomers.length === 0" class="text-center py-8 bg-[#F4F6F0] rounded-xl border border-dashed border-[#C5D6B8] p-4">
                    <p class="text-sm font-bold text-gray-700">Data NIK / Nama tidak ditemukan di Logbook</p>
                    <p class="text-xs text-gray-500 mt-1">Daftarkan warga/UMKM baru secara instan tanpa keluar dari layar kasir:</p>
                    <button type="button" @click="openQuickAddModal()"
                        class="mt-3 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#3D550C] text-white text-xs font-extrabold shadow-sm hover:bg-[#445E1B] touch-target">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Daftarkan NIK Baru Sekarang</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- KANAN (5 Kolom): Formulir Checkout Satu Layar (<= 15 Detik) -->
        <div class="lg:col-span-5 bg-white rounded-2xl border-2 border-[#3D550C] p-4 sm:p-5 shadow-md space-y-4">
            <h2 class="text-sm sm:text-base font-extrabold text-[#1F2937] flex items-center gap-2 border-b border-gray-100 pb-3">
                <span class="w-6 h-6 rounded-full bg-[#3D550C] text-white text-xs flex items-center justify-center font-bold">2</span>
                <span>Checkout & Validasi Subsidi Tepat</span>
            </h2>

            <form method="POST" action="<?php echo e(route('transactions.store')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="customer_id" :value="selectedCustomer ? selectedCustomer.id : ''">

                <!-- Box Pelanggan Terpilih -->
                <div x-show="selectedCustomer" class="rounded-xl bg-[#EBF1E5] border border-[#C5D6B8] p-3.5 space-y-1.5">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold uppercase text-[#3D550C]">Pembeli Terpilih:</div>
                            <div class="text-base font-extrabold text-[#1F2937]" x-text="selectedCustomer?.name"></div>
                            <div class="text-xs font-mono text-gray-700">NIK: <span x-text="selectedCustomer?.nik"></span></div>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <span class="px-2.5 py-1 rounded-full bg-[#3D550C] text-white text-[10px] font-extrabold uppercase"
                                x-text="selectedCustomer?.category_label"></span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold"
                                :class="selectedCustomer?.is_reseller ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-100 text-emerald-800'"
                                x-text="selectedCustomer?.is_reseller ? 'Harga Mitra' : 'Harga Pelanggan'"></span>
                        </div>
                    </div>
                    <div class="pt-1 border-t border-[#C5D6B8] flex items-center justify-between text-xs font-bold">
                        <span>
                            <span x-text="selectedCustomer?.is_reseller ? 'Terpakai Hari Ini:' : 'Terpakai 7 Hari Terakhir:'"></span>
                            <span x-text="selectedCustomer?.used_7days"></span> Tbg
                        </span>
                        <span :class="selectedCustomer?.remaining_quota > 0 ? 'text-emerald-800' : 'text-red-600'">
                            Sisa Jatah: <span x-text="selectedCustomer?.remaining_quota"></span> Tabung
                        </span>
                    </div>
                </div>

                <div x-show="!selectedCustomer" class="rounded-xl bg-amber-50 border border-amber-300 p-3.5 text-xs text-amber-900 font-semibold flex items-center gap-2.5">
                    <i data-lucide="hand-pointer" class="w-5 h-5 text-amber-600 shrink-0"></i>
                    <span>Silakan klik salah satu pelanggan di sebelah kiri terlebih dahulu.</span>
                </div>

                <!-- Peringatan Real-Time Jika Melebihi Kuota -->
                <div x-show="selectedCustomer && qtyOut > selectedCustomer.remaining_quota" x-cloak
                    class="rounded-xl bg-red-600 text-white p-3.5 text-xs font-bold shadow-sm space-y-1">
                    <div class="flex items-center gap-1.5 text-sm font-extrabold">
                        <i data-lucide="OctagonAlert" class="w-5 h-5"></i>
                        <span x-text="selectedCustomer?.is_reseller ? 'MELEBIHI BATAS KUOTA MITRA HARIAN!' : 'MELEBIHI BATAS KUOTA SUBSIDI 7 HARI!'"></span>
                    </div>
                    <p>
                        Pembeli <strong x-text="selectedCustomer?.name"></strong> (<span x-text="selectedCustomer?.category_label"></span>)
                        hanya memiliki sisa kuota <strong x-text="selectedCustomer?.remaining_quota"></strong> tabung
                        <span x-text="selectedCustomer?.is_reseller ? 'hari ini' : 'minggu ini'"></span>
                        (Batas maksimal: <span x-text="selectedCustomer?.weekly_quota"></span>
                        <span x-text="selectedCustomer?.is_reseller ? 'tabung/hari' : 'tabung/minggu'"></span>).
                    </p>
                </div>

                <!-- Input Jumlah Keluar & Tabung Kosong Masuk -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-[#F4F6F0] rounded-xl p-3 border border-[#DDE6D5]">
                        <label class="block text-[11px] font-extrabold text-gray-700 uppercase">Tabung Isi Keluar</label>
                        <div class="flex items-center justify-between mt-2">
                            <button type="button" @click="decrementQty()"
                                class="w-11 h-11 rounded-xl bg-white border border-gray-300 font-black text-lg text-[#1F2937] hover:bg-gray-100 touch-target">-</button>
                            <input type="number" name="filled_cylinders_out" x-model.number="qtyOut" min="1" :max="maxQtyAllowed" readonly
                                class="w-12 text-center bg-transparent font-black text-xl text-[#3D550C] outline-none">
                            <button type="button" @click="incrementQty()"
                                class="w-11 h-11 rounded-xl bg-[#3D550C] font-black text-lg text-white hover:bg-[#445E1B] touch-target">+</button>
                        </div>
                    </div>

                    <div class="bg-[#F4F6F0] rounded-xl p-3 border border-[#DDE6D5]">
                        <label class="block text-[11px] font-extrabold text-gray-700 uppercase">Tabung Kosong Masuk</label>
                        <div class="flex items-center justify-between mt-2">
                            <button type="button" @click="qtyEmptyIn = Math.max(0, qtyEmptyIn - 1)"
                                class="w-11 h-11 rounded-xl bg-white border border-gray-300 font-black text-lg text-[#1F2937] hover:bg-gray-100 touch-target">-</button>
                            <input type="number" name="empty_cylinders_in" x-model.number="qtyEmptyIn" min="0" max="15" readonly
                                class="w-12 text-center bg-transparent font-black text-xl text-[#1F2937] outline-none">
                            <button type="button" @click="qtyEmptyIn = Math.min(15, qtyEmptyIn + 1)"
                                class="w-11 h-11 rounded-xl bg-white border border-gray-300 font-black text-lg text-[#1F2937] hover:bg-gray-100 touch-target">+</button>
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran (Tunai, Casbon/Piutang, QRIS) -->
                <div>
                    <label class="block text-xs font-extrabold text-gray-700 mb-1.5">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="paymentMethod = 'tunai'; paidAmount = totalPrice"
                            :class="paymentMethod === 'tunai' ? 'bg-[#3D550C] text-white border-[#3D550C]' : 'bg-[#F4F6F0] text-gray-700 border-[#DDE6D5]'"
                            class="py-2.5 px-3 rounded-xl border font-extrabold text-xs transition touch-target">
                            TUNAI (CASH)
                        </button>
                        <button type="button" @click="paymentMethod = 'casbon'; paidAmount = 0"
                            :class="paymentMethod === 'casbon' ? 'bg-amber-600 text-white border-amber-600' : 'bg-[#F4F6F0] text-gray-700 border-[#DDE6D5]'"
                            class="py-2.5 px-3 rounded-xl border font-extrabold text-xs transition touch-target">
                            CASBON / PIUTANG
                        </button>
                        <button type="button" @click="paymentMethod = 'qris'; paidAmount = totalPrice"
                            :class="paymentMethod === 'qris' ? 'bg-blue-700 text-white border-blue-700' : 'bg-[#F4F6F0] text-gray-700 border-[#DDE6D5]'"
                            class="py-2.5 px-3 rounded-xl border font-extrabold text-xs transition touch-target">
                            QRIS / TRANSFER
                        </button>
                    </div>
                    <input type="hidden" name="payment_method" :value="paymentMethod">
                </div>

                <!-- Nominal Bayar & Kembalian Otomatis -->
                <div class="bg-[#F4F6F0] rounded-xl p-3.5 border border-[#DDE6D5] space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-600">Total Tagihan (<span x-text="qtyOut"></span> x <span x-text="formatRupiah(unitPrice)"></span>)</span>
                        <span class="text-lg font-black text-[#3D550C]" x-text="formatRupiah(totalPrice)"></span>
                    </div>

                    <div x-show="paymentMethod === 'tunai'" class="space-y-2 pt-2 border-t border-gray-200">
                        <div class="flex items-center justify-between gap-2">
                            <label class="text-xs font-bold text-gray-700">Uang Diterima (Rp)</label>
                            <input type="number" name="paid_amount" x-model.number="paidAmount"
                                class="w-36 rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-right text-sm font-extrabold text-[#1F2937]">
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" @click="paidAmount = totalPrice" class="px-2.5 py-1 rounded-md bg-white border border-gray-300 text-[11px] font-bold hover:bg-[#EBF1E5]">Uang Pas</button>
                            <button type="button" @click="paidAmount = 20000" class="px-2.5 py-1 rounded-md bg-white border border-gray-300 text-[11px] font-bold hover:bg-[#EBF1E5]">Rp 20.000</button>
                            <button type="button" @click="paidAmount = 50000" class="px-2.5 py-1 rounded-md bg-white border border-gray-300 text-[11px] font-bold hover:bg-[#EBF1E5]">Rp 50.000</button>
                            <button type="button" @click="paidAmount = 100000" class="px-2.5 py-1 rounded-md bg-white border border-gray-300 text-[11px] font-bold hover:bg-[#EBF1E5]">Rp 100.000</button>
                        </div>
                        <div class="flex items-center justify-between text-xs font-extrabold pt-1">
                            <span class="text-gray-600">Uang Kembalian:</span>
                            <span :class="changeAmount >= 0 ? 'text-emerald-700' : 'text-red-600'" x-text="formatRupiah(Math.max(0, changeAmount))"></span>
                        </div>
                    </div>
                </div>

                <div>
                    <input type="text" name="notes" placeholder="Catatan opsional (misal: Warung makan / Pinjam tabung)..."
                        class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-medium focus:border-[#3D550C] outline-none">
                </div>

                <button type="submit"
                    :disabled="!selectedCustomer || (selectedCustomer && qtyOut > selectedCustomer.remaining_quota)"
                    :class="(!selectedCustomer || (selectedCustomer && qtyOut > selectedCustomer.remaining_quota)) ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-[#3D550C] hover:bg-[#445E1B] text-white shadow-md'"
                    class="w-full rounded-xl py-4 px-4 font-extrabold text-sm uppercase tracking-wide transition flex items-center justify-center gap-2 touch-target">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span>PROSES TRANSAKSI & CETAK STRUK</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Riwayat Transaksi Kasir Hari Ini -->
    <div class="bg-white rounded-2xl border border-[#DDE6D5] p-4 sm:p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-extrabold text-[#1F2937]">Transaksi Terakhir di Meja Kasir</h3>
            <a href="<?php echo e(route('transactions.index')); ?>" class="text-xs font-bold text-[#3D550C] hover:underline">Lihat Rekap Logbook &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-[#F4F6F0] text-gray-600 font-bold border-b border-[#DDE6D5]">
                        <th class="py-2 px-3">No. Nota</th>
                        <th class="py-2 px-3">Waktu</th>
                        <th class="py-2 px-3">NIK & Nama Pembeli</th>
                        <th class="py-2 px-3 text-center">Isi Keluar / Kosong Masuk</th>
                        <th class="py-2 px-3 text-right">Nominal</th>
                        <th class="py-2 px-3 text-center">Cetak Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="py-2.5 px-3 font-bold"><?php echo e($tx->invoice_number); ?></td>
                        <td class="py-2.5 px-3 text-gray-500"><?php echo e($tx->transaction_date->format('d/m H:i')); ?></td>
                        <td class="py-2.5 px-3">
                            <div class="font-bold"><?php echo e($tx->customer->name ?? '-'); ?></div>
                            <div class="text-[11px] font-mono text-gray-500"><?php echo e($tx->customer->nik ?? '-'); ?></div>
                        </td>
                        <td class="py-2.5 px-3 text-center font-bold">
                            <div class="text-[11px] font-extrabold text-slate-700"><?php echo e($tx->product_name); ?></div>
                            <span class="text-[#3D550C]"><?php echo e($tx->filled_cylinders_out); ?> <?php echo e(ucfirst($tx->product_unit)); ?></span>
                            <?php if($tx->empty_cylinders_in > 0): ?>
                                / <span class="text-gray-600"><?php echo e($tx->empty_cylinders_in); ?> Kosong</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2.5 px-3 text-right font-bold">Rp <?php echo e(number_format($tx->total_amount, 0, ',', '.')); ?></td>
                        <td class="py-2.5 px-3 text-center">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="<?php echo e(route('transactions.receipt', $tx)); ?>" target="_blank"
                                    class="px-2.5 py-1 rounded-lg bg-[#EBF1E5] hover:bg-[#3D550C] text-[#3D550C] hover:text-white text-xs font-bold transition">
                                    Print
                                </a>
                                <a href="<?php echo e(route('transactions.receipt.pdf', $tx)); ?>"
                                    class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-bold transition">
                                    PDF
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL QUICK ADD PELANGGAN BARU (TANPA RELOAD HALAMAN) -->
    <div x-show="showQuickAddModal" x-cloak
        class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="showQuickAddModal = false"
            class="bg-white rounded-2xl border-2 border-[#3D550C] max-w-md w-full p-5 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h3 class="text-base font-extrabold text-[#1F2937]">Registrasi Cepat NIK Baru (Quick Add)</h3>
                    <p class="text-xs text-gray-500">Data langsung tersimpan & terpilih otomatis di layar kasir</p>
                </div>
                <button type="button" @click="showQuickAddModal = false" class="text-gray-400 hover:text-gray-700 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div x-show="quickAddError" class="rounded-xl bg-red-50 border border-red-300 p-3 text-xs text-red-800 font-bold" x-text="quickAddError"></div>

            <form @submit.prevent="submitQuickAdd()" class="space-y-3.5">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">NIK KTP (Wajib 16 Digit Angka) *</label>
                    <input type="text" x-model="quickForm.nik" maxlength="16" pattern="\d{16}" required
                        placeholder="Contoh: 3674061504850099"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm font-mono font-bold focus:border-[#3D550C] outline-none touch-target">
                    <div class="text-[11px] text-gray-500 mt-0.5">Panjang: <span x-text="quickForm.nik.length"></span>/16 digit</div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap / Panggilan *</label>
                    <input type="text" x-model="quickForm.name" required
                        placeholder="Contoh: Ibu Yuli (RT 003)"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm font-semibold focus:border-[#3D550C] outline-none touch-target">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Subsidi *</label>
                    <select x-model="quickForm.category"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm font-bold focus:border-[#3D550C] outline-none touch-target">
                        <option value="rumah_tangga">Rumah Tangga (Kuota 2 Tabung / Minggu)</option>
                        <option value="usaha_mikro">Usaha Mikro / UMKM (Kuota 5 Tabung / Minggu)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Singkat (RT/RW)</label>
                    <input type="text" x-model="quickForm.address"
                        placeholder="Jl. Surya Kencana RT 002/004, Pamulang"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none touch-target">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="showQuickAddModal = false"
                        class="px-4 py-2.5 rounded-xl border border-gray-300 text-xs font-bold text-gray-700 hover:bg-gray-50 touch-target">
                        Batal
                    </button>
                    <button type="submit" :disabled="quickAddLoading"
                        class="px-5 py-2.5 rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white text-xs font-extrabold shadow-sm touch-target">
                        <span x-show="!quickAddLoading">Simpan & Pilih Pembeli</span>
                        <span x-show="quickAddLoading">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL STRUK NOTA INSTAN SETELAH TRANSAKSI BERHASIL -->
    <?php if($lastTransaction): ?>
    <div x-data="{ openReceipt: true }" x-show="openReceipt"
        class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border-2 border-[#3D550C] max-w-sm w-full p-5 shadow-2xl space-y-4">
            <div class="text-center border-b border-dashed border-gray-300 pb-3">
                <div class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold mb-1">
                    TRANSAKSI BERHASIL TERCATAT
                </div>
                <h3 class="text-base font-black text-[#3D550C]">PANGKALAN AZIZ BAROKAH</h3>
                <p class="text-[11px] text-gray-500">SUBSIDI TEPAT LPG 3 KG - M.A.P PERTAMINA</p>
                <p class="text-[11px] font-mono text-gray-600 mt-1"><?php echo e($lastTransaction->invoice_number); ?> &bull; <?php echo e($lastTransaction->transaction_date->format('d/m/Y H:i')); ?></p>
            </div>

            <div class="text-xs space-y-1.5">
                <div class="flex justify-between">
                    <span class="text-gray-500">Pelanggan:</span>
                    <span class="font-bold text-right"><?php echo e($lastTransaction->customer->name ?? '-'); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">NIK (16 Digit):</span>
                    <span class="font-mono font-bold"><?php echo e($lastTransaction->customer->nik ?? '-'); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Kategori Subsidi:</span>
                    <span class="font-bold"><?php echo e($lastTransaction->customer->category_label ?? 'Rumah Tangga'); ?></span>
                </div>
                <div class="flex justify-between border-t border-dashed border-gray-200 pt-1.5">
                    <span class="text-gray-500"><?php echo e($lastTransaction->product_name); ?>:</span>
                    <span class="font-extrabold text-[#3D550C]"><?php echo e($lastTransaction->filled_cylinders_out); ?> <?php echo e(ucfirst($lastTransaction->product_unit)); ?> x Rp <?php echo e(number_format($lastTransaction->unit_price, 0, ',', '.')); ?></span>
                </div>
                <?php if($lastTransaction->empty_cylinders_in > 0 || $lastTransaction->subsidy_verified): ?>
                <div class="flex justify-between">
                    <span class="text-gray-500">Tabung Kosong Masuk:</span>
                    <span class="font-bold"><?php echo e($lastTransaction->empty_cylinders_in); ?> Tabung</span>
                </div>
                <?php endif; ?>
                <div class="flex justify-between border-t border-gray-200 pt-2 text-sm font-black">
                    <span>TOTAL BAYAR (<?php echo e(strtoupper($lastTransaction->payment_method)); ?>):</span>
                    <span class="text-[#3D550C]">Rp <?php echo e(number_format($lastTransaction->total_amount, 0, ',', '.')); ?></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-2">
                <a href="<?php echo e(route('transactions.receipt', $lastTransaction)); ?>" target="_blank"
                    class="py-2.5 px-3 rounded-xl bg-[#3D550C] hover:bg-[#445E1B] text-white text-xs font-extrabold text-center flex items-center justify-center gap-1.5 touch-target">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Struk</span>
                </a>
                <a href="<?php echo e(route('transactions.receipt.pdf', $lastTransaction)); ?>"
                    class="py-2.5 px-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-extrabold text-center flex items-center justify-center gap-1.5 touch-target">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Unduh PDF</span>
                </a>
            </div>
            <button type="button" @click="openReceipt = false"
                class="w-full py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700 touch-target">
                Tutup & Layani Antrean Berikutnya
            </button>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function posKasirApp() {
        return {
            basePrice: <?php echo e((float) ($inventory->unit_price ?: 19000)); ?>,
            allCustomers: <?php echo json_encode($customers, 15, 512) ?>,
            filteredCustomers: [],
            searchQuery: '',
            categoryFilter: 'all',
            selectedCustomer: null,
            qtyOut: 1,
            qtyEmptyIn: 1,
            paymentMethod: 'tunai',
            paidAmount: <?php echo e((float) ($inventory->unit_price ?: 19000)); ?>,

            showQuickAddModal: false,
            quickAddLoading: false,
            quickAddError: '',
            quickForm: {
                nik: '',
                name: '',
                category: 'rumah_tangga',
                address: 'Pamulang, Tangerang Selatan'
            },

            get unitPrice() {
                if (this.selectedCustomer && this.selectedCustomer.is_reseller) {
                    return this.basePrice;
                }
                return this.basePrice + 1000;
            },

            get maxQtyAllowed() {
                if (this.selectedCustomer && this.selectedCustomer.is_reseller) {
                    return 10;
                }
                if (this.selectedCustomer && this.selectedCustomer.category === 'usaha_mikro') {
                    return 15;
                }
                return 2;
            },

            get totalPrice() {
                return this.qtyOut * this.unitPrice;
            },

            get changeAmount() {
                return this.paidAmount - this.totalPrice;
            },

            initPos() {
                this.filteredCustomers = this.allCustomers;
                // Auto-select first customer with available quota for faster testing
                const available = this.allCustomers.find(c => c.remaining_quota > 0);
                if (available) {
                    this.selectCustomer(available);
                }
            },

            filterLocalCustomers() {
                const q = this.searchQuery.trim().toLowerCase();
                this.filteredCustomers = this.allCustomers.filter(c => {
                    const matchCategory = this.categoryFilter === 'all'
                        || (this.categoryFilter === 'mitra' && c.is_reseller)
                        || (this.categoryFilter !== 'mitra' && !c.is_reseller && c.category === this.categoryFilter);
                    const matchQuery = q === '' ||
                        c.nik.toLowerCase().includes(q) ||
                        c.name.toLowerCase().includes(q) ||
                        (c.address && c.address.toLowerCase().includes(q));
                    return matchCategory && matchQuery;
                });
            },

            async searchCustomers() {
                this.filterLocalCustomers();
                if (this.searchQuery.trim().length >= 3) {
                    try {
                        const res = await fetch(`<?php echo e(route('api.customers.search')); ?>?q=${encodeURIComponent(this.searchQuery.trim())}`);
                        if (res.ok) {
                            const data = await res.json();
                            if (Array.isArray(data.results)) {
                                this.filteredCustomers = data.results.filter(c => {
                                    return this.categoryFilter === 'all'
                                        || (this.categoryFilter === 'mitra' && c.is_reseller)
                                        || (this.categoryFilter !== 'mitra' && !c.is_reseller && c.category === this.categoryFilter);
                                });
                            }
                        }
                    } catch (e) {
                        console.error(e);
                    }
                }
            },

            selectCustomer(cust) {
                this.selectedCustomer = cust;
                this.qtyOut = 1;
                this.qtyEmptyIn = 1;
                if (this.paymentMethod !== 'casbon') {
                    this.paidAmount = this.totalPrice;
                }
            },

            incrementQty() {
                if (this.qtyOut < this.maxQtyAllowed) {
                    this.qtyOut++;
                    this.qtyEmptyIn = this.qtyOut;
                    if (this.paymentMethod !== 'casbon') {
                        this.paidAmount = this.totalPrice;
                    }
                }
            },

            decrementQty() {
                if (this.qtyOut > 1) {
                    this.qtyOut--;
                    this.qtyEmptyIn = this.qtyOut;
                    if (this.paymentMethod !== 'casbon') {
                        this.paidAmount = this.totalPrice;
                    }
                }
            },

            openQuickAddModal() {
                this.quickAddError = '';
                const digitsOnly = this.searchQuery.replace(/\D/g, '');
                if (digitsOnly.length >= 4) {
                    this.quickForm.nik = digitsOnly.slice(0, 16);
                    this.quickForm.name = '';
                } else {
                    this.quickForm.nik = '';
                    this.quickForm.name = this.searchQuery.trim();
                }
                this.showQuickAddModal = true;
            },

            async submitQuickAdd() {
                this.quickAddError = '';
                if (!/^\d{16}$/.test(this.quickForm.nik)) {
                    this.quickAddError = 'NIK wajib terdiri dari tepat 16 digit angka sesuai KTP.';
                    return;
                }
                this.quickAddLoading = true;
                try {
                    const response = await fetch(`<?php echo e(route('api.customers.quick-store')); ?>`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(this.quickForm)
                    });
                    const data = await response.json();
                    if (!response.ok) {
                        const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menyimpan data.');
                        this.quickAddError = firstErr;
                    } else if (data.customer) {
                        this.allCustomers.unshift(data.customer);
                        this.searchQuery = '';
                        this.categoryFilter = 'all';
                        this.filterLocalCustomers();
                        this.selectCustomer(data.customer);
                        this.showQuickAddModal = false;
                    }
                } catch (err) {
                    this.quickAddError = 'Terjadi gangguan jaringan saat menyimpan NIK.';
                } finally {
                    this.quickAddLoading = false;
                }
            },

            formatRupiah(num) {
                return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
            }
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.map', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/transactions/pos.blade.php ENDPATH**/ ?>