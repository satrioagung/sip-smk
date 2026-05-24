<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model: Tahun Ajaran (SchoolYear)
 *
 * Menyimpan data tahun ajaran per lembaga.
 * Hanya boleh ada satu tahun ajaran aktif per lembaga.
 *
 * @property int $id
 * @property int $institution_id ID lembaga
 * @property string $name Nama tahun ajaran (mis: 2024/2025)
 * @property \Carbon\Carbon $start_date Tanggal mulai
 * @property \Carbon\Carbon $end_date Tanggal berakhir
 * @property bool $is_active Status aktif
 * @property string|null $description Keterangan
 */
class SchoolYear extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'school_years';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'name',
        'start_date',
        'end_date',
        'is_active',
        'description',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_active'  => 'boolean',
        'deleted_at' => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga pemilik tahun ajaran ini.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    /**
     * Kelas-kelas dalam tahun ajaran ini.
     */
    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'school_year_id');
    }

    /**
     * Tagihan dalam tahun ajaran ini.
     */
    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class, 'school_year_id');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter berdasarkan lembaga.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Filter tahun ajaran yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan format periode tahun ajaran.
     */
    public function getPeriodAttribute(): string
    {
        return $this->start_date->format('d M Y') . ' - ' . $this->end_date->format('d M Y');
    }
}
