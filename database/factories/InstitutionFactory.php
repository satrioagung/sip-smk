<?php

namespace Database\Factories;

use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory: Lembaga Pendidikan
 *
 * Menghasilkan 5 lembaga dengan jenjang berbeda (SD, SMP, SMA, SMK, MI).
 */
class InstitutionFactory extends Factory
{
    protected $model = Institution::class;

    public function definition(): array
    {
        static $counter = 0;
        $counter++;

        $jenjang = [
            1 => ['type' => 'SD',  'prefix' => 'SD Negeri',  'kode' => 'SDN'],
            2 => ['type' => 'SMP', 'prefix' => 'SMP Negeri', 'kode' => 'SMPN'],
            3 => ['type' => 'SMA', 'prefix' => 'SMA Swasta', 'kode' => 'SMAN'],
            4 => ['type' => 'SMK', 'prefix' => 'SMK Negeri', 'kode' => 'SMKN'],
            5 => ['type' => 'MI',  'prefix' => 'Madrasah Ibtidaiyah', 'kode' => 'MI'],
        ][$counter] ?? ['type' => 'SMP', 'prefix' => 'SMP', 'kode' => 'SMP'];

        $nomor = $this->faker->numberBetween(1, 99);
        $kota  = $this->faker->randomElement([
            'Jakarta', 'Surabaya', 'Bandung', 'Yogyakarta', 'Semarang',
            'Malang', 'Denpasar', 'Medan', 'Makassar', 'Solo',
        ]);

        return [
            'name'           => "{$jenjang['prefix']} {$nomor} {$kota}",
            'code'           => strtoupper("{$jenjang['kode']}{$nomor}") . substr(str_replace(' ', '', $kota), 0, 3),
            'type'           => $jenjang['type'],
            'email'          => strtolower("{$jenjang['kode']}{$nomor}@sekolah.id"),
            'phone'          => '0' . $this->faker->numerify('21-#######'),
            'address'        => 'Jl. ' . $this->faker->streetName() . ' No. ' . $this->faker->numberBetween(1, 200),
            'city'           => $kota,
            'province'       => $this->faker->randomElement(['DKI Jakarta', 'Jawa Barat', 'Jawa Timur', 'Jawa Tengah', 'DIY', 'Bali', 'Sumatera Utara']),
            'postal_code'    => $this->faker->numerify('#####'),
            'npsn'           => $this->faker->numerify('########'),
            'principal_name' => 'Drs. ' . $this->faker->name(),
            'description'    => "Lembaga pendidikan {$jenjang['type']} berkualitas di {$kota}.",
            'is_active'      => true,
            'theme_color'    => $this->faker->randomElement(['#2563eb', '#059669', '#7c3aed', '#dc2626', '#d97706']),
            'receipt_prefix' => $jenjang['kode'],
            'receipt_footer' => "Terima kasih telah membayar. Kwitansi ini sah sebagai bukti pembayaran.",
        ];
    }
}
