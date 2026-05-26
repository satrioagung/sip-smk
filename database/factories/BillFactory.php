<?php

namespace Database\Factories;

use App\Models\Bill;
use App\Models\PaymentType;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory: Tagihan
 *
 * Menghasilkan data tagihan realistis (3 bulan terakhir).
 */
class BillFactory extends Factory
{
    protected $model = Bill::class;

    public function definition(): array
    {
        $month = $this->faker->numberBetween(1, 12);
        $year  = (int) date('Y');

        return [
            'institution_id'  => null,
            'student_id'      => null,
            'payment_type_id' => null,
            'school_year_id'  => null,
            'bill_number'     => 'BL-' . date('Y') . '-' . $this->faker->unique()->numerify('#####'),
            'month'           => $month,
            'year'            => $year,
            'amount'          => 150000,
            'discount'        => 0,
            'fine'            => 0,
            'total_amount'    => 150000,
            'due_date'        => now()->setMonth($month)->endOfMonth()->format('Y-m-d'),
            'status'          => $this->faker->randomElement(['belum_bayar', 'belum_bayar', 'lunas', 'sebagian']),
            'description'     => null,
            'notes'           => null,
        ];
    }

    /**
     * State: tagihan sudah lunas.
     */
    public function lunas(): static
    {
        return $this->state(['status' => 'lunas']);
    }

    /**
     * State: tagihan belum bayar.
     */
    public function belumBayar(): static
    {
        return $this->state(['status' => 'belum_bayar']);
    }

    /**
     * State: tagihan terlambat.
     */
    public function terlambat(): static
    {
        return $this->state([
            'status'   => 'lewat_jatuh_tempo',
            'due_date' => now()->subDays($this->faker->numberBetween(5, 60))->format('Y-m-d'),
        ]);
    }
}
