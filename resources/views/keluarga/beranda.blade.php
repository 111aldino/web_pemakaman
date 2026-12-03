@extends('layouts.app')

@section('title', 'Beranda Keluarga')
@section('page-title', 'Beranda Keluarga')

@section('content')
<div class="page-head">
  <div>
    <h2>Selamat datang, {{ auth()->user()->nama }}</h2>
    <p>Halaman ini hanya menampilkan lahan makam dan retribusi milik keluarga Anda.</p>
  </div>
</div>

@if ($belumLunas->isNotEmpty())
  <div class="alert alert-error">
    Anda memiliki {{ $belumLunas->count() }} tagihan retribusi yang belum lunas
    (total Rp {{ number_format($belumLunas->sum('nominal'), 0, ',', '.') }}).
    Pembayaran dilakukan melalui petugas di kantor UPTD Pemakaman.
  </div>
@endif

@if ($jenazahKeluarga->isEmpty())
  <div class="card">
    <div class="empty">Akun Anda belum terhubung ke data lahan makam. Hubungi petugas UPTD Pemakaman agar akun keluarga Anda dihubungkan.</div>
  </div>
@else
  <div class="grid">
    @foreach ($jenazahKeluarga as $jenazah)
      <div class="card span4">
        <div class="card-h">
          <div>
            <h3>{{ $jenazah->nama }}</h3>
            <p>Dimakamkan {{ $jenazah->tanggal_dimakamkan->translatedFormat('j F Y') }}</p>
          </div>
          @if ($jenazah->status_pendaftaran === 'disetujui')<span class="pill ok">Terdaftar</span>
          @elseif ($jenazah->status_pendaftaran === 'menunggu')<span class="pill wait">Menunggu</span>
          @else<span class="pill bad">Ditolak</span>@endif
        </div>
        <dl class="dl">
          <dt>Lahan</dt><dd><span class="code">{{ $jenazah->labelLahan() }}</span></dd>
          <dt>Blok</dt><dd>{{ $jenazah->lahanMakam?->blok->nama_blok }} ({{ $jenazah->lahanMakam?->blok->jenis }})</dd>
          <dt>Status lahan</dt><dd>{{ ucfirst($jenazah->lahanMakam?->status ?? '-') }}</dd>
          <dt>Ahli waris</dt><dd>{{ $jenazah->ahliWaris->pluck('nama')->implode(', ') }}</dd>
        </dl>
        @if ($jenazah->lahanMakam)
          <div style="margin-top:14px">
            <a class="btn btn-ghost btn-sm" href="{{ route('keluarga.lahan', $jenazah->lahanMakam) }}">Detail lahan &amp; retribusi</a>
          </div>
        @endif
      </div>
    @endforeach
  </div>

  <div class="card" style="margin-top:16px">
    <div class="card-h">
      <div>
        <h3>Riwayat Retribusi Keluarga</h3>
        <p>Tagihan tahunan untuk lahan keluarga Anda</p>
      </div>
    </div>
    @if ($retribusi->isEmpty())
      <div class="empty">Belum ada tagihan retribusi.</div>
    @else
      <table>
        <thead>
          <tr><th>Lahan</th><th>Tahun</th><th>Nominal</th><th>Jatuh Tempo</th><th>Status</th><th>Tanggal Bayar</th></tr>
        </thead>
        <tbody>
          @foreach ($retribusi as $r)
            <tr>
              <td><span class="code">{{ $r->lahanMakam->label() }}</span></td>
              <td class="num">{{ $r->tahun }}</td>
              <td class="num">Rp {{ number_format($r->nominal, 0, ',', '.') }}</td>
              <td>{{ $r->jatuh_tempo->translatedFormat('j M Y') }}</td>
              <td>
                @if ($r->status === 'lunas')<span class="pill ok">Lunas</span>
                @elseif ($r->isTunggakan())<span class="pill bad">Tunggakan</span>
                @else<span class="pill wait">Belum lunas</span>@endif
              </td>
              <td>{{ $r->tgl_bayar?->translatedFormat('j M Y') ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
@endif
@endsection
