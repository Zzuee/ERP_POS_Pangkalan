@extends('layouts.map')

@section('title', 'Profil Saya & Pengaturan Pangkalan - Pangkalan Aziz Barokah')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    <div class="map-status-banner rounded-2xl p-5 text-white flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white text-[#3D550C] flex items-center justify-center font-black text-xl shadow-sm">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <h1 class="text-lg font-extrabold">{{ $user->name }}</h1>
                @if($user->isMitra())
                    <p class="text-xs text-lime-100">
                        Status Akun: <strong class="uppercase">Mitra LPG 3 Kg</strong>
                        &bull; {{ $user->pangkalan_name }}
                    </p>
                @else
                    <p class="text-xs text-lime-100">{{ $user->pangkalan_name }} &bull; Peran: <strong class="uppercase">{{ $user->role }}</strong></p>
                @endif
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm touch-target">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                <span>Keluar Sesi</span>
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#C5D6B8] p-5 shadow-sm space-y-4">
        <h2 class="text-base font-extrabold text-[#1F2937] border-b border-gray-100 pb-3">
            {{ $user->isMitra() ? 'Pengaturan Profil & Keamanan Akun Mitra LPG 3 Kg' : 'Pengaturan Profil & Keamanan Akun M.A.P' }}
        </h2>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">
                        {{ $user->isMitra() ? 'Nama Lengkap / Usaha Mitra *' : 'Nama Pengguna / Operator *' }}
                    </label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm font-semibold focus:border-[#3D550C] outline-none touch-target">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Username Login</label>
                    <input type="text" value="{{ $user->username }}" readonly
                        class="w-full rounded-xl border border-gray-200 bg-gray-100 px-3.5 py-2.5 text-sm font-mono text-gray-500 touch-target">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if($user->isMitra())
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">NIK KTP Terdaftar</label>
                    <input type="text" value="{{ $user->customer->nik ?? '-' }}" readonly
                        class="w-full rounded-xl border border-gray-200 bg-gray-100 px-3.5 py-2.5 text-sm font-mono text-gray-500 touch-target">
                </div>
                @else
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pangkalan Resmi</label>
                    <input type="text" name="pangkalan_name" value="{{ old('pangkalan_name', $user->pangkalan_name) }}"
                        {{ $user->isPemilik() ? '' : 'readonly' }}
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm font-bold {{ $user->isPemilik() ? 'bg-white' : 'bg-gray-100 text-gray-500' }} outline-none touch-target">
                </div>
                @endif
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none touch-target">
                </div>
            </div>

            @if($user->isMitra() && $user->customer)
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="2"
                    class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#3D550C] outline-none">{{ old('address', $user->customer->address) }}</textarea>
            </div>
            @endif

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
@endsection
