<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model: Lembaga (Institution)
 *
 * Model dasar untuk sistem multi-tenant. Setiap lembaga memiliki
 * data siswa, pembayaran, dan konfigurasi sendiri-sendiri.
 *
 * @property int $id
 * @property string $name Nama lembaga
 * @property string $code Kode unik lembaga
 * @property string|null $address Alamat lembaga
 * @property string|null $city Kota
 * @property string|null $province Provinsi
 * @property string|null $postal_code Kode pos
 * @property string|null $phone Telepon
 * @property string|null $email Email
 * @property string|null $website Website
 * @property string|null $principal_name Nama kepala sekolah
 * @property string|null $npsn NPSN
 * @property string|null $logo_path Path logo
 * @property string|null $description Deskripsi
 * @property string $type Jenis sekolah
 * @property bool $is_active Status aktif
 */
class Institution extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'institutions';

    /**
     * Jenis/Jenjang Sekolah yang tersedia.
     */
    public const TYPES = [
        'TK'      => 'Taman Kanak-Kanak (TK)',
        'SD'      => 'Sekolah Dasar (SD)',
        'SMP'     => 'Sekolah Menengah Pertama (SMP)',
        'SMA'     => 'Sekolah Menengah Atas (SMA)',
        'SMK'     => 'Sekolah Menengah Kejuruan (SMK)',
        'MI'      => 'Madrasah Ibtidaiyah (MI)',
        'MTS'     => 'Madrasah Tsanawiyah (MTs)',
        'MA'      => 'Madrasah Aliyah (MA)',
        'LAINNYA' => 'Lainnya',
    ];

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'name',
        'code',
        'address',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'website',
        'principal_name',
        'npsn',
        'logo_path',
        'description',
        'type',
        'is_active',
        'theme_color',
        'receipt_prefix',
        'receipt_footer',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'is_active'  => 'boolean',
        'deleted_at' => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Pengguna yang tergabung dalam lembaga ini.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'institution_id');
    }

    /**
     * Tahun ajaran milik lembaga ini.
     */
    public function schoolYears(): HasMany
    {
        return $this->hasMany(SchoolYear::class, 'institution_id');
    }

    /**
     * Kelas-kelas yang dimiliki lembaga ini.
     */
    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'institution_id');
    }

    /**
     * Siswa yang terdaftar di lembaga ini.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'institution_id');
    }

    /**
     * Jenis pembayaran yang dimiliki lembaga ini.
     */
    public function paymentTypes(): HasMany
    {
        return $this->hasMany(PaymentType::class, 'institution_id');
    }

    /**
     * Tagihan yang dimiliki lembaga ini.
     */
    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class, 'institution_id');
    }

    /**
     * Pembayaran yang dimiliki lembaga ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'institution_id');
    }

    /**
     * Template kwitansi milik lembaga ini.
     */
    public function receiptTemplates(): HasMany
    {
        return $this->hasMany(ReceiptTemplate::class, 'institution_id');
    }

    /**
     * Log aktivitas lembaga ini.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'institution_id');
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan URL logo lembaga.
     */
    public function getLogoUrlAttribute(): string
    {
        if ($this->logo_path) {
            return asset('storage/' . $this->logo_path);
        }

        return asset('images/default-logo.png');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter lembaga berdasarkan status aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Mendapatkan tahun ajaran yang sedang aktif.
     */
    public function getActiveSchoolYearAttribute(): ?SchoolYear
    {
        return $this->schoolYears()->where('is_active', true)->first();
    }

    /**
     * Mendapatkan label jenis sekolah dalam Bahasa Indonesia.
     */
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? 'Lainnya';
    }

    /**
     * Mendapatkan warna tema dengan default fallback.
     */
    public function getThemeColorAttribute(?string $value): string
    {
        return $value ?? '#2563eb';
    }

    /**
     * Mendapatkan prefix kwitansi dengan default fallback.
     */
    public function getReceiptPrefixAttribute(?string $value): string
    {
        return $value ?? 'KWT';
    }

    /**
     * Scope: filter berdasarkan jenis sekolah.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: search berdasarkan nama atau kode.
     */
    public function scopeSearch($query, ?string $keyword)
    {
        if (!$keyword) return $query;
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ilike', "%{$keyword}%")
              ->orWhere('code', 'ilike', "%{$keyword}%")
              ->orWhere('city', 'ilike', "%{$keyword}%");
        });
    }
}
