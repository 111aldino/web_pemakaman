@extends('layouts.app')

@section('title', 'Ubah Blok')
@section('page-title', 'Ubah Blok')

@section('content')
<div class="card" style="max-width:560px">
  <form method="POST" action="{{ route('admin.blok.update', $blok) }}">
    @csrf @method('PUT')
    <div class="field" style="margin-bottom:14px">
      <label for="nama_blok">Nama Blok</label>
      <input id="nama_blok" type="text" name="nama_blok" value="{{ old('nama_blok', $blok->nama_blok) }}" required>
      @error('nama_blok')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
      <label for="jenis">Jenis Blok</label>
      <select id="jenis" name="jenis" required>
        <option value="umum" @selected(old('jenis', $blok->jenis) === 'umum')>Umum</option>
        <option value="khusus" @selected(old('jenis', $blok->jenis) === 'khusus')>Khusus</option>
      </select>
      @error('jenis')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      <a class="btn btn-ghost" href="{{ route('admin.blok.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
