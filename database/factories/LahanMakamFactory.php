<?php

namespace Database\Factories;

use App\Models\Blok;
use App\Models\LahanMakam;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LahanMakam>
 */
class LahanMakamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'blok_id' => Blok::factory(),
            'nomor_lahan' => str_pad((string) fake()->unique()->numberBetween(1, 999), 2, '0', STR_PAD_LEFT),
            'status' => LahanMakam::STATUS_KOSONG,
        ];
    }

    public function terisi(): static
    {
        return $this->state(fn (array $attributes) => ['status' => LahanMakam::STATUS_TERISI]);
    }
}
