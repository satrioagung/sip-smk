<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\ReceiptTemplate;
use App\Models\SchoolYear;
use Illuminate\Database\Seeder;

/**
 * Seeder: Data Lembaga
 *
 * Membuat 3 contoh lembaga sekolah dengan data lengkap
 * beserta tahun ajaran aktif dan template kwitansi default.
 */
class InstitutionSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        $lembaga = [
            [
                'name'           => 'SDN 1 Cendekia',
                'code'           => 'SDN001',
                'address'        => 'Jl. Pendidikan No. 1, Kelurahan Sukamaju',
                'city'           => 'Bandung',
                'province'       => 'Jawa Barat',
                'postal_code'    => '40123',
                'phone'          => '022-1234567',
                'email'          => 'sdn1cendekia@example.com',
                'website'        => 'https://sdn1cendekia.sch.id',
                'principal_name' => 'Drs. Budi Santoso, M.Pd.',
                'npsn'           => '20200001',
                'type'           => 'SD',
                'description'    => 'Sekolah Dasar Negeri 1 Cendekia - Unggul dalam prestasi, berkarakter mulia',
                'is_active'      => true,
                'tahun_ajaran'   => [
                    'name'       => '2024/2025',
                    'start_date' => '2024-07-15',
                    'end_date'   => '2025-06-20',
                    'is_active'  => true,
                ],
            ],
            [
                'name'           => 'SMPN 2 Harapan Bangsa',
                'code'           => 'SMPN002',
                'address'        => 'Jl. Merdeka No. 45, Kecamatan Sukajadi',
                'city'           => 'Surabaya',
                'province'       => 'Jawa Timur',
                'postal_code'    => '60234',
                'phone'          => '031-9876543',
                'email'          => 'smpn2harapan@example.com',
                'website'        => 'https://smpn2harapan.sch.id',
                'principal_name' => 'Hj. Siti Rahayu, S.Pd., M.M.',
                'npsn'           => '20300002',
                'type'           => 'SMP',
                'description'    => 'SMPN 2 Harapan Bangsa - Membentuk Generasi Cerdas Berkarakter',
                'is_active'      => true,
                'tahun_ajaran'   => [
                    'name'       => '2024/2025',
                    'start_date' => '2024-07-15',
                    'end_date'   => '2025-06-20',
                    'is_active'  => true,
                ],
            ],
            [
                'name'           => 'SMK Harapan Nusantara',
                'code'           => 'SMKHN',
                'address'        => 'Jl. Industri No. 100, Kawasan Teknologi',
                'city'           => 'Semarang',
                'province'       => 'Jawa Tengah',
                'postal_code'    => '50345',
                'phone'          => '024-5554321',
                'email'          => 'smkharapan@example.com',
                'website'        => 'https://smkharapan.sch.id',
                'principal_name' => 'Dr. Ahmad Fauzi, S.T., M.T.',
                'npsn'           => '20400003',
                'type'           => 'SMK',
                'description'    => 'SMK Harapan Nusantara - Siap Kerja, Siap Wirausaha, Siap Berprestasi',
                'is_active'      => true,
                'tahun_ajaran'   => [
                    'name'       => '2024/2025',
                    'start_date' => '2024-07-15',
                    'end_date'   => '2025-06-20',
                    'is_active'  => true,
                ],
            ],
        ];

        foreach ($lembaga as $data) {
            // Data tahun ajaran dipisahkan dari data lembaga
            $tahunAjaran = $data['tahun_ajaran'];
            unset($data['tahun_ajaran']);

            // Buat data lembaga
            $institution = Institution::firstOrCreate(
                ['code' => $data['code']],
                $data
            );

            // Buat tahun ajaran untuk lembaga ini
            $schoolYear = SchoolYear::firstOrCreate(
                [
                    'institution_id' => $institution->id,
                    'name'           => $tahunAjaran['name'],
                ],
                array_merge($tahunAjaran, ['institution_id' => $institution->id])
            );

            // Buat template kwitansi default untuk lembaga
            ReceiptTemplate::firstOrCreate(
                [
                    'institution_id' => $institution->id,
                    'is_default'     => true,
                ],
                [
                    'institution_id' => $institution->id,
                    'name'           => 'Template Default - ' . $institution->name,
                    'is_default'     => true,
                    'header_text'    => $institution->name,
                    'footer_text'    => 'Terima kasih atas pembayaran Anda. Simpan kwitansi ini sebagai bukti pembayaran yang sah.',
                    'primary_color'  => '#1e40af',
                    'font_family'    => 'Helvetica',
                    'show_qrcode'    => true,
                    'show_watermark' => false,
                    'paper_size'     => 'A4',
                    'orientation'    => 'portrait',
                ]
            );

            $this->command->info("✅ Lembaga '{$institution->name}' berhasil dibuat (ID: {$institution->id})");
        }

        $this->command->info('');
        $this->command->info('🏫 Total lembaga: ' . Institution::count() . ' lembaga siap digunakan.');
    }
}
