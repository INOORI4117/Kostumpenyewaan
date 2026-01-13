<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Transaksi;

class PengembalianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_id' => Transaksi::factory(),
            'tanggal_kembali' => $this->faker->dateTimeThisMonth,
            'kondisi_kembali' => $this->faker->randomElement(['baik', 'rusak']),
            'keterlambatan_hari' => $this->faker->numberBetween(0, 5),
            'jenis_kerusakan' => $this->faker->randomElement(['tidak_ada', 'kecil', 'sedang', 'besar']),
            'denda_kerusakan' => $this->faker->randomNumber(5, true),
            'denda_keterlambatan' => $this->faker->randomNumber(5, true),
            'total_denda' => $this->faker->randomNumber(5, true),
        ];
    }
}