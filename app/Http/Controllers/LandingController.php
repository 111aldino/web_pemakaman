<?php

namespace App\Http\Controllers;

use App\Models\Blok;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\TarifRetribusi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $totalLahan = LahanMakam::count();
        $kosong = LahanMakam::where('status', LahanMakam::STATUS_KOSONG)->count();
        $terisi = LahanMakam::where('status', LahanMakam::STATUS_TERISI)->count();
        $totalJenazah = Jenazah::where('status_pendaftaran', Jenazah::DISETUJUI)->count();

        $blokStats = Blok::with('lahanMakam')->orderBy('nama_blok')->get()->map(function (Blok $blok) {
            $total = $blok->lahanMakam->count();
            $terisi = $blok->lahanMakam->where('status', LahanMakam::STATUS_TERISI)->count();

            return [
                'nama' => $blok->nama_blok,
                'jenis' => $blok->jenis,
                'total' => $total,
                'terisi' => $terisi,
                'kosong' => $blok->lahanMakam->where('status', LahanMakam::STATUS_KOSONG)->count(),
                'persen' => $total > 0 ? (int) round($terisi / $total * 100) : 0,
            ];
        });

        // Denah petak semua blok; tab aktif awal = blok dengan lahan kosong terbanyak.
        $blokDenahList = Blok::with('lahanMakam')->orderBy('nama_blok')->get();
        $blokDenahAktifId = $blokDenahList
            ->sortByDesc(fn (Blok $b) => $b->lahanMakam->where('status', LahanMakam::STATUS_KOSONG)->count())
            ->first()?->id;

        $tahun = (int) now()->format('Y');
        $tarifUmum = TarifRetribusi::untuk($tahun, 'umum');
        $tarifKhusus = TarifRetribusi::untuk($tahun, 'khusus');

        return view('landing', compact(
            'totalLahan', 'kosong', 'terisi', 'totalJenazah',
            'blokStats', 'blokDenahList', 'blokDenahAktifId', 'tarifUmum', 'tarifKhusus', 'tahun'
        ));
    }

    /** Pencarian makam publik: hanya menampilkan blok + nomor lahan. */
    public function cariMakam(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $hasil = collect();
        if ($keyword !== '') {
            $hasil = Jenazah::with('lahanMakam.blok')
                ->where('status_pendaftaran', Jenazah::DISETUJUI)
                ->where('nama', 'like', '%'.$keyword.'%')
                ->orderBy('nama')
                ->limit(20)
                ->get();
        }

        return view('cari-makam', compact('keyword', 'hasil'));
    }
}
