<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductBooking;
use App\Models\ResellerSale;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PangkalanMapSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_dashboard_renders_map_interface_and_charts_for_authenticated_user(): void
    {
        $pemilik = User::where('username', 'aziz')->firstOrFail();

        $response = $this->actingAs($pemilik)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('elpiji-logo.png');
        $response->assertSee('Pangkalan');
        $response->assertSee('Aziz Barokah');
        $response->assertSee('user-icon.png');
        // 4 Kartu Informasi
        $response->assertSee('Penjualan');
        $response->assertSee('Biaya Operasional');
        $response->assertSee('Laba Bersih Usaha');
        $response->assertSee('Stok Tabung');
        $response->assertSee(route('expenses.index'), false);
        $response->assertSee(route('inventory.index'), false);
        $response->assertSee(route('transactions.index'), false);
        $response->assertSee('Tabung Isi');
        $response->assertSee('Tabung Kosong');
        // Grafik
        $response->assertSee('Pendapatan Mingguan');
        $response->assertSee('weeklyRevenueHorizontalChart');
        $response->assertSee('Pengeluaran');
        $response->assertSee('Penjualan LPG 3 Kg Bulanan');
        // Menu Utama Pemilik: Dashboard Utama + 4 Menu Operasional
        $response->assertSee('Dashboard Utama');
        $response->assertSee('Catat Penjualan (POS)');
        $response->assertSee('Daftarkan Pelanggan');
        $response->assertSee('Laporan Penjualan & Logbook', false);
        $response->assertSee('Atur Stok');
        $response->assertSee('Biaya Operasional');
        $response->assertDontSee('Pusat Informasi & Aktivitas');
        $response->assertDontSee('Hak Data Pelanggan');
    }

    public function test_pos_ui_renders_updated_header_and_stock_box(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('transactions.pos'));

        $response->assertStatus(200);
        // 1. Teks "Kasir Cepat Subsidi Tepat LPG"
        $response->assertSee('Kasir Cepat Subsidi Tepat LPG');
        // 2. "Single-Screen POS" sudah tidak tampil
        $response->assertDontSee('Single-Screen POS');
        $response->assertDontSee('SINGLE-SCREEN POS');
        // 3. Warna hijau tua text-[#1b5e20] dan latar kotak bg-[#1b5e20]
        $response->assertSee('text-[#1b5e20]');
        $response->assertSee('bg-[#1b5e20]');
        // 4. Kotak "Stok Siap Jual" dengan teks putih
        $response->assertSee('Stok Siap Jual');
        $response->assertSee('text-white');
    }

    public function test_customer_create_ui_renders_updated_rules_and_quota_boxes(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('customers.create'));

        $response->assertStatus(200);
        // 1. Teks "Aturan Kuota" berwarna hijau tua
        $response->assertSee('Aturan Kuota');
        $response->assertSee('text-[#1b5e20]');
        // 2. Kalimat berakhir tepat pada kata "usaha kuliner", tanpa frasa "/warung mikro"
        $response->assertSee('untuk usaha kuliner');
        $response->assertDontSee('/warung mikro');
        // 3. Kedua kotak aturan memiliki latar belakang lebih gelap
        $response->assertSee('bg-black/40');
    }

    public function test_transactions_index_ui_renders_updated_spacing_and_header_colors(): void
    {
        $pemilik = User::where('username', 'aziz')->firstOrFail();

        $response = $this->actingAs($pemilik)->get(route('transactions.index'));

        $response->assertStatus(200);
        // 1. Judul Laporan Penjualan dan Subjudul Rekapitulasi Transaksi
        $response->assertSee('LAPORAN PENJUALAN & LOGBOOK AGEN PERTAMINA', false);
        $response->assertSee('Rekapitulasi transaksi', false);
        // 2. Warna teks hijau tua text-[#1b5e20]
        $response->assertSee('text-[#1b5e20]');
        // 3. Padding rapat dan proporsional px-0.5 py-1
        $response->assertSee('px-0.5 py-1');
        // 4. Kotak Total Aset Tabung Fisik di pojok kanan atas dengan latar hijau tua gelap
        $response->assertSee('Total Aset Tabung Fisik');
        $response->assertSee('bg-[#1b5e20]');
        // 5. Tidak ada lagi class lama yang menyebabkan jarak terlalu jauh
        $response->assertDontSee('rounded-2xl p-5 text-white');
    }

    public function test_inventory_index_ui_renders_updated_total_physical_box(): void
    {
        $pemilik = User::where('username', 'aziz')->firstOrFail();

        $response = $this->actingAs($pemilik)->get(route('inventory.index'));

        $response->assertStatus(200);
        $response->assertSee('Total Aset Tabung Fisik');
        $response->assertSee('bg-[#1b5e20]');
        $response->assertSee('px-0.5 py-1');
        $response->assertSee('Riwayat Pasokan DO &amp; Stok Opname Terakhir', false);
    }

    public function test_pos_checkout_updates_inventory_and_validates_7_day_quota(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $initialInventory = Inventory::current();
        $initialFilled = $initialInventory->filled_stock;
        $initialEmpty = $initialInventory->empty_stock;

        // Customer with remaining quota (Hj. Siti Aminah has 1/2 used in last 7 days)
        $customer = Customer::where('nik', '3674061504850001')->firstOrFail();
        $this->assertEquals(1, $customer->usedQuotaLast7Days());

        // 1. Valid purchase of 1 cylinder (reaches 2/2 quota)
        $res1 = $this->actingAs($admin)->post(route('transactions.store'), [
            'customer_id' => $customer->id,
            'filled_cylinders_out' => 1,
            'empty_cylinders_in' => 1,
            'payment_method' => 'tunai',
            'paid_amount' => 19000,
        ]);

        $res1->assertRedirect(route('transactions.pos'));
        $res1->assertSessionHas('success');

        $updatedInventory = Inventory::current();
        $this->assertEquals($initialFilled - 1, $updatedInventory->filled_stock);
        $this->assertEquals($initialEmpty + 1, $updatedInventory->empty_stock);

        // 2. Attempt 3rd cylinder within 7 days for Rumah Tangga (> 2/week) must trigger quota_alert & render in layout
        $res2 = $this->actingAs($admin)->from(route('transactions.pos'))->post(route('transactions.store'), [
            'customer_id' => $customer->id,
            'filled_cylinders_out' => 1,
            'empty_cylinders_in' => 1,
            'payment_method' => 'tunai',
            'paid_amount' => 19000,
        ]);

        $res2->assertSessionHas('quota_alert');
        $this->actingAs($admin)->get(route('transactions.pos'))
            ->assertSee('PERINGATAN KUOTA SUBSIDI TEPAT!');
        // Stock should remain unchanged after rejected transaction
        $this->assertEquals($initialFilled - 1, Inventory::current()->filled_stock);
    }

    public function test_quick_add_customer_api_and_instant_search(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $quickRes = $this->actingAs($admin)->postJson(route('api.customers.quick-store'), [
            'nik' => '3674069988776655',
            'name' => 'Pak RT Bambang',
            'category' => 'rumah_tangga',
            'address' => 'Jl. Surya Kencana RT 005/004',
        ]);

        $quickRes->assertStatus(200)
            ->assertJsonPath('customer.nik', '3674069988776655')
            ->assertJsonPath('customer.weekly_quota', 2);

        $searchRes = $this->actingAs($admin)->getJson(route('api.customers.search', ['q' => '3674069988776655']));
        $searchRes->assertStatus(200)
            ->assertJsonCount(1, 'results');
    }

    public function test_multi_role_middleware_restricts_admin_and_mitra_and_allows_pemilik(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $pemilik = User::where('username', 'aziz')->firstOrFail();
        $mitraUser = User::where('username', 'hendra')->firstOrFail();

        // Admin cannot access Pemilik Dashboard Utama -> redirected to POS (/kasir)
        $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('transactions.pos'));
        $this->actingAs($admin)->get(route('dashboard.home'))->assertRedirect(route('transactions.pos'));

        // Admin sidebar on POS has 5 operational menus (including Pesanan Masuk) and NO Dashboard Utama link
        $posRes = $this->actingAs($admin)->get(route('transactions.pos'));
        $posRes->assertStatus(200);
        $posRes->assertDontSee('Dashboard Utama');
        $posRes->assertSee('Catat Penjualan (POS)');
        $posRes->assertSee('Pesanan Masuk');
        $posRes->assertSee('Daftarkan Pelanggan');
        $posRes->assertSee('Laporan Penjualan & Logbook', false);
        $posRes->assertSee('Atur Stok');
        $posRes->assertSee('Biaya Operasional');

        // Admin cannot export monthly Excel report -> redirected to POS
        $this->actingAs($admin)
            ->get(route('transactions.export.excel'))
            ->assertRedirect(route('transactions.pos'));

        // Mitra cannot access Pemilik or Admin pages -> redirected to Mitra Dashboard
        $this->actingAs($mitraUser)->get(route('dashboard'))->assertRedirect(route('mitra.dashboard'));
        $this->actingAs($mitraUser)->get(route('transactions.pos'))->assertRedirect(route('mitra.dashboard'));
        $this->actingAs($mitraUser)->get(route('bookings.index'))->assertRedirect(route('mitra.dashboard'));
        $this->actingAs($mitraUser)->get(route('transactions.index'))->assertRedirect(route('mitra.dashboard'));
        $this->actingAs($mitraUser)->get(route('inventory.index'))->assertRedirect(route('mitra.dashboard'));
        $this->actingAs($mitraUser)->get(route('expenses.index'))->assertRedirect(route('mitra.dashboard'));

        // Pemilik can export Excel (.xlsx) and PDF
        $excelRes = $this->actingAs($pemilik)->get(route('transactions.export.excel'));
        $excelRes->assertStatus(200);

        $pdfRes = $this->actingAs($pemilik)->get(route('transactions.export.pdf'));
        $pdfRes->assertStatus(200);

        // Receipt PDF works for Admin
        $tx = Transaction::firstOrFail();
        $receiptPdfRes = $this->actingAs($admin)->get(route('transactions.receipt.pdf', $tx));
        $receiptPdfRes->assertStatus(200);
    }

    public function test_self_registration_route_is_removed_and_only_lpg_3kg_product_exists(): void
    {
        $this->get('/register')->assertStatus(404);
        $this->post('/register', ['name' => 'Test'])->assertStatus(404);

        $loginRes = $this->get(route('login'));
        $loginRes->assertStatus(200);
        $loginRes->assertDontSee('Daftar Mandiri');
        $loginRes->assertDontSee('javascript:void(0)');
        $loginRes->assertSee('Bantuan Lupa Kata Sandi');
        $loginRes->assertSee('Mitra');

        $this->assertEquals(1, Product::count());
        $this->assertNotNull(Product::where('code', 'LPG-3KG')->first());
        $this->assertNull(Product::whereIn('code', ['BG-55KG', 'BG-12KG', 'GALON-19L'])->first());
        $this->assertNull(User::where('username', 'siti')->first());
    }

    public function test_admin_can_create_reseller_mitra_login_account(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $res = $this->actingAs($admin)->post(route('customers.store'), [
            'nik' => '3674065566778899',
            'name' => 'Warung Bu Yanti',
            'category' => 'rumah_tangga',
            'address' => 'Jl. Benda Raya No. 10, Pamulang',
            'phone' => '081311223344',
            'can_resell' => '1',
            'create_login_account' => '1',
            'account_username' => 'warung_yanti',
            'account_password' => 'mitra123',
            'redirect_to_pos' => '0',
        ]);

        $res->assertRedirect(route('customers.index'));
        $res->assertSessionHas('success');

        $this->actingAs($admin)->get(route('customers.create'))
            ->assertStatus(200)
            ->assertSee('Mitra (10/hari)');

        $customer = Customer::where('nik', '3674065566778899')->firstOrFail();
        $this->assertEquals('admin_reseller', $customer->registration_type);
        $this->assertTrue($customer->can_resell);
        $this->assertEquals('Mitra', $customer->category_label);
        $this->assertEquals(10, $customer->weekly_quota);
        $this->assertEquals(10, $customer->effective_daily_quota);

        $user = User::where('username', 'warung_yanti')->firstOrFail();
        $this->assertEquals('mitra', $user->role);
        $this->assertEquals($customer->id, $user->customer_id);
        $this->assertTrue(Hash::check('mitra123', $user->password));

        // 2. Submitting invalid username (with spaces) fails validation and renders visible error alert (never silent)
        $invalidRes = $this->actingAs($admin)->from(route('customers.create'))->post(route('customers.store'), [
            'nik' => '3674065566778800',
            'name' => 'Warung Invalid',
            'category' => 'rumah_tangga',
            'can_resell' => '1',
            'create_login_account' => '1',
            'account_username' => 'warung invalid',
            'account_password' => 'mitra123',
        ]);
        $invalidRes->assertRedirect(route('customers.create'));
        $invalidRes->assertSessionHasErrors('account_username');
        $this->actingAs($admin)->get(route('customers.create'))
            ->assertSee('Periksa kembali data yang diinput:');

        // 3. Newly created Mitra can log out Admin and sign in with case-insensitive / trimmed username
        $this->actingAs($admin)->post(route('logout'));
        $loginRes = $this->post(route('login.submit'), [
            'identity' => ' Warung_Yanti ',
            'password' => 'mitra123',
        ]);
        $loginRes->assertRedirect(route('mitra.dashboard'));
        $this->actingAs($user)->get(route('mitra.dashboard'))
            ->assertStatus(200)
            ->assertSee('Warung Bu Yanti');

        // 4. Admin can reset Mitra password via Master Data edit and Mitra logs in with new password
        $this->actingAs($admin)->put(route('customers.update', $customer), [
            'nik' => $customer->nik,
            'name' => $customer->name,
            'category' => $customer->category,
            'weekly_quota' => 10,
            'verification_status' => 'terverifikasi',
            'can_resell' => '1',
            'reset_password' => 'baru1234',
        ])->assertSessionHas('success');

        $this->actingAs($admin)->post(route('logout'));
        $this->post(route('login.submit'), [
            'identity' => 'warung_yanti',
            'password' => 'baru1234',
        ])->assertRedirect(route('mitra.dashboard'));
    }

    public function test_mitra_dashboard_lpg_3kg_stock_chart_booking_resale_and_profile(): void
    {
        $hendraUser = User::where('username', 'hendra')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        // Create a second Mitra to verify cross-mitra isolation
        $otherCustomer = Customer::create([
            'nik' => '3674068899001122',
            'name' => 'Mitra Lainnya',
            'address' => 'Pamulang Timur',
            'category' => 'rumah_tangga',
            'registration_type' => 'admin_reseller',
            'can_resell' => true,
            'weekly_quota' => 10,
            'verification_status' => 'terverifikasi',
        ]);
        $otherMitra = User::create([
            'name' => 'Mitra Lainnya',
            'username' => 'mitra_lain',
            'password' => Hash::make('password123'),
            'role' => 'mitra',
            'pangkalan_name' => 'PANGKALAN AZIZ BAROKAH',
            'customer_id' => $otherCustomer->id,
        ]);

        // 1. Mitra dashboard renders daily 10/day quota, NO Stok Pangkalan, NO Usaha Mikro / UMKM wording
        $this->assertEquals(0, $hendraUser->customer->usedQuotaToday());
        $this->assertEquals(10, $hendraUser->customer->remainingQuotaToday());

        $dash = $this->actingAs($hendraUser)->get(route('mitra.dashboard'));
        $dash->assertStatus(200);
        $dash->assertSee('Status Akun: Mitra LPG 3 Kg');
        $dash->assertSee('Kuota Hari Ini');
        $dash->assertSee('10 Tabung/Hari');
        $dash->assertSee('19.000');
        $dash->assertSee('Status Stok &amp; Pemesanan LPG 3 Kg Mitra', false);
        $dash->assertSee('Stok Menipis');
        $dash->assertSee('Restok LPG 3 Kg Sekarang');
        $dash->assertSee('Penjualan Kembali');
        $dash->assertSee('Pembelian Stok');
        $dash->assertSee('mitraActivityChart');
        $dash->assertSee('Catat Penjualan Harian LPG 3 Kg');
        $dash->assertDontSee('Stok Pangkalan');
        $dash->assertDontSee('Tabung Isi Siap');
        $dash->assertDontSee('Usaha Mikro');
        $dash->assertDontSee('UMKM');
        $dash->assertDontSee('Kuota 7 Hari');
        $dash->assertDontSee('Bright Gas');
        $dash->assertDontSee('Air Mineral Galon');

        // 2. Mitra daily booking: quota = 10/hari, bought today = 0, seeded pending = 3 -> available today = 7
        $this->actingAs($hendraUser)->post(route('mitra.bookings.store'), [
            'quantity' => 8,
        ])->assertSessionHas('error');

        $this->actingAs($hendraUser)->post(route('mitra.bookings.store'), [
            'quantity' => 4,
            'notes' => 'Restok LPG 3 Kg warung',
        ])->assertSessionHas('success');

        $newBooking = ProductBooking::where('customer_id', $hendraUser->customer_id)
            ->where('quantity', 4)
            ->where('status', 'pending')
            ->firstOrFail();

        // Cross-mitra cancel must 403; own cancel succeeds
        $this->actingAs($otherMitra)
            ->patch(route('mitra.bookings.cancel', $newBooking))
            ->assertStatus(403);

        $this->actingAs($hendraUser)
            ->patch(route('mitra.bookings.cancel', $newBooking))
            ->assertSessionHas('success');
        $this->assertEquals('dibatalkan', $newBooking->fresh()->status);

        // 3. Logging daily LPG 3 Kg resale exceeding remaining stock (2 remaining) rejected; qty 1 succeeds
        $this->actingAs($hendraUser)->post(route('mitra.reseller-sales.store'), [
            'sale_date' => now()->toDateString(),
            'quantity_sold' => 5,
        ])->assertSessionHas('error');

        $this->actingAs($hendraUser)->post(route('mitra.reseller-sales.store'), [
            'sale_date' => now()->toDateString(),
            'quantity_sold' => 1,
            'selling_price' => 22000,
            'notes' => 'Jual ke tetangga warung',
        ])->assertSessionHas('success');

        $createdSale = ResellerSale::where('customer_id', $hendraUser->customer_id)
            ->where('notes', 'Jual ke tetangga warung')
            ->firstOrFail();

        // 4. Completing seeded pending LPG 3 Kg booking (qty 3) deducts Pangkalan stock and creates Transaction (Rp 19.000/Tbg)
        $seededPending = ProductBooking::where('customer_id', $hendraUser->customer_id)
            ->where('status', 'pending')
            ->firstOrFail();
        $invBefore = Inventory::current()->filled_stock;

        $this->actingAs($admin)->patch(route('bookings.update-status', $seededPending), [
            'status' => 'selesai',
            'admin_notes' => 'Diambil Mitra di pangkalan',
        ])->assertSessionHas('success');

        $this->assertEquals('selesai', $seededPending->fresh()->status);
        $this->assertEquals($invBefore - 3, Inventory::current()->filled_stock);

        $generatedTx = Transaction::where('booking_id', $seededPending->id)->firstOrFail();
        $this->assertEquals(57000, (float) $generatedTx->total_amount);

        // 5. Date filter & 7-day auto-reset on Mitra dashboard
        $todayStr = now()->toDateString();
        $this->actingAs($hendraUser)->get(route('mitra.dashboard', [
            'start_date' => $todayStr,
            'end_date' => $todayStr,
        ]))->assertStatus(200)->assertSee($generatedTx->invoice_number);

        $lpg3 = Product::where('code', 'LPG-3KG')->firstOrFail();
        Transaction::create([
            'invoice_number' => 'MAP-OLD-MITRA-01',
            'customer_id' => $hendraUser->customer_id,
            'user_id' => $admin->id,
            'product_id' => $lpg3->id,
            'transaction_date' => now()->subDays(9),
            'filled_cylinders_out' => 2,
            'empty_cylinders_in' => 2,
            'unit_price' => 19000,
            'hpp_per_unit' => 16000,
            'total_amount' => 38000,
            'paid_amount' => 38000,
            'payment_method' => 'tunai',
            'subsidy_verified' => true,
            'notes' => 'Pembelian > 7 hari lalu',
        ]);

        // Default 7-day dashboard auto-excludes day-9 tx; selecting day-9 explicitly shows it; 15-day span clamps to 7 days
        $this->actingAs($hendraUser)->get(route('mitra.dashboard'))
            ->assertDontSee('MAP-OLD-MITRA-01');

        $oldDateStr = now()->subDays(9)->toDateString();
        $this->actingAs($hendraUser)->get(route('mitra.dashboard', [
            'start_date' => $oldDateStr,
            'end_date' => $oldDateStr,
        ]))->assertSee('MAP-OLD-MITRA-01');

        $this->actingAs($hendraUser)->get(route('mitra.dashboard', [
            'start_date' => now()->subDays(15)->toDateString(),
            'end_date' => $todayStr,
        ]))->assertDontSee('MAP-OLD-MITRA-01');

        // 6. Mitra receipt PDF access & cross-customer 403 guard
        $otherTx = Transaction::where('customer_id', '!=', $hendraUser->customer_id)->firstOrFail();
        $this->actingAs($hendraUser)->get(route('transactions.receipt.pdf', $generatedTx))->assertStatus(200);
        $this->actingAs($hendraUser)->get(route('transactions.receipt.pdf', $otherTx))->assertStatus(403);

        // 7. Mitra profile page updates phone & address
        $profilePage = $this->actingAs($hendraUser)->get(route('profile.index'));
        $profilePage->assertStatus(200);
        $profilePage->assertSee('Pengaturan Profil &amp; Keamanan Akun Mitra LPG 3 Kg', false);
        $profilePage->assertDontSee('Nama Pangkalan Resmi');

        $this->actingAs($hendraUser)->put(route('profile.update'), [
            'name' => 'Hendra Wijaya (Warung Nasi Barokah)',
            'phone' => '081388009999',
            'address' => 'Jl. Pajajaran No. 20 RT 004/RW 002, Pamulang',
        ])->assertSessionHas('success');

        $this->assertEquals('Jl. Pajajaran No. 20 RT 004/RW 002, Pamulang', $hendraUser->customer->fresh()->address);

        // Cleanup sale delete check
        $this->actingAs($hendraUser)
            ->delete(route('mitra.reseller-sales.destroy', $createdSale))
            ->assertSessionHas('success');
    }

    public function test_admin_pos_notifications_pesanan_menu_lpg_pricing_and_privacy(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $pemilik = User::where('username', 'aziz')->firstOrFail();
        $siti = Customer::where('nik', '3674061504850001')->firstOrFail();
        $hendra = Customer::where('nik', '3674062208790002')->firstOrFail();

        // 1. POS shows incoming pending booking notification banner, link to /pesanan, and NO multi-product selector
        $posRes = $this->actingAs($admin)->get(route('transactions.pos'));
        $posRes->assertStatus(200);
        $posRes->assertSee('Pesanan Masuk Menunggu Konfirmasi');
        $posRes->assertSee('Buka Pesanan Masuk');
        $posRes->assertSee(route('bookings.index'), false);
        $posRes->assertDontSee('Bright Gas');
        $posRes->assertDontSee('Air Mineral Galon');
        $posRes->assertDontSee('Pilih Tipe Produk');

        // 2. Dedicated /pesanan menu renders bookings for Admin & Pemilik and allows approval + closed status filter
        $bookingsRes = $this->actingAs($admin)->get(route('bookings.index'));
        $bookingsRes->assertStatus(200);
        $bookingsRes->assertSee('PESANAN MASUK &amp; BOOKING MITRA', false);
        $bookingsRes->assertSee('Menunggu Konfirmasi');
        $bookingsRes->assertSee('Setujui');

        $this->actingAs($admin)->get(route('bookings.index', ['status' => 'closed']))->assertStatus(200);

        $pendingBooking = ProductBooking::where('status', 'pending')->firstOrFail();
        $this->actingAs($admin)->patch(route('bookings.update-status', $pendingBooking), [
            'status' => 'disetujui',
            'admin_notes' => 'Siap diambil di pangkalan',
        ])->assertSessionHas('success');
        $this->assertEquals('disetujui', $pendingBooking->fresh()->status);

        // 3. POS applies Rumah Tangga (Rp 20.000) vs Mitra (Rp 19.000) pricing and enforces Mitra 10/hari limit
        $this->actingAs($admin)->post(route('transactions.store'), [
            'customer_id' => $siti->id,
            'filled_cylinders_out' => 1,
            'empty_cylinders_in' => 1,
            'payment_method' => 'tunai',
            'paid_amount' => 20000,
        ])->assertRedirect(route('transactions.pos'))->assertSessionHas('success');

        $sitiLpgTx = Transaction::where('customer_id', $siti->id)->orderByDesc('id')->firstOrFail();
        $this->assertEquals(20000, (float) $sitiLpgTx->unit_price);

        $this->actingAs($admin)->post(route('transactions.store'), [
            'customer_id' => $hendra->id,
            'filled_cylinders_out' => 10,
            'empty_cylinders_in' => 10,
            'payment_method' => 'tunai',
            'paid_amount' => 190000,
        ])->assertRedirect(route('transactions.pos'))->assertSessionHas('success');

        $hendraLpgTx = Transaction::where('customer_id', $hendra->id)->orderByDesc('id')->firstOrFail();
        $this->assertEquals(19000, (float) $hendraLpgTx->unit_price);

        // Immediately check POS recent history & /laporan sync show the newest transaction first, and /laporan?category=mitra filters accurately
        $this->actingAs($admin)->get(route('transactions.pos'))
            ->assertStatus(200)
            ->assertSeeInOrder([$hendraLpgTx->invoice_number, $sitiLpgTx->invoice_number]);

        $this->actingAs($admin)->get(route('transactions.index'))
            ->assertStatus(200)
            ->assertSeeInOrder([$hendraLpgTx->invoice_number, $sitiLpgTx->invoice_number]);

        $this->actingAs($admin)->get(route('transactions.index', ['category' => 'mitra']))
            ->assertStatus(200)
            ->assertSee($hendraLpgTx->invoice_number)
            ->assertDontSee($sitiLpgTx->invoice_number);

        // Attempting 11th cylinder on the same day for Mitra (> 10/hari) triggers quota_alert
        $this->actingAs($admin)->post(route('transactions.store'), [
            'customer_id' => $hendra->id,
            'filled_cylinders_out' => 1,
            'empty_cylinders_in' => 1,
            'payment_method' => 'tunai',
            'paid_amount' => 19000,
        ])->assertSessionHas('quota_alert');

        // 4. Financial privacy & separated Atur Stok vs Biaya Operasional menu
        $adminLaporan = $this->actingAs($admin)->get(route('transactions.index'));
        $adminLaporan->assertStatus(200);
        $adminLaporan->assertDontSee('Laba Bersih Periode');
        $adminLaporan->assertDontSee('HPP Tebus Agen');

        $pemilikLaporan = $this->actingAs($pemilik)->get(route('transactions.index'));
        $pemilikLaporan->assertStatus(200);
        $pemilikLaporan->assertSee('Laba Bersih Periode');
        $pemilikLaporan->assertSee('HPP Tebus Agen');

        // Atur Stok no longer contains Biaya Operasional table/module
        $adminInventory = $this->actingAs($admin)->get(route('inventory.index'));
        $adminInventory->assertStatus(200);
        $adminInventory->assertDontSee('Kelola Stok Produk Non-Subsidi');
        $adminInventory->assertDontSee('Tabel &amp; Pencatatan Biaya Operasional', false);
        $adminInventory->assertDontSee('HPP Agen:');

        $pemilikInventory = $this->actingAs($pemilik)->get(route('inventory.index'));
        $pemilikInventory->assertStatus(200);
        $pemilikInventory->assertDontSee('Tabel &amp; Pencatatan Biaya Operasional', false);
        $pemilikInventory->assertDontSee('Kelola Stok Produk Non-Subsidi');

        // Dedicated /pengeluaran menu shows expense table to both Admin and Pemilik, while Laba Bersih & Delete stay Pemilik-only
        $adminExpenses = $this->actingAs($admin)->get(route('expenses.index'));
        $adminExpenses->assertStatus(200);
        $adminExpenses->assertSee('BIAYA OPERASIONAL PANGKALAN');
        $adminExpenses->assertSee('Tabel &amp; Pencatatan Biaya Operasional', false);
        $adminExpenses->assertSee('Gaji Mingguan Karyawan - Bang Salman');
        $adminExpenses->assertDontSee('Rumus Otomatis Laba Bersih');

        $pemilikExpenses = $this->actingAs($pemilik)->get(route('expenses.index'));
        $pemilikExpenses->assertStatus(200);
        $pemilikExpenses->assertSee('Rumus Otomatis Laba Bersih');
        $pemilikExpenses->assertSee('Gaji Mingguan Karyawan - Bang Salman');

        // Admin can record a new operational expense
        $this->actingAs($admin)->post(route('expenses.store'), [
            'expense_date' => now()->toDateString(),
            'category' => 'operasional',
            'expense_name' => 'Pembelian Segel Karet Valve',
            'amount' => 45000,
            'notes' => 'Cadangan segel tabung LPG 3 Kg',
        ])->assertSessionHas('success');

        $newExpense = Expense::where('expense_name', 'Pembelian Segel Karet Valve')->firstOrFail();

        // Admin cannot delete expenses (redirected to POS); Pemilik can delete
        $this->actingAs($admin)->delete(route('expenses.destroy', $newExpense))
            ->assertRedirect(route('transactions.pos'));
        $this->actingAs($pemilik)->delete(route('expenses.destroy', $newExpense))
            ->assertSessionHas('success');

        // 5. Pemilik-only Customer Delete action (also deletes linked Mitra User) + Mitra Excel export + Zero-Quota hint on Mitra dashboard
        $this->actingAs($admin)->get(route('customers.index'))
            ->assertStatus(200)
            ->assertDontSee('Hapus data ');
        $this->actingAs($pemilik)->get(route('customers.index'))
            ->assertStatus(200)
            ->assertSee('Hapus data ');
        $this->actingAs($pemilik)->get(route('transactions.export.excel', ['category' => 'mitra']))
            ->assertStatus(200);

        // Hendra now used 10/10 quota today -> Mitra dashboard displays clear daily-quota reset note
        $hendraUser = User::where('username', 'hendra')->firstOrFail();
        $this->actingAs($hendraUser)->get(route('mitra.dashboard'))
            ->assertStatus(200)
            ->assertSee('Reset otomatis besok pukul 00:00 WIB.');

        // Deleting a Mitra Customer via Pemilik removes both Customer and linked Mitra User
        $tempMitraCustomer = Customer::create([
            'nik' => '3674069911223344',
            'name' => 'Mitra Sementara',
            'address' => 'Pamulang',
            'category' => 'rumah_tangga',
            'registration_type' => 'admin_reseller',
            'can_resell' => true,
            'weekly_quota' => 10,
            'verification_status' => 'terverifikasi',
        ]);
        $tempMitraUser = User::create([
            'name' => 'Mitra Sementara',
            'username' => 'mitra_temp',
            'password' => Hash::make('password123'),
            'role' => 'mitra',
            'pangkalan_name' => 'PANGKALAN AZIZ BAROKAH',
            'customer_id' => $tempMitraCustomer->id,
        ]);

        $this->actingAs($pemilik)->delete(route('customers.destroy', $tempMitraCustomer))
            ->assertSessionHas('success');
        $this->assertNull(Customer::find($tempMitraCustomer->id));
        $this->assertNull(User::find($tempMitraUser->id));
    }
}
