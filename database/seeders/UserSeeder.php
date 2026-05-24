<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder: Data Pengguna
 *
 * Membuat akun pengguna awal:
 * - 1 Super Admin (akses ke semua lembaga)
 * - 1 Admin Sekolah per lembaga (3 lembaga = 3 admin)
 *
 * PENTING: Ganti password default setelah instalasi!
 */
class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        // =====================================================================
        // SUPER ADMIN
        // =====================================================================

        $superAdmin = User::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'institution_id'    => null, // Super Admin tidak terikat lembaga
                'name'              => 'Super Administrator',
                'username'          => 'superadmin',
                'email'             => 'superadmin@sppsekolah.id',
                'phone'             => '08100000001',
                'nip'               => null,
                'password'          => Hash::make('SuperAdmin@123'),
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );

        $superAdmin->assignRole('super-admin');

        $this->command->info("✅ Super Admin berhasil dibuat.");
        $this->command->line("   Username : superadmin");
        $this->command->line("   Email    : superadmin@sppsekolah.id");
        $this->command->line("   Password : SuperAdmin@123");
        $this->command->line("   ⚠️  Segera ubah password setelah login pertama!");
        $this->command->line('');

        // =====================================================================
        // ADMIN PER LEMBAGA
        // =====================================================================

        $adminData = [
            'SDN001'  => [
                'admin' => [
                    'name'     => 'Admin SDN 1 Cendekia',
                    'username' => 'admin.sdn001',
                    'email'    => 'admin@sdn1cendekia.example.com',
                    'phone'    => '08111111101',
                    'nip'      => '198001012005011001',
                ],
                'bendahara' => [
                    'name'     => 'Bendahara SDN 1 Cendekia',
                    'username' => 'bendahara.sdn001',
                    'email'    => 'bendahara@sdn1cendekia.example.com',
                    'phone'    => '08111111102',
                    'nip'      => '198002022006012001',
                ],
            ],
            'SMPN002' => [
                'admin' => [
                    'name'     => 'Admin SMPN 2 Harapan',
                    'username' => 'admin.smpn002',
                    'email'    => 'admin@smpn2harapan.example.com',
                    'phone'    => '08222222201',
                    'nip'      => '198503032007031002',
                ],
                'bendahara' => [
                    'name'     => 'Bendahara SMPN 2 Harapan',
                    'username' => 'bendahara.smpn002',
                    'email'    => 'bendahara@smpn2harapan.example.com',
                    'phone'    => '08222222202',
                    'nip'      => '198604042008042002',
                ],
            ],
            'SMKHN'   => [
                'admin' => [
                    'name'     => 'Admin SMK Harapan Nusantara',
                    'username' => 'admin.smkhn',
                    'email'    => 'admin@smkharapan.example.com',
                    'phone'    => '08333333301',
                    'nip'      => '199005052010031003',
                ],
                'bendahara' => [
                    'name'     => 'Bendahara SMK Harapan Nusantara',
                    'username' => 'bendahara.smkhn',
                    'email'    => 'bendahara@smkharapan.example.com',
                    'phone'    => '08333333302',
                    'nip'      => '199106062011042003',
                ],
            ],
        ];

        foreach ($adminData as $kodeInstitusi => $users) {
            $institution = Institution::where('code', $kodeInstitusi)->first();

            if (!$institution) {
                $this->command->warn("⚠️  Lembaga dengan kode '{$kodeInstitusi}' tidak ditemukan. Lewati.");
                continue;
            }

            // Buat Admin Sekolah
            $admin = User::firstOrCreate(
                ['username' => $users['admin']['username']],
                array_merge($users['admin'], [
                    'institution_id'    => $institution->id,
                    'password'          => Hash::make('Admin@123'),
                    'is_active'         => true,
                    'email_verified_at' => now(),
                ])
            );
            $admin->assignRole('admin-sekolah');

            // Buat Bendahara
            $bendahara = User::firstOrCreate(
                ['username' => $users['bendahara']['username']],
                array_merge($users['bendahara'], [
                    'institution_id'    => $institution->id,
                    'password'          => Hash::make('Bendahara@123'),
                    'is_active'         => true,
                    'email_verified_at' => now(),
                ])
            );
            $bendahara->assignRole('bendahara');

            $this->command->info("✅ Pengguna untuk '{$institution->name}' berhasil dibuat:");
            $this->command->line("   Admin     : {$admin->username} / Admin@123");
            $this->command->line("   Bendahara : {$bendahara->username} / Bendahara@123");
            $this->command->line('');
        }

        $this->command->info('👤 Total pengguna: ' . User::count() . ' akun berhasil disiapkan.');
        $this->command->warn('⚠️  PENTING: Ganti semua password default sebelum digunakan di produksi!');
    }
}
