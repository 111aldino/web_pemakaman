<?php

namespace Database\Factories;

use App\Models\LahanMakam;
use App\Models\Retribusi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Retribusi>
 */
class RetribusiFactory extends Factory
{
    public function definition(): array
    {
        $tahun = (int) now()->format('Y');

        return [
            'lahan_makam_id' => LahanMakam::factory()->terisi(),
            'tahun' => $tahun,
            'nominal' => 150000,
            'jatuh_tempo' => $tahun.'-03-31',
            'status' => Retribusi::BELUM,
        ];
    }

    public function lunas(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Retribusi::LUNAS,
            'tgl_bayar' => now()->format('Y-m-d'),
            'dibayar_oleh' => fake()->name(),
        ]);
    }
}
