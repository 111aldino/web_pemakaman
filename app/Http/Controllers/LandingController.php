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
        // Muat blok & lahan satu kali saja (menghindari duplikasi query berat).
        $blokDenahList = Blok::with(['lahanMakam' => fn ($q) => $q->orderBy('id')])
            ->orderBy('nama_blok')
            ->get();

        $totalLahan = 0;
        $kosong = 0;
        $dipesan = 0;
        $terisi = 0;

        $blokStats = $blokDenahList->map(function (Blok $blok) use (&$totalLahan, &$kosong, &$dipesan, &$terisi) {
            $bTotal = $blok->lahanMakam->count();
            $bKosong = $blok->lahanMakam->where('status', LahanMakam::STATUS_KOSONG)->count();
            $bDipesan = $blok->lahanMakam->where('status', LahanMakam::STATUS_DIPESAN)->count();
            $bTerisi = $blok->lahanMakam->where('status', LahanMakam::STATUS_TERISI)->count();

            $totalLahan += $bTotal;
            $kosong += $bKosong;
            $dipesan += $bDipesan;
            $terisi += $bTerisi;

            return [
                'id' => $blok->id,
                'nama' => $blok->nama_blok,
                'jenis' => $blok->jenis,
                'total' => $bTotal,
                'terisi' => $bTerisi,
                'dipesan' => $bDipesan,
                'kosong' => $bKosong,
                'persen' => $bTotal > 0 ? (int) round($bTerisi / $bTotal * 100) : 0,
            ];
        });

        $totalJenazah = Jenazah::where('status_pendaftaran', Jenazah::DISETUJUI)->count();

        // Tab aktif awal = blok dengan lahan kosong terbanyak.
        $blokDenahAktifId = $blokDenahList
            ->sortByDesc(fn (Blok $b) => $b->lahanMakam->where('status', LahanMakam::STATUS_KOSONG)->count())
            ->first()?->id;

        $tahun = (int) now()->format('Y');
        $tarifUmum = TarifRetribusi::untuk($tahun, 'umum');
        $tarifKhusus = TarifRetribusi::untuk($tahun, 'khusus');

        return view('landing', compact(
            'totalLahan', 'kosong', 'dipesan', 'terisi', 'totalJenazah',
            'blokStats', 'blokDenahList', 'blokDenahAktifId', 'tarifUmum', 'tarifKhusus', 'tahun'
        ));
    }

    /** Pencarian makam publik: hanya menampilkan blok + nomor lahan (privasi ahli waris terjaga). */
    public function cariMakam(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $blokId = $request->query('blok_id');
        $blokList = Blok::orderBy('nama_blok')->get();

        $hasil = null;
        if ($keyword !== '' || ! empty($blokId)) {
            $hasil = Jenazah::with('lahanMakam.blok')
                ->where('status_pendaftaran', Jenazah::DISETUJUI)
                ->when($keyword !== '', fn ($q) => $q->where('nama', 'like', '%'.$keyword.'%'))
                ->when(! empty($blokId), fn ($q) => $q->whereHas('lahanMakam', fn ($l) => $l->where('blok_id', $blokId)))
                ->orderBy('nama')
                ->paginate(15)
                ->withQueryString();
        }

        return view('cari-makam', compact('keyword', 'blokId', 'blokList', 'hasil'));
    }
}
