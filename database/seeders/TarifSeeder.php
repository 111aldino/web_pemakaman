<?php

namespace Database\Seeders;

use App\Models\TarifRetribusi;
use Illuminate\Database\Seeder;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        $tahunBerjalan = (int) now()->format('Y');

        foreach ([$tahunBerjalan - 1, $tahunBerjalan] as $tahun) {
            TarifRetribusi::updateOrCreate(
                ['tahun' => $tahun, 'jenis_blok' => 'umum'],
                ['nominal' => 150000, 'jatuh_tempo' => $tahun.'-03-31']
            );
            TarifRetribusi::updateOrCreate(
                ['tahun' => $tahun, 'jenis_blok' => 'khusus'],
                ['nominal' => 300000, 'jatuh_tempo' => $tahun.'-03-31']
            );
        }
    }
}
