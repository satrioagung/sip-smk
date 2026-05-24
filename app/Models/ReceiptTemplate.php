<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model: Template Kwitansi (ReceiptTemplate)
 *
 * Menyimpan konfigurasi template kwitansi per lembaga.
 * Setiap lembaga dapat memiliki beberapa template, tapi hanya
 * satu yang menjadi default.
 *
 * @property int $id
 * @property int $institution_id ID lembaga
 * @property string $name Nama template
 * @property bool $is_default Template default?
 * @property string|null $header_text Teks header
 * @property string|null $footer_text Teks footer
 * @property string $primary_color Warna utama (hex)
 * @property string $font_family Font
 * @property bool $show_qrcode Tampilkan QR?
 * @property string $paper_size Ukuran kertas
 */
class ReceiptTemplate extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'receipt_templates';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'institution_id',
        'name',
        'is_default',
        'header_text',
        'footer_text',
        'logo_path',
        'primary_color',
        'font_family',
        'show_qrcode',
        'show_watermark',
        'paper_size',
        'orientation',
        'custom_fields',
        'custom_css',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'is_default'     => 'boolean',
        'show_qrcode'    => 'boolean',
        'show_watermark' => 'boolean',
        'custom_fields'  => 'array',
        'deleted_at'     => 'datetime',
    ];

    // =========================================================================
    // RELASI
    // =========================================================================

    /**
     * Lembaga pemilik template ini.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    // =========================================================================
    // SCOPE
    // =========================================================================

    /**
     * Filter template berdasarkan lembaga.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    /**
     * Ambil template default lembaga.
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    // =========================================================================
    // ACCESSOR
    // =========================================================================

    /**
     * Mendapatkan URL logo kwitansi.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo_path) {
            return asset('storage/' . $this->logo_path);
        }

        return null;
    }
}
