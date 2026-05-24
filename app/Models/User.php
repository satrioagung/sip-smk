<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Model: Pengguna (User)
 *
 * Pengguna sistem dengan dukungan multi-role via Spatie Permission.
 * Setiap pengguna (kecuali Super Admin) terikat pada satu lembaga.
 *
 * @property int $id
 * @property int|null $institution_id ID lembaga
 * @property string $name Nama lengkap
 * @property string $username Username login
 * @property string $email Email
 * @property string|null $phone Telepon
 * @property string|null $avatar Path foto profil
 * @property string|null $nip Nomor Induk Pegawai
 * @property bool $is_active Status aktif
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'name',
        'username',
        'email',
        'phone',
        'avatar',
        'nip',
        'password',
        'is_active',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * Kolom yang disembunyikan dari serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'is_active'         => 'boolean',
        'password'          => 'hashed',
        'deleted_at'        => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga tempat pengguna ini terdaftar.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    /**
     * Data siswa (jika pengguna adalah siswa/orang tua).
     */
    public function student(): HasMany
    {
        return $this->hasMany(Student::class, 'user_id');
    }

    /**
     * Pembayaran yang diproses oleh pengguna ini (bendahara).
     */
    public function processedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'processed_by');
    }

    /**
     * Pembayaran yang diverifikasi oleh pengguna ini.
     */
    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }

    /**
     * Log aktivitas pengguna ini.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter pengguna berdasarkan lembaga.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $institutionId ID lembaga
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Filter pengguna yang aktif saja.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan URL avatar pengguna.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        return asset('images/default-avatar.png');
    }

    /**
     * Cek apakah pengguna adalah Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    /**
     * Cek apakah pengguna adalah Admin Sekolah.
     */
    public function isAdminSekolah(): bool
    {
        return $this->hasRole('admin-sekolah');
    }

    /**
     * Cek apakah pengguna adalah Bendahara.
     */
    public function isBendahara(): bool
    {
        return $this->hasRole('bendahara');
    }

    /**
     * Cek apakah pengguna adalah Siswa/Orang Tua.
     */
    public function isSiswa(): bool
    {
        return $this->hasRole('siswa');
    }

    /**
     * Mendapatkan label peran dalam Bahasa Indonesia.
     */
    public function getRoleLabelAttribute(): string
    {
        $role = $this->roles->first();

        if (!$role) {
            return 'Tidak Ada Peran';
        }

        return match ($role->name) {
            'super-admin'   => 'Super Admin',
            'admin-sekolah' => 'Admin Sekolah',
            'bendahara'     => 'Bendahara',
            'siswa'         => 'Siswa/Orang Tua',
            default         => ucfirst($role->name),
        };
    }
}
