<?php

namespace App\Services;

use App\Models\LahanMakam;
use App\Models\Retribusi;
use App\Models\TarifRetribusi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RetribusiService
{
    /**
     * Terbitkan retribusi tahunan untuk semua lahan terisi.
     * Batasan unik (lahan_makam_id, tahun) mencegah tagihan ganda.
     *
     * @return array{diterbitkan: int, dilewati: int, tanpa_tarif: int}
     */
    public function terbitkanTahunan(int $tahun): array
    {
        $hasil = ['diterbitkan' => 0, 'dilewati' => 0, 'tanpa_tarif' => 0];

        $lahanTerisi = LahanMakam::with('blok')
            ->where('status', LahanMakam::STATUS_TERISI)
            ->get();

        foreach ($lahanTerisi as $lahan) {
            $tarif = TarifRetribusi::untuk($tahun, $lahan->blok->jenis);

            if (! $tarif) {
                $hasil['tanpa_tarif']++;
                continue;
            }

            $retribusi = Retribusi::firstOrCreate(
                ['lahan_makam_id' => $lahan->id, 'tahun' => $tahun],
                [
                    'nominal' => $tarif->nominal,
                    'jatuh_tempo' => $tarif->jatuh_tempo->format('Y-m-d'),
                    'status' => Retribusi::BELUM,
                ]
            );

            $retribusi->wasRecentlyCreated ? $hasil['diterbitkan']++ : $hasil['dilewati']++;
        }

        return $hasil;
    }

    /** Catat pembayaran manual oleh petugas/admin (tanpa payment gateway). */
    public function catatBayar(Retribusi $retribusi, array $data, User $pencatat): Retribusi
    {
        return DB::transaction(function () use ($retribusi, $data, $pencatat) {
            $retribusi->update([
                'status' => Retribusi::LUNAS,
                'tgl_bayar' => $data['tgl_bayar'],
                'dibayar_oleh' => $data['dibayar_oleh'],
                'dicatat_oleh' => $pencatat->id,
            ]);

            return $retribusi;
        });
    }
}
