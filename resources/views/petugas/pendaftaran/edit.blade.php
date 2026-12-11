@extends('layouts.app')

@section('title', 'Ubah Pendaftaran')
@section('page-title', 'Ubah Pendaftaran')

@section('content')
<div class="page-head">
  <div>
    <h2>Ubah Pendaftaran &mdash; {{ $jenazah->nama }}</h2>
    <p>Lahan <span class="code">{{ $jenazah->labelLahan() }}</span> sedang ditahan (dipesan). Lahan tidak dapat diganti dari halaman ini; batalkan dan daftar ulang bila perlu lahan lain.</p>
  </div>
  <a class="btn btn-ghost" href="{{ route('petugas.pendaftaran.index') }}">&larr; Kembali</a>
</div>

<form method="POST" action="{{ route('petugas.pendaftaran.update', $jenazah) }}">
  @csrf @method('PUT')

  <div class="card" style="margin-bottom:16px">
    <div class="card-h"><div><h3>Data Jenazah</h3></div></div>
    <div class="form-grid">
      <div class="field">
        <label for="nama">Nama Jenazah</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $jenazah->nama) }}" required>
        @error('nama')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label>Lahan Makam</label>
        <input type="text" value="{{ $jenazah->labelLahan() }}" disabled>
      </div>
      <div class="field">
        <label for="tanggal_wafat">Tanggal Wafat</label>
        <input id="tanggal_wafat" type="date" name="tanggal_wafat" value="{{ old('tanggal_wafat', $jenazah->tanggal_wafat->format('Y-m-d')) }}" required>
        @error('tanggal_wafat')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="tanggal_dimakamkan">Tanggal Dimakamkan</label>
        <input id="tanggal_dimakamkan" type="date" name="tanggal_dimakamkan" value="{{ old('tanggal_dimakamkan', $jenazah->tanggal_dimakamkan->format('Y-m-d')) }}" required>
        @error('tanggal_dimakamkan')<div class="err">{{ $message }}</div>@enderror
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:16px">
    <div class="card-h">
      <div><h3>Data Ahli Waris</h3><p>Perbarui kontak ahli waris atau tambah ahli waris baru.</p></div>
      <button type="button" class="btn btn-ghost btn-sm" onclick="tambahWaris()">+ Tambah Ahli Waris</button>
    </div>
    <div id="waris-list">
      @foreach (old('ahli_waris', $jenazah->ahliWaris->map(fn ($w) => ['nama' => $w->nama, 'no_hp' => $w->no_hp, 'alamat' => $w->alamat, 'user_id' => $w->user_id])->all()) as $i => $w)
        <div class="waris-item">
          <div class="waris-head">
            <b class="waris-title">Ahli Waris #{{ $loop->iteration }}</b>
            @if (! $loop->first)
              <button type="button" class="btn btn-red btn-sm" onclick="hapusWaris(this)">Hapus</button>
            @endif
          </div>
          <div class="form-grid">
            <div class="field">
              <label>Nama Ahli Waris</label>
              <input type="text" name="ahli_waris[{{ $i }}][nama]" value="{{ $w['nama'] ?? '' }}" required>
              @error('ahli_waris.'.$i.'.nama')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
              <label>Nomor HP</label>
              <input type="text" name="ahli_waris[{{ $i }}][no_hp]" value="{{ $w['no_hp'] ?? '' }}" required>
              @error('ahli_waris.'.$i.'.no_hp')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
              <label>Alamat</label>
              <input type="text" name="ahli_waris[{{ $i }}][alamat]" value="{{ $w['alamat'] ?? '' }}" required>
              @error('ahli_waris.'.$i.'.alamat')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
              <label>Akun Keluarga (opsional)</label>
              <select name="ahli_waris[{{ $i }}][user_id]">
                <option value="">— Tanpa akun —</option>
                @foreach ($akunKeluarga as $ak)
                  <option value="{{ $ak->id }}" @selected(($w['user_id'] ?? '') == $ak->id)>{{ $ak->nama }} ({{ $ak->email }})</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a class="btn btn-ghost" href="{{ route('petugas.pendaftaran.index') }}">Batal</a>
  </div>
</form>

@push('scripts')
<script>
let idx = document.querySelectorAll('.waris-item').length;
function renumberWaris() {
  document.querySelectorAll('.waris-item .waris-title').forEach((el, i) => {
    el.textContent = 'Ahli Waris #' + (i + 1);
  });
}
function hapusWaris(btn) {
  const item = btn.closest('.waris-item');
  if (item && document.querySelectorAll('.waris-item').length > 1) {
    item.remove();
    renumberWaris();
  }
}
function tambahWaris() {
  const list = document.getElementById('waris-list');
  const div = document.createElement('div');
  div.className = 'waris-item';
  div.innerHTML = `
    <div class="waris-head">
      <b class="waris-title">Ahli Waris</b>
      <button type="button" class="btn btn-red btn-sm" onclick="hapusWaris(this)">Hapus</button>
    </div>
    <div class="form-grid">
      <div class="field"><label>Nama Ahli Waris</label><input type="text" name="ahli_waris[${idx}][nama]" required></div>
      <div class="field"><label>Nomor HP</label><input type="text" name="ahli_waris[${idx}][no_hp]" required></div>
      <div class="field"><label>Alamat</label><input type="text" name="ahli_waris[${idx}][alamat]" required></div>
      <div class="field"><label>Akun Keluarga (opsional)</label>
        <select name="ahli_waris[${idx}][user_id]"><option value="">— Tanpa akun —</option>
        @foreach ($akunKeluarga as $ak)<option value="{{ $ak->id }}">{{ $ak->nama }} ({{ $ak->email }})</option>@endforeach
        </select>
      </div>
    </div>`;
  list.appendChild(div);
  idx++;
  renumberWaris();
}
</script>
@endpush
@endsection
