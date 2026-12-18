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
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    public function lahanCsv(): StreamedResponse
    {
        $rekap = $this->rekapLahan();

        return response()->streamDownload(function () use ($rekap) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter Indonesia dengan benar.
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Blok', 'Jenis', 'Total Lahan', 'Kosong', 'Dipesan', 'Terisi', 'Okupansi (%)']);
            foreach ($rekap['baris'] as $b) {
                $persen = $b['total'] > 0 ? round($b['terisi'] / $b['total'] * 100) : 0;
                fputcsv($out, [$b['nama'], ucfirst($b['jenis']), $b['total'], $b['kosong'], $b['dipesan'], $b['terisi'], $persen.'%']);
            }
            $totalPersen = $rekap['total']['total'] > 0 ? round($rekap['total']['terisi'] / $rekap['total']['total'] * 100) : 0;
            fputcsv($out, ['TOTAL', '', $rekap['total']['total'], $rekap['total']['kosong'], $rekap['total']['dipesan'], $rekap['total']['terisi'], $totalPersen.'%']);
            fclose($out);
        }, 'laporan-rekap-lahan.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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

    public function retribusiCsv(Request $request): StreamedResponse
    {
        $tahun = (int) $request->query('tahun', now()->format('Y'));
        $rekap = $this->rekapRetribusi($tahun);

        return response()->streamDownload(function () use ($rekap, $tahun) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Blok', 'Tahun', 'Terbit', 'Lunas', 'Belum Lunas', 'Tunggakan', 'Realisasi (%)', 'Nominal Terbit (Rp)', 'Nominal Lunas (Rp)', 'Nominal Tunggakan (Rp)']);
            foreach ($rekap['per_blok'] as $b) {
                $persen = $b['terbit'] > 0 ? round($b['lunas'] / $b['terbit'] * 100) : 0;
                fputcsv($out, [$b['nama'], $tahun, $b['terbit'], $b['lunas'], $b['belum'], $b['tunggakan'], $persen.'%', $b['nominal_terbit'], $b['nominal_lunas'], $b['nominal_tunggakan']]);
            }
            $t = $rekap['total'];
            $totalPersen = $t['terbit'] > 0 ? round($t['lunas'] / $t['terbit'] * 100) : 0;
            fputcsv($out, ['TOTAL', $tahun, $t['terbit'], $t['lunas'], $t['belum'], $t['tunggakan'], $totalPersen.'%', $t['nominal_terbit'], $t['nominal_lunas'], $t['nominal_tunggakan']]);
            fclose($out);
        }, 'laporan-rekap-retribusi-'.$tahun.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function rekapLahan(): array
    {
        $baris = Blok::withCount([
            'lahanMakam as total',
            'lahanMakam as kosong' => fn ($q) => $q->where('status', LahanMakam::STATUS_KOSONG),
            'lahanMakam as dipesan' => fn ($q) => $q->where('status', LahanMakam::STATUS_DIPESAN),
            'lahanMakam as terisi' => fn ($q) => $q->where('status', LahanMakam::STATUS_TERISI),
        ])->orderBy('nama_blok')->get()->map(function (Blok $blok) {
            return [
                'nama' => $blok->nama_blok,
                'jenis' => $blok->jenis,
                'total' => $blok->total,
                'kosong' => $blok->kosong,
                'dipesan' => $blok->dipesan,
                'terisi' => $blok->terisi,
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
                    'denda_tunggakan' => $tunggakan->sum(fn (Retribusi $r) => $r->denda()),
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
                'denda_tunggakan' => $tunggakan->sum(fn (Retribusi $r) => $r->denda()),
            ],
        ];
    }
}
