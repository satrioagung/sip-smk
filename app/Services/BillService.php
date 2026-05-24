<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\PaymentType;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Service: Manajemen Tagihan (BillService)
 *
 * Mengelola seluruh logika bisnis tagihan:
 * - Generate tagihan untuk satu siswa
 * - Generate massal per kelas / per semua siswa
 * - Kalkulasi status tagihan berdasarkan pembayaran
 * - Nomor tagihan otomatis
 */
class BillService
{
    /**
     * Generate tagihan untuk satu siswa dan satu jenis pembayaran.
     *
     * @param Student     $student     Siswa yang akan ditagih
     * @param PaymentType $paymentType Jenis pembayaran
     * @param int|null    $month       Bulan (null untuk non-bulanan)
     * @param int         $year        Tahun tagihan
     * @param string      $dueDate     Tanggal jatuh tempo (Y-m-d)
     * @param float|null  $customAmount Nominal kustom (null = pakai default)
     * @return Bill|null  null jika tagihan sudah ada (skip)
     */
    public function generateForStudent(
        Student $student,
        PaymentType $paymentType,
        ?int $month,
        int $year,
        string $dueDate,
        ?float $customAmount = null
    ): ?Bill {
        // Cek apakah tagihan periode ini sudah ada
        $exists = Bill::where('student_id', $student->id)
                      ->where('payment_type_id', $paymentType->id)
                      ->where('year', $year)
                      ->when($month, fn($q) => $q->where('month', $month))
                      ->whereNotIn('status', [Bill::STATUS_DIBATALKAN])
                      ->whereNull('deleted_at')
                      ->exists();

        if ($exists) {
            return null; // Skip, sudah ada
        }

        $amount      = $customAmount ?? (float) $paymentType->amount;
        $totalAmount = $amount; // Diskon & denda = 0 saat generate awal

        $bill = Bill::create([
            'institution_id'   => $student->institution_id,
            'student_id'       => $student->id,
            'payment_type_id'  => $paymentType->id,
            'school_year_id'   => $this->getActiveSchoolYearId($student->institution_id),
            'bill_number'      => $this->generateBillNumber($student->institution_id),
            'description'      => $this->buildDescription($paymentType, $month, $year),
            'month'            => $month,
            'year'             => $year,
            'amount'           => $amount,
            'discount'         => 0,
            'fine'             => 0,
            'total_amount'     => $totalAmount,
            'due_date'         => $dueDate,
            'status'           => Bill::STATUS_BELUM_BAYAR,
        ]);

        return $bill;
    }

    /**
     * Generate tagihan massal untuk banyak siswa.
     *
     * @param array       $studentIds   Array of student IDs
     * @param PaymentType $paymentType  Jenis pembayaran
     * @param int|null    $month        Bulan (null untuk non-bulanan)
     * @param int         $year         Tahun
     * @param string      $dueDate      Jatuh tempo
     * @param float|null  $customAmount Nominal kustom
     * @return array ['berhasil' => int, 'dilewati' => int, 'bills' => Collection]
     */
    public function generateBulk(
        array $studentIds,
        PaymentType $paymentType,
        ?int $month,
        int $year,
        string $dueDate,
        ?float $customAmount = null
    ): array {
        $berhasil = 0;
        $dilewati = 0;
        $bills    = collect();

        DB::transaction(function () use (
            $studentIds, $paymentType, $month, $year, $dueDate, $customAmount,
            &$berhasil, &$dilewati, &$bills
        ) {
            $students = Student::whereIn('id', $studentIds)
                               ->where('status', 'aktif')
                               ->get();

            foreach ($students as $student) {
                $bill = $this->generateForStudent(
                    $student, $paymentType, $month, $year, $dueDate, $customAmount
                );

                if ($bill) {
                    $berhasil++;
                    $bills->push($bill);
                } else {
                    $dilewati++;
                }
            }
        });

        return compact('berhasil', 'dilewati', 'bills');
    }

    /**
     * Hitung dan perbarui status tagihan berdasarkan pembayaran terkini.
     * Dipanggil setiap kali ada pembayaran baru.
     *
     * @param Bill $bill
     * @return string Status baru
     */
    public function recalculateStatus(Bill $bill): string
    {
        $totalPaid = $bill->payments()->sum('amount_paid');
        $status    = $this->getBillStatus($bill, $totalPaid);

        $bill->update(['status' => $status]);

        return $status;
    }

    /**
     * Tentukan status tagihan berdasarkan jumlah yang sudah dibayar.
     *
     * @param Bill  $bill
     * @param float|null $totalPaid Total sudah dibayar (null = hitung dari DB)
     * @return string
     */
    public function getBillStatus(Bill $bill, ?float $totalPaid = null): string
    {
        if ($bill->status === Bill::STATUS_DIBATALKAN) {
            return Bill::STATUS_DIBATALKAN;
        }

        $paid = $totalPaid ?? $bill->payments()->sum('amount_paid');

        if ($paid <= 0) {
            // Cek apakah sudah lewat jatuh tempo
            return now()->toDateString() > $bill->due_date->toDateString()
                ? Bill::STATUS_LEWAT_JATUH_TEMPO
                : Bill::STATUS_BELUM_BAYAR;
        }

        if ($paid >= $bill->total_amount) {
            return Bill::STATUS_LUNAS;
        }

        return Bill::STATUS_SEBAGIAN;
    }

    /**
     * Perbarui semua tagihan yang melewati jatuh tempo menjadi STATUS_LEWAT_JATUH_TEMPO.
     * Dipanggil oleh scheduler harian.
     *
     * @param int $institutionId
     * @return int Jumlah tagihan yang diperbarui
     */
    public function updateOverdueStatuses(int $institutionId): int
    {
        return Bill::forInstitution($institutionId)
                   ->whereIn('status', [Bill::STATUS_BELUM_BAYAR, Bill::STATUS_SEBAGIAN])
                   ->where('due_date', '<', now()->toDateString())
                   ->update(['status' => Bill::STATUS_LEWAT_JATUH_TEMPO]);
    }

    /**
     * Tambah denda ke tagihan.
     *
     * @param Bill  $bill
     * @param float $fineAmount
     * @return Bill
     */
    public function addFine(Bill $bill, float $fineAmount): Bill
    {
        $bill->update([
            'fine'         => $bill->fine + $fineAmount,
            'total_amount' => $bill->amount - $bill->discount + $bill->fine + $fineAmount,
        ]);

        return $bill->fresh();
    }

    /**
     * Batalkan tagihan (hanya yang belum ada pembayaran).
     *
     * @param Bill $bill
     * @throws \Exception
     */
    public function cancelBill(Bill $bill): void
    {
        if ($bill->payments()->exists()) {
            throw new \Exception('Tagihan yang sudah memiliki pembayaran tidak dapat dibatalkan.');
        }

        $bill->update(['status' => Bill::STATUS_DIBATALKAN]);
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    /**
     * Generate nomor tagihan unik.
     * Format: TGH-{institutionId}-{YYYYMMdd}-{sequence}
     */
    protected function generateBillNumber(int $institutionId): string
    {
        $prefix   = 'TGH-' . str_pad($institutionId, 3, '0', STR_PAD_LEFT);
        $date     = now()->format('Ymd');
        $today    = $prefix . '-' . $date;

        // Hitung tagihan hari ini untuk sequence
        $count = Bill::where('bill_number', 'like', $today . '%')
                     ->withTrashed()
                     ->count();

        return $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Bangun deskripsi tagihan otomatis.
     */
    protected function buildDescription(PaymentType $paymentType, ?int $month, int $year): string
    {
        if ($month) {
            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];
            return $paymentType->name . ' ' . $namaBulan[$month] . ' ' . $year;
        }

        return $paymentType->name . ' Tahun ' . $year;
    }

    /**
     * Dapatkan ID tahun ajaran aktif lembaga.
     */
    protected function getActiveSchoolYearId(int $institutionId): ?int
    {
        return SchoolYear::where('institution_id', $institutionId)
                         ->where('is_active', true)
                         ->value('id');
    }
}
