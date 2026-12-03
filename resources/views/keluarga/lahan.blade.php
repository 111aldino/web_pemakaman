@extends('layouts.app')

@section('title', 'Detail Lahan '.$lahan->label())
@section('page-title', 'Detail Lahan')

@section('content')
<div class="page-head">
  <div>
    <h2>Lahan {{ $lahan->label() }}</h2>
    <p>{{ $lahan->blok->nama_blok }} · jenis {{ $lahan->blok->jenis }}</p>
  </div>
  <a class="btn btn-ghost" href="{{ route('keluarga.beranda') }}">Kembali</a>
</div>

<div class="grid">
  <div class="card span4">
    <div class="card-h"><div><h3>Data Jenazah</h3></div></div>
    <dl class="dl">
      <dt>Nama</dt><dd>{{ $lahan->jenazah?->nama ?? '-' }}</dd>
      <dt>Tanggal wafat</dt><dd>{{ $lahan->jenazah?->tanggal_wafat->translatedFormat('j F Y') ?? '-' }}</dd>
      <dt>Tanggal dimakamkan</dt><dd>{{ $lahan->jenazah?->tanggal_dimakamkan->translatedFormat('j F Y') ?? '-' }}</dd>
      <dt>Status lahan</dt><dd>{{ ucfirst($lahan->status) }}</dd>
    </dl>
  </div>

  <div class="card span8">
    <div class="card-h"><div><h3>Riwayat Retribusi</h3><p>Tagihan tahunan lahan ini</p></div></div>
    @if ($lahan->retribusi->isEmpty())
      <div class="empty">Belum ada tagihan retribusi.</div>
    @else
      <table>
        <thead>
          <tr><th>Tahun</th><th>Nominal</th><th>Jatuh Tempo</th><th>Status</th><th>Tanggal Bayar</th><th>Dibayar Oleh</th></tr>
        </thead>
        <tbody>
          @foreach ($lahan->retribusi as $r)
            <tr>
              <td class="num">{{ $r->tahun }}</td>
              <td class="num">Rp {{ number_format($r->nominal, 0, ',', '.') }}</td>
              <td>{{ $r->jatuh_tempo->translatedFormat('j M Y') }}</td>
              <td>
                @if ($r->status === 'lunas')<span class="pill ok">Lunas</span>
                @elseif ($r->isTunggakan())<span class="pill bad">Tunggakan</span>
                @else<span class="pill wait">Belum lunas</span>@endif
              </td>
              <td>{{ $r->tgl_bayar?->translatedFormat('j M Y') ?? '-' }}</td>
              <td>{{ $r->dibayar_oleh ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
</div>
@endsection
