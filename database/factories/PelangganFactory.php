<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class PelangganFactory extends Factory
{

    public function definition(): array
    {
        return [
            'nama' => $this->faker->name,
            'alamat_pelanggan' => $this->faker->address,
            'no_hp' => $this->faker->phoneNumber,
            'email' => $this->faker->unique()->safeEmail,
            'username' => $this->faker->unique()->userName,
            'password' => Hash::make('password'), // Default password: 'password'
        ];
    }
}