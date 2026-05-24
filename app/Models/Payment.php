<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model: Pembayaran (Payment)
 *
 * Menyimpan transaksi pembayaran yang dilakukan siswa.
 * Setiap pembayaran menghasilkan nomor kwitansi unik.
 *
 * @property int $id
 * @property int $institution_id ID lembaga
 * @property int $bill_id ID tagihan
 * @property int $student_id ID siswa
 * @property int $processed_by ID bendahara
 * @property string $payment_number Nomor kwitansi
 * @property float $amount_paid Jumlah dibayar
 * @property float $change_amount Kembalian
 * @property string $payment_method Metode pembayaran
 * @property string|null $reference_number Nomor referensi
 * @property \Carbon\Carbon $payment_date Tanggal pembayaran
 * @property bool $is_verified Status verifikasi
 */
class Payment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'payments';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'bill_id',
        'student_id',
        'processed_by',
        'payment_number',
        'amount_paid',
        'change_amount',
        'payment_method',
        'reference_number',
        'payment_date',
        'bank_name',
        'notes',
        'is_verified',
        'verified_by',
        'verified_at',
        'receipt_path',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'amount_paid'   => 'decimal:2',
        'change_amount' => 'decimal:2',
        'payment_date'  => 'datetime',
        'verified_at'   => 'datetime',
        'is_verified'   => 'boolean',
        'deleted_at'    => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga pemilik transaksi ini.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    /**
     * Tagihan yang dibayar.
     */
    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class, 'bill_id');
    }

    /**
     * Siswa yang membayar.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Bendahara yang memproses pembayaran.
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Pengguna yang memverifikasi pembayaran.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter pembayaran berdasarkan lembaga.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Filter pembayaran berdasarkan tanggal.
     */
    public function scopeForDate($query, string $date)
    {
        return $query->whereDate('payment_date', $date);
    }

    /**
     * Filter pembayaran berdasarkan rentang tanggal.
     */
    public function scopeForDateRange($query, string $startDate, string $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * Filter berdasarkan metode pembayaran.
     */
    public function scopeByMethod($query, string $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Filter pembayaran yang sudah diverifikasi.
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan format jumlah pembayaran dalam Rupiah.
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount_paid, 0, ',', '.');
    }

    /**
     * Mendapatkan label metode pembayaran dalam Bahasa Indonesia.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'tunai'       => 'Tunai',
            'transfer'    => 'Transfer Bank',
            'qris'        => 'QRIS',
            'kartu_debit' => 'Kartu Debit',
            'kartu_kredit' => 'Kartu Kredit',
            'lainnya'     => 'Lainnya',
            default       => ucfirst($this->payment_method),
        };
    }

    /**
     * Mendapatkan URL kwitansi PDF jika ada.
     */
    public function getReceiptUrlAttribute(): ?string
    {
        if ($this->receipt_path) {
            return asset('storage/' . $this->receipt_path);
        }

        return null;
    }
}
