<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Log Aktivitas (Activity Logs)
 *
 * Mencatat semua aktivitas penting dalam sistem untuk audit trail.
 * Setiap aksi penting akan direkam di sini.
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->nullable()
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga (null untuk aksi Super Admin)');
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null')
                  ->comment('ID pengguna yang melakukan aksi');
            $table->string('action', 50)->comment('Jenis aksi (mis: login, bayar, hapus)');
            $table->string('module', 50)->comment('Modul/fitur yang diakses (mis: pembayaran, siswa)');
            $table->string('description', 500)->comment('Deskripsi lengkap aktivitas');
            $table->string('subject_type', 100)->nullable()->comment('Tipe model yang dimodifikasi');
            $table->unsignedBigInteger('subject_id')->nullable()->comment('ID record yang dimodifikasi');
            $table->json('old_values')->nullable()->comment('Nilai sebelum perubahan');
            $table->json('new_values')->nullable()->comment('Nilai setelah perubahan');
            $table->string('ip_address', 45)->nullable()->comment('Alamat IP pengguna');
            $table->text('user_agent')->nullable()->comment('Browser/perangkat pengguna');
            $table->string('url', 500)->nullable()->comment('URL yang diakses');
            $table->string('method', 10)->nullable()->comment('HTTP method (GET, POST, PUT, DELETE)');
            $table->boolean('is_success')->default(true)->comment('Apakah aksi berhasil?');
            $table->text('error_message')->nullable()->comment('Pesan error jika gagal');
            $table->timestamp('created_at')->useCurrent()->comment('Waktu aktivitas');
            // Tidak ada updated_at dan softDeletes pada log aktivitas
            // Log tidak boleh diubah atau dihapus

            $table->index(['institution_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index(['action', 'module']);
            $table->index(['subject_type', 'subject_id']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
