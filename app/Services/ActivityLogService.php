<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Service: Activity Log
 *
 * Mencatat semua aksi penting ke activity_logs dengan konteks lengkap:
 * subject type/id, old/new values, IP, user agent.
 *
 * Penggunaan:
 *   app(ActivityLogService::class)->log('bayar', $payment, ['nominal' => 50000]);
 *   ActivityLogService::write('login', null, ['email' => 'user@mail.com']);
 */
class ActivityLogService
{
    // =========================================================================
    // AKSI YANG TERSEDIA
    // =========================================================================
    public const AKSI_LOGIN           = 'login';
    public const AKSI_LOGOUT          = 'logout';
    public const AKSI_TAMBAH          = 'tambah';
    public const AKSI_UBAH            = 'ubah';
    public const AKSI_HAPUS           = 'hapus';
    public const AKSI_PULIHKAN        = 'pulihkan';
    public const AKSI_BAYAR           = 'bayar';
    public const AKSI_GENERATE        = 'generate';
    public const AKSI_EXPORT          = 'export';
    public const AKSI_IMPORT          = 'import';
    public const AKSI_VERIFIKASI      = 'verifikasi';
    public const AKSI_BATAL           = 'batal';
    public const AKSI_TOGGLE          = 'toggle';

    // =========================================================================
    // MODUL YANG TERSEDIA
    // =========================================================================
    public const MODUL_AUTENTIKASI    = 'autentikasi';
    public const MODUL_LEMBAGA        = 'lembaga';
    public const MODUL_SISWA          = 'siswa';
    public const MODUL_KELAS          = 'kelas';
    public const MODUL_JENIS_BAYAR    = 'jenis_bayar';
    public const MODUL_TAGIHAN        = 'tagihan';
    public const MODUL_PEMBAYARAN     = 'pembayaran';
    public const MODUL_LAPORAN        = 'laporan';
    public const MODUL_PENGGUNA       = 'pengguna';

    // =========================================================================
    // METHOD UTAMA
    // =========================================================================

    /**
     * Catat aktivitas ke log.
     *
     * @param string     $action     Jenis aksi (gunakan konstanta AKSI_*)
     * @param Model|null $subject    Model yang menjadi subjek aksi
     * @param array      $properties Data tambahan (old_values, new_values, dsb)
     * @param string     $module     Modul terkait (auto-detect dari subject class)
     * @param bool       $isSuccess  Apakah aksi berhasil?
     */
    public function log(
        string $action,
        ?Model $subject = null,
        array  $properties = [],
        string $module = '',
        bool   $isSuccess = true
    ): ActivityLog {
        if (!$module && $subject) {
            $module = $this->resolveModule($subject);
        }

        $description = $properties['description']
            ?? $this->buildDescription($action, $module, $subject, $properties);

        return ActivityLog::catat([
            'action'         => $action,
            'module'         => $module ?: 'umum',
            'description'    => $description,
            'subject_type'   => $subject ? get_class($subject) : null,
            'subject_id'     => $subject?->getKey(),
            'old_values'     => $properties['old_values'] ?? null,
            'new_values'     => $properties['new_values'] ?? null,
            'is_success'     => $isSuccess,
            'error_message'  => $properties['error_message'] ?? null,
        ]);
    }

    /**
     * Catat perubahan data (ubah) — menyimpan nilai lama dan baru.
     *
     * @param Model $model   Model setelah diubah
     * @param array $oldData Array nilai sebelum diubah
     * @param array $except  Kolom yang dikecualikan dari log
     */
    public function logUpdate(Model $model, array $oldData, array $except = ['updated_at']): ActivityLog
    {
        $newData = $model->only(array_keys($oldData));

        // Hanya simpan kolom yang berubah
        $changes = array_filter($newData, fn($val, $key) => $oldData[$key] !== $val, ARRAY_FILTER_USE_BOTH);
        $oldChanges = array_intersect_key($oldData, $changes);

        // Hapus kolom sensitif
        foreach ($except as $col) {
            unset($changes[$col], $oldChanges[$col]);
        }

        return $this->log(self::AKSI_UBAH, $model, [
            'old_values' => $oldChanges ?: null,
            'new_values' => $changes    ?: null,
        ]);
    }

    /**
     * Catat login sukses.
     */
    public function logLogin(string $email): ActivityLog
    {
        return $this->log(self::AKSI_LOGIN, null, [
            'description' => "Login berhasil: {$email}",
            'new_values'  => ['email' => $email],
        ], self::MODUL_AUTENTIKASI);
    }

    /**
     * Catat logout.
     */
    public function logLogout(string $name): ActivityLog
    {
        return $this->log(self::AKSI_LOGOUT, null, [
            'description' => "Pengguna {$name} keluar dari sistem",
        ], self::MODUL_AUTENTIKASI);
    }

    /**
     * Catat pembayaran SPP.
     */
    public function logPayment(
        \App\Models\Payment $payment,
        string $studentName,
        string $jenisBayar
    ): ActivityLog {
        return $this->log(self::AKSI_BAYAR, $payment, [
            'description' => "Pembayaran {$jenisBayar} untuk {$studentName} — Rp " . number_format($payment->amount_paid, 0, ',', '.'),
            'new_values'  => [
                'nomor'    => $payment->payment_number,
                'nominal'  => $payment->amount_paid,
                'metode'   => $payment->payment_method,
            ],
        ], self::MODUL_PEMBAYARAN);
    }

    /**
     * Catat generate tagihan massal.
     */
    public function logGenerateBill(int $count, string $jenisBayar, string $periode): ActivityLog
    {
        return $this->log(self::AKSI_GENERATE, null, [
            'description' => "Generate {$count} tagihan {$jenisBayar} periode {$periode}",
            'new_values'  => ['jumlah' => $count, 'jenis' => $jenisBayar, 'periode' => $periode],
        ], self::MODUL_TAGIHAN);
    }

    // =========================================================================
    // STATIC SHORTCUT
    // =========================================================================

    /**
     * Shortcut static untuk pencatatan cepat.
     */
    public static function write(
        string $action,
        ?Model $subject = null,
        array  $properties = [],
        string $module = ''
    ): ActivityLog {
        return app(self::class)->log($action, $subject, $properties, $module);
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    private function resolveModule(Model $model): string
    {
        $class = class_basename($model);
        return match($class) {
            'Student'     => self::MODUL_SISWA,
            'Payment'     => self::MODUL_PEMBAYARAN,
            'Bill'        => self::MODUL_TAGIHAN,
            'Institution' => self::MODUL_LEMBAGA,
            'User'        => self::MODUL_PENGGUNA,
            'SchoolClass' => self::MODUL_KELAS,
            'PaymentType' => self::MODUL_JENIS_BAYAR,
            default       => Str::snake($class),
        };
    }

    private function buildDescription(string $action, string $module, ?Model $subject, array $props): string
    {
        $actionLabel = match($action) {
            self::AKSI_TAMBAH     => 'Menambahkan',
            self::AKSI_UBAH       => 'Mengubah',
            self::AKSI_HAPUS      => 'Menghapus',
            self::AKSI_PULIHKAN   => 'Memulihkan',
            self::AKSI_BAYAR      => 'Memproses pembayaran',
            self::AKSI_GENERATE   => 'Membuat',
            self::AKSI_EXPORT     => 'Mengekspor',
            self::AKSI_IMPORT     => 'Mengimpor',
            self::AKSI_TOGGLE     => 'Mengubah status',
            default               => ucfirst($action),
        };

        $moduleLabel = str_replace('_', ' ', $module);
        $subjectName = $subject ? ($subject->name ?? $subject->getKey() ?? '') : '';

        return trim("{$actionLabel} data {$moduleLabel}" . ($subjectName ? ": {$subjectName}" : ''));
    }
}
