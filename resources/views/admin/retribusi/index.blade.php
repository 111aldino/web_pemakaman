@extends('layouts.app')

@section('title', 'Retribusi')
@section('page-title', 'Retribusi Tahunan')

@section('content')
<div class="page-head">
  <div>
    <h2>Retribusi Tahunan</h2>
    <p>Kelola tagihan tahunan, catat pembayaran manual, dan unduh kuitansi PDF resmi.</p>
  </div>
  <form method="POST" action="{{ route('admin.retribusi.terbitkan') }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
    @csrf
    <input type="number" name="tahun" value="{{ now()->year }}" min="2000" max="2100" aria-label="Tahun penerbitan" style="width:96px;font-family:inherit;font-size:13px;border:1px solid var(--border);border-radius:9px;padding:8px 11px;background:#fff">
    <button type="submit" class="btn btn-primary">Terbitkan Retribusi Tahunan</button>
  </form>
</div>

<div class="stat-strip">
  <div class="stat-mini">
    <div class="val">{{ number_format($ringkasan['jumlah'], 0, ',', '.') }}</div>
    <div class="lbl">Total Tagihan (Hasil Saringan)</div>
    <div class="sub">Nominal Rp {{ number_format($ringkasan['nominal_total'], 0, ',', '.') }}</div>
  </div>
  <div class="stat-mini">
    <div class="val" style="color:var(--green)">Rp {{ number_format($ringkasan['nominal_lunas'], 0, ',', '.') }}</div>
    <div class="lbl">Realisasi Lunas</div>
    <div class="sub">{{ number_format($ringkasan['jumlah'] - $ringkasan['belum_count'], 0, ',', '.') }} tagihan terbayar</div>
  </div>
  <div class="stat-mini">
    <div class="val" style="color:{{ $ringkasan['belum_count'] > 0 ? 'var(--red)' : 'var(--primary)' }}">{{ number_format($ringkasan['belum_count'], 0, ',', '.') }}</div>
    <div class="lbl">Belum Lunas</div>
    <div class="sub">Sisa Rp {{ number_format($ringkasan['nominal_total'] - $ringkasan['nominal_lunas'], 0, ',', '.') }}</div>
  </div>
</div>

<form class="toolbar" method="GET" action="{{ route('admin.retribusi.index') }}">
  <select name="tahun">
    <option value="">Semua tahun</option>
    @foreach ($tahunList as $t)
      <option value="{{ $t }}" @selected(request('tahun') == $t)>{{ $t }}</option>
    @endforeach
  </select>
  <select name="blok_id">
    <option value="">Semua blok</option>
    @foreach ($blokList as $b)
      <option value="{{ $b->id }}" @selected(request('blok_id') == $b->id)>{{ $b->nama_blok }}</option>
    @endforeach
  </select>
  <select name="status">
    <option value="">Semua status</option>
    <option value="belum" @selected(request('status') === 'belum')>Belum lunas</option>
    <option value="lunas" @selected(request('status') === 'lunas')>Lunas</option>
    <option value="tunggakan" @selected(request('status') === 'tunggakan')>Tunggakan</option>
  </select>
  <input type="text" name="q" placeholder="Nama jenazah atau nomor lahan..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.retribusi.index') }}">Atur ulang</a>
</form>

<div class="card">
  @if ($retribusi->isEmpty())
    <div class="empty">Tidak ada retribusi yang cocok dengan saringan.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Lahan</th><th>Jenazah</th><th>Tahun</th><th>Pokok</th><th>Denda</th><th>Total</th><th>Jatuh Tempo</th><th>Status</th><th>Pembayaran</th><th style="text-align:right">Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($retribusi as $r)
            @php $saranPembayar = $r->lahanMakam->jenazah?->ahliWaris->first()?->nama ?? ''; @endphp
            <tr>
              <td><span class="code">{{ $r->lahanMakam->label() }}</span></td>
              <td><span class="name">{{ $r->lahanMakam->jenazah?->nama ?? '-' }}</span></td>
              <td class="num">{{ $r->tahun }}</td>
              <td class="num">Rp {{ number_format($r->nominal, 0, ',', '.') }}</td>
              <td class="num">@if ($r->denda() > 0)Rp {{ number_format($r->denda(), 0, ',', '.') }} ({{ $r->bulanTerlambat() }} bln)@else-@endif</td>
              <td class="num"><b>Rp {{ number_format($r->totalTagihan(), 0, ',', '.') }}</b></td>
              <td>{{ $r->jatuh_tempo->translatedFormat('j M Y') }}</td>
              <td>
                @if ($r->status === 'lunas')<span class="pill ok">Lunas</span>
                @elseif ($r->isTunggakan())<span class="pill bad">Tunggakan</span>
                @else<span class="pill wait">Belum lunas</span>@endif
              </td>
              <td>
                @if ($r->status === 'lunas')
                  {{ $r->tgl_bayar->translatedFormat('j M Y') }}<br>
                  <span style="font-size:11.5px;color:var(--muted-fg)">oleh {{ $r->dibayar_oleh }}</span>
                @else
                  <span style="color:var(--muted-fg)">—</span>
                @endif
              </td>
              <td style="text-align:right;white-space:nowrap">
                @if ($r->status === 'lunas')
                  <a class="btn btn-brass btn-sm" href="{{ route('admin.retribusi.kuitansi', $r) }}">Kuitansi PDF</a>
                @endif
                @can('catatBayar', $r)
                  <button type="button" class="btn btn-green btn-sm"
                          onclick="bukaModalBayar(this)"
                          data-action="{{ route('admin.retribusi.bayar', $r) }}"
                          data-lahan="{{ $r->lahanMakam->label() }}"
                          data-jenazah="{{ $r->lahanMakam->jenazah?->nama ?? '-' }}"
                          data-tahun="{{ $r->tahun }}"
                          data-nominal="Rp {{ number_format($r->nominal, 0, ',', '.') }}"
                          data-jatuh-tempo="{{ $r->jatuh_tempo->translatedFormat('j F Y') }}"
                          data-pembayar="{{ $saranPembayar }}">
                    Catat Bayar
                  </button>
                @endcan
                @can('delete', $r)
                  <form method="POST" action="{{ route('admin.retribusi.destroy', $r) }}" style="display:inline" onsubmit="return confirm('Hapus tagihan {{ $r->lahanMakam->label() }} tahun {{ $r->tahun }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                  </form>
                @endcan
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $retribusi->links() }}
  @endif
</div>

{{-- Modal Catat Pembayaran --}}
<div class="modal-backdrop" id="modalBayar" role="dialog" aria-modal="true" aria-labelledby="modalBayarTitle">
  <div class="modal">
    <div class="modal-h">
      <h3 id="modalBayarTitle">Catat Pembayaran Retribusi</h3>
      <button type="button" class="modal-close" onclick="tutupModalBayar()" aria-label="Tutup">&times;</button>
    </div>
    <div class="modal-b">
      <div class="modal-meta">
        <div><span>Lahan Makam</span><b id="mbLahan" class="num">-</b></div>
        <div><span>Nama Jenazah</span><b id="mbJenazah">-</b></div>
        <div><span>Tahun &amp; Jatuh Tempo</span><b id="mbPeriode">-</b></div>
        <div><span>Nominal Tagihan</span><b id="mbNominal" class="num" style="color:var(--accent)">-</b></div>
      </div>
      <form id="formModalBayar" method="POST" action="">
        @csrf
        <div class="field" style="margin-bottom:14px">
          <label for="mbTglBayar">Tanggal Pembayaran</label>
          <input id="mbTglBayar" type="date" name="tgl_bayar" value="{{ now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" required>
        </div>
        <div class="field" style="margin-bottom:16px">
          <label for="mbPembayar">Dibayar Oleh (Nama Pembayar / Ahli Waris)</label>
          <input id="mbPembayar" type="text" name="dibayar_oleh" placeholder="Nama keluarga yang membayar" required>
        </div>
        <div class="form-actions" style="margin-top:0;justify-content:flex-end">
          <button type="button" class="btn btn-ghost" onclick="tutupModalBayar()">Batal</button>
          <button type="submit" class="btn btn-green">Simpan Lunas</button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
function bukaModalBayar(btn) {
  document.getElementById('formModalBayar').action = btn.dataset.action;
  document.getElementById('mbLahan').textContent = btn.dataset.lahan;
  document.getElementById('mbJenazah').textContent = btn.dataset.jenazah;
  document.getElementById('mbPeriode').textContent = btn.dataset.tahun + ' (JT ' + btn.dataset.jatuhTempo + ')';
  document.getElementById('mbNominal').textContent = btn.dataset.nominal;
  document.getElementById('mbPembayar').value = btn.dataset.pembayar || '';
  document.getElementById('modalBayar').classList.add('open');
  setTimeout(() => document.getElementById('mbPembayar').focus(), 60);
}
function tutupModalBayar() {
  document.getElementById('modalBayar').classList.remove('open');
}
document.getElementById('modalBayar')?.addEventListener('click', function (e) {
  if (e.target === this) tutupModalBayar();
});
</script>
@endpush
@endsection
