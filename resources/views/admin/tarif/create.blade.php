@extends('layouts.app')

@section('title', 'Tambah Tarif')
@section('page-title', 'Tambah Tarif')

@section('content')
<div class="card" style="max-width:560px">
  <form method="POST" action="{{ route('admin.tarif.store') }}">
    @csrf
    <div class="form-grid">
      <div class="field">
        <label for="tahun">Tahun</label>
        <input id="tahun" type="number" name="tahun" value="{{ old('tahun', now()->year) }}" required>
        @error('tahun')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="jenis_blok">Jenis Blok</label>
        <select id="jenis_blok" name="jenis_blok" required>
          <option value="umum" @selected(old('jenis_blok') === 'umum')>Umum</option>
          <option value="khusus" @selected(old('jenis_blok') === 'khusus')>Khusus</option>
        </select>
        @error('jenis_blok')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="nominal">Nominal (Rp)</label>
        <input id="nominal" type="number" name="nominal" value="{{ old('nominal') }}" min="0" required>
        @error('nominal')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="jatuh_tempo">Jatuh Tempo</label>
        <input id="jatuh_tempo" type="date" name="jatuh_tempo" value="{{ old('jatuh_tempo', now()->year.'-03-31') }}" required>
        @error('jatuh_tempo')<div class="err">{{ $message }}</div>@enderror
      </div>
    </div>
    @error('pasangan')<div class="err" style="margin-top:10px;color:var(--red);font-size:12px">{{ $message }}</div>@enderror
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Tarif</button>
      <a class="btn btn-ghost" href="{{ route('admin.tarif.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
