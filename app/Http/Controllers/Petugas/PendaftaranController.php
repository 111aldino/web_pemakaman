<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePendaftaranRequest;
use App\Http\Requests\UpdatePendaftaranRequest;
use App\Models\Blok;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\TarifRetribusi;
use App\Models\User;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(private PendaftaranService $service) {}

    public function index(Request $request): View
    {
        $pendaftaran = Jenazah::with(['lahanMakam.blok', 'pencatat'])
            ->when(auth()->user()->isPetugas(), fn ($q) => $q->where('dicatat_oleh', auth()->id()))
            ->when($request->filled('status'), fn ($q) => $q->where('status_pendaftaran', $request->status))
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('petugas.pendaftaran.index', compact('pendaftaran'));
    }

    public function create(Request $request): View
    {
        $blokKosong = Blok::withCount(['lahanMakam as kosong_count' => fn ($q) => $q->where('status', LahanMakam::STATUS_KOSONG)])
            ->orderBy('nama_blok')->get();

        $lahanKosong = LahanMakam::with('blok')
            ->where('status', LahanMakam::STATUS_KOSONG)
            ->orderBy('blok_id')->orderBy('id')
            ->get();

        $akunKeluarga = User::where('role', User::ROLE_AHLI_WARIS)->orderBy('nama')->get();
        $selectedLahanId = old('lahan_makam_id', $request->query('lahan_id'));

        $tahun = (int) now()->format('Y');
        $tarifMap = [
            'umum' => TarifRetribusi::untuk($tahun, 'umum')?->nominal,
            'khusus' => TarifRetribusi::untuk($tahun, 'khusus')?->nominal,
        ];

        return view('petugas.pendaftaran.create', compact(
            'blokKosong', 'lahanKosong', 'akunKeluarga', 'selectedLahanId', 'tarifMap', 'tahun'
        ));
    }

    public function store(StorePendaftaranRequest $request): RedirectResponse
    {
        $jenazah = $this->service->ajukan($request->validated(), auth()->user());

        return redirect()->route('petugas.pendaftaran.index')
            ->with('success', 'Pendaftaran '.$jenazah->nama.' tersimpan. Lahan '.$jenazah->labelLahan().' berstatus dipesan dan menunggu verifikasi Admin.');
    }

    public function edit(Jenazah $jenazah): View
    {
        $this->authorize('update', $jenazah);

        $jenazah->load(['lahanMakam.blok', 'ahliWaris']);
        $akunKeluarga = User::where('role', User::ROLE_AHLI_WARIS)->orderBy('nama')->get();

        return view('petugas.pendaftaran.edit', compact('jenazah', 'akunKeluarga'));
    }

    public function update(UpdatePendaftaranRequest $request, Jenazah $jenazah): RedirectResponse
    {
        $this->authorize('update', $jenazah);

        $data = $request->validated();

        $jenazah->update([
            'nama' => $data['nama'],
            'tanggal_wafat' => $data['tanggal_wafat'],
            'tanggal_dimakamkan' => $data['tanggal_dimakamkan'],
        ]);

        $jenazah->ahliWaris()->delete();
        foreach ($data['ahli_waris'] as $waris) {
            $jenazah->ahliWaris()->create([
                'nama' => $waris['nama'],
                'no_hp' => $waris['no_hp'],
                'alamat' => $waris['alamat'],
                'user_id' => $waris['user_id'] ?? null,
            ]);
        }

        return redirect()->route('petugas.pendaftaran.index')->with('success', 'Pendaftaran berhasil diperbarui.');
    }
}
