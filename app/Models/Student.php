<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model: Siswa (Student)
 *
 * Menyimpan data lengkap siswa per lembaga.
 * Setiap siswa dapat memiliki akun user untuk akses portal.
 *
 * @property int $id
 * @property int $institution_id ID lembaga
 * @property int|null $user_id ID akun user
 * @property int|null $class_id ID kelas
 * @property string $nis Nomor Induk Siswa
 * @property string|null $nisn Nomor Induk Siswa Nasional
 * @property string $name Nama lengkap
 * @property string $gender Jenis kelamin (L/P)
 * @property \Carbon\Carbon|null $birth_date Tanggal lahir
 * @property string $status Status siswa
 */
class Student extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'students';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'user_id',
        'class_id',
        'nis',
        'nisn',
        'name',
        'gender',
        'birth_date',
        'birth_place',
        'address',
        'phone',
        'parent_name',
        'parent_phone',
        'parent_email',
        'photo_path',
        'entry_date',
        'exit_date',
        'status',
        'notes',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'birth_date' => 'date',
        'entry_date' => 'date',
        'exit_date'  => 'date',
        'deleted_at' => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga tempat siswa terdaftar.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    /**
     * Akun user siswa/orang tua.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Kelas siswa saat ini.
     */
    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Tagihan-tagihan siswa ini.
     */
    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class, 'student_id');
    }

    /**
     * Pembayaran-pembayaran siswa ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter siswa berdasarkan lembaga.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Filter siswa yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Filter berdasarkan kelas.
     */
    public function scopeInClass($query, int $classId)
    {
        return $query->where('class_id', $classId);
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan URL foto siswa.
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
        }

        return asset('images/default-student.png');
    }

    /**
     * Mendapatkan label jenis kelamin dalam Bahasa Indonesia.
     */
    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Mendapatkan label status siswa dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'aktif'       => 'Aktif',
            'lulus'       => 'Lulus',
            'pindah'      => 'Pindah Sekolah',
            'dikeluarkan' => 'Dikeluarkan',
            'cuti'        => 'Cuti',
            default       => ucfirst($this->status),
        };
    }

    /**
     * Mendapatkan total tagihan yang belum dibayar.
     */
    public function getTotalUnpaidAttribute(): float
    {
        return $this->bills()
                    ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                    ->sum('total_amount')
               - $this->payments()->sum('amount_paid');
    }
}
