@extends('layouts.app')

@section('title', 'Laporan Rekap Lahan')
@section('page-title', 'Laporan Rekap Lahan')

@section('content')
<div class="page-head">
  <div>
    <h2>Laporan Rekap Lahan per Blok</h2>
    <p>Dihitung langsung dari data lahan pada {{ now()->translatedFormat('j F Y, H:i') }}.</p>
  </div>
  <div class="no-print" style="display:flex;gap:8px">
    <button type="button" class="btn btn-ghost" onclick="window.print()">Cetak</button>
    <a class="btn btn-primary" href="{{ route('admin.laporan.lahan.pdf') }}">Ekspor PDF</a>
  </div>
</div>

<div class="card">
  <table>
    <thead>
      <tr><th>Blok</th><th>Jenis</th><th>Total Lahan</th><th>Kosong</th><th>Dipesan</th><th>Terisi</th><th>Terisi (%)</th></tr>
    </thead>
    <tbody>
      @foreach ($rekap['baris'] as $b)
        <tr>
          <td><span class="name">{{ $b['nama'] }}</span></td>
          <td>{{ ucfirst($b['jenis']) }}</td>
          <td class="num">{{ number_format($b['total'], 0, ',', '.') }}</td>
          <td class="num">{{ number_format($b['kosong'], 0, ',', '.') }}</td>
          <td class="num">{{ number_format($b['dipesan'], 0, ',', '.') }}</td>
          <td class="num">{{ number_format($b['terisi'], 0, ',', '.') }}</td>
          <td class="num">{{ $b['total'] > 0 ? round($b['terisi'] / $b['total'] * 100) : 0 }}%</td>
        </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr>
        <td colspan="2"><b>Total</b></td>
        <td class="num"><b>{{ number_format($rekap['total']['total'], 0, ',', '.') }}</b></td>
        <td class="num"><b>{{ number_format($rekap['total']['kosong'], 0, ',', '.') }}</b></td>
        <td class="num"><b>{{ number_format($rekap['total']['dipesan'], 0, ',', '.') }}</b></td>
        <td class="num"><b>{{ number_format($rekap['total']['terisi'], 0, ',', '.') }}</b></td>
        <td class="num"><b>{{ $rekap['total']['total'] > 0 ? round($rekap['total']['terisi'] / $rekap['total']['total'] * 100) : 0 }}%</b></td>
      </tr>
    </tfoot>
  </table>
</div>
@endsection
