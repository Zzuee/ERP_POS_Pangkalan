@extends('layouts.map')

@section('title', 'Pesanan Masuk & Booking Mitra - Pangkalan Aziz Barokah')

@section('content')
<div class="space-y-5">

    <!-- Header -->
    <div class="px-0.5 py-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-[#1b5e20]">PESANAN MASUK &amp; BOOKING MITRA</h1>
            <p class="text-xs font-semibold text-[#1b5e20] mt-0.5">
                Konfirmasi pengajuan pesanan LPG 3 Kg dari akun <strong>Mitra Pangkalan</strong>. Menandai <strong>Selesai</strong> otomatis memotong stok &amp; mencatat transaksi.
            </p>
        </div>

        <a href="{{ route('transactions.pos') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1b5e20] hover:bg-[#144718] text-white text-xs font-extrabold shadow-sm transition touch-target">
            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            <span>Kembali ke Kasir (POS)</span>
        </a>
    </div>

    <!-- 4 Kartu Ringkasan Status Pesanan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <a href="{{ route('bookings.index', ['status' => 'pending']) }}"
            class="bg-white rounded-2xl border {{ $statusFilter === 'pending' ? 'border-amber-500 ring-2 ring-amber-200' : 'border-slate-200' }} p-4 shadow-sm hover:border-amber-400 transition">
            <div class="text-[11px] font-bold text-amber-700 uppercase">Menunggu Konfirmasi</div>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $pendingCount }}</div>
            <div class="text-[11px] text-slate-500">Perlu segera ditindaklanjuti</div>
        </a>

        <a href="{{ route('bookings.index', ['status' => 'disetujui']) }}"
            class="bg-white rounded-2xl border {{ $statusFilter === 'disetujui' ? 'border-blue-500 ring-2 ring-blue-200' : 'border-slate-200' }} p-4 shadow-sm hover:border-blue-400 transition">
            <div class="text-[11px] font-bold text-blue-700 uppercase">Disetujui / Siap Diambil</div>
            <div class="text-2xl font-black text-blue-700 mt-1">{{ $approvedCount }}</div>
            <div class="text-[11px] text-slate-500">Menunggu serah terima &amp; bayar</div>
        </a>

        <a href="{{ route('bookings.index', ['status' => 'selesai']) }}"
            class="bg-white rounded-2xl border {{ $statusFilter === 'selesai' ? 'border-emerald-500 ring-2 ring-emerald-200' : 'border-slate-200' }} p-4 shadow-sm hover:border-emerald-400 transition">
            <div class="text-[11px] font-bold text-emerald-700 uppercase">Selesai Terrealisasi</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $completedCount }}</div>
            <div class="text-[11px] text-slate-500">Sudah masuk transaksi &amp; potong stok</div>
        </a>

        <a href="{{ route('bookings.index', ['status' => $statusFilter === 'closed' ? null : 'closed']) }}"
            class="bg-white rounded-2xl border {{ $statusFilter === 'closed' ? 'border-slate-500 ring-2 ring-slate-200' : 'border-slate-200' }} p-4 shadow-sm hover:border-slate-400 transition">
            <div class="text-[11px] font-bold text-slate-500 uppercase">Ditolak / Dibatalkan</div>
            <div class="text-2xl font-black text-slate-700 mt-1">{{ $closedCount }}</div>
            <div class="text-[11px] text-slate-500">{{ $statusFilter === 'closed' ? 'Klik untuk reset semua status' : 'Klik untuk filter ditolak/dibatalkan' }}</div>
        </a>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('bookings.index') }}" class="bg-white rounded-2xl border border-[#C5D6B8] p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1">Cari Kode Booking / Nama Mitra / NIK</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: BKG-... / Hendra / 3674..."
                    class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-xs font-semibold focus:border-[#1b5e20] outline-none touch-target">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Status Pesanan</label>
                <select name="status" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-xs font-semibold focus:border-[#1b5e20] outline-none touch-target">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected($statusFilter === 'pending')>Menunggu Konfirmasi</option>
                    <option value="disetujui" @selected($statusFilter === 'disetujui')>Disetujui</option>
                    <option value="selesai" @selected($statusFilter === 'selesai')>Selesai</option>
                    <option value="ditolak" @selected($statusFilter === 'ditolak')>Ditolak</option>
                    <option value="dibatalkan" @selected($statusFilter === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-[#1b5e20] hover:bg-[#144718] text-white font-extrabold py-2.5 px-3 text-xs transition touch-target">
                    Filter Pesanan
                </button>
                <a href="{{ route('bookings.index') }}" class="rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 px-3 text-xs flex items-center justify-center touch-target">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- Tabel Pesanan Masuk -->
    <div class="bg-white rounded-2xl border border-[#DDE6D5] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#1b5e20] text-white font-bold uppercase text-[11px]">
                        <th class="py-3 px-3">Kode &amp; Waktu</th>
                        <th class="py-3 px-3">Pemesan</th>
                        <th class="py-3 px-3">Produk &amp; Jumlah</th>
                        <th class="py-3 px-3 text-right">Estimasi Bayar</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3">Catatan &amp; Proses Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $bkg)
                    <tr class="hover:bg-[#F9FBF7] {{ $bkg->status === 'pending' ? 'bg-amber-50/40' : '' }}">
                        <td class="py-3 px-3 whitespace-nowrap">
                            <div class="font-mono font-extrabold text-slate-900">{{ $bkg->booking_code }}</div>
                            <div class="text-[11px] text-gray-500">{{ $bkg->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </td>
                        <td class="py-3 px-3">
                            <div class="font-bold text-slate-900">{{ $bkg->customer->name ?? '-' }}</div>
                            <div class="text-[11px] font-mono text-gray-500">NIK: {{ $bkg->customer->nik ?? '-' }}</div>
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-800">
                                Mitra LPG 3 Kg
                            </span>
                        </td>
                        <td class="py-3 px-3">
                            <div class="font-bold text-[#1b5e20]">{{ $bkg->product->name ?? '-' }}</div>
                            <div class="text-[11px] text-gray-700 font-semibold">
                                {{ $bkg->quantity }} {{ $bkg->product->unit ?? 'unit' }} &times; Rp {{ number_format($bkg->unit_price, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="py-3 px-3 text-right font-extrabold text-slate-900 whitespace-nowrap">
                            Rp {{ number_format($bkg->total_estimate, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $bkg->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($bkg->status === 'disetujui' ? 'bg-blue-100 text-blue-800' : ($bkg->status === 'ditolak' ? 'bg-red-100 text-red-800' : ($bkg->status === 'dibatalkan' ? 'bg-slate-200 text-slate-700' : 'bg-amber-100 text-amber-800'))) }}">
                                {{ $bkg->status }}
                            </span>
                        </td>
                        <td class="py-3 px-3 min-w-[260px]">
                            @if($bkg->notes)
                                <div class="text-[11px] text-slate-600 mb-1">Pesan pemesan: "{{ $bkg->notes }}"</div>
                            @endif

                            @if(in_array($bkg->status, ['pending', 'disetujui'], true))
                            <form method="POST" action="{{ route('bookings.update-status', $bkg) }}" class="space-y-1.5">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="admin_notes" value="{{ $bkg->admin_notes }}"
                                    placeholder="Catatan admin opsional (mis. siap diambil)..."
                                    class="w-full rounded-lg border border-slate-300 px-2.5 py-1 text-[11px] focus:border-[#1b5e20] outline-none">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if($bkg->status === 'pending')
                                        <button type="submit" name="status" value="disetujui"
                                            class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold">
                                            Setujui
                                        </button>
                                    @endif
                                    <button type="submit" name="status" value="selesai"
                                        class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
                                        Selesai &amp; Potong Stok
                                    </button>
                                    <button type="submit" name="status" value="ditolak"
                                        class="px-2.5 py-1 rounded-lg bg-red-100 hover:bg-red-600 text-red-700 hover:text-white font-bold">
                                        Tolak
                                    </button>
                                </div>
                            </form>
                            @else
                                <div class="text-[11px] text-slate-500">
                                    Diproses: <strong>{{ $bkg->handler->name ?? ($bkg->status === 'dibatalkan' ? 'Pelanggan' : 'Admin') }}</strong>
                                    @if($bkg->admin_notes)
                                        &bull; "{{ $bkg->admin_notes }}"
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-gray-400">Belum ada pesanan masuk pada filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
