<?php

namespace Database\Factories;

use App\Models\Blok;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Blok>
 */
class BlokFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_blok' => 'Blok '.fake()->unique()->randomLetter(),
            'jenis' => fake()->randomElement(['umum', 'khusus']),
        ];
    }
}
