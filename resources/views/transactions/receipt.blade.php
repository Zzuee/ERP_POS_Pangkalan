<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->invoice_number }} - Pangkalan Aziz Barokah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-[#F4F6F0] min-h-screen py-8 px-4 flex flex-col items-center">

    <div class="no-print mb-4 flex items-center gap-2">
        <button onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-[#3D550C] text-white text-xs font-extrabold shadow hover:bg-[#445E1B]">
            Cetak Struk Sekarang
        </button>
        <a href="{{ route('transactions.receipt.pdf', $transaction) }}" class="px-4 py-2.5 rounded-xl bg-red-600 text-white text-xs font-extrabold shadow hover:bg-red-700">
            Unduh PDF
        </a>
        <a href="{{ route(auth()->user()->isMitra() ? auth()->user()->homeRouteName() : 'transactions.pos') }}" class="px-4 py-2.5 rounded-xl bg-white border border-gray-300 text-gray-700 text-xs font-bold">
            {{ auth()->user()->isMitra() ? 'Kembali ke Dashboard' : 'Kembali ke Kasir' }}
        </a>
    </div>

    <!-- Thermal Receipt Paper 80mm -->
    <div class="bg-white w-full max-w-xs rounded-xl border border-gray-300 p-5 shadow-md font-mono text-xs text-gray-900 space-y-3">
        <div class="text-center border-b border-dashed border-gray-400 pb-3">
            <div class="font-black text-sm tracking-wide">PANGKALAN AZIZ BAROKAH</div>
            <div class="text-[11px] font-bold text-[#3D550C]">SUBSIDI TEPAT LPG 3 KG - M.A.P</div>
            <div class="text-[10px] text-gray-600 mt-0.5">Jl. Surya Kencana Pamulang, Tangerang Selatan</div>
        </div>

        <div class="space-y-1 text-[11px] border-b border-dashed border-gray-400 pb-2.5">
            <div class="flex justify-between">
                <span>No. Nota:</span>
                <span class="font-bold">{{ $transaction->invoice_number }}</span>
            </div>
            <div class="flex justify-between">
                <span>Tanggal:</span>
                <span>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kasir:</span>
                <span>{{ $transaction->user->name ?? 'Petugas Kasir' }}</span>
            </div>
        </div>

        <div class="space-y-1 text-[11px] border-b border-dashed border-gray-400 pb-2.5">
            <div class="flex justify-between">
                <span>Pembeli:</span>
                <span class="font-bold text-right">{{ $transaction->customer->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span>NIK KTP:</span>
                <span class="font-bold">{{ $transaction->customer->nik ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kategori:</span>
                <span>{{ $transaction->customer->category_label ?? 'Rumah Tangga' }}</span>
            </div>
        </div>

        <div class="space-y-1.5 text-[11px] border-b border-dashed border-gray-400 pb-2.5">
            <div class="font-bold">{{ $transaction->product_name }}</div>
            <div class="flex justify-between">
                <span>{{ $transaction->filled_cylinders_out }} {{ ucfirst($transaction->product_unit) }} x Rp {{ number_format($transaction->unit_price, 0, ',', '.') }}</span>
                <span class="font-bold">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            @if($transaction->empty_cylinders_in > 0 || $transaction->subsidy_verified)
            <div class="flex justify-between text-[10px] text-gray-600">
                <span>Tabung Kosong Diterima:</span>
                <span>{{ $transaction->empty_cylinders_in }} Tabung</span>
            </div>
            @endif
        </div>

        <div class="space-y-1 text-xs font-bold">
            <div class="flex justify-between text-sm">
                <span>TOTAL BAYAR</span>
                <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-[11px]">
                <span>Metode Bayar:</span>
                <span class="uppercase">{{ $transaction->payment_method }}</span>
            </div>
            <div class="flex justify-between text-[11px]">
                <span>Uang Diterima:</span>
                <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-[11px]">
                <span>Kembalian:</span>
                <span>Rp {{ number_format(max(0, $transaction->paid_amount - $transaction->total_amount), 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center border-t border-dashed border-gray-400 pt-3 text-[10px] text-gray-600 space-y-0.5">
            <div class="font-bold text-gray-800">TERVERIFIKASI SUBSIDI TEPAT LPG</div>
            <div>Terima kasih atas kunjungan Anda.</div>
            <div>Simpan struk ini sebagai bukti transaksi sah.</div>
        </div>
    </div>

</body>
</html>
