<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder: Orkestrasi Seeder Utama
 *
 * Urutan seeder HARUS dijaga karena ada ketergantungan foreign key.
 *
 * Untuk production:  php artisan db:seed
 * Untuk development: php artisan db:seed --class=DummyDataSeeder
 * Untuk fresh reset: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Memulai seeding database Sistem SPP Multi-Lembaga...');
        $this->command->line('');

        $this->call([
            // 1. Role & Permission (harus pertama)
            RolePermissionSeeder::class,

            // 2. Lembaga dasar (harus sebelum user)
            InstitutionSeeder::class,

            // 3. User (Super Admin + akun default)
            UserSeeder::class,
        ]);

        // Data dummy hanya untuk non-production
        if (!app()->isProduction() && $this->command->confirm('Buat data demo (siswa, tagihan, pembayaran)?', true)) {
            $this->call(DummyDataSeeder::class);
        }

        $this->command->line('');
        $this->command->info('✨ Seeding selesai! Sistem siap digunakan.');
        $this->command->line('');
        $this->command->table(
            ['Akun', 'Email', 'Password'],
            [
                ['Super Admin', 'superadmin@sistem.id', 'password123'],
                ['Admin Sekolah', 'admin@lembaga.id',    'password123'],
                ['Bendahara',    'bendahara@lembaga.id', 'password123'],
            ]
        );
    }
}
