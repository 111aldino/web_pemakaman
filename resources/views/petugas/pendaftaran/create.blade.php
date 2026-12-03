@extends('layouts.app')

@section('title', 'Pendaftaran Pemakaman Baru')
@section('page-title', 'Pendaftaran Baru')

@section('content')
<div class="page-head">
  <div>
    <h2>Pendaftaran Pemakaman Baru</h2>
    <p>Setelah disimpan, lahan yang dipilih berstatus <b>dipesan</b> dan pendaftaran menunggu verifikasi Admin.</p>
  </div>
</div>

<form method="POST" action="{{ route('petugas.pendaftaran.store') }}">
  @csrf

  <div class="card" style="margin-bottom:16px">
    <div class="card-h"><div><h3>Data Jenazah</h3></div></div>
    <div class="form-grid">
      <div class="field">
        <label for="nama">Nama Jenazah</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required>
        @error('nama')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="lahan_makam_id">Lahan Makam (yang masih kosong)</label>
        <select id="lahan_makam_id" name="lahan_makam_id" required>
          <option value="">— Pilih lahan kosong —</option>
          @foreach ($lahanKosong->groupBy(fn ($l) => $l->blok->nama_blok) as $namaBlok => $daftar)
            <optgroup label="{{ $namaBlok }} ({{ $daftar->count() }} kosong)">
              @foreach ($daftar as $l)
                <option value="{{ $l->id }}" @selected(old('lahan_makam_id') == $l->id)>{{ $l->label() }}</option>
              @endforeach
            </optgroup>
          @endforeach
        </select>
        @error('lahan_makam_id')<div class="err">{{ $message }}</div>@enderror
        <div class="hint">
          Ketersediaan per blok:
          @foreach ($blokKosong as $b){{ $b->nama_blok }}: {{ $b->kosong_count }} kosong{{ $loop->last ? '' : ' · ' }}@endforeach
        </div>
      </div>
      <div class="field">
        <label for="tanggal_wafat">Tanggal Wafat</label>
        <input id="tanggal_wafat" type="date" name="tanggal_wafat" value="{{ old('tanggal_wafat') }}" required>
        @error('tanggal_wafat')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="tanggal_dimakamkan">Tanggal Dimakamkan</label>
        <input id="tanggal_dimakamkan" type="date" name="tanggal_dimakamkan" value="{{ old('tanggal_dimakamkan') }}" required>
        @error('tanggal_dimakamkan')<div class="err">{{ $message }}</div>@enderror
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:16px">
    <div class="card-h">
      <div><h3>Data Ahli Waris</h3><p>Minimal satu ahli waris. Akun keluarga dapat dihubungkan bila sudah dibuat Admin.</p></div>
      <button type="button" class="btn btn-ghost btn-sm" onclick="tambahWaris()">Tambah Ahli Waris</button>
    </div>
    <div id="waris-list">
      @foreach (old('ahli_waris', [['nama' => '', 'no_hp' => '', 'alamat' => '', 'user_id' => '']]) as $i => $w)
        <div class="waris-item" style="border:1px solid var(--border);border-radius:10px;padding:14px;margin-bottom:12px">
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
    <button type="submit" class="btn btn-primary">Simpan Pendaftaran</button>
    <a class="btn btn-ghost" href="{{ route('petugas.pendaftaran.index') }}">Batal</a>
  </div>
</form>

@push('scripts')
<script>
let idx = document.querySelectorAll('.waris-item').length;
function tambahWaris() {
  const list = document.getElementById('waris-list');
  const div = document.createElement('div');
  div.className = 'waris-item';
  div.style.cssText = 'border:1px solid var(--border);border-radius:10px;padding:14px;margin-bottom:12px';
  div.innerHTML = `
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
}
</script>
@endpush
@endsection
