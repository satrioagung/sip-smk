<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Export: Rekap Pembayaran ke Excel
 */
class PaymentExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private int     $institutionId,
        private ?string $dari   = null,
        private ?string $sampai = null,
        private ?string $metode = null,
    ) {}

    public function query()
    {
        $q = Payment::forInstitution($this->institutionId)
                    ->with(['student.class', 'bill.paymentType', 'processor'])
                    ->orderBy('payment_date');

        if ($this->dari)   $q->whereDate('payment_date', '>=', $this->dari);
        if ($this->sampai) $q->whereDate('payment_date', '<=', $this->sampai);
        if ($this->metode) $q->where('payment_method', $this->metode);

        return $q;
    }

    public function headings(): array
    {
        return [
            'No. Kwitansi', 'Tanggal', 'Nama Siswa', 'NIS', 'Kelas',
            'Jenis Pembayaran', 'Metode', 'Jumlah Dibayar', 'Kembalian',
            'No. Referensi', 'Kasir',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->payment_number,
            $payment->payment_date?->format('d/m/Y H:i'),
            $payment->student?->name ?? '-',
            $payment->student?->nis ?? '-',
            $payment->student?->class?->name ?? '-',
            $payment->bill?->paymentType?->name ?? '-',
            $payment->payment_method_label,
            (float) $payment->amount_paid,
            (float) $payment->change_amount,
            $payment->reference_number ?? '-',
            $payment->processor?->name ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF059669']],
            ],
        ];
    }

    public function title(): string { return 'Rekap Pembayaran'; }
}
