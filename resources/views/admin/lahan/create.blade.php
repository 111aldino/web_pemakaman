@extends('layouts.app')

@section('title', 'Tambah Lahan')
@section('page-title', 'Tambah Lahan')

@section('content')
<div class="card" style="max-width:560px">
  <form method="POST" action="{{ route('admin.lahan.store') }}">
    @csrf
    <div class="field" style="margin-bottom:14px">
      <label for="blok_id">Blok</label>
      <select id="blok_id" name="blok_id" required>
        <option value="">— Pilih blok —</option>
        @foreach ($blok as $b)
          <option value="{{ $b->id }}" @selected(old('blok_id') == $b->id)>{{ $b->nama_blok }} ({{ $b->jenis }})</option>
        @endforeach
      </select>
      @error('blok_id')<div class="err">{{ $message }}</div>@enderror
    </div>

    <div class="field" style="margin-bottom:14px">
      <label for="nomor_lahan">Nomor Lahan (satu lahan)</label>
      <input id="nomor_lahan" type="text" name="nomor_lahan" value="{{ old('nomor_lahan') }}" placeholder="Misalnya: 261">
      @error('nomor_lahan')<div class="err">{{ $message }}</div>@enderror
      <div class="hint">Kosongkan bila ingin membuat banyak lahan sekaligus di bawah.</div>
    </div>

    <div class="field">
      <label for="jumlah">Jumlah Lahan (dibuat otomatis berurutan)</label>
      <input id="jumlah" type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" max="500" placeholder="Misalnya: 50">
      @error('jumlah')<div class="err">{{ $message }}</div>@enderror
      <div class="hint">Nomor lahan dibuat melanjutkan nomor terbesar yang sudah ada pada blok terpilih. Status awal: kosong.</div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Lahan</button>
      <a class="btn btn-ghost" href="{{ route('admin.lahan.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
