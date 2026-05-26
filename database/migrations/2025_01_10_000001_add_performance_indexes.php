<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tambah Index untuk Performa Query
 *
 * Menambahkan composite index pada kolom yang sering digunakan
 * untuk filter dan sorting di sistem SPP multi-lembaga.
 *
 * Index ini SANGAT penting untuk performa saat data besar:
 * - students: filter per lembaga + status
 * - bills: filter per lembaga + status + periode
 * - payments: filter per lembaga + tanggal
 * - activity_logs: sudah punya index dari migration awal
 */
return new class extends Migration
{
    public function up(): void
    {
        // =====================================================================
        // TABEL: students
        // =====================================================================
        Schema::table('students', function (Blueprint $table) {
            // Untuk query: Student::forInstitution()->active()
            $table->index(['institution_id', 'status'], 'idx_students_inst_status');

            // Untuk query: Student::forInstitution()->where('class_id', ...)
            $table->index(['institution_id', 'class_id'], 'idx_students_inst_class');

            // Untuk pencarian NIS
            $table->index(['institution_id', 'nis'], 'idx_students_inst_nis');
        });

        // =====================================================================
        // TABEL: bills
        // =====================================================================
        Schema::table('bills', function (Blueprint $table) {
            // Paling sering diquery: per lembaga + status
            $table->index(['institution_id', 'status'], 'idx_bills_inst_status');

            // Filter per periode (bulan/tahun)
            $table->index(['institution_id', 'year', 'month'], 'idx_bills_inst_period');

            // Filter per siswa
            $table->index(['student_id', 'status'], 'idx_bills_student_status');

            // Filter jatuh tempo
            $table->index(['institution_id', 'due_date'], 'idx_bills_inst_due');

            // Composite untuk laporan tunggakan
            $table->index(['institution_id', 'status', 'due_date'], 'idx_bills_tunggakan');
        });

        // =====================================================================
        // TABEL: payments
        // =====================================================================
        Schema::table('payments', function (Blueprint $table) {
            // Laporan harian
            $table->index(['institution_id', 'payment_date'], 'idx_payments_inst_date');

            // Per siswa
            $table->index(['institution_id', 'student_id'], 'idx_payments_inst_student');

            // Per metode bayar (laporan rekap)
            $table->index(['institution_id', 'payment_method'], 'idx_payments_inst_method');
        });

        // =====================================================================
        // TABEL: payment_types
        // =====================================================================
        Schema::table('payment_types', function (Blueprint $table) {
            $table->index(['institution_id', 'is_active'], 'idx_payment_types_inst_active');
        });

        // =====================================================================
        // TABEL: classes (jika belum ada index)
        // =====================================================================
        Schema::table('classes', function (Blueprint $table) {
            $table->index(['institution_id', 'is_active'], 'idx_classes_inst_active');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('idx_students_inst_status');
            $table->dropIndex('idx_students_inst_class');
            $table->dropIndex('idx_students_inst_nis');
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->dropIndex('idx_bills_inst_status');
            $table->dropIndex('idx_bills_inst_period');
            $table->dropIndex('idx_bills_student_status');
            $table->dropIndex('idx_bills_inst_due');
            $table->dropIndex('idx_bills_tunggakan');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('idx_payments_inst_date');
            $table->dropIndex('idx_payments_inst_student');
            $table->dropIndex('idx_payments_inst_method');
        });

        Schema::table('payment_types', function (Blueprint $table) {
            $table->dropIndex('idx_payment_types_inst_active');
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->dropIndex('idx_classes_inst_active');
        });
    }
};
