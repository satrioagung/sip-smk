<?php

namespace App\Exports;

use App\Models\Bill;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

/**
 * Export: Laporan Tunggakan / Daftar Tagihan
 *
 * Kolom: No, Nama Siswa, NIS, Kelas, Jenis Tagihan, Periode,
 *        Nominal, Sudah Bayar, Tunggakan, Jatuh Tempo, Status
 */
class BillsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize, WithEvents
{
    private int $rowCount = 0;

    public function __construct(
        private int   $institutionId,
        private array $filters = [],
    ) {}

    public function query()
    {
        return Bill::forInstitution($this->institutionId)
                   ->with(['student.class', 'paymentType'])
                   ->withSum('payments', 'amount_paid')
                   ->when(
                       $statuses = $this->filters['status'] ?? null,
                       fn($q) => $q->where('status', $statuses)
                   )
                   ->when(
                       !isset($this->filters['status']),
                       fn($q) => $q->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                   )
                   ->when($this->filters['kelas_id'] ?? null, fn($q, $v) => $q->whereHas('student', fn($sq) => $sq->where('class_id', $v)))
                   ->when($this->filters['payment_type_id'] ?? null, fn($q, $v) => $q->where('payment_type_id', $v))
                   ->when($this->filters['month'] ?? null, fn($q, $v) => $q->where('month', (int)$v))
                   ->when($this->filters['year']  ?? null, fn($q, $v) => $q->where('year', (int)$v))
                   ->orderBy('due_date')
                   ->orderByRaw("CASE status WHEN 'lewat_jatuh_tempo' THEN 1 WHEN 'sebagian' THEN 2 WHEN 'belum_bayar' THEN 3 ELSE 4 END");
    }

    public function headings(): array
    {
        return [
            'No.',
            'Nama Siswa',
            'NIS',
            'Kelas',
            'Jenis Tagihan',
            'Periode',
            'Total Tagihan',
            'Sudah Dibayar',
            'Tunggakan',
            'Jatuh Tempo',
            'Hari Telat',
            'Status',
        ];
    }

    public function map($bill): array
    {
        $this->rowCount++;
        $paid      = (float) ($bill->payments_sum_amount_paid ?? 0);
        $remaining = max(0, $bill->total_amount - $paid);
        $hariTelat = $bill->due_date && now() > $bill->due_date
            ? now()->diffInDays($bill->due_date) . ' hari'
            : '-';

        $periode = $bill->month
            ? nama_bulan($bill->month) . ' ' . $bill->year
            : (string) $bill->year;

        return [
            $this->rowCount,
            $bill->student?->name ?? '-',
            $bill->student?->nis ?? '-',
            $bill->student?->class?->name ?? '-',
            $bill->paymentType?->name ?? '-',
            $periode,
            (float) $bill->total_amount,
            $paid,
            $remaining,
            $bill->due_date?->format('d/m/Y') ?? '-',
            $hariTelat,
            $bill->status_label,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFDC2626']], // red-600 for tunggakan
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

                // Format Rupiah kolom G,H,I
                foreach (['G', 'H', 'I'] as $col) {
                    $sheet->getStyle("{$col}2:{$col}{$last}")
                          ->getNumberFormat()->setFormatCode('#,##0');
                }

                // Warnai baris lewat jatuh tempo merah muda
                for ($row = 2; $row <= $last; $row++) {
                    $status = $sheet->getCell("L{$row}")->getValue();
                    if ($status === 'Melewati Jatuh Tempo') {
                        $sheet->getStyle("A{$row}:L{$row}")->getFill()
                              ->setFillType(Fill::FILL_SOLID)
                              ->getStartColor()->setARGB('FFFFF1F2'); // rose-50
                    }
                }

                // Freeze
                $sheet->freezePane('A2');

                // Baris total tunggakan
                $totalRow = $last + 2;
                $sheet->setCellValue("F{$totalRow}", 'TOTAL TUNGGAKAN');
                $sheet->setCellValue("I{$totalRow}", "=SUM(I2:I{$last})");
                $sheet->getStyle("F{$totalRow}:I{$totalRow}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFF1F2']],
                ]);
                $sheet->getStyle("I{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');

                // Border
                $sheet->getStyle("A1:L{$last}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
                ]);
            },
        ];
    }

    public function title(): string { return 'Laporan Tunggakan'; }
}
