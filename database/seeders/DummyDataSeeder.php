<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Institution;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Database\Factories\PaymentTypeFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * DummyDataSeeder: Data Demo Lengkap
 *
 * Membuat data demo realistis untuk pengujian dan demonstrasi:
 * - 3 lembaga dengan jenjang berbeda (SD, SMP, SMA)
 * - 5 kelas per lembaga
 * - 50 siswa per lembaga (total 150 siswa)
 * - 5 jenis pembayaran per lembaga
 * - Tagihan 3 bulan terakhir
 * - Pembayaran acak (70% lunas)
 *
 * Jalankan: php artisan db:seed --class=DummyDataSeeder
 */
class DummyDataSeeder extends Seeder
{
    // Konfigurasi
    private int $siswaPerLembaga     = 50;
    private int $kelasPerLembaga     = 5;
    private int $bulanTagihan        = 3;

    public function run(): void
    {
        $this->command->info('📦 Memulai seed data demo...');

        // Pastikan observer dinonaktifkan agar tidak spam log
        Student::unsetEventDispatcher();
        Payment::unsetEventDispatcher();

        // =====================================================================
        // 1. BUAT LEMBAGA
        // =====================================================================
        $this->command->info('🏫 Membuat lembaga...');

        $lembagaData = [
            ['name' => 'SD Negeri 1 Jakarta',  'code' => 'SDN1JKT',  'type' => 'SD',  'theme_color' => '#2563eb', 'receipt_prefix' => 'SDN1'],
            ['name' => 'SMP Negeri 5 Bandung',  'code' => 'SMPN5BDG', 'type' => 'SMP', 'theme_color' => '#059669', 'receipt_prefix' => 'SMPN5'],
            ['name' => 'SMA Swasta Al-Hikmah',  'code' => 'SMAALH',   'type' => 'SMA', 'theme_color' => '#7c3aed', 'receipt_prefix' => 'SMAH'],
        ];

        $lembagaList = [];
        foreach ($lembagaData as $data) {
            $lembagaList[] = Institution::firstOrCreate(
                ['code' => $data['code']],
                array_merge($data, [
                    'address'        => 'Jl. Pendidikan No. ' . rand(1, 100),
                    'city'           => explode(' ', $data['name'])[3] ?? 'Jakarta',
                    'province'       => 'DKI Jakarta',
                    'postal_code'    => '10000',
                    'phone'          => '021-' . rand(1000000, 9999999),
                    'email'          => strtolower(str_replace(' ', '', $data['code'])) . '@sekolah.id',
                    'principal_name' => 'Drs. Suharto, M.Pd.',
                    'npsn'           => rand(10000000, 99999999),
                    'is_active'      => true,
                    'receipt_footer' => 'Terima kasih telah membayar. Kwitansi ini adalah bukti pembayaran yang sah.',
                ])
            );
        }

        // =====================================================================
        // 2. BUAT USER ADMIN PER LEMBAGA
        // =====================================================================
        $this->command->info('👤 Membuat akun admin per lembaga...');

        foreach ($lembagaList as $lembaga) {
            $shortCode = strtolower(str_replace([' ', '_', '-'], '', $lembaga->code));

            // Admin Sekolah
            $admin = User::firstOrCreate(
                ['email' => "admin@{$shortCode}.id"],
                [
                    'name'           => "Admin {$lembaga->name}",
                    'password'       => bcrypt('password123'),
                    'institution_id' => $lembaga->id,
                    'is_active'      => true,
                ]
            );
            if (!$admin->hasRole('admin-sekolah')) {
                $admin->assignRole('admin-sekolah');
            }

            // Bendahara
            $bend = User::firstOrCreate(
                ['email' => "bendahara@{$shortCode}.id"],
                [
                    'name'           => "Bendahara {$lembaga->name}",
                    'password'       => bcrypt('password123'),
                    'institution_id' => $lembaga->id,
                    'is_active'      => true,
                ]
            );
            if (!$bend->hasRole('bendahara')) {
                $bend->assignRole('bendahara');
            }
        }

        // =====================================================================
        // 3. BUAT KELAS PER LEMBAGA
        // =====================================================================
        $this->command->info('📚 Membuat kelas...');

        $kelasPerType = [
            'SD'  => ['I A', 'II B', 'III A', 'IV B', 'V A', 'VI B'],
            'SMP' => ['VII A', 'VII B', 'VIII A', 'VIII B', 'IX A'],
            'SMA' => ['X IPA', 'X IPS', 'XI IPA', 'XI IPS', 'XII IPA'],
        ];

        $kelasList = []; // [institution_id => [class_id, ...]]

        foreach ($lembagaList as $lembaga) {
            $kelasList[$lembaga->id] = [];
            $namaKelas = $kelasPerType[$lembaga->type] ?? ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5'];

            foreach (array_slice($namaKelas, 0, $this->kelasPerLembaga) as $namaK) {
                $kelas = SchoolClass::firstOrCreate(
                    ['institution_id' => $lembaga->id, 'name' => $namaK],
                    [
                        'level'       => substr($namaK, 0, 2),
                        'school_year' => date('Y') . '/' . (date('Y') + 1),
                        'is_active'   => true,
                    ]
                );
                $kelasList[$lembaga->id][] = $kelas->id;
            }
        }

        // =====================================================================
        // 4. BUAT JENIS PEMBAYARAN PER LEMBAGA
        // =====================================================================
        $this->command->info('💳 Membuat jenis pembayaran...');

        $paymentTypeIds = []; // [institution_id => [id, ...]]

        foreach ($lembagaList as $lembaga) {
            $paymentTypeIds[$lembaga->id] = [];
            $templates = array_slice(PaymentTypeFactory::$templates, 0, 5);

            foreach ($templates as $tpl) {
                $pt = PaymentType::firstOrCreate(
                    ['institution_id' => $lembaga->id, 'code' => $tpl['code']],
                    array_merge($tpl, [
                        'institution_id' => $lembaga->id,
                        'is_active'      => true,
                        'school_year'    => date('Y') . '/' . (date('Y') + 1),
                    ])
                );
                $paymentTypeIds[$lembaga->id][] = $pt;
            }
        }

        // =====================================================================
        // 5. BUAT SISWA PER LEMBAGA
        // =====================================================================
        $this->command->info("👨‍🎓 Membuat {$this->siswaPerLembaga} siswa per lembaga...");

        $namaLaki = ['Budi', 'Andi', 'Rizki', 'Dimas', 'Farhan', 'Hendra', 'Irfan', 'Jaka', 'Kevin', 'Lukas', 'Muhammad', 'Naufal', 'Oscar', 'Pandu', 'Raka'];
        $namaPerempuan = ['Dewi', 'Siti', 'Rina', 'Dini', 'Fitri', 'Gita', 'Hana', 'Indah', 'Juwita', 'Kartika', 'Lestari', 'Mira', 'Nanda', 'Okti', 'Putri'];
        $namaBelakang = ['Pratama', 'Kusuma', 'Santoso', 'Wijaya', 'Rahayu', 'Hidayat', 'Saputra', 'Wibowo', 'Nugroho', 'Surya'];

        $allStudents = []; // [institution_id => [Student, ...]]
        $nisCounter  = 1000;

        foreach ($lembagaList as $lembaga) {
            $allStudents[$lembaga->id] = [];

            for ($i = 0; $i < $this->siswaPerLembaga; $i++) {
                $gender     = $i % 2 === 0 ? 'L' : 'P';
                $namaDepan  = $gender === 'L' ? $namaLaki[$i % count($namaLaki)] : $namaPerempuan[$i % count($namaPerempuan)];
                $namaBelak  = $namaBelakang[$i % count($namaBelakang)];
                $kelasId    = $kelasList[$lembaga->id][$i % count($kelasList[$lembaga->id])];
                $nisCounter++;

                $student = Student::create([
                    'institution_id' => $lembaga->id,
                    'class_id'       => $kelasId,
                    'nis'            => date('Y') . str_pad($nisCounter, 4, '0', STR_PAD_LEFT),
                    'nisn'           => str_pad(rand(1000000000, 9999999999), 10, '0'),
                    'name'           => "{$namaDepan} {$namaBelak}",
                    'gender'         => $gender,
                    'birth_date'     => now()->subYears(rand(12, 18))->subDays(rand(0, 365))->format('Y-m-d'),
                    'birth_place'    => 'Jakarta',
                    'address'        => 'Jl. Merdeka No. ' . rand(1, 99) . ', Jakarta',
                    'phone'          => '08' . rand(100000000, 999999999),
                    'parent_name'    => 'Bpk. ' . $namaBelak,
                    'parent_phone'   => '08' . rand(100000000, 999999999),
                    'status'         => 'aktif',
                    'entry_date'     => now()->subYears(rand(1, 3))->format('Y-m-d'),
                ]);

                $allStudents[$lembaga->id][] = $student;
            }

            $this->command->line("  ✓ {$lembaga->name}: {$this->siswaPerLembaga} siswa");
        }

        // =====================================================================
        // 6. BUAT TAGIHAN & PEMBAYARAN (3 BULAN TERAKHIR)
        // =====================================================================
        $this->command->info("💰 Membuat tagihan & pembayaran ({$this->bulanTagihan} bulan)...");

        $billCounter = 1;

        // Dapatkan user bendahara untuk processed_by
        $bendaharaIds = User::role('bendahara')->pluck('id')->toArray();

        foreach ($lembagaList as $lembaga) {
            $sppType = collect($paymentTypeIds[$lembaga->id])->firstWhere('code', 'SPP');
            if (!$sppType) continue;

            $totalBayar = 0;

            foreach ($allStudents[$lembaga->id] as $student) {
                // Buat tagihan untuk 3 bulan terakhir
                for ($m = $this->bulanTagihan; $m >= 1; $m--) {
                    $targetDate = now()->subMonths($m - 1);
                    $bulan      = (int) $targetDate->month;
                    $tahun      = (int) $targetDate->year;
                    $dueDate    = $targetDate->copy()->endOfMonth()->format('Y-m-d');
                    $isLunas    = rand(1, 100) <= 70; // 70% lunas

                    $bill = Bill::create([
                        'institution_id'  => $lembaga->id,
                        'student_id'      => $student->id,
                        'payment_type_id' => $sppType->id,
                        'school_year_id'  => null,
                        'bill_number'     => "BL-{$tahun}{$bulan}-" . str_pad($billCounter++, 5, '0', STR_PAD_LEFT),
                        'month'           => $bulan,
                        'year'            => $tahun,
                        'amount'          => $sppType->amount,
                        'discount'        => 0,
                        'fine'            => 0,
                        'total_amount'    => $sppType->amount,
                        'due_date'        => $dueDate,
                        'status'          => $isLunas ? 'lunas' : (now()->isAfter($dueDate) ? 'lewat_jatuh_tempo' : 'belum_bayar'),
                    ]);

                    // Buat pembayaran jika lunas
                    if ($isLunas) {
                        $bendId = $bendaharaIds[array_rand($bendaharaIds)] ?? 1;
                        $payDate = $targetDate->copy()->subDays(rand(0, 20))->format('Y-m-d');

                        Payment::create([
                            'institution_id'   => $lembaga->id,
                            'bill_id'          => $bill->id,
                            'student_id'       => $student->id,
                            'processed_by'     => $bendId,
                            'payment_number'   => "{$lembaga->receipt_prefix}/" . date('Y') . "/{$bulan}/" . str_pad($totalBayar + 1, 4, '0', STR_PAD_LEFT),
                            'amount_paid'      => $sppType->amount,
                            'change_amount'    => 0,
                            'payment_method'   => ['tunai', 'transfer', 'qris'][rand(0, 2)],
                            'payment_date'     => $payDate,
                            'is_verified'      => true,
                        ]);

                        $totalBayar++;
                    }
                }
            }

            $this->command->line("  ✓ {$lembaga->name}: tagihan & pembayaran selesai");
        }

        $this->command->line('');
        $this->command->info('✅ Data demo berhasil dibuat!');
        $this->command->table(
            ['Lembaga', 'Siswa', 'Tagihan', 'Pembayaran'],
            $lembagaList->map(fn($l) => [
                $l->name,
                Student::where('institution_id', $l->id)->count(),
                Bill::where('institution_id', $l->id)->count(),
                Payment::where('institution_id', $l->id)->count(),
            ])->toArray()
        );
    }
}
