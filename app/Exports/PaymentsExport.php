<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

/**
 * Export: Laporan Pembayaran Lengkap
 *
 * Kolom: Nama Siswa, NIS, Kelas, Jenis Pembayaran, Periode,
 *        Nominal Tagihan, Nominal Bayar, Status, Tgl Bayar, Petugas
 */
class PaymentsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize, WithEvents
{
    private int $rowCount = 0;

    public function __construct(
        private int     $institutionId,
        private ?string $dari         = null,
        private ?string $sampai       = null,
        private ?string $metode       = null,
        private ?int    $kelasId      = null,
        private ?int    $jenisId      = null,
    ) {}

    public function query()
    {
        return Payment::forInstitution($this->institutionId)
                      ->with(['student.class', 'bill.paymentType', 'processor'])
                      ->when($this->dari,    fn($q) => $q->whereDate('payment_date', '>=', $this->dari))
                      ->when($this->sampai,  fn($q) => $q->whereDate('payment_date', '<=', $this->sampai))
                      ->when($this->metode,  fn($q) => $q->where('payment_method', $this->metode))
                      ->when($this->kelasId, fn($q) => $q->whereHas('student', fn($sq) => $sq->where('class_id', $this->kelasId)))
                      ->when($this->jenisId, fn($q) => $q->whereHas('bill', fn($sq) => $sq->where('payment_type_id', $this->jenisId)))
                      ->orderBy('payment_date');
    }

    public function headings(): array
    {
        return [
            'No. Kwitansi',
            'Nama Siswa',
            'NIS',
            'Kelas',
            'Jenis Pembayaran',
            'Periode',
            'Nominal Tagihan',
            'Nominal Dibayar',
            'Kembalian',
            'Metode',
            'Tanggal Bayar',
            'Petugas',
        ];
    }

    public function map($payment): array
    {
        $this->rowCount++;

        $bill   = $payment->bill;
        $periode = $bill?->month
            ? nama_bulan($bill->month) . ' ' . $bill->year
            : (string)($bill?->year ?? '-');

        return [
            $payment->payment_number,
            $payment->student?->name ?? '-',
            $payment->student?->nis ?? '-',
            $payment->student?->class?->name ?? '-',
            $bill?->paymentType?->name ?? '-',
            $periode,
            (float) ($bill?->total_amount ?? 0),
            (float) $payment->amount_paid,
            (float) $payment->change_amount,
            $payment->payment_method_label,
            $payment->payment_date?->format('d/m/Y H:i'),
            $payment->processor?->name ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Header row styling
            1 => [
                'font' => [
                    'bold'  => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size'  => 11,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF059669'], // emerald-600
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $last  = $this->rowCount + 1;

                // Format kolom nominal sebagai Rp
                $rupiahFormat = '#,##0';
                foreach (['G', 'H', 'I'] as $col) {
                    $sheet->getStyle("{$col}2:{$col}{$last}")
                          ->getNumberFormat()
                          ->setFormatCode($rupiahFormat);
                }

                // Border luar tabel
                $sheet->getStyle("A1:L{$last}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color'       => ['argb' => 'FFE2E8F0'],
                        ],
                        'outline' => [
                            'borderStyle' => Border::BORDER_MEDIUM,
                            'color'       => ['argb' => 'FF94A3B8'],
                        ],
                    ],
                ]);

                // Zebra stripe (baris genap abu-abu muda)
                for ($row = 2; $row <= $last; $row += 2) {
                    $sheet->getStyle("A{$row}:L{$row}")->getFill()
                          ->setFillType(Fill::FILL_SOLID)
                          ->getStartColor()->setARGB('FFF8FAFC');
                }

                // Freeze header
                $sheet->freezePane('A2');

                // Baris total di bagian bawah
                $totalRow = $last + 2;
                $sheet->setCellValue("F{$totalRow}", 'TOTAL');
                $sheet->setCellValue("G{$totalRow}", "=SUM(G2:G{$last})");
                $sheet->setCellValue("H{$totalRow}", "=SUM(H2:H{$last})");
                $sheet->getStyle("E{$totalRow}:H{$totalRow}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFECFDF5']],
                ]);
                foreach (['G', 'H'] as $col) {
                    $sheet->getStyle("{$col}{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');
                }
            },
        ];
    }

    public function title(): string
    {
        return 'Laporan Pembayaran';
    }
}
