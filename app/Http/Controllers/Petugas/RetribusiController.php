<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\CatatBayarRequest;
use App\Models\Blok;
use App\Models\Retribusi;
use App\Services\RetribusiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class RetribusiController extends Controller
{
    public function __construct(private RetribusiService $service) {}

    public function index(Request $request): View
    {
        $baseQuery = Retribusi::query()
            ->when($request->filled('tahun'), fn ($q) => $q->where('tahun', $request->tahun))
            ->when($request->filled('blok_id'), fn ($q) => $q->whereHas('lahanMakam', fn ($l) => $l->where('blok_id', $request->blok_id)))
            ->when($request->filled('status'), function ($q) use ($request) {
                if ($request->status === 'tunggakan') {
                    $q->where('status', Retribusi::BELUM)->where('jatuh_tempo', '<', now()->format('Y-m-d'));
                } else {
                    $q->where('status', $request->status);
                }
            })
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = trim((string) $request->q);
                $q->where(function ($w) use ($term) {
                    $w->whereHas('lahanMakam.jenazah', fn ($j) => $j->where('nama', 'like', '%'.$term.'%'))
                        ->orWhereHas('lahanMakam', fn ($l) => $l->where('nomor_lahan', 'like', '%'.$term.'%'));
                });
            });

        $ringkasan = [
            'jumlah' => (clone $baseQuery)->count(),
            'nominal_total' => (int) (clone $baseQuery)->sum('nominal'),
            'nominal_lunas' => (int) (clone $baseQuery)->where('status', Retribusi::LUNAS)->sum('nominal'),
            'belum_count' => (clone $baseQuery)->where('status', Retribusi::BELUM)->count(),
        ];

        $retribusi = (clone $baseQuery)
            ->with(['lahanMakam.blok', 'lahanMakam.jenazah.ahliWaris', 'pencatat'])
            ->orderByDesc('tahun')->orderBy('jatuh_tempo')
            ->paginate(20)
            ->withQueryString();

        $tahunList = Retribusi::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        $blokList = Blok::orderBy('nama_blok')->get();

        return view('petugas.retribusi.index', compact('retribusi', 'tahunList', 'blokList', 'ringkasan'));
    }

    public function catatBayar(CatatBayarRequest $request, Retribusi $retribusi): RedirectResponse
    {
        $this->authorize('catatBayar', $retribusi);

        $this->service->catatBayar($retribusi, $request->validated(), auth()->user());

        return back()->with('success', 'Pembayaran retribusi berhasil dicatat sebagai lunas.');
    }

    public function kuitansi(Retribusi $retribusi): Response|RedirectResponse
    {
        $this->authorize('view', $retribusi);

        if ($retribusi->status !== Retribusi::LUNAS) {
            return back()->with('error', 'Kuitansi hanya dapat diunduh untuk retribusi yang sudah lunas.');
        }

        $retribusi->load(['lahanMakam.blok', 'lahanMakam.jenazah.ahliWaris', 'pencatat']);

        $pdf = Pdf::loadView('pdf.kuitansi-retribusi', ['retribusi' => $retribusi]);

        return $pdf->download('kuitansi-'.$retribusi->nomorKuitansi().'.pdf');
    }
}
