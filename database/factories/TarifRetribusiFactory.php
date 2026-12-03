<?php

namespace Database\Factories;

use App\Models\TarifRetribusi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TarifRetribusi>
 */
class TarifRetribusiFactory extends Factory
{
    public function definition(): array
    {
        $tahun = (int) now()->format('Y');

        return [
            'tahun' => $tahun,
            'jenis_blok' => 'umum',
            'nominal' => 150000,
            'jatuh_tempo' => $tahun.'-03-31',
        ];
    }
}
