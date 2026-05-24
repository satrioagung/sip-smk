<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service: Manajemen Pembayaran (PaymentService)
 *
 * Menangani semua logika bisnis terkait pembayaran SPP.
 * Service ini memisahkan logika bisnis dari Controller.
 */
class PaymentService
{
    /**
     * Catat pembayaran baru untuk sebuah tagihan.
     *
     * @param array $data Data pembayaran
     * @return Payment Objek pembayaran yang berhasil dibuat
     * @throws \Exception Jika pembayaran melebihi total tagihan
     */
    public function catatPembayaran(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $bill = Bill::findOrFail($data['bill_id']);

            // Validasi: pembayaran tidak boleh melebihi sisa tagihan
            $sisaTagihan = $bill->remaining_amount;

            if ($data['amount_paid'] > $sisaTagihan + 0.01) { // toleransi pembulatan
                throw new \InvalidArgumentException(
                    "Jumlah pembayaran (Rp " . number_format($data['amount_paid'], 0, ',', '.') .
                    ") melebihi sisa tagihan (Rp " . number_format($sisaTagihan, 0, ',', '.') . ")"
                );
            }

            // Generate nomor kwitansi unik
            $data['payment_number'] = $this->generatePaymentNumber($bill->institution_id);
            $data['student_id']     = $bill->student_id;
            $data['institution_id'] = $bill->institution_id;
            $data['processed_by']   = auth()->id();
            $data['payment_date']   = $data['payment_date'] ?? now();

            // Hitung kembalian
            $data['change_amount'] = max(0, $data['amount_paid'] - $sisaTagihan);

            // Buat record pembayaran
            $payment = Payment::create($data);

            // Update status tagihan
            $this->updateBillStatus($bill);

            return $payment;
        });
    }

    /**
     * Update status tagihan berdasarkan total pembayaran yang sudah masuk.
     *
     * @param Bill $bill Tagihan yang akan diupdate
     */
    public function updateBillStatus(Bill $bill): void
    {
        $totalDibayar = $bill->payments()->sum('amount_paid');
        $totalTagihan = $bill->total_amount;

        $statusBaru = Bill::STATUS_BELUM_BAYAR;

        if ($totalDibayar >= $totalTagihan) {
            $statusBaru = Bill::STATUS_LUNAS;
        } elseif ($totalDibayar > 0) {
            $statusBaru = Bill::STATUS_SEBAGIAN;
        } elseif ($bill->due_date->isPast()) {
            $statusBaru = Bill::STATUS_LEWAT_JATUH_TEMPO;
        }

        $bill->update(['status' => $statusBaru]);
    }

    /**
     * Generate nomor tagihan unik per lembaga.
     *
     * Format: TAG-{KODE_LEMBAGA}-{TAHUN}{BULAN}-{SEQUENCE 4 DIGIT}
     * Contoh: TAG-SDN001-202501-0001
     *
     * @param int $institutionId ID lembaga
     * @param int $month Bulan tagihan
     * @param int $year Tahun tagihan
     * @return string Nomor tagihan unik
     */
    public function generateBillNumber(int $institutionId, int $month, int $year): string
    {
        $institution = \App\Models\Institution::find($institutionId);
        $kode        = strtoupper($institution?->code ?? 'XXX');
        $prefix      = "TAG-{$kode}-{$year}" . str_pad($month, 2, '0', STR_PAD_LEFT);

        $lastBill = Bill::withTrashed()
                        ->where('institution_id', $institutionId)
                        ->where('bill_number', 'like', "{$prefix}-%")
                        ->orderByDesc('id')
                        ->first();

        $sequence = 1;
        if ($lastBill) {
            $parts    = explode('-', $lastBill->bill_number);
            $sequence = (int) end($parts) + 1;
        }

        return $prefix . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate nomor kwitansi pembayaran unik per lembaga.
     *
     * Format: KWT-{KODE_LEMBAGA}-{TANGGAL}-{SEQUENCE 4 DIGIT}
     * Contoh: KWT-SDN001-20250124-0001
     *
     * @param int $institutionId ID lembaga
     * @return string Nomor kwitansi unik
     */
    public function generatePaymentNumber(int $institutionId): string
    {
        $institution = \App\Models\Institution::find($institutionId);
        $kode        = strtoupper($institution?->code ?? 'XXX');
        $tanggal     = now()->format('Ymd');
        $prefix      = "KWT-{$kode}-{$tanggal}";

        $lastPayment = Payment::withTrashed()
                              ->where('institution_id', $institutionId)
                              ->where('payment_number', 'like', "{$prefix}-%")
                              ->orderByDesc('id')
                              ->first();

        $sequence = 1;
        if ($lastPayment) {
            $parts    = explode('-', $lastPayment->payment_number);
            $sequence = (int) end($parts) + 1;
        }

        return $prefix . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate tagihan SPP bulanan untuk semua siswa aktif di lembaga.
     *
     * @param int $institutionId ID lembaga
     * @param int $paymentTypeId ID jenis pembayaran
     * @param int $schoolYearId ID tahun ajaran
     * @param int $month Bulan (1-12)
     * @param int $year Tahun
     * @param string $dueDate Tanggal jatuh tempo
     * @return array Hasil generate ['berhasil' => int, 'lewati' => int]
     */
    public function generateTagihanBulanan(
        int    $institutionId,
        int    $paymentTypeId,
        int    $schoolYearId,
        int    $month,
        int    $year,
        string $dueDate
    ): array {
        $paymentType = \App\Models\PaymentType::findOrFail($paymentTypeId);
        $siswaAktif  = Student::forInstitution($institutionId)->active()->get();

        $berhasil = 0;
        $lewati   = 0;

        DB::transaction(function () use (
            $siswaAktif, $institutionId, $paymentTypeId, $schoolYearId,
            $month, $year, $dueDate, $paymentType, &$berhasil, &$lewati
        ) {
            foreach ($siswaAktif as $siswa) {
                // Cek apakah tagihan bulan ini sudah ada
                $sudahAda = Bill::where([
                    'institution_id'  => $institutionId,
                    'student_id'      => $siswa->id,
                    'payment_type_id' => $paymentTypeId,
                    'month'           => $month,
                    'year'            => $year,
                ])->exists();

                if ($sudahAda) {
                    $lewati++;
                    continue;
                }

                // Buat tagihan baru
                Bill::create([
                    'institution_id'  => $institutionId,
                    'student_id'      => $siswa->id,
                    'payment_type_id' => $paymentTypeId,
                    'school_year_id'  => $schoolYearId,
                    'bill_number'     => $this->generateBillNumber($institutionId, $month, $year),
                    'description'     => "SPP Bulan " . $this->getNamaBulan($month) . " {$year}",
                    'month'           => $month,
                    'year'            => $year,
                    'amount'          => $paymentType->amount,
                    'discount'        => 0,
                    'fine'            => 0,
                    'total_amount'    => $paymentType->amount,
                    'due_date'        => $dueDate,
                    'status'          => Bill::STATUS_BELUM_BAYAR,
                ]);

                $berhasil++;
            }
        });

        return ['berhasil' => $berhasil, 'lewati' => $lewati];
    }

    /**
     * Mendapatkan nama bulan dalam Bahasa Indonesia.
     */
    protected function getNamaBulan(int $month): string
    {
        $bulan = [
            1  => 'Januari',   2  => 'Februari', 3  => 'Maret',
            4  => 'April',     5  => 'Mei',       6  => 'Juni',
            7  => 'Juli',      8  => 'Agustus',   9  => 'September',
            10 => 'Oktober',   11 => 'November',  12 => 'Desember',
        ];

        return $bulan[$month] ?? '';
    }
}
