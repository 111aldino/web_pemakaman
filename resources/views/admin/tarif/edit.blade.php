@extends('layouts.app')

@section('title', 'Ubah Tarif')
@section('page-title', 'Ubah Tarif')

@section('content')
<div class="card" style="max-width:560px">
  <form method="POST" action="{{ route('admin.tarif.update', $tarif) }}">
    @csrf @method('PUT')
    <div class="form-grid">
      <div class="field">
        <label for="tahun">Tahun</label>
        <input id="tahun" type="number" name="tahun" value="{{ old('tahun', $tarif->tahun) }}" required>
        @error('tahun')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="jenis_blok">Jenis Blok</label>
        <select id="jenis_blok" name="jenis_blok" required>
          <option value="umum" @selected(old('jenis_blok', $tarif->jenis_blok) === 'umum')>Umum</option>
          <option value="khusus" @selected(old('jenis_blok', $tarif->jenis_blok) === 'khusus')>Khusus</option>
        </select>
        @error('jenis_blok')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="nominal">Nominal (Rp)</label>
        <input id="nominal" type="number" name="nominal" value="{{ old('nominal', $tarif->nominal) }}" min="0" required>
        @error('nominal')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="jatuh_tempo">Jatuh Tempo</label>
        <input id="jatuh_tempo" type="date" name="jatuh_tempo" value="{{ old('jatuh_tempo', $tarif->jatuh_tempo->format('Y-m-d')) }}" required>
        @error('jatuh_tempo')<div class="err">{{ $message }}</div>@enderror
      </div>
    </div>
    @error('pasangan')<div class="err" style="margin-top:10px;color:var(--red);font-size:12px">{{ $message }}</div>@enderror
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      <a class="btn btn-ghost" href="{{ route('admin.tarif.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
