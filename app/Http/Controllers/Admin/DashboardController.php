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
        // Optimasi: agregasi lahan per blok menggunakan withCount (tanpa memuat seluruh 1.248 baris ke memori).
        $blokStats = Blok::withCount([
            'lahanMakam as total',
            'lahanMakam as terisi' => fn ($q) => $q->where('status', LahanMakam::STATUS_TERISI),
            'lahanMakam as dipesan' => fn ($q) => $q->where('status', LahanMakam::STATUS_DIPESAN),
            'lahanMakam as kosong' => fn ($q) => $q->where('status', LahanMakam::STATUS_KOSONG),
        ])->orderBy('nama_blok')->get()->map(function (Blok $blok) {
            return [
                'id' => $blok->id,
                'nama' => $blok->nama_blok,
                'jenis' => $blok->jenis,
                'total' => $blok->total,
                'terisi' => $blok->terisi,
                'dipesan' => $blok->dipesan,
                'kosong' => $blok->kosong,
                'persen' => $blok->total > 0 ? (int) round($blok->terisi / $blok->total * 100) : 0,
            ];
        });

        $totalLahan = $blokStats->sum('total');
        $kosong = $blokStats->sum('kosong');
        $dipesan = $blokStats->sum('dipesan');
        $terisi = $blokStats->sum('terisi');

        $menunggu = Jenazah::where('status_pendaftaran', Jenazah::MENUNGGU)->count();
        $totalJenazah = Jenazah::where('status_pendaftaran', Jenazah::DISETUJUI)->count();

        $tahun = (int) now()->format('Y');
        $retribusiTahunIni = Retribusi::where('tahun', $tahun);
        $terbit = (clone $retribusiTahunIni)->count();
        $lunas = (clone $retribusiTahunIni)->where('status', Retribusi::LUNAS)->count();
        $nominalTerbit = (int) (clone $retribusiTahunIni)->sum('nominal');
        $nominalLunas = (int) (clone $retribusiTahunIni)->where('status', Retribusi::LUNAS)->sum('nominal');
        $persenLunas = $terbit > 0 ? (int) round($lunas / $terbit * 100) : 0;

        $hariIni = now()->format('Y-m-d');
        $tunggakan = Retribusi::where('status', Retribusi::BELUM)
            ->where('jatuh_tempo', '<', now()->format('Y-m-d'))->count();
        $daftarTunggakan = Retribusi::with('lahanMakam.blok', 'lahanMakam.jenazah')
            ->where('status', Retribusi::BELUM)
            ->where('jatuh_tempo', '<', now()->format('Y-m-d'))
            ->orderBy('jatuh_tempo')->get();
        $nominalTunggakan = $daftarTunggakan->sum(fn (Retribusi $r) => $r->totalTagihan());
        $dendaTunggakan = $daftarTunggakan->sum(fn (Retribusi $r) => $r->denda());
        $penerimaanBulanIni = Retribusi::where('status', Retribusi::LUNAS)
            ->whereYear('tgl_bayar', now()->year)
            ->whereMonth('tgl_bayar', now()->month)
            ->sum('nominal');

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
            'tahun', 'terbit', 'lunas', 'nominalTerbit', 'nominalLunas', 'persenLunas',
            'tunggakan', 'nominalTunggakan', 'dendaTunggakan', 'daftarTunggakan', 'penerimaanBulanIni',
            'blokStats', 'pendaftaranMenunggu', 'pemakamanPerBulan'
        ));
    }
}
