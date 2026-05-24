<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model: Jenis Pembayaran (PaymentType)
 *
 * Mendefinisikan jenis-jenis pembayaran yang tersedia di lembaga.
 * Contoh: SPP Bulanan Rp300.000, Uang Bangunan Rp2.000.000, dll.
 *
 * @property int $id
 * @property int $institution_id ID lembaga
 * @property string $name Nama jenis pembayaran
 * @property string $code Kode unik per lembaga
 * @property string|null $description Deskripsi
 * @property float $amount Nominal dalam Rupiah
 * @property bool $is_recurring Apakah berulang?
 * @property string $frequency Frekuensi (bulanan/tahunan/sekali/bebas)
 * @property bool $is_active Status aktif
 */
class PaymentType extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'payment_types';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'name',
        'code',
        'description',
        'amount',
        'is_recurring',
        'frequency',
        'is_active',
        'sort_order',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'amount'       => 'decimal:2',
        'is_recurring' => 'boolean',
        'is_active'    => 'boolean',
        'sort_order'   => 'integer',
        'deleted_at'   => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga pemilik jenis pembayaran ini.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    /**
     * Tagihan yang menggunakan jenis pembayaran ini.
     */
    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class, 'payment_type_id');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter jenis pembayaran berdasarkan lembaga.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Filter jenis pembayaran yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Urutkan berdasarkan sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan format nominal dalam Rupiah.
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Mendapatkan label frekuensi dalam Bahasa Indonesia.
     */
    public function getFrequencyLabelAttribute(): string
    {
        return match ($this->frequency) {
            'bulanan'  => 'Per Bulan',
            'tahunan'  => 'Per Tahun',
            'sekali'   => 'Sekali Bayar',
            'bebas'    => 'Bebas',
            default    => ucfirst($this->frequency),
        };
    }
}
