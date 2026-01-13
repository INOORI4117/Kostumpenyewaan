<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Transaksi;

class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_id' => Transaksi::factory(),
            'tgl_bayar' => $this->faker->dateTimeThisMonth,
            'jumlah_bayar' => $this->faker->randomNumber(6, true),
            'metode_bayar' => $this->faker->randomElement(['Cash', 'Transfer', 'E-Wallet']),
        ];
    }
}