<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Transaksi;
use App\Models\Pengembalian;
use App\Models\Pelanggan;
use App\Models\Kostum;

class LaporanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_id' => Transaksi::factory(),
            'pengambalian_id' => Pengembalian::factory(),
            'pelanggan_id' => Pelanggan::factory(),
            'kustom_id' => Kostum::factory(),
            'tanggal_sewa' => $this->faker->dateTimeThisMonth,
            'tanggal_jatuh_tempo' => $this->faker->dateTimeThisMonth,
            'tanggal_kembali' => $this->faker->dateTimeThisMonth,
            'total_biaya' => $this->faker->randomNumber(6, true),
            'denda_kerusakan' => $this->faker->randomNumber(5, true),
            'denda_keterlambatan' => $this->faker->randomNumber(5, true),
            'total_denda' => $this->faker->randomNumber(5, true),
            'total_pembayaran' => $this->faker->randomNumber(6, true),
        ];
    }
}