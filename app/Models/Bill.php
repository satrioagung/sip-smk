<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model: Tagihan (Bill)
 *
 * Menyimpan tagihan yang dikeluarkan untuk siswa.
 * Tagihan memiliki status yang berubah sesuai pembayaran.
 *
 * @property int $id
 * @property int $institution_id ID lembaga
 * @property int $student_id ID siswa
 * @property int $payment_type_id ID jenis pembayaran
 * @property int $school_year_id ID tahun ajaran
 * @property string $bill_number Nomor tagihan
 * @property int|null $month Bulan (1-12)
 * @property int|null $year Tahun
 * @property float $amount Nominal tagihan
 * @property float $discount Diskon
 * @property float $fine Denda
 * @property float $total_amount Total tagihan
 * @property \Carbon\Carbon $due_date Jatuh tempo
 * @property string $status Status tagihan
 */
class Bill extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'bills';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'student_id',
        'payment_type_id',
        'school_year_id',
        'bill_number',
        'description',
        'month',
        'year',
        'amount',
        'discount',
        'fine',
        'total_amount',
        'due_date',
        'status',
        'notes',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'month'        => 'integer',
        'year'         => 'integer',
        'amount'       => 'decimal:2',
        'discount'     => 'decimal:2',
        'fine'         => 'decimal:2',
        'total_amount' => 'decimal:2',
        'due_date'     => 'date',
        'deleted_at'   => 'datetime',
    ];

    /**
     * Status tagihan yang tersedia.
     */
    const STATUS_BELUM_BAYAR      = 'belum_bayar';
    const STATUS_SEBAGIAN         = 'sebagian';
    const STATUS_LUNAS            = 'lunas';
    const STATUS_LEWAT_JATUH_TEMPO = 'lewat_jatuh_tempo';
    const STATUS_DIBATALKAN       = 'dibatalkan';

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga pemilik tagihan ini.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    /**
     * Siswa yang ditagih.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Jenis pembayaran tagihan ini.
     */
    public function paymentType(): BelongsTo
    {
        return $this->belongsTo(PaymentType::class, 'payment_type_id');
    }

    /**
     * Tahun ajaran tagihan ini.
     */
    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class, 'school_year_id');
    }

    /**
     * Pembayaran-pembayaran untuk tagihan ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'bill_id');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter tagihan berdasarkan lembaga.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Filter tagihan belum lunas.
     */
    public function scopeUnpaid($query)
    {
        return $query->whereIn('status', [
            self::STATUS_BELUM_BAYAR,
            self::STATUS_SEBAGIAN,
            self::STATUS_LEWAT_JATUH_TEMPO,
        ]);
    }

    /**
     * Filter tagihan yang sudah lunas.
     */
    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_LUNAS);
    }

    /**
     * Filter tagihan yang melewati jatuh tempo.
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', self::STATUS_LEWAT_JATUH_TEMPO)
                     ->orWhere(function ($q) {
                         $q->whereIn('status', [self::STATUS_BELUM_BAYAR, self::STATUS_SEBAGIAN])
                           ->where('due_date', '<', now()->toDateString());
                     });
    }

    /**
     * Filter berdasarkan bulan dan tahun.
     */
    public function scopeForPeriod($query, int $month, int $year)
    {
        return $query->where('month', $month)->where('year', $year);
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan format total tagihan dalam Rupiah.
     */
    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    /**
     * Mendapatkan label bulan dalam Bahasa Indonesia.
     */
    public function getMonthNameAttribute(): string
    {
        if (!$this->month) {
            return '-';
        }

        $bulan = [
            1  => 'Januari',   2  => 'Februari', 3  => 'Maret',
            4  => 'April',     5  => 'Mei',       6  => 'Juni',
            7  => 'Juli',      8  => 'Agustus',   9  => 'September',
            10 => 'Oktober',   11 => 'November',  12 => 'Desember',
        ];

        return $bulan[$this->month] ?? '-';
    }

    /**
     * Mendapatkan label status dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BELUM_BAYAR       => 'Belum Bayar',
            self::STATUS_SEBAGIAN          => 'Bayar Sebagian',
            self::STATUS_LUNAS             => 'Lunas',
            self::STATUS_LEWAT_JATUH_TEMPO => 'Melewati Jatuh Tempo',
            self::STATUS_DIBATALKAN        => 'Dibatalkan',
            default                        => ucfirst($this->status),
        };
    }

    /**
     * Mendapatkan kelas CSS badge status untuk tampilan.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_LUNAS             => 'badge-success',
            self::STATUS_SEBAGIAN          => 'badge-warning',
            self::STATUS_LEWAT_JATUH_TEMPO => 'badge-danger',
            self::STATUS_DIBATALKAN        => 'badge-secondary',
            default                        => 'badge-info',
        };
    }

    /**
     * Mendapatkan sisa tagihan yang belum dibayar.
     */
    public function getRemainingAmountAttribute(): float
    {
        $totalPaid = $this->payments()->sum('amount_paid');
        return max(0, $this->total_amount - $totalPaid);
    }
}
