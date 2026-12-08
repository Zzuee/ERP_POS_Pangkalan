<?php

namespace App\Exports;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LogbookTransactionsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithCustomStartCell,
    WithEvents,
    WithTitle,
    ShouldAutoSize
{
    protected ?string $startDate;
    protected ?string $endDate;
    protected ?string $category;
    protected Collection $rows;
    protected int $rowNumber = 0;

    public function __construct(?string $startDate = null, ?string $endDate = null, ?string $category = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->category = $category;

        $query = Transaction::with(['customer', 'user'])
            ->orderBy('transaction_date', 'asc')
            ->orderBy('id', 'asc');

        if ($this->startDate) {
            $query->whereDate('transaction_date', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('transaction_date', '<=', $this->endDate);
        }
        if ($this->category === 'mitra') {
            $query->whereHas('customer', fn ($q) => $q->where('can_resell', true));
        } elseif ($this->category && in_array($this->category, ['rumah_tangga', 'usaha_mikro'], true)) {
            $query->whereHas('customer', fn ($q) => $q->where('can_resell', false)->where('category', $this->category));
        }

        $this->rows = $query->get();
    }

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function startCell(): string
    {
        return 'A6';
    }

    public function title(): string
    {
        return 'Logbook Subsidi LPG 3Kg';
    }

    public function headings(): array
    {
        return [
            'NO',
            'TANGGAL TRANSAKSI',
            'NO. NOTA / MAP',
            'NIK KONSUMEN (16 DIGIT)',
            'NAMA KONSUMEN',
            'ALAMAT LENGKAP',
            'KATEGORI SUBSIDI',
            'JUMLAH PEMBELIAN (QTY TABUNG)',
            'TABUNG KOSONG KEMBALI',
            'HARGA HET (RP)',
            'NOMINAL BAYAR (RP)',
            'METODE BAYAR',
            'STATUS VERIFIKASI SUBSIDI',
            'OPERATOR / KASIR',
        ];
    }

    /**
     * @param  Transaction  $transaction
     */
    public function map($transaction): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            Carbon::parse($transaction->transaction_date)->format('d/m/Y H:i'),
            $transaction->invoice_number,
            "'" . ($transaction->customer->nik ?? '-'),
            $transaction->customer->name ?? '-',
            $transaction->customer->address ?? '-',
            $transaction->customer->category_label ?? 'Rumah Tangga',
            (int) $transaction->filled_cylinders_out,
            (int) $transaction->empty_cylinders_in,
            (float) $transaction->unit_price,
            (float) $transaction->total_amount,
            strtoupper($transaction->payment_method),
            $transaction->subsidy_verified ? 'TERVERIFIKASI SUBSIDI TEPAT' : 'BELUM TERVERIFIKASI',
            $transaction->user->name ?? 'Petugas Kasir',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            6 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '3D550C'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Official Pertamina Agen Logbook Header
                $sheet->mergeCells('A1:N1');
                $sheet->setCellValue('A1', 'LOGBOOK PENYALURAN LPG TABUNG 3 KG BERSUBSIDI (SUBSIDI TEPAT LPG - M.A.P)');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('3D550C');

                $sheet->mergeCells('A2:N2');
                $sheet->setCellValue('A2', 'NAMA PANGKALAN: PANGKALAN AZIZ BAROKAH | PEMILIK: BAPAK H. AZIZ | WILAYAH: PAMULANG, TANGERANG SELATAN');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(10);

                $periodeText = ($this->startDate && $this->endDate)
                    ? Carbon::parse($this->startDate)->format('d/m/Y') . ' s/d ' . Carbon::parse($this->endDate)->format('d/m/Y')
                    : 'Semua Periode (Rekapitulasi Logbook)';

                $sheet->mergeCells('A3:N3');
                $sheet->setCellValue('A3', 'PERIODE LAPORAN: ' . $periodeText . ' | DICETAK PADA: ' . now()->format('d/m/Y H:i'));
                $sheet->getStyle('A3')->getFont()->setSize(9);

                $lastRow = 6 + $this->rows->count();

                // Ensure NIK column is stored explicitly as string
                for ($r = 7; $r <= $lastRow; $r++) {
                    $val = ltrim((string) $sheet->getCell('D' . $r)->getValue(), "'");
                    $sheet->setCellValueExplicit('D' . $r, $val, DataType::TYPE_STRING);
                }

                // Summary Footer Row
                $totalRow = $lastRow + 1;
                $totalQty = $this->rows->sum('filled_cylinders_out');
                $totalEmpty = $this->rows->sum('empty_cylinders_in');
                $totalRevenue = $this->rows->sum('total_amount');

                $sheet->mergeCells("A{$totalRow}:G{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'TOTAL REKAPITULASI PENYALURAN LOGBOOK');
                $sheet->setCellValue("H{$totalRow}", $totalQty);
                $sheet->setCellValue("I{$totalRow}", $totalEmpty);
                $sheet->setCellValue("K{$totalRow}", $totalRevenue);

                $sheet->getStyle("A{$totalRow}:N{$totalRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '1F2937']],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'EBF1E5'],
                    ],
                ]);

                $sheet->getStyle("A6:N{$totalRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CBD5E1'],
                        ],
                    ],
                ]);
            },
        ];
    }
}
