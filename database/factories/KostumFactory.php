<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KostumFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_kostum' => $this->faker->word . ' Costume',
            'kategori_kostum' => $this->faker->randomElement(['Halloween', 'Superhero', 'Traditional', 'Fantasy']),
            'ukuran' => fake()->randomElement(['S', 'M', 'L', 'XL', 'XXL']),
            'harga_sewa' => $this->faker->randomNumber(5, true),
            'stok' => $this->faker->numberBetween(1, 10),
            'kondisi' => $this->faker->randomElement(['baik', 'rusak ringan', 'baru']),
        ];
    }
}