<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Inventory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Menu 2: Daftarkan Pelanggan (Registrasi Cepat NIK 16 Digit)
     */
    public function create(): View
    {
        $inventory = Inventory::current();
        $recentCustomers = Customer::orderByDesc('id')->limit(6)->get();

        return view('customers.create', compact('inventory', 'recentCustomers'));
    }

    /**
     * Simpan Pelanggan Baru dari Form Registrasi NIK
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'nik' => preg_replace('/\D/', '', (string) $request->input('nik', '')),
            'no_kk' => $request->filled('no_kk') ? preg_replace('/\D/', '', (string) $request->input('no_kk')) : null,
            'account_username' => $request->filled('account_username')
                ? strtolower(trim((string) $request->input('account_username')))
                : null,
        ]);

        $validated = $request->validate([
            'nik' => ['required', 'digits:16', 'unique:customers,nik'],
            'no_kk' => ['nullable', 'digits:16'],
            'name' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'category' => ['required', 'in:rumah_tangga,usaha_mikro'],
            'weekly_quota' => ['nullable', 'integer', 'min:1', 'max:15'],
            'phone' => ['nullable', 'string', 'max:25'],
            'notes' => ['nullable', 'string', 'max:255'],
            'can_resell' => ['nullable', 'boolean'],
            'create_login_account' => ['nullable', 'boolean'],
            'account_username' => ['required_if:create_login_account,1', 'nullable', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'account_password' => ['required_if:create_login_account,1', 'nullable', 'string', 'min:6'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK wajib terdiri dari tepat 16 digit angka sesuai KTP.',
            'nik.unique' => 'NIK tersebut sudah terdaftar dalam database Subsidi Tepat Pangkalan.',
            'no_kk.digits' => 'Nomor KK harus terdiri dari 16 digit angka.',
            'account_username.required_if' => 'Username login wajib diisi jika membuatkan akun login Mitra.',
            'account_username.alpha_dash' => 'Username login Mitra tidak boleh mengandung spasi (hanya huruf, angka, - atau _).',
            'account_username.min' => 'Username login Mitra minimal terdiri dari 3 karakter.',
            'account_username.unique' => 'Username tersebut sudah digunakan, silakan pilih username lain.',
            'account_password.required_if' => 'Kata sandi awal wajib diisi jika membuatkan akun login Mitra.',
            'account_password.min' => 'Kata sandi awal minimal terdiri dari 6 karakter.',
        ]);

        $canResell = $request->boolean('can_resell');
        $createLoginAccount = $request->boolean('create_login_account')
            || ($canResell && ! empty($validated['account_username']));

        $category = $validated['category'];
        $defaultQuota = $canResell ? 10 : ($category === 'usaha_mikro' ? 15 : 2);
        $weeklyQuota = $validated['weekly_quota'] ?? $defaultQuota;
        if ($canResell) {
            $weeklyQuota = min(10, max(1, (int) $weeklyQuota));
        }

        $result = DB::transaction(function () use ($validated, $category, $weeklyQuota, $canResell, $createLoginAccount) {
            $customer = Customer::create([
                'nik' => $validated['nik'],
                'no_kk' => $validated['no_kk'] ?? null,
                'name' => $validated['name'],
                'address' => $validated['address'] ?? 'Pamulang, Tangerang Selatan',
                'category' => $category,
                'registration_type' => $canResell ? 'admin_reseller' : 'mandiri',
                'can_resell' => $canResell,
                'weekly_quota' => $weeklyQuota,
                'verification_status' => 'terverifikasi',
                'phone' => $validated['phone'] ?? null,
                'notes' => $validated['notes'] ?? ($canResell ? 'Mitra Resmi Pangkalan - Kuota 10 Tabung/Hari' : null),
            ]);

            $createdUser = null;
            if ($createLoginAccount && ! empty($validated['account_username'])) {
                $createdUser = User::create([
                    'name' => $customer->name,
                    'username' => strtolower(trim($validated['account_username'])),
                    'email' => null,
                    'password' => Hash::make($validated['account_password']),
                    'role' => 'mitra',
                    'phone' => $customer->phone,
                    'pangkalan_name' => 'PANGKALAN AZIZ BAROKAH',
                    'customer_id' => $customer->id,
                ]);
            }

            return [$customer, $createdUser];
        });

        /** @var Customer $customer */
        [$customer, $createdUser] = $result;

        $accountInfo = $createdUser
            ? " Akun login Mitra dibuat (Username: {$createdUser->username})."
            : '';

        if ($request->boolean('redirect_to_pos')) {
            return redirect()
                ->route('transactions.pos')
                ->with('success', "Pelanggan {$customer->name} (NIK: {$customer->nik}) berhasil didaftarkan dan siap bertransaksi.{$accountInfo}");
        }

        return redirect()
            ->route('customers.index')
            ->with('success', "Pelanggan {$customer->name} (NIK: {$customer->nik}) berhasil didaftarkan ke Subsidi Tepat LPG.{$accountInfo}");
    }

    /**
     * Quick Modal Add (AJAX / Alpine.js Fetch di halaman Kasir tanpa reload)
     */
    public function quickStoreApi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'digits:16', 'unique:customers,nik'],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:rumah_tangga,usaha_mikro'],
            'address' => ['nullable', 'string', 'max:500'],
            'no_kk' => ['nullable', 'digits:16'],
        ], [
            'nik.digits' => 'NIK harus tepat 16 digit angka.',
            'nik.unique' => 'NIK 16 digit ini sudah terdaftar.',
        ]);

        $quota = $validated['category'] === 'usaha_mikro' ? 15 : 2;

        $customer = Customer::create([
            'nik' => $validated['nik'],
            'no_kk' => $validated['no_kk'] ?? null,
            'name' => $validated['name'],
            'address' => $validated['address'] ?? 'Pamulang, Tangerang Selatan (Input Cepat Kasir)',
            'category' => $validated['category'],
            'weekly_quota' => $quota,
            'verification_status' => 'terverifikasi',
            'notes' => 'Registrasi Cepat (Quick Add) via Layar Kasir',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pelanggan baru berhasil didaftarkan secara instan!',
            'customer' => [
                'id' => $customer->id,
                'nik' => $customer->nik,
                'no_kk' => $customer->no_kk,
                'name' => $customer->name,
                'address' => $customer->address,
                'category' => $customer->category,
                'category_label' => $customer->category_label,
                'is_reseller' => $customer->isReseller(),
                'quota_period' => $customer->quota_period,
                'quota_period_label' => $customer->quota_period_label,
                'weekly_quota' => $quota,
                'used_quota' => 0,
                'used_7days' => 0,
                'remaining_quota' => $quota,
                'verification_status' => $customer->verification_status,
            ],
        ]);
    }

    /**
     * AJAX Search NIK (16 Digit) atau Nama Pelanggan untuk Kasir Cepat
     */
    public function searchApi(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));

        $query = Customer::query()->orderBy('name');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nik', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%")
                    ->orWhere('no_kk', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%");
            });
        }

        $results = $query->limit(15)->get()->map(function (Customer $c) {
            $used = $c->usedCurrentPeriodQuota();
            $max = $c->effective_quota;
            $remaining = $c->remainingCurrentPeriodQuota();

            return [
                'id' => $c->id,
                'nik' => $c->nik,
                'no_kk' => $c->no_kk,
                'name' => $c->name,
                'address' => $c->address,
                'category' => $c->category,
                'category_label' => $c->category_label,
                'is_reseller' => $c->isReseller(),
                'quota_period' => $c->quota_period,
                'quota_period_label' => $c->quota_period_label,
                'weekly_quota' => $max,
                'used_quota' => $used,
                'used_7days' => $used,
                'remaining_quota' => $remaining,
                'verification_status' => $c->verification_status,
            ];
        });

        return response()->json([
            'results' => $results,
        ]);
    }

    /**
     * Menu 5: Hak Data Pelanggan & Kuota Subsidi (Master Data & Monitoring Kuota 7 Hari)
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $status = $request->input('verification_status');

        $query = Customer::with('user')->withCount('transactions')->orderBy('name');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('no_kk', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($category === 'mitra') {
            $query->where('can_resell', true);
        } elseif ($category && in_array($category, ['rumah_tangga', 'usaha_mikro'], true)) {
            $query->where('can_resell', false)->where('category', $category);
        }

        if ($status && in_array($status, ['terverifikasi', 'pending', 'diblokir'], true)) {
            $query->where('verification_status', $status);
        }

        $customers = $query->paginate(12)->withQueryString();
        $inventory = Inventory::current();

        $totalCustomers = Customer::count();
        $totalMitra = Customer::where('can_resell', true)->count();
        $totalRumahTangga = Customer::where('can_resell', false)->where('category', 'rumah_tangga')->count();
        $totalUsahaMikro = Customer::where('can_resell', false)->where('category', 'usaha_mikro')->count();

        return view('customers.index', compact(
            'customers',
            'inventory',
            'search',
            'category',
            'status',
            'totalCustomers',
            'totalMitra',
            'totalRumahTangga',
            'totalUsahaMikro'
        ));
    }

    /**
     * Update Data Pelanggan / Kuota Subsidi / Status Verifikasi
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $request->merge([
            'nik' => preg_replace('/\D/', '', (string) $request->input('nik', '')),
            'no_kk' => $request->filled('no_kk') ? preg_replace('/\D/', '', (string) $request->input('no_kk')) : null,
            'account_username' => $request->filled('account_username')
                ? strtolower(trim((string) $request->input('account_username')))
                : null,
        ]);

        $validated = $request->validate([
            'nik' => ['required', 'digits:16', 'unique:customers,nik,' . $customer->id],
            'no_kk' => ['nullable', 'digits:16'],
            'name' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'category' => ['required', 'in:rumah_tangga,usaha_mikro'],
            'weekly_quota' => ['required', 'integer', 'min:1', 'max:15'],
            'verification_status' => ['required', 'in:terverifikasi,pending,diblokir'],
            'phone' => ['nullable', 'string', 'max:25'],
            'notes' => ['nullable', 'string', 'max:255'],
            'can_resell' => ['nullable', 'boolean'],
            'account_username' => ['nullable', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'account_password' => ['required_with:account_username', 'nullable', 'string', 'min:6'],
            'reset_password' => ['nullable', 'string', 'min:6'],
        ]);

        $canResell = $request->has('can_resell')
            ? $request->boolean('can_resell')
            : (bool) $customer->can_resell;

        $quotaValue = $canResell
            ? min(10, max(1, (int) $validated['weekly_quota']))
            : (int) $validated['weekly_quota'];

        $customer->update([
            'nik' => $validated['nik'],
            'no_kk' => $validated['no_kk'] ?? null,
            'name' => $validated['name'],
            'address' => $validated['address'] ?? $customer->address,
            'category' => $validated['category'],
            'weekly_quota' => $quotaValue,
            'verification_status' => $validated['verification_status'],
            'phone' => $validated['phone'] ?? $customer->phone,
            'notes' => $validated['notes'] ?? null,
            'can_resell' => $canResell,
            'registration_type' => $canResell ? 'admin_reseller' : 'mandiri',
        ]);

        if (! $customer->user && ! empty($validated['account_username'])) {
            User::create([
                'name' => $customer->name,
                'username' => strtolower(trim($validated['account_username'])),
                'email' => null,
                'password' => Hash::make($validated['account_password']),
                'role' => 'mitra',
                'phone' => $customer->phone,
                'pangkalan_name' => 'PANGKALAN AZIZ BAROKAH',
                'customer_id' => $customer->id,
            ]);
        } elseif ($customer->user) {
            $userUpdates = [
                'name' => $customer->name,
                'phone' => $customer->phone,
            ];
            if (! empty($validated['reset_password'])) {
                $userUpdates['password'] = Hash::make($validated['reset_password']);
            }
            $customer->user->update($userUpdates);
        }

        return back()->with('success', "Data pelanggan {$customer->name} (NIK: {$customer->nik}) berhasil diperbarui.");
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $name = $customer->name;

        DB::transaction(function () use ($customer) {
            if ($customer->user && $customer->user->isMitra()) {
                $customer->user->delete();
            }

            $customer->delete();
        });

        return back()->with('success', "Data pelanggan {$name} berhasil dihapus.");
    }
}
