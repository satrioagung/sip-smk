<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder: Orkestrasi Seeder Utama
 *
 * Urutan seeder HARUS dijaga dengan benar karena ada ketergantungan
 * antar tabel (foreign key constraints).
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan seeder database.
     */
    public function run(): void
    {
        $this->command->info('🚀 Memulai proses seeding database Sistem SPP...');
        $this->command->line('');

        $this->call([
            // 1. Role dan permission harus ada sebelum user dibuat
            RolePermissionSeeder::class,

            // 2. Data lembaga dibuat sebelum user (karena user butuh institution_id)
            InstitutionSeeder::class,

            // 3. Buat user setelah lembaga ada
            UserSeeder::class,
        ]);

        $this->command->line('');
        $this->command->info('✨ Seeding selesai! Sistem SPP siap digunakan.');
    }
}
