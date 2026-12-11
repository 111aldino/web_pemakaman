@extends('layouts.app')

@section('title', 'Laporan Rekap Lahan')
@section('page-title', 'Laporan Rekap Lahan')

@section('content')
@php
  $tot = $rekap['total'];
  $persenTotal = $tot['total'] > 0 ? round($tot['terisi'] / $tot['total'] * 100) : 0;
@endphp

<div class="page-head">
  <div>
    <h2>Laporan Rekap Lahan per Blok</h2>
    <p>Dihitung langsung dari basis data TPU Kamboja pada {{ now()->translatedFormat('j F Y, H:i') }} WIB.</p>
  </div>
  <div class="no-print" style="display:flex;gap:8px;flex-wrap:wrap">
    <button type="button" class="btn btn-ghost" onclick="window.print()">Cetak</button>
    <a class="btn btn-brass" href="{{ route('admin.laporan.lahan.csv') }}">Ekspor CSV</a>
    <a class="btn btn-primary" href="{{ route('admin.laporan.lahan.pdf') }}">Ekspor PDF</a>
  </div>
</div>

<div class="stat-strip">
  <div class="stat-mini">
    <div class="val">{{ number_format($tot['total'], 0, ',', '.') }}</div>
    <div class="lbl">Total Lahan</div>
    <div class="sub">{{ $rekap['baris']->count() }} blok makam aktif</div>
  </div>
  <div class="stat-mini">
    <div class="val" style="color:var(--green)">{{ number_format($tot['kosong'], 0, ',', '.') }}</div>
    <div class="lbl">Lahan Kosong</div>
    <div class="sub">Tersedia untuk pendaftaran</div>
  </div>
  <div class="stat-mini">
    <div class="val" style="color:var(--amber)">{{ number_format($tot['dipesan'], 0, ',', '.') }}</div>
    <div class="lbl">Lahan Dipesan</div>
    <div class="sub">Menunggu verifikasi Admin</div>
  </div>
  <div class="stat-mini">
    <div class="val">{{ number_format($tot['terisi'], 0, ',', '.') }}</div>
    <div class="lbl">Lahan Terisi ({{ $persenTotal }}%)</div>
    <div class="prog-bar"><i style="width:{{ $persenTotal }}%"></i></div>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Blok</th><th>Jenis</th><th>Total Lahan</th><th>Kosong</th><th>Dipesan</th><th>Terisi</th><th style="min-width:150px">Okupansi (%)</th></tr>
      </thead>
      <tbody>
        @foreach ($rekap['baris'] as $b)
          @php $persen = $b['total'] > 0 ? round($b['terisi'] / $b['total'] * 100) : 0; @endphp
          <tr>
            <td><span class="name">{{ $b['nama'] }}</span></td>
            <td><span class="pill {{ $b['jenis'] === 'khusus' ? 'brass' : 'done' }}">{{ ucfirst($b['jenis']) }}</span></td>
            <td class="num">{{ number_format($b['total'], 0, ',', '.') }}</td>
            <td class="num" style="color:var(--green)">{{ number_format($b['kosong'], 0, ',', '.') }}</td>
            <td class="num" style="color:var(--amber)">{{ number_format($b['dipesan'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($b['terisi'], 0, ',', '.') }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:8px">
                <div class="prog-bar" style="flex:1;margin:0"><i style="width:{{ $persen }}%"></i></div>
                <span class="num" style="font-size:12px;width:36px;text-align:right">{{ $persen }}%</span>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2"><b>Total Keseluruhan</b></td>
          <td class="num"><b>{{ number_format($tot['total'], 0, ',', '.') }}</b></td>
          <td class="num"><b>{{ number_format($tot['kosong'], 0, ',', '.') }}</b></td>
          <td class="num"><b>{{ number_format($tot['dipesan'], 0, ',', '.') }}</b></td>
          <td class="num"><b>{{ number_format($tot['terisi'], 0, ',', '.') }}</b></td>
          <td class="num"><b>{{ $persenTotal }}%</b></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
@endsection
