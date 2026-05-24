<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Lembaga (Institutions)
 *
 * Tabel ini menjadi dasar multi-tenant. Setiap lembaga (sekolah)
 * memiliki datanya sendiri yang dipisahkan melalui institution_id.
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('Nama lembaga/sekolah');
            $table->string('code', 20)->unique()->comment('Kode unik lembaga (mis: SDN001)');
            $table->string('address')->nullable()->comment('Alamat lengkap lembaga');
            $table->string('city', 50)->nullable()->comment('Kota/kabupaten');
            $table->string('province', 50)->nullable()->comment('Provinsi');
            $table->string('postal_code', 10)->nullable()->comment('Kode pos');
            $table->string('phone', 20)->nullable()->comment('Nomor telepon lembaga');
            $table->string('email', 100)->nullable()->unique()->comment('Email lembaga');
            $table->string('website', 100)->nullable()->comment('Website lembaga');
            $table->string('principal_name', 100)->nullable()->comment('Nama kepala sekolah');
            $table->string('npsn', 20)->nullable()->unique()->comment('Nomor Pokok Sekolah Nasional');
            $table->string('logo_path')->nullable()->comment('Path logo lembaga');
            $table->text('description')->nullable()->comment('Deskripsi lembaga');
            $table->enum('type', ['SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTS', 'MA', 'LAINNYA'])
                  ->default('SD')->comment('Jenis/tingkat sekolah');
            $table->boolean('is_active')->default(true)->comment('Status aktif lembaga');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
