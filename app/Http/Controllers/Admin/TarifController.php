<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTarifRequest;
use App\Models\TarifRetribusi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TarifController extends Controller
{
    public function index(): View
    {
        $tarif = TarifRetribusi::orderByDesc('tahun')->orderBy('jenis_blok')->paginate(15);

        return view('admin.tarif.index', compact('tarif'));
    }

    public function create(): View
    {
        return view('admin.tarif.create');
    }

    public function store(StoreTarifRequest $request): RedirectResponse
    {
        TarifRetribusi::create($request->safe()->only(['tahun', 'jenis_blok', 'nominal', 'jatuh_tempo']));

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil ditambahkan.');
    }

    public function edit(TarifRetribusi $tarif): View
    {
        return view('admin.tarif.edit', compact('tarif'));
    }

    public function update(StoreTarifRequest $request, TarifRetribusi $tarif): RedirectResponse
    {
        $tarif->update($request->safe()->only(['tahun', 'jenis_blok', 'nominal', 'jatuh_tempo']));

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil diperbarui.');
    }

    public function destroy(TarifRetribusi $tarif): RedirectResponse
    {
        $tarif->delete();

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil dihapus.');
    }
}
