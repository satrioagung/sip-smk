<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Institution;
use App\Models\Payment;
use App\Models\ReceiptTemplate;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Service: Kwitansi / Struk Pembayaran (ReceiptService)
 *
 * Menangani:
 * - Render kwitansi dengan placeholder dinamis
 * - Generate PDF kwitansi menggunakan DomPDF
 * - Format A4 dan Thermal (80mm / 58mm)
 * - Sisipan QR Code verifikasi
 */
class ReceiptService
{
    /**
     * Generate PDF kwitansi untuk sebuah pembayaran.
     * Mengembalikan string binary PDF.
     *
     * @param Payment $payment
     * @param string  $format   'a4' | 'thermal-80' | 'thermal-58'
     * @return string binary PDF
     */
    public function generatePDF(Payment $payment, string $format = 'a4'): string
    {
        $payment->loadMissing([
            'bill.paymentType',
            'bill.schoolYear',
            'student.class',
            'institution',
            'processor',
        ]);

        $template = $this->getTemplate($payment->institution_id);
        $data     = $this->buildViewData($payment, $template);

        [$view, $paperSize, $orientation] = match ($format) {
            'thermal-80' => ['receipts.thermal', [0, 0, 226.77, 800], 'portrait'],
            'thermal-58' => ['receipts.thermal', [0, 0, 164.41, 800], 'portrait'],
            default      => ['receipts.a4', 'a4', 'portrait'],
        };

        $pdf = Pdf::loadView($view, $data)
                   ->setPaper($paperSize, $orientation)
                   ->setOption('dpi', 150)
                   ->setOption('defaultFont', 'DejaVu Sans')
                   ->setOption('isHtml5ParserEnabled', true)
                   ->setOption('isRemoteEnabled', false);

        return $pdf->output();
    }

    /**
     * Simpan PDF ke storage dan update kolom receipt_path di Payment.
     *
     * @param Payment $payment
     * @param string  $format
     * @return string path file yang tersimpan
     */
    public function savePDF(Payment $payment, string $format = 'a4'): string
    {
        $pdfContent = $this->generatePDF($payment, $format);
        $filename   = 'kwitansi-' . $payment->payment_number . '.pdf';
        $path       = 'receipts/' . $payment->institution_id . '/' . date('Y/m') . '/' . $filename;

        Storage::disk('public')->put($path, $pdfContent);

        $payment->update(['receipt_path' => $path]);

        return $path;
    }

    /**
     * Render placeholder di body template kwitansi.
     * Mengganti {{placeholder}} dengan nilai aktual.
     *
     * @param ReceiptTemplate|null $template
     * @param Payment              $payment
     * @return array ['header' => string, 'footer' => string, 'custom_fields' => array]
     */
    public function renderPlaceholders(?ReceiptTemplate $template, Payment $payment): array
    {
        if (!$template) {
            return ['header' => '', 'footer' => '', 'custom_fields' => []];
        }

        $replacements = $this->buildReplacements($payment);

        $header = $this->replacePlaceholders($template->header_text ?? '', $replacements);
        $footer = $this->replacePlaceholders($template->footer_text ?? '', $replacements);

        return compact('header', 'footer');
    }

    /**
     * Ambil template kwitansi default lembaga.
     * Fallback ke template bawaan jika belum ada.
     */
    public function getTemplate(int $institutionId): ?ReceiptTemplate
    {
        return ReceiptTemplate::forInstitution($institutionId)
                               ->default()
                               ->first();
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    /**
     * Build data lengkap untuk view PDF.
     */
    protected function buildViewData(Payment $payment, ?ReceiptTemplate $template): array
    {
        $bill        = $payment->bill;
        $student     = $payment->student;
        $institution = $payment->institution;

        $totalPaid   = $bill->payments()->sum('amount_paid');
        $remaining   = max(0, $bill->total_amount - $totalPaid);

        $qrData = route('receipt.verify', $payment->payment_number);

        return [
            'payment'     => $payment,
            'bill'        => $bill,
            'student'     => $student,
            'institution' => $institution,
            'template'    => $template,
            'totalPaid'   => $totalPaid,
            'remaining'   => $remaining,
            'qrData'      => $qrData,
            'rendered'    => $this->renderPlaceholders($template, $payment),
            // Alias siap pakai di blade
            'schoolName'    => $institution?->name,
            'studentName'   => $student?->name,
            'nis'           => $student?->nis,
            'kelas'         => $student?->class?->name,
            'paymentType'   => $bill?->paymentType?->name,
            'periode'       => $bill ? ($bill->month ? $bill->month_name . ' ' . $bill->year : 'Tahun ' . $bill->year) : '',
            'amountPaid'    => $payment->amount_paid,
            'totalBill'     => $bill?->total_amount,
            'changeAmount'  => $payment->change_amount,
            'paymentDate'   => $payment->payment_date,
            'receiptNumber' => $payment->payment_number,
            'cashierName'   => $payment->processor?->name,
            'method'        => $payment->payment_method_label,
            'notes'         => $payment->notes,
            'primaryColor'  => $template?->primary_color ?? '#1e40af',
            'showQrcode'    => $template?->show_qrcode ?? true,
        ];
    }

    /**
     * Build mapping placeholder → nilai.
     */
    protected function buildReplacements(Payment $payment): array
    {
        $bill    = $payment->bill;
        $student = $payment->student;
        $inst    = $payment->institution;

        return [
            '{{school_name}}'    => $inst?->name ?? '',
            '{{student_name}}'   => $student?->name ?? '',
            '{{nis}}'            => $student?->nis ?? '',
            '{{class}}'          => $student?->class?->name ?? '',
            '{{payment_type}}'   => $bill?->paymentType?->name ?? '',
            '{{amount}}'         => 'Rp ' . number_format($bill?->total_amount ?? 0, 0, ',', '.'),
            '{{paid_amount}}'    => 'Rp ' . number_format($payment->amount_paid, 0, ',', '.'),
            '{{change_amount}}'  => 'Rp ' . number_format($payment->change_amount, 0, ',', '.'),
            '{{period}}'         => $bill ? ($bill->month ? $bill->month_name . ' ' . $bill->year : 'Tahun ' . $bill->year) : '',
            '{{payment_date}}'   => $payment->payment_date?->format('d/m/Y H:i'),
            '{{receipt_number}}' => $payment->payment_number,
            '{{cashier_name}}'   => $payment->processor?->name ?? '',
            '{{method}}'         => $payment->payment_method_label,
            '{{year}}'           => now()->year,
        ];
    }

    /**
     * Ganti semua placeholder dalam teks dengan nilai aktual.
     */
    protected function replacePlaceholders(string $text, array $replacements): string
    {
        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }
}
