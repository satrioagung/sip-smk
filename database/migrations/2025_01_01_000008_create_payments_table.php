<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabel Pembayaran (Payments)
 *
 * Menyimpan transaksi pembayaran yang dilakukan siswa.
 * Satu tagihan (bill) bisa memiliki lebih dari satu pembayaran (cicilan).
 */
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')
                  ->constrained('institutions')
                  ->onDelete('cascade')
                  ->comment('ID lembaga pemilik transaksi');
            $table->foreignId('bill_id')
                  ->constrained('bills')
                  ->onDelete('cascade')
                  ->comment('ID tagihan yang dibayar');
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade')
                  ->comment('ID siswa yang membayar');
            $table->foreignId('processed_by')
                  ->constrained('users')
                  ->onDelete('cascade')
                  ->comment('ID pengguna (bendahara) yang memproses pembayaran');
            $table->string('payment_number', 30)->unique()->comment('Nomor kwitansi pembayaran (auto-generated)');
            $table->decimal('amount_paid', 15, 2)->comment('Jumlah yang dibayarkan dalam Rupiah');
            $table->decimal('change_amount', 15, 2)->default(0)->comment('Uang kembalian dalam Rupiah');
            $table->enum('payment_method', ['tunai', 'transfer', 'qris', 'kartu_debit', 'kartu_kredit', 'lainnya'])
                  ->default('tunai')->comment('Metode pembayaran');
            $table->string('reference_number', 50)->nullable()->comment('Nomor referensi transfer/bukti bayar');
            $table->datetime('payment_date')->comment('Tanggal dan waktu pembayaran');
            $table->string('bank_name', 50)->nullable()->comment('Nama bank (untuk transfer)');
            $table->text('notes')->nullable()->comment('Catatan transaksi');
            $table->boolean('is_verified')->default(false)->comment('Status verifikasi pembayaran');
            $table->foreignId('verified_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null')
                  ->comment('ID pengguna yang memverifikasi');
            $table->timestamp('verified_at')->nullable()->comment('Waktu verifikasi');
            $table->string('receipt_path')->nullable()->comment('Path file kwitansi PDF');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['institution_id', 'student_id']);
            $table->index(['institution_id', 'payment_date']);
            $table->index(['institution_id', 'payment_method']);
            $table->index('bill_id');
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
