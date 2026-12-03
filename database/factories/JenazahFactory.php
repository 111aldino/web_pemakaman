<?php

namespace Database\Factories;

use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Jenazah>
 */
class JenazahFactory extends Factory
{
    public function definition(): array
    {
        $wafat = fake()->dateTimeBetween('-2 years', '-1 day');

        return [
            'lahan_makam_id' => LahanMakam::factory(),
            'dicatat_oleh' => User::factory(),
            'nama' => fake()->name(),
            'tanggal_wafat' => $wafat->format('Y-m-d'),
            'tanggal_dimakamkan' => $wafat->modify('+1 day')->format('Y-m-d'),
            'status_pendaftaran' => Jenazah::MENUNGGU,
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn (array $attributes) => ['status_pendaftaran' => Jenazah::DISETUJUI]);
    }
}
