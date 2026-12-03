<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blok;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\Retribusi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalLahan = LahanMakam::count();
        $kosong = LahanMakam::where('status', LahanMakam::STATUS_KOSONG)->count();
        $dipesan = LahanMakam::where('status', LahanMakam::STATUS_DIPESAN)->count();
        $terisi = LahanMakam::where('status', LahanMakam::STATUS_TERISI)->count();
        $menunggu = Jenazah::where('status_pendaftaran', Jenazah::MENUNGGU)->count();
        $totalJenazah = Jenazah::where('status_pendaftaran', Jenazah::DISETUJUI)->count();

        $tahun = (int) now()->format('Y');
        $retribusiTahunIni = Retribusi::where('tahun', $tahun);
        $terbit = (clone $retribusiTahunIni)->count();
        $lunas = (clone $retribusiTahunIni)->where('status', Retribusi::LUNAS)->count();
        $tunggakan = Retribusi::where('status', Retribusi::BELUM)
            ->where('jatuh_tempo', '<', now()->format('Y-m-d'))->count();
        $nominalTunggakan = Retribusi::where('status', Retribusi::BELUM)
            ->where('jatuh_tempo', '<', now()->format('Y-m-d'))->sum('nominal');
        $penerimaanBulanIni = Retribusi::where('status', Retribusi::LUNAS)
            ->whereYear('tgl_bayar', now()->year)
            ->whereMonth('tgl_bayar', now()->month)
            ->sum('nominal');

        $blokStats = Blok::with('lahanMakam')->orderBy('nama_blok')->get()->map(function (Blok $blok) {
            $total = $blok->lahanMakam->count();
            $terisi = $blok->lahanMakam->where('status', LahanMakam::STATUS_TERISI)->count();

            return [
                'nama' => $blok->nama_blok,
                'total' => $total,
                'terisi' => $terisi,
                'persen' => $total > 0 ? (int) round($terisi / $total * 100) : 0,
            ];
        });

        $pendaftaranMenunggu = Jenazah::with(['lahanMakam.blok', 'pencatat'])
            ->where('status_pendaftaran', Jenazah::MENUNGGU)
            ->latest()
            ->limit(8)
            ->get();

        $pemakamanPerBulan = Jenazah::where('status_pendaftaran', Jenazah::DISETUJUI)
            ->whereYear('tanggal_dimakamkan', $tahun)
            ->pluck('tanggal_dimakamkan')
            ->groupBy(fn ($tanggal) => (int) $tanggal->format('n'))
            ->map->count();

        return view('admin.dashboard', compact(
            'totalLahan', 'kosong', 'dipesan', 'terisi', 'menunggu', 'totalJenazah',
            'tahun', 'terbit', 'lunas', 'tunggakan', 'nominalTunggakan', 'penerimaanBulanIni',
            'blokStats', 'pendaftaranMenunggu', 'pemakamanPerBulan'
        ));
    }
}
