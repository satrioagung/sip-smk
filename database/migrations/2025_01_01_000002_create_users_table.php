<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Modifikasi Tabel Users
 *
 * Menambahkan kolom institution_id dan kolom tambahan
 * untuk mendukung multi-tenant dan informasi pengguna.
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->nullable()
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga tempat pengguna terdaftar (null = Super Admin)');
            $table->string('name', 100)->comment('Nama lengkap pengguna');
            $table->string('username', 50)->unique()->comment('Username untuk login');
            $table->string('email', 100)->unique()->comment('Email pengguna');
            $table->string('phone', 20)->nullable()->comment('Nomor telepon');
            $table->string('avatar')->nullable()->comment('Path foto profil');
            $table->string('nip', 30)->nullable()->comment('Nomor Induk Pegawai');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->comment('Password terenkripsi');
            $table->boolean('is_active')->default(true)->comment('Status aktif pengguna');
            $table->timestamp('last_login_at')->nullable()->comment('Waktu login terakhir');
            $table->string('last_login_ip', 45)->nullable()->comment('IP saat login terakhir');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            // Index untuk performa query multi-tenant
            $table->index('institution_id');
            $table->index('is_active');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
