<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlokRequest;
use App\Models\Blok;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlokController extends Controller
{
    public function index(): View
    {
        $blok = Blok::withCount('lahanMakam')->orderBy('nama_blok')->paginate(15);

        return view('admin.blok.index', compact('blok'));
    }

    public function create(): View
    {
        return view('admin.blok.create');
    }

    public function store(StoreBlokRequest $request): RedirectResponse
    {
        Blok::create($request->validated());

        return redirect()->route('admin.blok.index')->with('success', 'Blok berhasil ditambahkan.');
    }

    public function edit(Blok $blok): View
    {
        return view('admin.blok.edit', compact('blok'));
    }

    public function update(StoreBlokRequest $request, Blok $blok): RedirectResponse
    {
        $blok->update($request->validated());

        return redirect()->route('admin.blok.index')->with('success', 'Blok berhasil diperbarui.');
    }

    public function destroy(Blok $blok): RedirectResponse
    {
        if ($blok->lahanMakam()->exists()) {
            return back()->with('error', 'Blok yang masih memiliki lahan tidak dapat dihapus.');
        }

        $blok->delete();

        return redirect()->route('admin.blok.index')->with('success', 'Blok berhasil dihapus.');
    }
}
