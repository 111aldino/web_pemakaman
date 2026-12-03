@extends('layouts.app')

@section('title', 'Tambah Blok')
@section('page-title', 'Tambah Blok')

@section('content')
<div class="card" style="max-width:560px">
  <form method="POST" action="{{ route('admin.blok.store') }}">
    @csrf
    <div class="field" style="margin-bottom:14px">
      <label for="nama_blok">Nama Blok</label>
      <input id="nama_blok" type="text" name="nama_blok" value="{{ old('nama_blok') }}" placeholder="Misalnya: Blok F" required>
      @error('nama_blok')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
      <label for="jenis">Jenis Blok</label>
      <select id="jenis" name="jenis" required>
        <option value="umum" @selected(old('jenis') === 'umum')>Umum</option>
        <option value="khusus" @selected(old('jenis') === 'khusus')>Khusus</option>
      </select>
      @error('jenis')<div class="err">{{ $message }}</div>@enderror
      <div class="hint">Jenis blok menentukan tarif retribusi tahunan yang berlaku.</div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Blok</button>
      <a class="btn btn-ghost" href="{{ route('admin.blok.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
