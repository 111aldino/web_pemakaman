<?php

namespace App\Http\Controllers\Keluarga;

use App\Http\Controllers\Controller;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\Retribusi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BerandaController extends Controller
{
    /** Beranda keluarga: hanya data yang terhubung ke akun yang login. */
    public function index(): View
    {
        $user = auth()->user();

        $jenazahKeluarga = Jenazah::with(['lahanMakam.blok', 'ahliWaris'])
            ->whereHas('ahliWaris', fn ($q) => $q->where('user_id', $user->id))
            ->get();

        $lahanIds = $jenazahKeluarga->pluck('lahan_makam_id')->filter();

        $retribusi = Retribusi::with('lahanMakam.blok')
            ->whereIn('lahan_makam_id', $lahanIds)
            ->orderByDesc('tahun')
            ->get();

        $belumLunas = $retribusi->where('status', Retribusi::BELUM);
        $sudahLunas = $retribusi->where('status', Retribusi::LUNAS);

        return view('keluarga.beranda', compact('jenazahKeluarga', 'retribusi', 'belumLunas', 'sudahLunas'));
    }

    public function lahan(LahanMakam $lahan): View
    {
        $this->authorize('view', $lahan);

        $lahan->load(['blok', 'jenazah.ahliWaris', 'retribusi' => fn ($q) => $q->orderByDesc('tahun')]);

        return view('keluarga.lahan', compact('lahan'));
    }

    public function kuitansi(Retribusi $retribusi): Response|RedirectResponse
    {
        $this->authorize('view', $retribusi);

        if ($retribusi->status !== Retribusi::LUNAS) {
            return back()->with('error', 'Kuitansi hanya tersedia untuk retribusi yang sudah lunas.');
        }

        $retribusi->load(['lahanMakam.blok', 'lahanMakam.jenazah.ahliWaris', 'pencatat']);

        $pdf = Pdf::loadView('pdf.kuitansi-retribusi', ['retribusi' => $retribusi]);

        return $pdf->download('kuitansi-'.$retribusi->nomorKuitansi().'.pdf');
    }
}
