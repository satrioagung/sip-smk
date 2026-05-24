<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model: Kelas (SchoolClass)
 *
 * Menyimpan data kelas per lembaga dan tahun ajaran.
 * Menggunakan nama SchoolClass (bukan Class) karena 'class' adalah
 * kata kunci yang dicadangkan dalam PHP.
 *
 * @property int $id
 * @property int $institution_id ID lembaga
 * @property int $school_year_id ID tahun ajaran
 * @property string $name Nama kelas
 * @property int $grade Tingkat kelas
 * @property string|null $major Jurusan
 * @property string|null $homeroom_teacher Nama wali kelas
 * @property int $capacity Kapasitas maksimal
 * @property bool $is_active Status aktif
 */
class SchoolClass extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'classes';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'school_year_id',
        'name',
        'grade',
        'major',
        'homeroom_teacher',
        'capacity',
        'description',
        'is_active',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'grade'      => 'integer',
        'capacity'   => 'integer',
        'is_active'  => 'boolean',
        'deleted_at' => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga pemilik kelas ini.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    /**
     * Tahun ajaran kelas ini.
     */
    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class, 'school_year_id');
    }

    /**
     * Siswa-siswa yang berada di kelas ini.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter kelas berdasarkan lembaga.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Filter kelas yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Filter berdasarkan tingkat kelas.
     */
    public function scopeByGrade($query, int $grade)
    {
        return $query->where('grade', $grade);
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan jumlah siswa aktif di kelas ini.
     */
    public function getStudentCountAttribute(): int
    {
        return $this->students()->where('status', 'aktif')->count();
    }

    /**
     * Mendapatkan nama lengkap kelas beserta tingkat.
     */
    public function getFullNameAttribute(): string
    {
        $name = 'Kelas ' . $this->name;

        if ($this->major) {
            $name .= ' ' . $this->major;
        }

        return $name;
    }
}
