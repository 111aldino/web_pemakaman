<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AhliWaris;
use App\Models\Blok;
use App\Models\Jenazah;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JenazahController extends Controller
{
    public function index(Request $request): View
    {
        $jenazah = Jenazah::with(['lahanMakam.blok', 'ahliWaris'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = trim((string) $request->q);
                $q->where(function ($w) use ($term) {
                    $w->where('nama', 'like', '%'.$term.'%')
                        ->orWhere('lahan_snapshot', 'like', '%'.$term.'%')
                        ->orWhereHas('lahanMakam', function ($l) use ($term) {
                            $l->where('nomor_lahan', 'like', '%'.$term.'%')
                                ->orWhereHas('blok', fn ($b) => $b->where('nama_blok', 'like', '%'.$term.'%'));
                        });
                });
            })
            ->when($request->filled('blok_id'), fn ($q) => $q->whereHas('lahanMakam', fn ($l) => $l->where('blok_id', $request->blok_id)))
            ->when($request->filled('status'), fn ($q) => $q->where('status_pendaftaran', $request->status))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        $blok = Blok::orderBy('nama_blok')->get();

        return view('petugas.jenazah.index', compact('jenazah', 'blok'));
    }

    public function ahliWaris(Request $request): View
    {
        $ahliWaris = AhliWaris::with('jenazah.lahanMakam.blok')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'like', '%'.$request->q.'%')
                ->orWhere('no_hp', 'like', '%'.$request->q.'%')
                ->orWhere('alamat', 'like', '%'.$request->q.'%')))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        return view('petugas.ahli-waris.index', compact('ahliWaris'));
    }
}
