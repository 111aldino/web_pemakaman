@extends('layouts.app')

@section('title', 'Data Jenazah')
@section('page-title', 'Data Jenazah')

@section('content')
<div class="page-head">
  <div>
    <h2>Data Jenazah</h2>
    <p>Cari berdasarkan nama jenazah, nama blok, atau nomor lahan.</p>
  </div>
  <a class="btn btn-primary btn-sm" href="{{ route('petugas.pendaftaran.create') }}">+ Pendaftaran Baru</a>
</div>

<form class="toolbar" method="GET" action="{{ route('petugas.jenazah.index') }}">
  <input type="text" name="q" placeholder="Nama jenazah atau kode lahan..." value="{{ request('q') }}">
  <select name="blok_id">
    <option value="">Semua blok</option>
    @foreach ($blok as $b)
      <option value="{{ $b->id }}" @selected(request('blok_id') == $b->id)>{{ $b->nama_blok }}</option>
    @endforeach
  </select>
  <select name="status">
    <option value="">Semua status</option>
    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
    <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
  </select>
  <button type="submit" class="btn btn-dark btn-sm">Cari</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('petugas.jenazah.index') }}">Atur ulang</a>
</form>

<div class="card">
  @if ($jenazah->isEmpty())
    <div class="empty">Tidak ada data jenazah yang cocok dengan pencarian.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nama Jenazah</th>
            <th>Lahan</th>
            <th>Tanggal Wafat</th>
            <th>Tanggal Dimakamkan</th>
            <th>Ahli Waris</th>
            <th>Status</th>
            @if (auth()->user()->isAdmin())<th style="text-align:right">Detail</th>@endif
          </tr>
        </thead>
        <tbody>
          @foreach ($jenazah as $j)
            <tr>
              <td><span class="name">{{ $j->nama }}</span></td>
              <td><span class="code">{{ $j->labelLahan() }}</span></td>
              <td>{{ $j->tanggal_wafat->translatedFormat('j M Y') }}</td>
              <td>{{ $j->tanggal_dimakamkan->translatedFormat('j M Y') }}</td>
              <td>{{ $j->ahliWaris->pluck('nama')->implode(', ') }}</td>
              <td>
                @if ($j->status_pendaftaran === 'menunggu')<span class="pill wait">Menunggu</span>
                @elseif ($j->status_pendaftaran === 'disetujui')<span class="pill ok">Disetujui</span>
                @else<span class="pill bad">Ditolak</span>@endif
              </td>
              @if (auth()->user()->isAdmin())
                <td style="text-align:right">
                  <a class="btn btn-ghost btn-sm" href="{{ route('admin.verifikasi.show', $j) }}">Detail</a>
                </td>
              @endif
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $jenazah->links() }}
  @endif
</div>
@endsection
