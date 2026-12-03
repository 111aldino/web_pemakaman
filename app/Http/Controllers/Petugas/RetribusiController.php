<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\CatatBayarRequest;
use App\Models\Retribusi;
use App\Services\RetribusiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RetribusiController extends Controller
{
    public function __construct(private RetribusiService $service) {}

    public function index(Request $request): View
    {
        $retribusi = Retribusi::with(['lahanMakam.blok', 'lahanMakam.jenazah'])
            ->when($request->filled('tahun'), fn ($q) => $q->where('tahun', $request->tahun))
            ->when($request->filled('status'), function ($q) use ($request) {
                if ($request->status === 'tunggakan') {
                    $q->where('status', Retribusi::BELUM)->where('jatuh_tempo', '<', now()->format('Y-m-d'));
                } else {
                    $q->where('status', $request->status);
                }
            })
            ->when($request->filled('q'), fn ($q) => $q->whereHas('lahanMakam.jenazah',
                fn ($j) => $j->where('nama', 'like', '%'.$request->q.'%')))
            ->orderByDesc('tahun')->orderBy('jatuh_tempo')
            ->paginate(20)
            ->withQueryString();

        $tahunList = Retribusi::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('petugas.retribusi.index', compact('retribusi', 'tahunList'));
    }

    public function catatBayar(CatatBayarRequest $request, Retribusi $retribusi): RedirectResponse
    {
        $this->authorize('catatBayar', $retribusi);

        $this->service->catatBayar($retribusi, $request->validated(), auth()->user());

        return back()->with('success', 'Pembayaran retribusi berhasil dicatat sebagai lunas.');
    }
}
