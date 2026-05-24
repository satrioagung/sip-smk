<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Jenis Pembayaran (Payment Types)
 *
 * Mendefinisikan jenis-jenis pembayaran yang ada di setiap lembaga.
 * Contoh: SPP Bulanan, Uang Bangunan, Uang Seragam, dst.
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('payment_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga pemilik jenis pembayaran');
            $table->string('name', 100)->comment('Nama jenis pembayaran (mis: SPP Bulanan)');
            $table->string('code', 20)->comment('Kode unik jenis pembayaran per lembaga');
            $table->text('description')->nullable()->comment('Deskripsi jenis pembayaran');
            $table->decimal('amount', 15, 2)->default(0)->comment('Nominal pembayaran dalam Rupiah');
            $table->boolean('is_recurring')->default(false)->comment('Apakah pembayaran berulang (bulanan)?');
            $table->enum('frequency', ['bulanan', 'tahunan', 'sekali', 'bebas'])
                  ->default('sekali')->comment('Frekuensi pembayaran');
            $table->boolean('is_active')->default(true)->comment('Status aktif jenis pembayaran');
            $table->integer('sort_order')->default(0)->comment('Urutan tampilan');
            $table->timestamps();
            $table->softDeletes();

            // Kode unik per lembaga
            $table->unique(['institution_id', 'code']);
            $table->index(['institution_id', 'is_active']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_types');
    }
};
