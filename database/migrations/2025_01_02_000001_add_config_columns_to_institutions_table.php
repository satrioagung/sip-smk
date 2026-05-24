<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tambah Kolom Konfigurasi ke Tabel Institutions
 *
 * Menambahkan kolom konfigurasi struk (kwitansi):
 * - theme_color    : Warna tema/brand lembaga (hex color)
 * - receipt_prefix : Prefix nomor kwitansi (contoh: KWT, SPP)
 * - receipt_footer : Teks footer di bagian bawah kwitansi
 * - TK             : Tambahkan jenjang TK ke enum type
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            // Warna tema lembaga (hex, contoh: #2563eb)
            $table->string('theme_color', 10)
                  ->default('#2563eb')
                  ->after('logo_path')
                  ->comment('Warna tema brand lembaga (hex color)');

            // Prefix nomor kwitansi/struk
            $table->string('receipt_prefix', 10)
                  ->default('KWT')
                  ->after('theme_color')
                  ->comment('Prefix nomor kwitansi, mis: KWT, SPP, BYR');

            // Footer teks kwitansi
            $table->text('receipt_footer')
                  ->nullable()
                  ->after('receipt_prefix')
                  ->comment('Teks footer yang muncul di bawah kwitansi/struk');
        });

        // Ubah enum type agar mencakup TK
        // PostgreSQL: gunakan ALTER TYPE atau cukup ubah constraint
        // Untuk PostgreSQL, kita drop dan recreate constraint
        \DB::statement("ALTER TABLE institutions DROP CONSTRAINT IF EXISTS institutions_type_check");
        \DB::statement("ALTER TABLE institutions ADD CONSTRAINT institutions_type_check CHECK (type IN ('TK','SD','SMP','SMA','SMK','MI','MTS','MA','LAINNYA'))");
    }

    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->dropColumn(['theme_color', 'receipt_prefix', 'receipt_footer']);
        });

        \DB::statement("ALTER TABLE institutions DROP CONSTRAINT IF EXISTS institutions_type_check");
        \DB::statement("ALTER TABLE institutions ADD CONSTRAINT institutions_type_check CHECK (type IN ('SD','SMP','SMA','SMK','MI','MTS','MA','LAINNYA'))");
    }
};
