<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\Retribusi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kosong = LahanMakam::where('status', LahanMakam::STATUS_KOSONG)->count();
        $dipesan = LahanMakam::where('status', LahanMakam::STATUS_DIPESAN)->count();
        $menunggu = Jenazah::where('status_pendaftaran', Jenazah::MENUNGGU)->count();
        $belumLunas = Retribusi::where('status', Retribusi::BELUM)->count();
        $tunggakan = Retribusi::where('status', Retribusi::BELUM)
            ->where('jatuh_tempo', '<', now()->format('Y-m-d'))->count();

        $pendaftaranSaya = Jenazah::with('lahanMakam.blok')
            ->where('dicatat_oleh', auth()->id())
            ->latest()
            ->limit(8)
            ->get();

        $tunggakanTerbaru = Retribusi::with(['lahanMakam.blok', 'lahanMakam.jenazah.ahliWaris'])
            ->where('status', Retribusi::BELUM)
            ->orderBy('jatuh_tempo')
            ->limit(6)
            ->get();

        return view('petugas.dashboard', compact(
            'kosong', 'dipesan', 'menunggu', 'belumLunas', 'tunggakan',
            'pendaftaranSaya', 'tunggakanTerbaru'
        ));
    }
}
