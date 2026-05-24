<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Siswa (Students)
 *
 * Menyimpan data lengkap siswa per lembaga.
 * Setiap siswa terhubung ke akun user untuk akses portal.
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga tempat siswa terdaftar');
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null')
                  ->comment('ID akun user siswa/orang tua (opsional)');
            $table->foreignId('class_id')
                  ->nullable()
                  ->constrained('classes')
                  ->onDelete('set null')
                  ->comment('ID kelas siswa saat ini');
            $table->string('nis', 20)->comment('Nomor Induk Siswa');
            $table->string('nisn', 20)->nullable()->comment('Nomor Induk Siswa Nasional');
            $table->string('name', 100)->comment('Nama lengkap siswa');
            $table->enum('gender', ['L', 'P'])->comment('Jenis kelamin (L=Laki-laki, P=Perempuan)');
            $table->date('birth_date')->nullable()->comment('Tanggal lahir');
            $table->string('birth_place', 50)->nullable()->comment('Tempat lahir');
            $table->text('address')->nullable()->comment('Alamat lengkap siswa');
            $table->string('phone', 20)->nullable()->comment('Nomor telepon siswa');
            $table->string('parent_name', 100)->nullable()->comment('Nama orang tua/wali');
            $table->string('parent_phone', 20)->nullable()->comment('Nomor telepon orang tua/wali');
            $table->string('parent_email', 100)->nullable()->comment('Email orang tua/wali');
            $table->string('photo_path')->nullable()->comment('Path foto siswa');
            $table->date('entry_date')->nullable()->comment('Tanggal masuk sekolah');
            $table->date('exit_date')->nullable()->comment('Tanggal keluar sekolah');
            $table->enum('status', ['aktif', 'lulus', 'pindah', 'dikeluarkan', 'cuti'])
                  ->default('aktif')->comment('Status siswa');
            $table->text('notes')->nullable()->comment('Catatan tambahan tentang siswa');
            $table->timestamps();
            $table->softDeletes();

            // NIS unik per lembaga
            $table->unique(['institution_id', 'nis']);
            $table->index(['institution_id', 'status']);
            $table->index(['institution_id', 'class_id']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
