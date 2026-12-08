<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Logbook Penyaluran LPG 3 Kg - Pangkalan Aziz Barokah</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #1F2937; }
        .header { border-bottom: 2px solid #3D550C; padding-bottom: 8px; margin-bottom: 12px; }
        .title { font-size: 15px; font-weight: bold; color: #3D550C; }
        .subtitle { font-size: 11px; font-weight: bold; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background-color: #3D550C; color: #FFFFFF; padding: 6px; font-size: 9px; text-align: left; border: 1px solid #3D550C; }
        td { padding: 5px 6px; border: 1px solid #CBD5E1; font-size: 9px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .summary-box { margin-top: 12px; background: #EBF1E5; padding: 8px; border: 1px solid #C5D6B8; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LOGBOOK PENYALURAN LPG TABUNG 3 KG BERSUBSIDI (SUBSIDI TEPAT LPG - M.A.P)</div>
        <div class="subtitle">PANGKALAN AZIZ BAROKAH &bull; Jl. Surya Kencana Pamulang, Tangerang Selatan</div>
        <div>Periode Laporan: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center">NO</th>
                <th>TANGGAL</th>
                <th>NO. NOTA</th>
                <th>NIK KONSUMEN (16 DIGIT)</th>
                <th>NAMA KONSUMEN</th>
                <th>ALAMAT</th>
                <th>KATEGORI</th>
                <th class="center">QTY</th>
                <th class="right">NOMINAL BAYAR</th>
                <th class="center">STATUS SUBSIDI</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $idx => $tx)
            <tr>
                <td class="center">{{ $idx + 1 }}</td>
                <td>{{ $tx->transaction_date->format('d/m/Y H:i') }}</td>
                <td>{{ $tx->invoice_number }}</td>
                <td style="font-family: monospace; font-weight: bold;">{{ $tx->customer->nik ?? '-' }}</td>
                <td><strong>{{ $tx->customer->name ?? '-' }}</strong></td>
                <td>{{ $tx->customer->address ?? '-' }}</td>
                <td>{{ $tx->customer->category_label ?? 'Rumah Tangga' }}</td>
                <td class="center"><strong>{{ $tx->filled_cylinders_out }}</strong></td>
                <td class="right">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                <td class="center">{{ $tx->subsidy_verified ? 'TERVERIFIKASI' : 'PENDING' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-box">
        <strong>RINGKASAN PERTANGGUNGJAWABAN & KEUNTUNGAN PANGKALAN:</strong><br>
        Total Tabung Isi Keluar: <strong>{{ $totalCylindersOut }} Tabung</strong> |
        Tabung Kosong Masuk: <strong>{{ $totalEmptyIn }} Tabung</strong> |
        Total Pendapatan Penjualan: <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong> |
        Total HPP Agen: <strong>Rp {{ number_format($totalHpp, 0, ',', '.') }}</strong> |
        Biaya Operasional: <strong>Rp {{ number_format($totalExpenses, 0, ',', '.') }}</strong> |
        Laba Bersih: <strong>Rp {{ number_format($netProfit, 0, ',', '.') }}</strong>
    </div>
</body>
</html>
