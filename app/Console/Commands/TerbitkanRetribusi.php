<?php

namespace App\Console\Commands;

use App\Services\RetribusiService;
use Illuminate\Console\Command;

class TerbitkanRetribusi extends Command
{
    protected $signature = 'retribusi:terbitkan {tahun? : Tahun retribusi (default: tahun berjalan)}';

    protected $description = 'Terbitkan retribusi tahunan untuk semua lahan terisi';

    public function handle(RetribusiService $service): int
    {
        $tahun = (int) ($this->argument('tahun') ?: now()->format('Y'));

        $hasil = $service->terbitkanTahunan($tahun);

        $this->info("Retribusi tahun {$tahun}: {$hasil['diterbitkan']} diterbitkan, {$hasil['dilewati']} sudah ada, {$hasil['tanpa_tarif']} tanpa tarif.");

        return self::SUCCESS;
    }
}
