@extends('layouts.app')

@section('title', 'Pendaftaran')
@section('page-title', 'Pendaftaran Pemakaman')

@section('content')
<div class="page-head">
  <div>
    <h2>{{ auth()->user()->isAdmin() ? 'Semua Pendaftaran' : 'Pendaftaran Saya' }}</h2>
    <p>Pendaftaran berstatus menunggu dapat diubah oleh pencatatnya sebelum diverifikasi Admin.</p>
  </div>
  <a class="btn btn-primary" href="{{ route('petugas.pendaftaran.create') }}">+ Pendaftaran Baru</a>
</div>

<form class="toolbar" method="GET" action="{{ route('petugas.pendaftaran.index') }}">
  <select name="status">
    <option value="">Semua status</option>
    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
    <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
  </select>
  <input type="text" name="q" placeholder="Nama jenazah..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('petugas.pendaftaran.index') }}">Atur ulang</a>
</form>

<div class="card">
  @if ($pendaftaran->isEmpty())
    <div class="empty">Belum ada pendaftaran yang cocok dengan saringan.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Nama Jenazah</th><th>Lahan</th><th>Tanggal Wafat</th><th>Tanggal Daftar</th><th>Status</th><th style="text-align:right">Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($pendaftaran as $p)
            <tr>
              <td><span class="name">{{ $p->nama }}</span></td>
              <td><span class="code">{{ $p->labelLahan() }}</span></td>
              <td>{{ $p->tanggal_wafat->translatedFormat('j M Y') }}</td>
              <td>{{ $p->created_at->translatedFormat('j M Y') }}</td>
              <td>
                @if ($p->status_pendaftaran === 'menunggu')<span class="pill wait">Menunggu</span>
                @elseif ($p->status_pendaftaran === 'disetujui')<span class="pill ok">Disetujui</span>
                @else<span class="pill bad">Ditolak</span>@endif
              </td>
              <td style="text-align:right;white-space:nowrap">
                @if (auth()->user()->isAdmin())
                  <a class="btn btn-ghost btn-sm" href="{{ route('admin.verifikasi.show', $p) }}">Detail</a>
                @endif
                @can('update', $p)
                  <a class="btn btn-ghost btn-sm" href="{{ route('petugas.pendaftaran.edit', $p) }}">Ubah</a>
                @endcan
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $pendaftaran->links() }}
  @endif
</div>
@endsection
