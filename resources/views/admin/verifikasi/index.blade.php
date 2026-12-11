@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran')
@section('page-title', 'Verifikasi Pendaftaran')

@section('content')
<div class="page-head">
  <div>
    <h2>Verifikasi Pendaftaran</h2>
    <p>Persetujuan mengubah lahan menjadi <strong>terisi</strong> dan menerbitkan retribusi tahun berjalan. Admin tidak dapat memverifikasi pendaftaran miliknya sendiri.</p>
  </div>
</div>

<div class="status-tabs">
  <a class="status-tab {{ $statusAktif === 'menunggu' ? 'active' : '' }}" href="{{ route('admin.verifikasi.index', ['status' => 'menunggu']) }}">
    Menunggu <span class="cnt">{{ number_format($countMenunggu, 0, ',', '.') }}</span>
  </a>
  <a class="status-tab {{ $statusAktif === 'disetujui' ? 'active' : '' }}" href="{{ route('admin.verifikasi.index', ['status' => 'disetujui']) }}">
    Disetujui <span class="cnt">{{ number_format($countDisetujui, 0, ',', '.') }}</span>
  </a>
  <a class="status-tab {{ $statusAktif === 'ditolak' ? 'active' : '' }}" href="{{ route('admin.verifikasi.index', ['status' => 'ditolak']) }}">
    Ditolak / Dibatalkan <span class="cnt">{{ number_format($countDitolak, 0, ',', '.') }}</span>
  </a>
</div>

<form class="toolbar" method="GET" action="{{ route('admin.verifikasi.index') }}">
  <input type="hidden" name="status" value="{{ $statusAktif }}">
  <input type="text" name="q" placeholder="Cari nama jenazah..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Cari</button>
  @if (request()->filled('q'))
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.verifikasi.index', ['status' => $statusAktif]) }}">Atur ulang</a>
  @endif
</form>

<div class="card">
  @if ($pendaftaran->isEmpty())
    <div class="empty">Tidak ada pendaftaran pada status ini.</div>
  @else
    <div class="table-wrap">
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
              <td>
                {{ $p->pencatat->nama }}
                @if ($p->dicatat_oleh === auth()->id())
                  <span class="pill brass" style="margin-left:4px">Anda</span>
                @endif
              </td>
              <td>{{ $p->ahliWaris->pluck('nama')->implode(', ') }}</td>
              <td>
                @if ($p->status_pendaftaran === 'menunggu')<span class="pill wait">Menunggu</span>
                @elseif ($p->status_pendaftaran === 'disetujui')<span class="pill ok">Disetujui</span>
                @else<span class="pill bad">Ditolak</span>@endif
              </td>
              <td style="text-align:right">
                <a class="btn {{ $p->status_pendaftaran === 'menunggu' ? 'btn-primary' : 'btn-ghost' }} btn-sm" href="{{ route('admin.verifikasi.show', $p) }}">Periksa</a>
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
