@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran')
@section('page-title', 'Verifikasi Pendaftaran')

@section('content')
<div class="page-head">
  <div>
    <h2>Verifikasi Pendaftaran</h2>
    <p>Pendaftaran yang disetujui membuat lahan terisi dan menerbitkan retribusi tahun berjalan. Admin tidak dapat memverifikasi pendaftaran yang ia ajukan sendiri.</p>
  </div>
</div>

<form class="toolbar" method="GET" action="{{ route('admin.verifikasi.index') }}">
  <select name="status">
    <option value="menunggu" @selected(request('status', 'menunggu') === 'menunggu')>Menunggu</option>
    <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
  </select>
  <input type="text" name="q" placeholder="Nama jenazah..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
</form>

<div class="card">
  @if ($pendaftaran->isEmpty())
    <div class="empty">Tidak ada pendaftaran pada saringan ini.</div>
  @else
    <table>
      <thead>
        <tr><th>Nama Jenazah</th><th>Lahan</th><th>Tanggal Daftar</th><th>Dicatat Oleh</th><th>Ahli Waris</th><th>Status</th><th style="text-align:right">Aksi</th></tr>
      </thead>
      <tbody>
        @foreach ($pendaftaran as $p)
          <tr>
            <td><span class="name">{{ $p->nama }}</span></td>
            <td><span class="code">{{ $p->labelLahan() }}</span></td>
            <td>{{ $p->created_at->translatedFormat('j M Y') }}</td>
            <td>{{ $p->pencatat->nama }}</td>
            <td>{{ $p->ahliWaris->pluck('nama')->implode(', ') }}</td>
            <td>
              @if ($p->status_pendaftaran === 'menunggu')<span class="pill wait">Menunggu</span>
              @elseif ($p->status_pendaftaran === 'disetujui')<span class="pill ok">Disetujui</span>
              @else<span class="pill bad">Ditolak</span>@endif
            </td>
            <td style="text-align:right"><a class="btn btn-ghost btn-sm" href="{{ route('admin.verifikasi.show', $p) }}">Periksa</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $pendaftaran->links() }}
  @endif
</div>
@endsection
