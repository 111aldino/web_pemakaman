<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blok;
use App\Models\LahanMakam;
use App\Models\Retribusi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function lahan(): View
    {
        return view('admin.laporan.lahan', ['rekap' => $this->rekapLahan()]);
    }

    public function lahanPdf(): Response
    {
        $pdf = Pdf::loadView('admin.laporan.lahan-pdf', ['rekap' => $this->rekapLahan()]);

        return $pdf->download('laporan-rekap-lahan.pdf');
    }

    public function retribusi(Request $request): View
    {
        $tahun = (int) $request->query('tahun', now()->format('Y'));

        return view('admin.laporan.retribusi', [
            'rekap' => $this->rekapRetribusi($tahun),
            'tahun' => $tahun,
            'tahunList' => Retribusi::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun'),
        ]);
    }

    public function retribusiPdf(Request $request): Response
    {
        $tahun = (int) $request->query('tahun', now()->format('Y'));

        $pdf = Pdf::loadView('admin.laporan.retribusi-pdf', [
            'rekap' => $this->rekapRetribusi($tahun),
            'tahun' => $tahun,
        ]);

        return $pdf->download('laporan-rekap-retribusi-'.$tahun.'.pdf');
    }

    private function rekapLahan(): array
    {
        $baris = Blok::with('lahanMakam')->orderBy('nama_blok')->get()->map(function (Blok $blok) {
            return [
                'nama' => $blok->nama_blok,
                'jenis' => $blok->jenis,
                'total' => $blok->lahanMakam->count(),
                'kosong' => $blok->lahanMakam->where('status', LahanMakam::STATUS_KOSONG)->count(),
                'dipesan' => $blok->lahanMakam->where('status', LahanMakam::STATUS_DIPESAN)->count(),
                'terisi' => $blok->lahanMakam->where('status', LahanMakam::STATUS_TERISI)->count(),
            ];
        });

        return [
            'baris' => $baris,
            'total' => [
                'total' => $baris->sum('total'),
                'kosong' => $baris->sum('kosong'),
                'dipesan' => $baris->sum('dipesan'),
                'terisi' => $baris->sum('terisi'),
            ],
        ];
    }

    private function rekapRetribusi(int $tahun): array
    {
        $semua = Retribusi::with('lahanMakam.blok')->where('tahun', $tahun)->get();
        $hariIni = now()->format('Y-m-d');

        $perBlok = $semua->groupBy(fn (Retribusi $r) => $r->lahanMakam->blok->nama_blok)
            ->map(function ($group, $namaBlok) use ($hariIni) {
                $lunas = $group->where('status', Retribusi::LUNAS);
                $belum = $group->where('status', Retribusi::BELUM);
                $tunggakan = $belum->filter(fn (Retribusi $r) => $r->jatuh_tempo->format('Y-m-d') < $hariIni);

                return [
                    'nama' => $namaBlok,
                    'terbit' => $group->count(),
                    'lunas' => $lunas->count(),
                    'belum' => $belum->count(),
                    'tunggakan' => $tunggakan->count(),
                    'nominal_terbit' => $group->sum('nominal'),
                    'nominal_lunas' => $lunas->sum('nominal'),
                    'nominal_tunggakan' => $tunggakan->sum('nominal'),
                ];
            })->sortKeys();

        $lunas = $semua->where('status', Retribusi::LUNAS);
        $belum = $semua->where('status', Retribusi::BELUM);
        $tunggakan = $belum->filter(fn (Retribusi $r) => $r->jatuh_tempo->format('Y-m-d') < $hariIni);

        return [
            'per_blok' => $perBlok,
            'total' => [
                'terbit' => $semua->count(),
                'lunas' => $lunas->count(),
                'belum' => $belum->count(),
                'tunggakan' => $tunggakan->count(),
                'nominal_terbit' => $semua->sum('nominal'),
                'nominal_lunas' => $lunas->sum('nominal'),
                'nominal_tunggakan' => $tunggakan->sum('nominal'),
            ],
        ];
    }
}
