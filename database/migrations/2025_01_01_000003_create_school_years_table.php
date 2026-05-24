<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Tahun Ajaran (School Years)
 *
 * Menyimpan data tahun ajaran per lembaga.
 * Setiap lembaga memiliki tahun ajaran aktif masing-masing.
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('school_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga pemilik tahun ajaran');
            $table->string('name', 20)->comment('Nama tahun ajaran (mis: 2024/2025)');
            $table->date('start_date')->comment('Tanggal mulai tahun ajaran');
            $table->date('end_date')->comment('Tanggal berakhir tahun ajaran');
            $table->boolean('is_active')->default(false)->comment('Status aktif tahun ajaran');
            $table->text('description')->nullable()->comment('Keterangan tambahan');
            $table->timestamps();
            $table->softDeletes();

            // Setiap lembaga hanya boleh punya satu tahun ajaran dengan nama yang sama
            $table->unique(['institution_id', 'name']);
            $table->index(['institution_id', 'is_active']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_years');
    }
};
