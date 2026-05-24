<?php

namespace App\Exports;

use App\Models\Bill;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Export: Data Tagihan ke Excel
 */
class BillExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private int     $institutionId,
        private ?string $status  = null,
        private ?int    $kelasId = null,
        private ?int    $jenisId = null,
        private ?int    $bulan   = null,
        private ?int    $tahun   = null,
    ) {}

    public function query()
    {
        $q = Bill::forInstitution($this->institutionId)
                 ->with(['student.class', 'paymentType'])
                 ->withSum('payments', 'amount_paid')
                 ->orderByDesc('created_at');

        if ($this->status)  $q->where('status', $this->status);
        if ($this->kelasId) $q->whereHas('student', fn($sq) => $sq->where('class_id', $this->kelasId));
        if ($this->jenisId) $q->where('payment_type_id', $this->jenisId);
        if ($this->bulan)   $q->where('month', $this->bulan);
        if ($this->tahun)   $q->where('year', $this->tahun);

        return $q;
    }

    public function headings(): array
    {
        return [
            'No. Tagihan', 'Nama Siswa', 'NIS', 'Kelas', 'Jenis Pembayaran',
            'Periode', 'Nominal', 'Sudah Dibayar', 'Sisa', 'Jatuh Tempo', 'Status',
        ];
    }

    public function map($bill): array
    {
        $paid      = (float) ($bill->payments_sum_amount_paid ?? 0);
        $remaining = max(0, $bill->total_amount - $paid);

        $periode = $bill->month
            ? $bill->month_name . ' ' . $bill->year
            : (string)$bill->year;

        return [
            $bill->bill_number,
            $bill->student?->name ?? '-',
            $bill->student?->nis ?? '-',
            $bill->student?->class?->name ?? '-',
            $bill->paymentType?->name ?? '-',
            $periode,
            (float) $bill->total_amount,
            $paid,
            $remaining,
            $bill->due_date?->format('d/m/Y') ?? '-',
            $bill->status_label,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E40AF']],
            ],
        ];
    }

    public function title(): string { return 'Data Tagihan'; }
}
