<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Pelanggan;

class TransaksiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pelanggan_id' => Pelanggan::factory(),
            'tanggal_sewa' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'tanggal_jatuh_tempo' => $this->faker->dateTimeBetween('now', '+1 month'),
            'total_biaya' => $this->faker->randomNumber(6, true),
            'status' => $this->faker->randomElement(['dipinjam', 'selesai', 'batal']),
        ];
    }
}