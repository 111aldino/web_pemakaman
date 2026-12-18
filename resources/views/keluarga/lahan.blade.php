@extends('layouts.app')

@section('title', 'Detail Lahan '.$lahan->label())
@section('page-title', 'Detail Lahan Keluarga')

@section('content')
<div class="page-head">
  <div>
    <h2>Lahan {{ $lahan->label() }}</h2>
    <p>{{ $lahan->blok->nama_blok }} &middot; Blok {{ ucfirst($lahan->blok->jenis) }} &middot; TPU Kamboja, Palembang</p>
  </div>
  <div style="display:flex;gap:8px" class="no-print">
    <button type="button" class="btn btn-ghost" onclick="window.print()">Cetak</button>
    <a class="btn btn-ghost" href="{{ route('keluarga.beranda') }}">&larr; Kembali</a>
  </div>
</div>

<div class="grid">
  <div class="card span4">
    <div class="card-h"><div><h3>Data Jenazah &amp; Lahan</h3></div></div>
    <dl class="dl">
      <dt>Nama</dt><dd><strong>{{ $lahan->jenazah?->nama ?? '-' }}</strong></dd>
      <dt>Tanggal wafat</dt><dd>{{ $lahan->jenazah?->tanggal_wafat->translatedFormat('j F Y') ?? '-' }}</dd>
      <dt>Tanggal dimakamkan</dt><dd>{{ $lahan->jenazah?->tanggal_dimakamkan->translatedFormat('j F Y') ?? '-' }}</dd>
      <dt>Status lahan</dt><dd><span class="pill ok">{{ ucfirst($lahan->status) }}</span></dd>
      <dt>Ahli waris</dt><dd>{{ $lahan->jenazah?->ahliWaris->pluck('nama')->implode(', ') ?? '-' }}</dd>
    </dl>
  </div>

  <div class="card span8">
    <div class="card-h"><div><h3>Riwayat Retribusi</h3><p>Tagihan tahunan untuk lahan {{ $lahan->label() }}</p></div></div>
    @if ($lahan->retribusi->isEmpty())
      <div class="empty">Belum ada tagihan retribusi untuk lahan ini.</div>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Tahun</th><th>Pokok</th><th>Denda</th><th>Total</th><th>Jatuh Tempo</th><th>Status</th><th>Tanggal Bayar</th><th>Dibayar Oleh</th><th style="text-align:right" class="no-print">Kuitansi</th></tr>
          </thead>
          <tbody>
            @foreach ($lahan->retribusi as $r)
              <tr>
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
                <td>{{ $r->tgl_bayar?->translatedFormat('j M Y') ?? '-' }}</td>
                <td>{{ $r->dibayar_oleh ?? '-' }}</td>
                <td style="text-align:right" class="no-print">
                  @if ($r->status === 'lunas')
                    <a class="btn btn-brass btn-sm" href="{{ route('keluarga.retribusi.kuitansi', $r) }}">PDF</a>
                  @else
                    <span style="color:var(--muted-fg)">—</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
