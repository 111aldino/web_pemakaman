@extends('layouts.app')

@section('title', 'Pendaftaran Pemakaman Baru')
@section('page-title', 'Pendaftaran Pemakaman Baru')

@section('content')
<div class="page-head">
  <div>
    <h2>Pendaftaran Pemakaman Baru</h2>
    <p>Setelah disimpan, lahan yang dipilih otomatis berstatus <strong>dipesan</strong> dan menunggu verifikasi Admin.</p>
  </div>
  <a class="btn btn-ghost" href="{{ route('petugas.pendaftaran.index') }}">&larr; Daftar Pendaftaran</a>
</div>

<form method="POST" action="{{ route('petugas.pendaftaran.store') }}">
  @csrf

  <div class="card" style="margin-bottom:16px">
    <div class="card-h">
      <div>
        <h3>Data Jenazah &amp; Lokasi Lahan</h3>
        <p>Pilih lahan kosong dari dropdown atau klik langsung petak pada pemilih visual di bawah.</p>
      </div>
    </div>

    <div class="form-grid">
      <div class="field">
        <label for="nama">Nama Jenazah</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: H. Ahmad Fauzi" required>
        @error('nama')<div class="err">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <label for="lahan_makam_id">Lahan Makam (kosong)</label>
        <select id="lahan_makam_id" name="lahan_makam_id" required>
          <option value="">— Pilih lahan kosong —</option>
          @foreach ($lahanKosong->groupBy(fn ($l) => $l->blok->nama_blok) as $namaBlok => $daftar)
            <optgroup label="{{ $namaBlok }} ({{ $daftar->count() }} kosong)">
              @foreach ($daftar as $l)
                <option value="{{ $l->id }}"
                        data-jenis="{{ $l->blok->jenis }}"
                        data-label="{{ $l->label() }}"
                        @selected((string) $selectedLahanId === (string) $l->id)>
                  {{ $l->label() }} ({{ ucfirst($l->blok->jenis) }})
                </option>
              @endforeach
            </optgroup>
          @endforeach
        </select>
        @error('lahan_makam_id')<div class="err">{{ $message }}</div>@enderror
        <div class="hint" id="tarifPreview">
          @if ($tarifMap['umum'] || $tarifMap['khusus'])
            Tarif {{ $tahun }}: Umum Rp {{ number_format($tarifMap['umum'] ?? 0, 0, ',', '.') }} &middot; Khusus Rp {{ number_format($tarifMap['khusus'] ?? 0, 0, ',', '.') }}
          @endif
        </div>
      </div>

      <div class="field">
        <label for="tanggal_wafat">Tanggal Wafat</label>
        <input id="tanggal_wafat" type="date" name="tanggal_wafat" value="{{ old('tanggal_wafat', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
        @error('tanggal_wafat')<div class="err">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <label for="tanggal_dimakamkan">Tanggal Dimakamkan</label>
        <input id="tanggal_dimakamkan" type="date" name="tanggal_dimakamkan" value="{{ old('tanggal_dimakamkan', now()->format('Y-m-d')) }}" required>
        @error('tanggal_dimakamkan')<div class="err">{{ $message }}</div>@enderror
      </div>

      @if ($lahanKosong->isNotEmpty())
        <div class="field full">
          <label>Pemilih Petak Visual (Lahan Kosong per Blok)</label>
          <div class="picker-box" id="plotPicker">
            <div class="picker-tabs">
              @foreach ($blokKosong as $idx => $b)
                @if ($b->kosong_count > 0)
                  <button type="button" class="picker-tab {{ $idx === 0 ? 'active' : '' }}" data-picker-blok="{{ $b->id }}">
                    {{ $b->nama_blok }} ({{ $b->kosong_count }} kosong &middot; {{ ucfirst($b->jenis) }})
                  </button>
                @endif
              @endforeach
            </div>
            <div class="picker-scroll">
              @foreach ($blokKosong as $idx => $b)
                @php $items = $lahanKosong->where('blok_id', $b->id); @endphp
                @if ($items->isNotEmpty())
                  <div class="denah-grid picker-panel" data-picker-panel="{{ $b->id }}" style="{{ $idx === 0 ? '' : 'display:none' }}">
                    @foreach ($items as $l)
                      <button type="button"
                              class="denah-cell kosong {{ (string) $selectedLahanId === (string) $l->id ? 'selected' : '' }}"
                              data-pick-id="{{ $l->id }}"
                              data-pick-blok="{{ $b->id }}"
                              title="Pilih {{ $l->label() }}">
                        {{ $l->nomor_lahan }}
                        <small>Kosong</small>
                      </button>
                    @endforeach
                  </div>
                @endif
              @endforeach
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>

  <div class="card" style="margin-bottom:16px">
    <div class="card-h">
      <div>
        <h3>Data Ahli Waris</h3>
        <p>Minimal satu ahli waris. Dapat menambahkan lebih dari satu kontak keluarga.</p>
      </div>
      <button type="button" class="btn btn-ghost btn-sm" onclick="tambahWaris()">+ Tambah Ahli Waris</button>
    </div>

    <div id="waris-list">
      @foreach (old('ahli_waris', [['nama' => '', 'no_hp' => '', 'alamat' => '', 'user_id' => '']]) as $i => $w)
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
              <input type="text" name="ahli_waris[{{ $i }}][no_hp]" value="{{ $w['no_hp'] ?? '' }}" placeholder="08xxxxxxxxxx" required>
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
const tarifMap = @json($tarifMap);
const tahunTarif = {{ $tahun }};
const selectLahan = document.getElementById('lahan_makam_id');
const tarifPreview = document.getElementById('tarifPreview');
const picker = document.getElementById('plotPicker');

function updateTarifInfo() {
  if (!selectLahan || !tarifPreview) return;
  const opt = selectLahan.options[selectLahan.selectedIndex];
  if (opt && opt.value) {
    const jenis = opt.dataset.jenis;
    const nom = tarifMap[jenis];
    tarifPreview.innerHTML = 'Terpilih <strong>' + opt.dataset.label + '</strong> (Blok ' + jenis + ') &middot; Estimasi retribusi ' + tahunTarif + ': <strong>' + (nom ? 'Rp ' + Number(nom).toLocaleString('id-ID') : 'Belum ditetapkan') + '</strong>';
  }
}

function activatePickerBlok(blokId) {
  if (!picker) return;
  picker.querySelectorAll('[data-picker-blok]').forEach(t => t.classList.toggle('active', t.dataset.pickerBlok === String(blokId)));
  picker.querySelectorAll('[data-picker-panel]').forEach(p => {
    p.style.display = p.dataset.pickerPanel === String(blokId) ? '' : 'none';
  });
}

function syncPickerFromSelect() {
  if (!picker || !selectLahan) return;
  const val = selectLahan.value;
  picker.querySelectorAll('[data-pick-id]').forEach(btn => {
    const isMatch = btn.dataset.pickId === val;
    btn.classList.toggle('selected', isMatch);
    if (isMatch) {
      activatePickerBlok(btn.dataset.pickBlok);
    }
  });
  updateTarifInfo();
}

if (picker) {
  picker.querySelectorAll('[data-picker-blok]').forEach(tab => {
    tab.addEventListener('click', () => activatePickerBlok(tab.dataset.pickerBlok));
  });
  picker.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-pick-id]');
    if (!btn || !selectLahan) return;
    selectLahan.value = btn.dataset.pickId;
    syncPickerFromSelect();
  });
}
if (selectLahan) {
  selectLahan.addEventListener('change', syncPickerFromSelect);
  syncPickerFromSelect();
}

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
      <div class="field"><label>Nomor HP</label><input type="text" name="ahli_waris[${idx}][no_hp]" placeholder="08xxxxxxxxxx" required></div>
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
