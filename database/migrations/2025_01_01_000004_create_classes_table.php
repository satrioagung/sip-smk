<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Kelas (Classes)
 *
 * Menyimpan data kelas per lembaga dan tahun ajaran.
 * Contoh: Kelas 7A, 7B, 10 IPA 1, dst.
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga pemilik kelas');
            $table->foreignId('school_year_id')
                  ->constrained('school_years')
                  ->onDelete('cascade')
                  ->comment('ID tahun ajaran kelas ini');
            $table->string('name', 50)->comment('Nama kelas (mis: 7A, 10 IPA 1)');
            $table->integer('grade')->comment('Tingkat/kelas (mis: 7, 8, 10, 11)');
            $table->string('major', 50)->nullable()->comment('Jurusan (untuk SMK/SMA, mis: IPA, TKJ)');
            $table->string('homeroom_teacher', 100)->nullable()->comment('Nama wali kelas');
            $table->integer('capacity')->default(30)->comment('Kapasitas maksimal siswa');
            $table->text('description')->nullable()->comment('Keterangan tambahan');
            $table->boolean('is_active')->default(true)->comment('Status aktif kelas');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['institution_id', 'school_year_id']);
            $table->index(['institution_id', 'grade']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
