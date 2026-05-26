<?php

namespace Database\Factories;

use App\Models\Institution;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory: Siswa
 *
 * Menghasilkan data siswa dengan NIS realistis dan data keluarga.
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    // NIS counter per institution
    private static array $nisCounter = [];

    public function definition(): array
    {
        $gender    = $this->faker->randomElement(['L', 'P']);
        $namaDepan = $gender === 'L'
            ? $this->faker->randomElement(['Budi', 'Andi', 'Rizki', 'Dimas', 'Farhan', 'Hendra', 'Irfan', 'Jaka', 'Kevin', 'Lukas', 'Muhammad', 'Naufal', 'Oscar'])
            : $this->faker->randomElement(['Dewi', 'Siti', 'Rina', 'Dini', 'Fitri', 'Gita', 'Hana', 'Indah', 'Juwita', 'Kartika', 'Lestari', 'Mira', 'Nanda']);

        $namaBelakang = $this->faker->randomElement([
            'Pratama', 'Kusuma', 'Santoso', 'Wijaya', 'Rahayu', 'Hidayat',
            'Saputra', 'Wibowo', 'Nugroho', 'Surya', 'Utama', 'Purnama',
        ]);

        $namaAyah = 'Bpk. ' . $this->faker->randomElement(['Ahmad', 'Bambang', 'Dedi', 'Eko', 'Fuad']) . ' ' . $namaBelakang;
        $tahunLahir = $this->faker->numberBetween(2005, 2013);

        return [
            'institution_id' => null, // Di-set oleh seeder
            'class_id'       => null, // Di-set oleh seeder
            'nis'            => $this->generateNis(),
            'nisn'           => $this->faker->numerify('##########'),
            'name'           => "{$namaDepan} {$namaBelakang}",
            'gender'         => $gender,
            'birth_date'     => $this->faker->dateTimeBetween("{$tahunLahir}-01-01", "{$tahunLahir}-12-31")->format('Y-m-d'),
            'birth_place'    => $this->faker->randomElement(['Jakarta', 'Surabaya', 'Bandung', 'Yogyakarta', 'Semarang']),
            'address'        => 'Jl. ' . $this->faker->streetName() . ' No. ' . $this->faker->numberBetween(1, 99),
            'phone'          => '08' . $this->faker->numerify('#########'),
            'parent_name'    => $namaAyah,
            'parent_phone'   => '08' . $this->faker->numerify('#########'),
            'parent_email'   => $this->faker->optional(0.5)->email(),
            'status'         => 'aktif',
            'entry_date'     => $this->faker->dateTimeBetween('-3 years', '-6 months')->format('Y-m-d'),
        ];
    }

    private function generateNis(): string
    {
        // Format: YYYYNNN (tahun + urutan)
        $year = date('Y');
        static $seq = 100;
        $seq++;
        return $year . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
