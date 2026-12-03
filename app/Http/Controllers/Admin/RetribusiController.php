<?php

namespace App\Http\Controllers\Admin;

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
            ->orderByDesc('tahun')
            ->orderBy('jatuh_tempo')
            ->paginate(20)
            ->withQueryString();

        $tahunList = Retribusi::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('admin.retribusi.index', compact('retribusi', 'tahunList'));
    }

    public function terbitkan(Request $request): RedirectResponse
    {
        $request->validate(['tahun' => ['required', 'integer', 'min:2000', 'max:2100']]);

        $hasil = $this->service->terbitkanTahunan((int) $request->input('tahun'));

        return back()->with('success', "Penerbitan retribusi {$request->input('tahun')}: {$hasil['diterbitkan']} diterbitkan, {$hasil['dilewati']} sudah ada, {$hasil['tanpa_tarif']} lahan tanpa tarif.");
    }

    public function catatBayar(CatatBayarRequest $request, Retribusi $retribusi): RedirectResponse
    {
        $this->authorize('catatBayar', $retribusi);

        $this->service->catatBayar($retribusi, $request->validated(), auth()->user());

        return back()->with('success', 'Pembayaran retribusi berhasil dicatat sebagai lunas.');
    }

    public function destroy(Retribusi $retribusi): RedirectResponse
    {
        $this->authorize('delete', $retribusi);

        $retribusi->delete();

        return back()->with('success', 'Retribusi berhasil dihapus.');
    }
}
