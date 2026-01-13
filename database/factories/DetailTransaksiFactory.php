<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Transaksi;
use App\Models\Kostum;

class DetailTransaksiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_id' => Transaksi::factory(),
            'kustom_id' => Kostum::factory(),
            'jumlah' => $this->faker->numberBetween(1, 5),
            'harga_subtotal' => $this->faker->randomNumber(5, true),
        ];
    }
}