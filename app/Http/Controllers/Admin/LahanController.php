<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLahanRequest;
use App\Models\Blok;
use App\Models\LahanMakam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LahanController extends Controller
{
    public function index(Request $request): View
    {
        $lahan = LahanMakam::with('blok')
            ->when($request->filled('blok_id'), fn ($q) => $q->where('blok_id', $request->blok_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), fn ($q) => $q->where('nomor_lahan', 'like', '%'.$request->q.'%'))
            ->orderBy('blok_id')
            ->orderBy('nomor_lahan')
            ->paginate(25)
            ->withQueryString();

        $blok = Blok::orderBy('nama_blok')->get();

        return view('admin.lahan.index', compact('lahan', 'blok'));
    }

    public function create(): View
    {
        $blok = Blok::orderBy('nama_blok')->get();

        return view('admin.lahan.create', compact('blok'));
    }

    public function store(StoreLahanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $blok = Blok::findOrFail($data['blok_id']);

        if (! empty($data['nomor_lahan'])) {
            $sudahAda = LahanMakam::where('blok_id', $blok->id)
                ->where('nomor_lahan', $data['nomor_lahan'])->exists();

            if ($sudahAda) {
                return back()->withInput()->with('error', 'Nomor lahan tersebut sudah ada di blok ini.');
            }

            LahanMakam::create([
                'blok_id' => $blok->id,
                'nomor_lahan' => $data['nomor_lahan'],
                'status' => LahanMakam::STATUS_KOSONG,
            ]);

            return redirect()->route('admin.lahan.index')->with('success', 'Lahan berhasil ditambahkan.');
        }

        $jumlah = (int) ($data['jumlah'] ?? 0);
        if ($jumlah < 1) {
            return back()->withInput()->with('error', 'Isi nomor lahan, atau jumlah lahan yang akan dibuat otomatis.');
        }

        $terakhir = (int) LahanMakam::where('blok_id', $blok->id)->max('nomor_lahan');
        $rows = [];
        for ($i = 1; $i <= $jumlah; $i++) {
            $rows[] = [
                'blok_id' => $blok->id,
                'nomor_lahan' => str_pad((string) ($terakhir + $i), 2, '0', STR_PAD_LEFT),
                'status' => LahanMakam::STATUS_KOSONG,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        LahanMakam::insert($rows);

        return redirect()->route('admin.lahan.index')->with('success', $jumlah.' lahan berhasil ditambahkan ke '.$blok->nama_blok.'.');
    }

    public function destroy(LahanMakam $lahan): RedirectResponse
    {
        $this->authorize('delete', $lahan);

        $lahan->delete();

        return redirect()->route('admin.lahan.index')->with('success', 'Lahan berhasil dihapus.');
    }
}
