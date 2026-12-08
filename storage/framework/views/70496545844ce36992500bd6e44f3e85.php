<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk <?php echo e($transaction->invoice_number); ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 11px; color: #111; margin: 10px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #444; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="center">
        <div class="bold" style="font-size: 13px;">PANGKALAN AZIZ BAROKAH</div>
        <div class="bold" style="color: #3D550C;">SUBSIDI TEPAT LPG 3 KG - M.A.P</div>
        <div style="font-size: 9px;">Jl. Surya Kencana Pamulang, Tangerang Selatan</div>
    </div>

    <div class="line"></div>

    <table>
        <tr><td>No. Nota</td><td class="right bold"><?php echo e($transaction->invoice_number); ?></td></tr>
        <tr><td>Tanggal</td><td class="right"><?php echo e($transaction->transaction_date->format('d/m/Y H:i')); ?></td></tr>
        <tr><td>Kasir</td><td class="right"><?php echo e($transaction->user->name ?? 'Petugas Kasir'); ?></td></tr>
    </table>

    <div class="line"></div>

    <table>
        <tr><td>Pembeli</td><td class="right bold"><?php echo e($transaction->customer->name ?? '-'); ?></td></tr>
        <tr><td>NIK KTP</td><td class="right bold"><?php echo e($transaction->customer->nik ?? '-'); ?></td></tr>
        <tr><td>Kategori</td><td class="right"><?php echo e($transaction->customer->category_label ?? 'Rumah Tangga'); ?></td></tr>
    </table>

    <div class="line"></div>

    <div class="bold"><?php echo e($transaction->product_name); ?></div>
    <table>
        <tr>
            <td><?php echo e($transaction->filled_cylinders_out); ?> <?php echo e(ucfirst($transaction->product_unit)); ?> x Rp <?php echo e(number_format($transaction->unit_price, 0, ',', '.')); ?></td>
            <td class="right bold">Rp <?php echo e(number_format($transaction->total_amount, 0, ',', '.')); ?></td>
        </tr>
        <?php if($transaction->empty_cylinders_in > 0 || $transaction->subsidy_verified): ?>
        <tr>
            <td>Tabung Kosong Masuk</td>
            <td class="right"><?php echo e($transaction->empty_cylinders_in); ?> Tabung</td>
        </tr>
        <?php endif; ?>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td class="bold" style="font-size: 12px;">TOTAL BAYAR</td>
            <td class="right bold" style="font-size: 12px;">Rp <?php echo e(number_format($transaction->total_amount, 0, ',', '.')); ?></td>
        </tr>
        <tr>
            <td>Metode Bayar</td>
            <td class="right"><?php echo e(strtoupper($transaction->payment_method)); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="center" style="font-size: 9px; margin-top: 8px;">
        <div class="bold">TERVERIFIKASI SUBSIDI TEPAT LPG</div>
        <div>Bukti Transaksi Resmi Pangkalan Aziz Barokah</div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\aju\.gemini\antigravity\scratch\pangkalan-aziz-barokah\resources\views/transactions/receipt_pdf.blade.php ENDPATH**/ ?>