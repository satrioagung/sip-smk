<?php

namespace Database\Factories;

use App\Models\PaymentType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory: Jenis Pembayaran
 *
 * Menghasilkan jenis pembayaran standar sekolah Indonesia.
 */
class PaymentTypeFactory extends Factory
{
    protected $model = PaymentType::class;

    // Template jenis pembayaran standar
    public static array $templates = [
        [
            'name'          => 'SPP Bulanan',
            'code'          => 'SPP',
            'amount'        => 150000,
            'type'          => 'bulanan',
            'is_mandatory'  => true,
            'is_installable'=> true,
            'description'   => 'Sumbangan Pembinaan Pendidikan bulanan',
        ],
        [
            'name'          => 'Uang Pangkal',
            'code'          => 'PANGKAL',
            'amount'        => 1500000,
            'type'          => 'sekali',
            'is_mandatory'  => true,
            'is_installable'=> true,
            'description'   => 'Biaya pendaftaran masuk sekolah (dibayar sekali)',
        ],
        [
            'name'          => 'Uang Ujian Semester',
            'code'          => 'UJIAN',
            'amount'        => 200000,
            'type'          => 'tahunan',
            'is_mandatory'  => true,
            'is_installable'=> false,
            'description'   => 'Biaya penyelenggaraan ujian akhir semester',
        ],
        [
            'name'          => 'Uang Seragam',
            'code'          => 'SERAGAM',
            'amount'        => 450000,
            'type'          => 'sekali',
            'is_mandatory'  => false,
            'is_installable'=> true,
            'description'   => 'Pengadaan seragam sekolah (batik, olahraga, pramuka)',
        ],
        [
            'name'          => 'Biaya OSIS',
            'code'          => 'OSIS',
            'amount'        => 75000,
            'type'          => 'tahunan',
            'is_mandatory'  => true,
            'is_installable'=> false,
            'description'   => 'Iuran kegiatan OSIS tahunan',
        ],
        [
            'name'          => 'Biaya Ekstrakulikuler',
            'code'          => 'EKSKUL',
            'amount'        => 50000,
            'type'          => 'bulanan',
            'is_mandatory'  => false,
            'is_installable'=> false,
            'description'   => 'Biaya kegiatan ekstrakulikuler pilihan',
        ],
        [
            'name'          => 'Uang Komite',
            'code'          => 'KOMITE',
            'amount'        => 100000,
            'type'          => 'bulanan',
            'is_mandatory'  => false,
            'is_installable'=> true,
            'description'   => 'Sumbangan wajib untuk komite sekolah',
        ],
    ];

    public function definition(): array
    {
        // Default ke definisi SPP
        $template = self::$templates[0];

        return [
            'institution_id'   => null, // Di-set oleh seeder
            'name'             => $template['name'],
            'code'             => $template['code'],
            'amount'           => $template['amount'],
            'type'             => $template['type'],
            'is_mandatory'     => $template['is_mandatory'],
            'is_installable'   => $template['is_installable'],
            'description'      => $template['description'],
            'is_active'        => true,
            'school_year'      => date('Y') . '/' . (date('Y') + 1),
        ];
    }
}
