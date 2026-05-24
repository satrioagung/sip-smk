<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Tagihan (Bills)
 *
 * Menyimpan tagihan yang dibuat untuk siswa.
 * Tagihan bisa dibuat per bulan (SPP) atau sekaligus (biaya lain).
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga pemilik tagihan');
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade')
                  ->comment('ID siswa yang ditagih');
            $table->foreignId('payment_type_id')
                  ->constrained('payment_types')
                  ->onDelete('cascade')
                  ->comment('ID jenis pembayaran');
            $table->foreignId('school_year_id')
                  ->constrained('school_years')
                  ->onDelete('cascade')
                  ->comment('ID tahun ajaran tagihan');
            $table->string('bill_number', 30)->comment('Nomor tagihan (auto-generated)');
            $table->string('description', 200)->nullable()->comment('Deskripsi tagihan');
            $table->integer('month')->nullable()->comment('Bulan tagihan (1-12) untuk SPP bulanan');
            $table->integer('year')->nullable()->comment('Tahun tagihan');
            $table->decimal('amount', 15, 2)->comment('Nominal tagihan dalam Rupiah');
            $table->decimal('discount', 15, 2)->default(0)->comment('Diskon dalam Rupiah');
            $table->decimal('fine', 15, 2)->default(0)->comment('Denda keterlambatan dalam Rupiah');
            $table->decimal('total_amount', 15, 2)->comment('Total tagihan (amount - discount + fine)');
            $table->date('due_date')->comment('Tanggal jatuh tempo');
            $table->enum('status', ['belum_bayar', 'sebagian', 'lunas', 'lewat_jatuh_tempo', 'dibatalkan'])
                  ->default('belum_bayar')->comment('Status pembayaran tagihan');
            $table->text('notes')->nullable()->comment('Catatan tambahan');
            $table->timestamps();
            $table->softDeletes();

            $table->unique('bill_number');
            $table->index(['institution_id', 'student_id']);
            $table->index(['institution_id', 'status']);
            $table->index(['institution_id', 'due_date']);
            $table->index(['student_id', 'month', 'year']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
