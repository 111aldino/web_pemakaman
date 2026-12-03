@extends('layouts.app')

@section('title', 'Laporan Rekap Retribusi')
@section('page-title', 'Laporan Rekap Retribusi')

@section('content')
<div class="page-head">
  <div>
    <h2>Laporan Rekap Retribusi {{ $tahun }}</h2>
    <p>Tagihan terbit, lunas, belum lunas, dan tunggakan per blok.</p>
  </div>
  <div class="no-print" style="display:flex;gap:8px;align-items:center">
    <form method="GET" action="{{ route('admin.laporan.retribusi') }}" style="display:flex;gap:8px">
      <select name="tahun" style="font-family:inherit;font-size:13px;border:1px solid var(--border);border-radius:9px;padding:8px 11px;background:#fff">
        @foreach ($tahunList as $t)
          <option value="{{ $t }}" @selected($tahun == $t)>{{ $t }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-dark btn-sm">Tampilkan</button>
    </form>
    <button type="button" class="btn btn-ghost" onclick="window.print()">Cetak</button>
    <a class="btn btn-primary" href="{{ route('admin.laporan.retribusi.pdf', ['tahun' => $tahun]) }}">Ekspor PDF</a>
  </div>
</div>

<div class="card">
  @if ($rekap['total']['terbit'] === 0)
    <div class="empty">Belum ada tagihan retribusi untuk tahun {{ $tahun }}.</div>
  @else
    <table>
      <thead>
        <tr><th>Blok</th><th>Terbit</th><th>Lunas</th><th>Belum Lunas</th><th>Tunggakan</th><th>Nominal Terbit</th><th>Nominal Lunas</th><th>Nominal Tunggakan</th></tr>
      </thead>
      <tbody>
        @foreach ($rekap['per_blok'] as $b)
          <tr>
            <td><span class="name">{{ $b['nama'] }}</span></td>
            <td class="num">{{ number_format($b['terbit'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($b['lunas'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($b['belum'], 0, ',', '.') }}</td>
            <td class="num">{{ number_format($b['tunggakan'], 0, ',', '.') }}</td>
            <td class="num">Rp {{ number_format($b['nominal_terbit'], 0, ',', '.') }}</td>
            <td class="num">Rp {{ number_format($b['nominal_lunas'], 0, ',', '.') }}</td>
            <td class="num">Rp {{ number_format($b['nominal_tunggakan'], 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td><b>Total</b></td>
          <td class="num"><b>{{ number_format($rekap['total']['terbit'], 0, ',', '.') }}</b></td>
          <td class="num"><b>{{ number_format($rekap['total']['lunas'], 0, ',', '.') }}</b></td>
          <td class="num"><b>{{ number_format($rekap['total']['belum'], 0, ',', '.') }}</b></td>
          <td class="num"><b>{{ number_format($rekap['total']['tunggakan'], 0, ',', '.') }}</b></td>
          <td class="num"><b>Rp {{ number_format($rekap['total']['nominal_terbit'], 0, ',', '.') }}</b></td>
          <td class="num"><b>Rp {{ number_format($rekap['total']['nominal_lunas'], 0, ',', '.') }}</b></td>
          <td class="num"><b>Rp {{ number_format($rekap['total']['nominal_tunggakan'], 0, ',', '.') }}</b></td>
        </tr>
      </tfoot>
    </table>
  @endif
</div>
@endsection
