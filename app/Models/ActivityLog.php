<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model: Log Aktivitas (ActivityLog)
 *
 * Mencatat semua aktivitas penting dalam sistem untuk keperluan audit.
 * Log ini bersifat immutable (tidak bisa diubah atau dihapus).
 * Tidak menggunakan SoftDeletes karena log adalah catatan permanen.
 *
 * @property int $id
 * @property int|null $institution_id ID lembaga
 * @property int|null $user_id ID pengguna
 * @property string $action Jenis aksi
 * @property string $module Modul yang diakses
 * @property string $description Deskripsi aktivitas
 * @property string|null $subject_type Tipe model
 * @property int|null $subject_id ID record
 * @property array|null $old_values Nilai lama
 * @property array|null $new_values Nilai baru
 * @property string|null $ip_address IP address
 * @property bool $is_success Status keberhasilan
 */
class ActivityLog extends Model
{
    /**
     * Nama tabel di database.
     */
    protected $table = 'activity_logs';

    /**
     * Log tidak memiliki kolom updated_at.
     */
    const UPDATED_AT = null;

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'user_id',
        'action',
        'module',
        'description',
        'subject_type',
        'subject_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'is_success',
        'error_message',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'old_values'  => 'array',
        'new_values'  => 'array',
        'is_success'  => 'boolean',
        'created_at'  => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga terkait log ini.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    /**
     * Pengguna yang melakukan aksi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter log berdasarkan lembaga.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Filter log berdasarkan aksi.
     */
    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Filter log berdasarkan modul.
     */
    public function scopeByModule($query, string $module)
    {
        return $query->where('module', $module);
    }

    /**
     * Filter log berhasil/gagal.
     */
    public function scopeSuccessful($query, bool $success = true)
    {
        return $query->where('is_success', $success);
    }

    // =========================================================================
    // STATIC HELPER
    // =========================================================================

    /**
     * Catat aktivitas baru ke dalam log.
     *
     * @param array $data Data log aktivitas
     */
    public static function catat(array $data): self
    {
        return static::create(array_merge([
            'institution_id' => auth()->user()?->institution_id,
            'user_id'        => auth()->id(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'url'            => request()->fullUrl(),
            'method'         => request()->method(),
            'is_success'     => true,
        ], $data));
    }
}
