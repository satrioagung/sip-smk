<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Template Kwitansi (Receipt Templates)
 *
 * Menyimpan template kwitansi kustom per lembaga.
 * Memungkinkan setiap lembaga memiliki format kwitansi sendiri.
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('receipt_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga pemilik template');
            $table->string('name', 100)->comment('Nama template kwitansi');
            $table->boolean('is_default')->default(false)->comment('Apakah template ini yang digunakan secara default?');
            $table->string('header_text', 200)->nullable()->comment('Teks header kwitansi');
            $table->string('footer_text', 200)->nullable()->comment('Teks footer kwitansi');
            $table->string('logo_path')->nullable()->comment('Path logo khusus untuk kwitansi');
            $table->string('primary_color', 10)->default('#1e40af')->comment('Warna utama kwitansi (hex)');
            $table->string('font_family', 50)->default('Helvetica')->comment('Font yang digunakan');
            $table->boolean('show_qrcode')->default(true)->comment('Tampilkan QR code di kwitansi?');
            $table->boolean('show_watermark')->default(false)->comment('Tampilkan watermark di kwitansi?');
            $table->string('paper_size', 10)->default('A4')->comment('Ukuran kertas (A4, A5, Letter)');
            $table->enum('orientation', ['portrait', 'landscape'])->default('portrait')
                  ->comment('Orientasi kertas');
            $table->json('custom_fields')->nullable()->comment('Field tambahan kustom dalam format JSON');
            $table->text('custom_css')->nullable()->comment('CSS kustom untuk template');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['institution_id', 'is_default']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_templates');
    }
};
