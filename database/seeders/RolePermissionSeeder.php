<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Seeder: Role dan Permission
 *
 * Membuat 4 role utama beserta permission yang sesuai
 * untuk sistem SPP multi-lembaga.
 */
class RolePermissionSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        // Reset cache permission Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // =====================================================================
        // DEFINISI PERMISSION
        // =====================================================================

        $permissions = [
            // --- Manajemen Lembaga (hanya Super Admin) ---
            'lembaga.lihat'      => 'Melihat daftar lembaga',
            'lembaga.tambah'     => 'Menambahkan lembaga baru',
            'lembaga.ubah'       => 'Mengubah data lembaga',
            'lembaga.hapus'      => 'Menghapus lembaga',

            // --- Manajemen Pengguna ---
            'pengguna.lihat'     => 'Melihat daftar pengguna',
            'pengguna.tambah'    => 'Menambahkan pengguna baru',
            'pengguna.ubah'      => 'Mengubah data pengguna',
            'pengguna.hapus'     => 'Menghapus pengguna',
            'pengguna.reset-password' => 'Mereset password pengguna',

            // --- Manajemen Tahun Ajaran ---
            'tahun-ajaran.lihat'  => 'Melihat tahun ajaran',
            'tahun-ajaran.tambah' => 'Menambahkan tahun ajaran',
            'tahun-ajaran.ubah'   => 'Mengubah tahun ajaran',
            'tahun-ajaran.hapus'  => 'Menghapus tahun ajaran',

            // --- Manajemen Kelas ---
            'kelas.lihat'        => 'Melihat daftar kelas',
            'kelas.tambah'       => 'Menambahkan kelas baru',
            'kelas.ubah'         => 'Mengubah data kelas',
            'kelas.hapus'        => 'Menghapus kelas',

            // --- Manajemen Siswa ---
            'siswa.lihat'        => 'Melihat daftar siswa',
            'siswa.tambah'       => 'Menambahkan siswa baru',
            'siswa.ubah'         => 'Mengubah data siswa',
            'siswa.hapus'        => 'Menghapus siswa',
            'siswa.import'       => 'Import data siswa dari Excel',
            'siswa.export'       => 'Export data siswa ke Excel',

            // --- Manajemen Jenis Pembayaran ---
            'jenis-bayar.lihat'  => 'Melihat jenis pembayaran',
            'jenis-bayar.tambah' => 'Menambahkan jenis pembayaran',
            'jenis-bayar.ubah'   => 'Mengubah jenis pembayaran',
            'jenis-bayar.hapus'  => 'Menghapus jenis pembayaran',

            // --- Manajemen Tagihan ---
            'tagihan.lihat'      => 'Melihat daftar tagihan',
            'tagihan.tambah'     => 'Membuat tagihan baru',
            'tagihan.ubah'       => 'Mengubah tagihan',
            'tagihan.hapus'      => 'Menghapus tagihan',
            'tagihan.generate'   => 'Generate tagihan massal',
            'tagihan.export'     => 'Export tagihan ke Excel',

            // --- Manajemen Pembayaran ---
            'pembayaran.lihat'   => 'Melihat daftar pembayaran',
            'pembayaran.catat'   => 'Mencatat pembayaran baru',
            'pembayaran.hapus'   => 'Menghapus/batalkan pembayaran',
            'pembayaran.verifikasi' => 'Memverifikasi pembayaran',
            'pembayaran.cetak-kwitansi' => 'Mencetak kwitansi pembayaran',
            'pembayaran.export'  => 'Export laporan pembayaran',

            // --- Laporan ---
            'laporan.harian'     => 'Melihat laporan harian',
            'laporan.bulanan'    => 'Melihat laporan bulanan',
            'laporan.tunggakan'  => 'Melihat laporan tunggakan',
            'laporan.rekap'      => 'Melihat rekap pembayaran',
            'laporan.export'     => 'Export semua laporan',

            // --- Template Kwitansi ---
            'template.lihat'     => 'Melihat template kwitansi',
            'template.tambah'    => 'Menambahkan template',
            'template.ubah'      => 'Mengubah template',
            'template.hapus'     => 'Menghapus template',

            // --- Log Aktivitas ---
            'log.lihat'          => 'Melihat log aktivitas',
            'log.export'         => 'Export log aktivitas',

            // --- Profil Sendiri ---
            'profil.lihat'       => 'Melihat profil sendiri',
            'profil.ubah'        => 'Mengubah profil sendiri',

            // --- Portal Siswa ---
            'portal.tagihan'     => 'Melihat tagihan sendiri',
            'portal.pembayaran'  => 'Melihat riwayat pembayaran sendiri',
            'portal.kwitansi'    => 'Mengunduh kwitansi sendiri',
        ];

        // Buat semua permission
        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
        }

        $this->command->info('✅ ' . count($permissions) . ' permission berhasil dibuat.');

        // =====================================================================
        // DEFINISI ROLE
        // =====================================================================

        // --- 1. Super Admin ---
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        // Super Admin mendapat SEMUA permission
        $superAdmin->syncPermissions(Permission::all());
        $this->command->info('✅ Role Super Admin dibuat dengan semua permission.');

        // --- 2. Admin Sekolah ---
        $adminSekolah = Role::firstOrCreate(['name' => 'admin-sekolah', 'guard_name' => 'web']);
        $adminSekolah->syncPermissions([
            // Pengguna
            'pengguna.lihat', 'pengguna.tambah', 'pengguna.ubah',
            'pengguna.hapus', 'pengguna.reset-password',
            // Tahun Ajaran
            'tahun-ajaran.lihat', 'tahun-ajaran.tambah',
            'tahun-ajaran.ubah', 'tahun-ajaran.hapus',
            // Kelas
            'kelas.lihat', 'kelas.tambah', 'kelas.ubah', 'kelas.hapus',
            // Siswa
            'siswa.lihat', 'siswa.tambah', 'siswa.ubah', 'siswa.hapus',
            'siswa.import', 'siswa.export',
            // Jenis Pembayaran
            'jenis-bayar.lihat', 'jenis-bayar.tambah',
            'jenis-bayar.ubah', 'jenis-bayar.hapus',
            // Tagihan
            'tagihan.lihat', 'tagihan.tambah', 'tagihan.ubah',
            'tagihan.hapus', 'tagihan.generate', 'tagihan.export',
            // Pembayaran
            'pembayaran.lihat', 'pembayaran.catat', 'pembayaran.hapus',
            'pembayaran.verifikasi', 'pembayaran.cetak-kwitansi',
            'pembayaran.export',
            // Laporan
            'laporan.harian', 'laporan.bulanan', 'laporan.tunggakan',
            'laporan.rekap', 'laporan.export',
            // Template
            'template.lihat', 'template.tambah', 'template.ubah', 'template.hapus',
            // Log
            'log.lihat', 'log.export',
            // Profil
            'profil.lihat', 'profil.ubah',
        ]);
        $this->command->info('✅ Role Admin Sekolah dibuat dengan permission yang sesuai.');

        // --- 3. Bendahara ---
        $bendahara = Role::firstOrCreate(['name' => 'bendahara', 'guard_name' => 'web']);
        $bendahara->syncPermissions([
            // Siswa (hanya lihat)
            'siswa.lihat', 'siswa.export',
            // Jenis Pembayaran (hanya lihat)
            'jenis-bayar.lihat',
            // Tagihan
            'tagihan.lihat', 'tagihan.tambah', 'tagihan.generate', 'tagihan.export',
            // Pembayaran (akses penuh)
            'pembayaran.lihat', 'pembayaran.catat', 'pembayaran.hapus',
            'pembayaran.cetak-kwitansi', 'pembayaran.export',
            // Laporan
            'laporan.harian', 'laporan.bulanan', 'laporan.tunggakan',
            'laporan.rekap', 'laporan.export',
            // Template (hanya lihat)
            'template.lihat',
            // Profil
            'profil.lihat', 'profil.ubah',
        ]);
        $this->command->info('✅ Role Bendahara dibuat dengan permission yang sesuai.');

        // --- 4. Siswa/Orang Tua ---
        $siswa = Role::firstOrCreate(['name' => 'siswa', 'guard_name' => 'web']);
        $siswa->syncPermissions([
            // Hanya akses portal siswa
            'portal.tagihan',
            'portal.pembayaran',
            'portal.kwitansi',
            // Profil sendiri
            'profil.lihat',
            'profil.ubah',
        ]);
        $this->command->info('✅ Role Siswa/Orang Tua dibuat dengan permission portal.');

        $this->command->info('');
        $this->command->info('🎉 Semua role dan permission berhasil disiapkan!');
    }
}
