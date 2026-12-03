<?php

namespace Database\Factories;

use App\Models\AhliWaris;
use App\Models\Jenazah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AhliWaris>
 */
class AhliWarisFactory extends Factory
{
    public function definition(): array
    {
        return [
            'jenazah_id' => Jenazah::factory(),
            'nama' => fake()->name(),
            'no_hp' => '08'.fake()->numerify('##########'),
            'alamat' => fake()->address(),
        ];
    }
}
