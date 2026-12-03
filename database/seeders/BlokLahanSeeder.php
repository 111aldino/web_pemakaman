<?php

namespace Database\Seeders;

use App\Models\Blok;
use App\Models\LahanMakam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlokLahanSeeder extends Seeder
{
    /** Susunan blok demo: [nama, jenis, jumlah lahan]. Total 1.248 lahan. */
    public const BLOK = [
        ['Blok A', 'umum', 260],
        ['Blok B', 'umum', 240],
        ['Blok C', 'umum', 250],
        ['Blok D', 'umum', 248],
        ['Blok E', 'khusus', 250],
    ];

    public function run(): void
    {
        if (LahanMakam::count() > 0) {
            return;
        }

        $now = now();

        foreach (self::BLOK as [$nama, $jenis, $jumlah]) {
            $blok = Blok::create(['nama_blok' => $nama, 'jenis' => $jenis]);

            $rows = [];
            for ($i = 1; $i <= $jumlah; $i++) {
                $rows[] = [
                    'blok_id' => $blok->id,
                    'nomor_lahan' => str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                    'status' => LahanMakam::STATUS_KOSONG,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($rows, 250) as $chunk) {
                DB::table('lahan_makam')->insert($chunk);
            }
        }
    }
}
