<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoriFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Angkatan ' . $this->faker->randomElement(['2020','2021','2022','2023','2024']);
        return [
            'name'  => $name,
            'slug'  => Str::slug($name),
            'color' => $this->faker->randomElement(['bg-red-100 text-red-700','bg-blue-100 text-blue-700','bg-green-100 text-green-700','bg-yellow-100 text-yellow-700']),
        ];
    }
}
