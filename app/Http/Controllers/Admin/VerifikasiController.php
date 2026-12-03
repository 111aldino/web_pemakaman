<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlasanRequest;
use App\Models\Jenazah;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function __construct(private PendaftaranService $service) {}

    public function index(Request $request): View
    {
        $pendaftaran = Jenazah::with(['lahanMakam.blok', 'pencatat', 'ahliWaris'])
            ->when($request->filled('status'), fn ($q) => $q->where('status_pendaftaran', $request->status),
                fn ($q) => $q->where('status_pendaftaran', Jenazah::MENUNGGU))
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.verifikasi.index', compact('pendaftaran'));
    }

    public function show(Jenazah $jenazah): View
    {
        $this->authorize('view', $jenazah);

        $jenazah->load(['lahanMakam.blok', 'pencatat', 'pemverifikasi', 'ahliWaris.user']);

        return view('admin.verifikasi.show', compact('jenazah'));
    }

    public function setujui(Jenazah $jenazah): RedirectResponse
    {
        $this->authorize('verify', $jenazah);

        $this->service->setujui($jenazah, auth()->user());

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pendaftaran '.$jenazah->nama.' disetujui. Lahan terisi dan retribusi tahun berjalan diterbitkan.');
    }

    public function tolak(AlasanRequest $request, Jenazah $jenazah): RedirectResponse
    {
        $this->authorize('verify', $jenazah);

        $this->service->tolak($jenazah, auth()->user(), $request->input('alasan'));

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pendaftaran '.$jenazah->nama.' ditolak. Lahan kembali kosong.');
    }

    public function batalkan(AlasanRequest $request, Jenazah $jenazah): RedirectResponse
    {
        $this->authorize('verify', $jenazah);

        $this->service->batalkan($jenazah, auth()->user(), $request->input('alasan'));

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pendaftaran '.$jenazah->nama.' dibatalkan. Lahan kembali kosong.');
    }
}
