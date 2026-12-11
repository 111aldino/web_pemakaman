<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Blok;
use App\Models\LahanMakam;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LahanController extends Controller
{
    public function index(Request $request): View
    {
        $viewMode = $request->query('view', 'tabel');

        $query = LahanMakam::with(['blok', 'jenazah'])
            ->when($request->filled('blok_id'), fn ($q) => $q->where('blok_id', $request->blok_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status),
                fn ($q) => $q->where('status', LahanMakam::STATUS_KOSONG))
            ->when($request->filled('q'), fn ($q) => $q->where('nomor_lahan', 'like', '%'.$request->q.'%'))
            ->orderBy('blok_id')->orderBy('id');

        $lahan = $viewMode === 'denah'
            ? $query->paginate(120)->withQueryString()
            : $query->paginate(30)->withQueryString();

        $blok = Blok::withCount([
            'lahanMakam as kosong_count' => fn ($q) => $q->where('status', LahanMakam::STATUS_KOSONG),
            'lahanMakam as total_count',
        ])->orderBy('nama_blok')->get();

        return view('petugas.lahan.index', compact('lahan', 'blok', 'viewMode'));
    }
}
