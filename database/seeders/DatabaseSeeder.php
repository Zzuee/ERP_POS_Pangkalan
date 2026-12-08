<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductBooking;
use App\Models\ResellerSale;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (Pemilik & Admin)
        $pemilik = User::updateOrCreate(
            ['username' => 'aziz'],
            [
                'name' => 'Bapak H. Aziz',
                'email' => 'aziz@pangkalanbarokah.id',
                'password' => Hash::make('password123'),
                'role' => 'pemilik',
                'phone' => '081288994411',
                'pangkalan_name' => 'PANGKALAN AZIZ BAROKAH',
                'customer_id' => null,
            ]
        );

        User::where('username', 'kasir')->delete();

        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Bang Salman (Admin)',
                'email' => 'admin@pangkalanbarokah.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '085711223344',
                'pangkalan_name' => 'PANGKALAN AZIZ BAROKAH',
                'customer_id' => null,
            ]
        );

        // 2. Seed Customers (Acuan File "Logbook_januari_tanpa_password")
        $customersData = [
            [
                'nik' => '3674061504850001',
                'no_kk' => '3674060101120001',
                'name' => 'Hj. Siti Aminah',
                'address' => 'Jl. Surya Kencana RT 002/RW 004, Pamulang Barat, Tangerang Selatan',
                'category' => 'rumah_tangga',
                'weekly_quota' => 2,
                'verification_status' => 'terverifikasi',
                'phone' => '081210002001',
                'notes' => 'Warga Tetap RT 002 - Subsidi Tepat Terverifikasi',
            ],
            [
                'nik' => '3674062208790002',
                'no_kk' => '3674060101120002',
                'name' => 'Hendra Wijaya (Warung Nasi Barokah)',
                'address' => 'Jl. Pajajaran No. 18 RT 004/RW 002, Pamulang, Tangerang Selatan',
                'category' => 'usaha_mikro',
                'weekly_quota' => 10,
                'verification_status' => 'terverifikasi',
                'phone' => '081388009911',
                'notes' => 'Mitra Resmi Pangkalan - Kuota 10 Tabung/Hari',
            ],
            [
                'nik' => '3674061102900003',
                'no_kk' => '3674060101120003',
                'name' => 'Budi Santoso',
                'address' => 'Gg. Masjid Al-Ikhlas RT 001/RW 003, Pondok Benda, Pamulang',
                'category' => 'rumah_tangga',
                'weekly_quota' => 2,
                'verification_status' => 'terverifikasi',
                'phone' => '085677889900',
                'notes' => 'Kuota Minggu Ini Sudah Penuh (2/2 Tabung)',
            ],
            [
                'nik' => '3674060509820004',
                'no_kk' => '3674060101120004',
                'name' => 'Ibu Ratna Sari (Pecel Lele Lamongan)',
                'address' => 'Jl. Siliwangi Raya No. 45 RT 005/RW 001, Pamulang',
                'category' => 'usaha_mikro',
                'weekly_quota' => 15,
                'verification_status' => 'terverifikasi',
                'phone' => '081299887766',
                'notes' => 'UMKM Kuliner Malam',
            ],
            [
                'nik' => '3674061911880005',
                'no_kk' => '3674060101120005',
                'name' => 'Ahmad Fauzi',
                'address' => 'Perum Griya Pamulang Asri Blok B2/14 RT 006/RW 008',
                'category' => 'rumah_tangga',
                'weekly_quota' => 2,
                'verification_status' => 'terverifikasi',
                'phone' => '087811223355',
                'notes' => 'Warga Rumah Tangga Subsidi',
            ],
            [
                'nik' => '3674062803750006',
                'no_kk' => '3674060101120006',
                'name' => 'Pak Dedi Kusnandar (Gorengan & Kopi)',
                'address' => 'Jl. Benda Raya RT 003/RW 005, Pamulang, Tangerang Selatan',
                'category' => 'usaha_mikro',
                'weekly_quota' => 15,
                'verification_status' => 'terverifikasi',
                'phone' => '081900112233',
                'notes' => 'Usaha Mikro Gorengan - Kuota 15 Tabung/Minggu',
            ],
            [
                'nik' => '3674060307910007',
                'no_kk' => '3674060101120007',
                'name' => 'Dewi Lestari',
                'address' => 'Jl. Kemuning IV RT 003/RW 006, Pamulang Barat',
                'category' => 'rumah_tangga',
                'weekly_quota' => 2,
                'verification_status' => 'terverifikasi',
                'phone' => '081234567801',
                'notes' => 'Konsumen Rumah Tangga',
            ],
            [
                'nik' => '3674061412840008',
                'no_kk' => '3674060101120008',
                'name' => 'M. Ridwan Kamiludin',
                'address' => 'Jl. Pinang Raya RT 007/RW 002, Pamulang Timur',
                'category' => 'rumah_tangga',
                'weekly_quota' => 2,
                'verification_status' => 'terverifikasi',
                'phone' => '081355667788',
                'notes' => 'Konsumen Rumah Tangga',
            ],
            [
                'nik' => '3674062506800009',
                'no_kk' => '3674060101120009',
                'name' => 'Sri Wahyuni (Bakso & Mie Ayam Solo)',
                'address' => 'Jl. Witana Harja RT 002/RW 007, Pamulang, Tangerang Selatan',
                'category' => 'usaha_mikro',
                'weekly_quota' => 15,
                'verification_status' => 'terverifikasi',
                'phone' => '085211447788',
                'notes' => 'UMKM Bakso & Mie Ayam',
            ],
            [
                'nik' => '3674060910930010',
                'no_kk' => '3674060101120010',
                'name' => 'Agus Setiawan',
                'address' => 'Kp. Bulak RT 004/RW 009, Pondok Benda, Pamulang',
                'category' => 'rumah_tangga',
                'weekly_quota' => 2,
                'verification_status' => 'terverifikasi',
                'phone' => '081566778899',
                'notes' => 'Konsumen Rumah Tangga',
            ],
            [
                'nik' => '3674061708860011',
                'no_kk' => '3674060101120011',
                'name' => 'Nurhayati (Kue Basah & Catering Subuh)',
                'address' => 'Jl. Cabe Raya RT 001/RW 004, Pondok Cabe, Pamulang',
                'category' => 'usaha_mikro',
                'weekly_quota' => 15,
                'verification_status' => 'terverifikasi',
                'phone' => '081244556677',
                'notes' => 'UMKM Kue Tradisional',
            ],
            [
                'nik' => '3674063001780012',
                'no_kk' => '3674060101120012',
                'name' => 'H. Umar Bakri',
                'address' => 'Jl. Surya Kencana No. 12 RT 002/RW 004, Pamulang',
                'category' => 'rumah_tangga',
                'weekly_quota' => 2,
                'verification_status' => 'terverifikasi',
                'phone' => '081122334455',
                'notes' => 'Mitra Armada & Warga RT 002',
            ],
        ];

        $customers = [];
        foreach ($customersData as $cData) {
            $isMitra = $cData['nik'] === '3674062208790002';
            $cData['registration_type'] = $isMitra ? 'admin_reseller' : 'mandiri';
            $cData['can_resell'] = $isMitra;

            $customers[] = Customer::updateOrCreate(['nik' => $cData['nik']], $cData);
        }

        // Seed Akun Login Mitra LPG 3 Kg (Dibuat oleh Admin Pangkalan; hapus akun lama 'siti')
        User::where('username', 'siti')->delete();

        $mitraUser = User::updateOrCreate(
            ['username' => 'hendra'],
            [
                'name' => $customers[1]->name,
                'email' => 'hendra@mitra.id',
                'password' => Hash::make('password123'),
                'role' => 'mitra',
                'phone' => $customers[1]->phone,
                'pangkalan_name' => 'PANGKALAN AZIZ BAROKAH',
                'customer_id' => $customers[1]->id,
            ]
        );

        // 3. Seed Inventory History & Current MAP Status Banner (137 Tabung Isi | 45 Kosong | 2 Rusak, Rp 19.000)
        Inventory::query()->delete();

        Inventory::create([
            'date' => now()->subDays(7)->toDateString(),
            'filled_stock' => 160,
            'empty_stock' => 22,
            'damaged_stock' => 2,
            'unit_price' => 19000,
            'hpp_price' => 16000,
            'do_incoming' => 180,
            'do_reference' => 'DO-PTM/2026/01/014',
            'notes' => 'Kedatangan DO Mingguan Agen PT Pertamina Patra Niaga (180 Tabung)',
        ]);

        Inventory::create([
            'date' => now()->toDateString(),
            'filled_stock' => 137,
            'empty_stock' => 45,
            'damaged_stock' => 2,
            'unit_price' => 19000,
            'hpp_price' => 16000,
            'do_incoming' => 200,
            'do_reference' => 'DO-PTM/2026/01/021',
            'notes' => 'Saldo Aktual Pangkalan Aziz Barokah (137 Isi | 45 Kosong | 2 Bocor/Afkir)',
        ]);

        // 4. Bersihkan data turunan sebelum menyusun transaksi, booking, dan produk murni LPG 3 Kg
        ResellerSale::query()->delete();
        ProductBooking::query()->delete();
        Transaction::query()->delete();

        // Katalog murni 1 produk: LPG 3 Kg (Bersubsidi)
        Product::where('code', '!=', 'LPG-3KG')->delete();
        $lpgProduct = Product::updateOrCreate(
            ['code' => 'LPG-3KG'],
            [
                'name' => 'LPG 3 Kg (Bersubsidi)',
                'type' => 'subsidi',
                'unit' => 'tabung',
                'price' => 19000,
                'stock' => 137,
                'is_subsidized' => true,
                'max_retail_qty' => 2,
                'max_reseller_qty' => 15,
                'description' => 'Tabung gas bersubsidi HET Rp 19.000 untuk Mitra dan Rp 20.000 untuk Rumah Tangga (kuota mingguan berlaku).',
                'is_active' => true,
            ]
        );

        $sampleTransactions = [
            // 6 days ago
            ['cust_idx' => 6, 'days_ago' => 6, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Logbook Harian - Terverifikasi MAP'],
            ['cust_idx' => 7, 'days_ago' => 6, 'qty' => 2, 'method' => 'tunai', 'notes' => 'Logbook Harian - Terverifikasi MAP'],
            ['cust_idx' => 8, 'days_ago' => 6, 'qty' => 3, 'method' => 'tunai', 'notes' => 'UMKM Bakso & Mie Ayam Solo'],
            ['cust_idx' => 9, 'days_ago' => 6, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Logbook Harian - Terverifikasi MAP'],

            // 5 days ago
            ['cust_idx' => 10, 'days_ago' => 5, 'qty' => 3, 'method' => 'tunai', 'notes' => 'UMKM Kue Tradisional'],
            ['cust_idx' => 11, 'days_ago' => 5, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Logbook Harian - Terverifikasi MAP'],
            ['cust_idx' => 5, 'days_ago' => 5, 'qty' => 3, 'method' => 'tunai', 'notes' => 'Tahap 1 UMKM Gorengan Pak Dedi'],

            // 4 days ago
            ['cust_idx' => 1, 'days_ago' => 4, 'qty' => 2, 'method' => 'tunai', 'notes' => 'Warung Nasi Barokah'],
            ['cust_idx' => 3, 'days_ago' => 4, 'qty' => 2, 'method' => 'tunai', 'notes' => 'UMKM Pecel Lele Lamongan'],
            ['cust_idx' => 4, 'days_ago' => 4, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Warga Griya Pamulang'],

            // 3 days ago
            ['cust_idx' => 2, 'days_ago' => 3, 'qty' => 2, 'method' => 'tunai', 'notes' => 'Budi Santoso - Jatah Mingguan Penuh (2/2)'],
            ['cust_idx' => 5, 'days_ago' => 3, 'qty' => 2, 'method' => 'casbon', 'notes' => 'Casbon/Piutang Warung Pak Dedi (Total 5/5 Tabung)'],
            ['cust_idx' => 6, 'days_ago' => 3, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Pembelian ke-2 minggu ini'],

            // 2 days ago
            ['cust_idx' => 8, 'days_ago' => 2, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Tambahan UMKM Bakso'],
            ['cust_idx' => 10, 'days_ago' => 2, 'qty' => 1, 'method' => 'casbon', 'notes' => 'Casbon Kue Basah Subuh (Bayar Sore)'],
            ['cust_idx' => 0, 'days_ago' => 2, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Hj. Siti Aminah (1/2 Tabung Minggu Ini)'],

            // 1 day ago (Yesterday)
            ['cust_idx' => 1, 'days_ago' => 1, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Warung Nasi Barokah (Restok Mitra)'],
            ['cust_idx' => 3, 'days_ago' => 1, 'qty' => 2, 'method' => 'tunai', 'notes' => 'Pecel Lele Lamongan (4/5 Tabung Minggu Ini)'],
            ['cust_idx' => 9, 'days_ago' => 1, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Agus Setiawan (2/2 Tabung Minggu Ini)'],

            // Today
            ['cust_idx' => 4, 'days_ago' => 0, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Transaksi Kasir Pagi - Terverifikasi'],
            ['cust_idx' => 11, 'days_ago' => 0, 'qty' => 1, 'method' => 'tunai', 'notes' => 'Transaksi Kasir Pagi - Terverifikasi'],
        ];

        $seq = 1;
        foreach ($sampleTransactions as $item) {
            if ($item['days_ago'] === 0) {
                $earliestToday = now()->copy()->startOfDay()->addMinutes(5);
                $candidate = now()->copy()->subMinutes(120 + ($seq * 15));
                $txDate = $candidate->lt($earliestToday) ? $earliestToday : $candidate;
            } else {
                $txDate = now()->subDays($item['days_ago'])->setTime(rand(8, 16), rand(0, 59));
            }
            $buyer = $customers[$item['cust_idx']];
            $qty = $item['qty'];
            $price = $buyer->isReseller() ? 19000 : 20000;
            $total = $qty * $price;

            Transaction::create([
                'invoice_number' => 'MAP-' . $txDate->format('Ymd') . '-' . str_pad((string) $seq++, 4, '0', STR_PAD_LEFT),
                'customer_id' => $buyer->id,
                'user_id' => $item['days_ago'] % 2 === 0 ? $admin->id : $pemilik->id,
                'product_id' => $lpgProduct->id,
                'transaction_date' => $txDate,
                'filled_cylinders_out' => $qty,
                'empty_cylinders_in' => $qty,
                'unit_price' => $price,
                'hpp_per_unit' => 16000,
                'total_amount' => $total,
                'paid_amount' => $item['method'] === 'casbon' ? 0 : $total,
                'payment_method' => $item['method'],
                'subsidy_verified' => true,
                'notes' => $item['notes'],
            ]);
        }

        // 5. Seed Expenses (Acuan File "Pangkalan Gas LPG & Air Galon")
        Expense::query()->delete();

        $expensesData = [
            [
                'expense_date' => now()->subDays(6)->toDateString(),
                'category' => 'gaji',
                'expense_name' => 'Gaji Mingguan Karyawan - Bang Salman',
                'amount' => 350000,
                'notes' => 'Honor jaga kasir & bongkar muat tabung DO',
            ],
            [
                'expense_date' => now()->subDays(6)->toDateString(),
                'category' => 'gaji',
                'expense_name' => 'Gaji Mingguan Karyawan - Bang Cilik',
                'amount' => 300000,
                'notes' => 'Honor angkut tabung LPG & pengantaran galon',
            ],
            [
                'expense_date' => now()->subDays(5)->toDateString(),
                'category' => 'sewa_armada',
                'expense_name' => 'Biaya Sewa Mobil Pick-Up - Pak Haji Umar',
                'amount' => 250000,
                'notes' => 'Sewa armada jemput tabung & distribusi warung',
            ],
            [
                'expense_date' => now()->subDays(4)->toDateString(),
                'category' => 'transport_bensin',
                'expense_name' => 'Bensin Mobil Pick-Up & Motor Roda Tiga',
                'amount' => 120000,
                'notes' => 'Pertalite operasional pengantaran gas & galon',
            ],
            [
                'expense_date' => now()->subDays(3)->toDateString(),
                'category' => 'transport_bensin',
                'expense_name' => 'Uang Jalan (UJ ke PT / Agen Pertamina)',
                'amount' => 75000,
                'notes' => 'Uang jalan sopir & kuli bongkar DO Agen',
            ],
            [
                'expense_date' => now()->subDays(2)->toDateString(),
                'category' => 'listrik',
                'expense_name' => 'Token Beban Listrik Pangkalan & Gudang',
                'amount' => 105000,
                'notes' => 'Pembelian token listrik PLN 100rb + admin',
            ],
            [
                'expense_date' => now()->subDays(1)->toDateString(),
                'category' => 'operasional',
                'expense_name' => 'Operasional Rumah Tangga / Warung & Konsumsi Bongkar',
                'amount' => 85000,
                'notes' => 'Kopi, air minum, segel karet valve cadangan, ATK buku nota',
            ],
            [
                'expense_date' => now()->toDateString(),
                'category' => 'operasional',
                'expense_name' => 'Alokasi Target Perlengkapan Usaha (Troli & Timbangan)',
                'amount' => 100000,
                'notes' => 'Penyisihan kas untuk target perlengkapan usaha pangkalan',
            ],
        ];

        foreach ($expensesData as $exp) {
            Expense::create($exp);
        }

        // 6. Seed Contoh Pesanan / Booking Mitra (Murni LPG 3 Kg, Rp 19.000/tabung)
        ProductBooking::create([
            'booking_code' => 'BKG-' . now()->format('Ymd') . '-0001',
            'customer_id' => $customers[1]->id,
            'user_id' => $mitraUser->id,
            'product_id' => $lpgProduct->id,
            'quantity' => 3,
            'unit_price' => 19000,
            'total_estimate' => 57000,
            'status' => 'pending',
            'notes' => 'Restok LPG 3 Kg untuk warung sore ini.',
        ]);

        // 7. Seed Contoh Penjualan Harian Mitra LPG 3 Kg (Hendra: dibeli 3 - terjual 1 = sisa 2 tabung -> Stok Menipis)
        ResellerSale::create([
            'customer_id' => $customers[1]->id,
            'user_id' => $mitraUser->id,
            'product_id' => $lpgProduct->id,
            'sale_date' => now()->toDateString(),
            'quantity_sold' => 1,
            'selling_price' => 22000,
            'notes' => 'Penjualan LPG 3 Kg ke warga sekitar warung',
        ]);
    }
}
