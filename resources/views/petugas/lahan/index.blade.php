@extends('layouts.app')

@section('title', 'Lahan Makam')
@section('page-title', 'Lahan & Denah Makam')

@section('content')
<div class="page-head">
  <div>
    <h2>Lahan Makam &amp; Denah</h2>
    <p>Secara bawaan hanya lahan kosong yang ditampilkan. Klik petak kosong atau tombol <strong>Daftarkan</strong> untuk langsung mengisi formulir pendaftaran.</p>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a class="btn {{ $viewMode === 'tabel' ? 'btn-dark' : 'btn-ghost' }} btn-sm" href="{{ route('petugas.lahan.index', array_merge(request()->except('page'), ['view' => 'tabel'])) }}">Tabel</a>
    <a class="btn {{ $viewMode === 'denah' ? 'btn-dark' : 'btn-ghost' }} btn-sm" href="{{ route('petugas.lahan.index', array_merge(request()->except('page'), ['view' => 'denah'])) }}">Denah Petak</a>
  </div>
</div>

<div class="stat-strip">
  @foreach ($blok as $b)
    <a class="stat-mini" href="{{ route('petugas.lahan.index', ['blok_id' => $b->id, 'status' => request('status', 'kosong'), 'view' => $viewMode]) }}" style="text-decoration:none;color:inherit;border-color:{{ request('blok_id') == $b->id ? 'var(--accent)' : 'var(--border)' }}">
      <div class="val">{{ number_format($b->kosong_count, 0, ',', '.') }}</div>
      <div class="lbl">{{ $b->nama_blok }} kosong</div>
      <div class="sub">dari {{ number_format($b->total_count, 0, ',', '.') }} lahan &middot; {{ ucfirst($b->jenis) }}</div>
    </a>
  @endforeach
</div>

<form class="toolbar" method="GET" action="{{ route('petugas.lahan.index') }}">
  <input type="hidden" name="view" value="{{ $viewMode }}">
  <select name="blok_id">
    <option value="">Semua blok</option>
    @foreach ($blok as $b)
      <option value="{{ $b->id }}" @selected(request('blok_id') == $b->id)>{{ $b->nama_blok }}</option>
    @endforeach
  </select>
  <select name="status">
    <option value="kosong" @selected(request('status', 'kosong') === 'kosong')>Kosong</option>
    <option value="dipesan" @selected(request('status') === 'dipesan')>Dipesan</option>
    <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
  </select>
  <input type="text" name="q" placeholder="Nomor lahan..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('petugas.lahan.index', ['view' => $viewMode]) }}">Atur ulang</a>
</form>

<div class="card">
  @if ($lahan->isEmpty())
    <div class="empty">Tidak ada lahan pada saringan ini.</div>
  @elseif ($viewMode === 'denah')
    <div class="denah-grid">
      @foreach ($lahan as $l)
        @if ($l->status === 'kosong')
          <a class="denah-cell kosong" href="{{ route('petugas.pendaftaran.create', ['lahan_id' => $l->id]) }}" title="Pilih {{ $l->label() }} untuk pendaftaran baru">
            {{ str_starts_with($l->blok->nama_blok, 'Blok ') ? str_replace('Blok ', '', $l->blok->nama_blok).'-'.$l->nomor_lahan : $l->label() }}
            <small>Daftar</small>
          </a>
        @else
          <div class="denah-cell {{ $l->status }}" title="{{ $l->label() }} — {{ ucfirst($l->status) }}{{ $l->jenazah ? ' ('.$l->jenazah->nama.')' : '' }}">
            {{ str_starts_with($l->blok->nama_blok, 'Blok ') ? str_replace('Blok ', '', $l->blok->nama_blok).'-'.$l->nomor_lahan : $l->label() }}
            <small>{{ $l->status }}</small>
          </div>
        @endif
      @endforeach
    </div>
    {{ $lahan->links() }}
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Lahan</th><th>Blok</th><th>Jenis Blok</th><th>Status</th><th style="text-align:right">Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($lahan as $l)
            <tr>
              <td><span class="code">{{ $l->label() }}</span></td>
              <td>{{ $l->blok->nama_blok }}</td>
              <td><span class="pill {{ $l->blok->jenis === 'khusus' ? 'brass' : 'done' }}">{{ ucfirst($l->blok->jenis) }}</span></td>
              <td>
                @if ($l->status === 'kosong')<span class="pill ok">Kosong</span>
                @elseif ($l->status === 'dipesan')<span class="pill wait">Dipesan</span>
                @else<span class="pill done">Terisi</span>@endif
              </td>
              <td style="text-align:right">
                @if ($l->status === 'kosong')
                  <a class="btn btn-primary btn-sm" href="{{ route('petugas.pendaftaran.create', ['lahan_id' => $l->id]) }}">Daftarkan &rarr;</a>
                @else
                  <span style="font-size:12px;color:var(--muted-fg)">{{ $l->jenazah?->nama ?? 'Terpakai' }}</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $lahan->links() }}
  @endif
</div>
@endsection
