@extends('layouts.app')

@section('title', 'Data Lahan Makam')
@section('page-title', 'Data Lahan Makam')

@section('content')
<div class="page-head">
  <div>
    <h2>Data Lahan Makam</h2>
    <p>Status lahan: kosong (tersedia), dipesan (ditahan pendaftaran), terisi (sudah dimakamkan).</p>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a class="btn {{ $viewMode === 'tabel' ? 'btn-dark' : 'btn-ghost' }} btn-sm" href="{{ route('admin.lahan.index', array_merge(request()->except('page'), ['view' => 'tabel'])) }}">Tabel</a>
    <a class="btn {{ $viewMode === 'denah' ? 'btn-dark' : 'btn-ghost' }} btn-sm" href="{{ route('admin.lahan.index', array_merge(request()->except('page'), ['view' => 'denah'])) }}">Denah Petak</a>
    <a class="btn btn-primary btn-sm" href="{{ route('admin.lahan.create') }}">+ Tambah Lahan</a>
  </div>
</div>

<div class="stat-strip">
  @foreach ($blok as $b)
    <a class="stat-mini" href="{{ route('admin.lahan.index', ['blok_id' => $b->id, 'view' => $viewMode]) }}" style="text-decoration:none;color:inherit;border-color:{{ request('blok_id') == $b->id ? 'var(--accent)' : 'var(--border)' }}">
      <div class="val">{{ number_format($b->kosong_count, 0, ',', '.') }}</div>
      <div class="lbl">{{ $b->nama_blok }} kosong</div>
      <div class="sub">{{ number_format($b->terisi_count, 0, ',', '.') }} terisi &middot; {{ number_format($b->dipesan_count, 0, ',', '.') }} dipesan &middot; {{ ucfirst($b->jenis) }}</div>
    </a>
  @endforeach
</div>

<form class="toolbar" method="GET" action="{{ route('admin.lahan.index') }}">
  <input type="hidden" name="view" value="{{ $viewMode }}">
  <select name="blok_id">
    <option value="">Semua blok</option>
    @foreach ($blok as $b)
      <option value="{{ $b->id }}" @selected(request('blok_id') == $b->id)>{{ $b->nama_blok }} ({{ ucfirst($b->jenis) }})</option>
    @endforeach
  </select>
  <select name="status">
    <option value="">Semua status</option>
    <option value="kosong" @selected(request('status') === 'kosong')>Kosong</option>
    <option value="dipesan" @selected(request('status') === 'dipesan')>Dipesan</option>
    <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
  </select>
  <input type="text" name="q" placeholder="Nomor lahan atau nama jenazah..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.lahan.index', ['view' => $viewMode]) }}">Atur ulang</a>
</form>

<div class="card">
  @if ($lahan->isEmpty())
    <div class="empty">Tidak ada lahan yang cocok dengan saringan.</div>
  @elseif ($viewMode === 'denah')
    <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:14px;font-size:12px;color:var(--muted-fg)">
      <span><span class="pill ok">Kosong</span> Tersedia</span>
      <span><span class="pill wait">Dipesan</span> Menunggu verifikasi</span>
      <span><span class="pill done">Terisi</span> Sudah dimakamkan</span>
    </div>
    <div class="denah-grid">
      @foreach ($lahan as $l)
        @if ($l->jenazah)
          <a class="denah-cell {{ $l->status }}" href="{{ route('admin.verifikasi.show', $l->jenazah) }}" title="{{ $l->label() }} — {{ ucfirst($l->status) }} ({{ $l->jenazah->nama }})">
            {{ $l->blok->nama_blok === 'Blok A' || str_starts_with($l->blok->nama_blok, 'Blok ') ? str_replace('Blok ', '', $l->blok->nama_blok).'-'.$l->nomor_lahan : $l->label() }}
            <small>{{ $l->status }}</small>
          </a>
        @else
          <div class="denah-cell {{ $l->status }}" title="{{ $l->label() }} — {{ ucfirst($l->status) }}">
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
          <tr><th>Lahan</th><th>Blok</th><th>Jenis Blok</th><th>Status</th><th>Jenazah Terhubung</th><th style="text-align:right">Aksi</th></tr>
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
              <td>
                @if ($l->jenazah)
                  <a href="{{ route('admin.verifikasi.show', $l->jenazah) }}" style="font-weight:600;color:var(--primary);text-decoration:none">{{ $l->jenazah->nama }}</a>
                @else
                  <span style="color:var(--muted-fg)">—</span>
                @endif
              </td>
              <td style="text-align:right;white-space:nowrap">
                @can('delete', $l)
                  <form method="POST" action="{{ route('admin.lahan.destroy', $l) }}" style="display:inline" onsubmit="return confirm('Hapus lahan {{ $l->label() }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                  </form>
                @else
                  <span style="font-size:12px;color:var(--muted-fg)">Terkunci</span>
                @endcan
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
