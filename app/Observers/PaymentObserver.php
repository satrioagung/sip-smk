<?php

namespace App\Observers;

use App\Models\Payment;
use App\Services\ActivityLogService;

/**
 * Observer: Pembayaran
 *
 * Mencatat otomatis setiap pembayaran dan pembatalan ke activity_logs.
 * Dioptimalkan untuk audit keuangan: menyimpan data lengkap transaksi.
 */
class PaymentObserver
{
    public function __construct(protected ActivityLogService $logService) {}

    public function created(Payment $payment): void
    {
        // Eager load relasi untuk deskripsi lengkap
        $payment->loadMissing(['bill.paymentType', 'student']);

        $student   = $payment->student;
        $jenisBayar = $payment->bill?->paymentType?->name ?? 'SPP';

        $this->logService->log(
            ActivityLogService::AKSI_BAYAR,
            $payment,
            [
                'description' => "Pembayaran {$jenisBayar} — {$student?->name} — Rp " . number_format($payment->amount_paid, 0, ',', '.'),
                'new_values'  => [
                    'nomor_kwitansi' => $payment->payment_number,
                    'siswa'          => $student?->name,
                    'jenis'          => $jenisBayar,
                    'nominal'        => (float) $payment->amount_paid,
                    'metode'         => $payment->payment_method,
                ],
            ]
        );
    }

    public function deleted(Payment $payment): void
    {
        $payment->loadMissing(['bill.paymentType', 'student']);

        $this->logService->log(
            ActivityLogService::AKSI_HAPUS,
            $payment,
            [
                'description' => "Menghapus pembayaran #{$payment->payment_number} — {$payment->student?->name}",
                'old_values'  => [
                    'nomor_kwitansi' => $payment->payment_number,
                    'nominal'        => (float) $payment->amount_paid,
                ],
            ]
        );
    }
}
