@extends('layouts.app')

@section('title', 'Laporan Rekap Retribusi')
@section('page-title', 'Laporan Rekap Retribusi')

@section('content')
@php
  $tot = $rekap['total'];
  $persenLunas = $tot['terbit'] > 0 ? round($tot['lunas'] / $tot['terbit'] * 100) : 0;
@endphp

<div class="page-head">
  <div>
    <h2>Laporan Rekap Retribusi {{ $tahun }}</h2>
    <p>Ringkasan tagihan terbit, realisasi pelunasan, belum lunas, dan tunggakan per blok.</p>
  </div>
  <div class="no-print" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
    <form method="GET" action="{{ route('admin.laporan.retribusi') }}" style="display:flex;gap:8px">
      <select name="tahun" style="font-family:inherit;font-size:13px;border:1px solid var(--border);border-radius:9px;padding:8px 11px;background:#fff">
        @foreach ($tahunList as $t)
          <option value="{{ $t }}" @selected($tahun == $t)>{{ $t }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-dark btn-sm">Tampilkan</button>
    </form>
    <button type="button" class="btn btn-ghost" onclick="window.print()">Cetak</button>
    <a class="btn btn-brass" href="{{ route('admin.laporan.retribusi.csv', ['tahun' => $tahun]) }}">Ekspor CSV</a>
    <a class="btn btn-primary" href="{{ route('admin.laporan.retribusi.pdf', ['tahun' => $tahun]) }}">Ekspor PDF</a>
  </div>
</div>

@if ($tot['terbit'] > 0)
  <div class="stat-strip">
    <div class="stat-mini">
      <div class="val">Rp {{ number_format($tot['nominal_terbit'], 0, ',', '.') }}</div>
      <div class="lbl">Total Tagihan Terbit</div>
      <div class="sub">{{ number_format($tot['terbit'], 0, ',', '.') }} tagihan tahun {{ $tahun }}</div>
    </div>
    <div class="stat-mini">
      <div class="val" style="color:var(--green)">Rp {{ number_format($tot['nominal_lunas'], 0, ',', '.') }}</div>
      <div class="lbl">Realisasi Lunas ({{ $persenLunas }}%)</div>
      <div class="prog-bar"><i style="width:{{ $persenLunas }}%"></i></div>
    </div>
    <div class="stat-mini">
      <div class="val" style="color:var(--red)">Rp {{ number_format($tot['nominal_tunggakan'], 0, ',', '.') }}</div>
      <div class="lbl">Total Tunggakan</div>
      <div class="sub">{{ number_format($tot['tunggakan'], 0, ',', '.') }} tagihan lewat jatuh tempo</div>
    </div>
  </div>
@endif

<div class="card">
  @if ($tot['terbit'] === 0)
    <div class="empty">Belum ada tagihan retribusi untuk tahun {{ $tahun }}.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Blok</th><th>Terbit</th><th>Lunas</th><th>Belum</th><th>Tunggakan</th><th>Realisasi</th><th>Nominal Terbit</th><th>Nominal Lunas</th><th>Pokok Tunggakan</th><th>Denda</th><th>Total Tunggakan</th></tr>
        </thead>
        <tbody>
          @foreach ($rekap['per_blok'] as $b)
            @php $pBlok = $b['terbit'] > 0 ? round($b['lunas'] / $b['terbit'] * 100) : 0; @endphp
            <tr>
              <td><span class="name">{{ $b['nama'] }}</span></td>
              <td class="num">{{ number_format($b['terbit'], 0, ',', '.') }}</td>
              <td class="num" style="color:var(--green)">{{ number_format($b['lunas'], 0, ',', '.') }}</td>
              <td class="num">{{ number_format($b['belum'], 0, ',', '.') }}</td>
              <td class="num" style="color:var(--red)">{{ number_format($b['tunggakan'], 0, ',', '.') }}</td>
              <td class="num">{{ $pBlok }}%</td>
              <td class="num">Rp {{ number_format($b['nominal_terbit'], 0, ',', '.') }}</td>
              <td class="num" style="color:var(--green)">Rp {{ number_format($b['nominal_lunas'], 0, ',', '.') }}</td>
              <td class="num" style="color:var(--red)">Rp {{ number_format($b['nominal_tunggakan'], 0, ',', '.') }}</td>
              <td class="num">Rp {{ number_format($b['denda_tunggakan'], 0, ',', '.') }}</td>
              <td class="num"><b>Rp {{ number_format($b['nominal_tunggakan'] + $b['denda_tunggakan'], 0, ',', '.') }}</b></td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td><b>Total</b></td>
            <td class="num"><b>{{ number_format($tot['terbit'], 0, ',', '.') }}</b></td>
            <td class="num"><b>{{ number_format($tot['lunas'], 0, ',', '.') }}</b></td>
            <td class="num"><b>{{ number_format($tot['belum'], 0, ',', '.') }}</b></td>
            <td class="num"><b>{{ number_format($tot['tunggakan'], 0, ',', '.') }}</b></td>
            <td class="num"><b>{{ $persenLunas }}%</b></td>
            <td class="num"><b>Rp {{ number_format($tot['nominal_terbit'], 0, ',', '.') }}</b></td>
            <td class="num"><b>Rp {{ number_format($tot['nominal_lunas'], 0, ',', '.') }}</b></td>
            <td class="num"><b>Rp {{ number_format($tot['nominal_tunggakan'], 0, ',', '.') }}</b></td>
            <td class="num"><b>Rp {{ number_format($tot['denda_tunggakan'], 0, ',', '.') }}</b></td>
            <td class="num"><b>Rp {{ number_format($tot['nominal_tunggakan'] + $tot['denda_tunggakan'], 0, ',', '.') }}</b></td>
          </tr>
        </tfoot>
      </table>
    </div>
  @endif
</div>
@endsection
