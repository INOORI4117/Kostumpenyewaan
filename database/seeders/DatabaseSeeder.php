<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pelanggan & Kostum dulu
        \App\Models\Pelanggan::factory(15)->create();
        \App\Models\Kostum::factory(20)->create();
        \App\Models\Admin::factory(3)->create();

        // 2. Transaksi + detail + pembayaran + pengembalian
        \App\Models\Transaksi::factory(15)->create()->each(function ($transaksi) {
            // Detail transaksi (minimal 1 per transaksi, jumlah > 0)
            \App\Models\DetailTransaksi::factory(rand(1, 4))->create([
                'transaksi_id' => $transaksi->id,
                'jumlah' => rand(1, 5),  // Pastikan jumlah > 0
            ]);

            // Pembayaran
            if (rand(1, 10) <= 8) {
                \App\Models\Pembayaran::factory()->create([
                    'transaksi_id' => $transaksi->id,
                ]);
            }

            // Pengembalian (hanya kalau ada detail)
            if (rand(1, 10) <= 6) {
                \App\Models\Pengembalian::factory()->create([
                    'transaksi_id' => $transaksi->id,
                ]);
            }
        });
    }
}