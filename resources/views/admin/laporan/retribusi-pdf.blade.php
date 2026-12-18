<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 26px 28px; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #18231E; line-height: 1.45; }
  .kop { border-bottom: 2.5px solid #16332B; padding-bottom: 10px; margin-bottom: 16px; text-align: center; }
  .kop .inst { font-size: 9.5px; font-weight: bold; letter-spacing: 0.06em; color: #244D41; text-transform: uppercase; }
  .kop .unit { font-size: 14.5px; font-weight: bold; color: #142B24; margin: 2px 0; }
  .kop .addr { font-size: 8.8px; color: #52645D; }
  h2 { font-size: 12.5px; text-align: center; color: #142B24; margin: 0 0 4px; text-transform: uppercase; }
  .sub { font-size: 9px; text-align: center; color: #52645D; margin: 0 0 14px; }
  table.data { width: 100%; border-collapse: collapse; }
  table.data th, table.data td { border: 1px solid #C6D3CC; padding: 6px 7px; text-align: left; }
  table.data th { background: #16332B; color: #FFFFFF; font-size: 9px; text-transform: uppercase; }
  table.data tbody tr:nth-child(even) { background: #F6F8F5; }
  table.data td.num, table.data th.num { text-align: right; white-space: nowrap; }
  table.data tfoot td { font-weight: bold; background: #E3F1EC; color: #142B24; }
  .sign { width: 100%; margin-top: 26px; border-collapse: collapse; }
  .sign td { border: none; width: 55%; vertical-align: top; }
  .sign td.r { width: 45%; text-align: center; }
  .sign-gap { height: 50px; }
  .meta { margin-top: 18px; font-size: 8.8px; color: #71837A; border-top: 1px dashed #CBD8D1; padding-top: 6px; }
</style>
</head>
<body>
  <div class="kop">
    <div class="inst">Pemerintah Kota Palembang &middot; Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan</div>
    <div class="unit">UPTD PEMAKAMAN KOTA PALEMBANG (TPU KAMBOJA)</div>
    <div class="addr">Jl. Mayor Santoso, Palembang, Sumatera Selatan &middot; SIMAKAM</div>
  </div>

  <h2>Laporan Rekap Retribusi Pemakaman Tahun {{ $tahun }}</h2>
  <p class="sub">Kondisi data per {{ now()->translatedFormat('j F Y, H:i') }} WIB</p>

  @php
    $tot = $rekap['total'];
    $persenTotal = $tot['terbit'] > 0 ? round($tot['lunas'] / $tot['terbit'] * 100) : 0;
  @endphp

  <table class="data">
    <thead>
      <tr><th>Blok</th><th class="num">Terbit</th><th class="num">Lunas</th><th class="num">Belum</th><th class="num">Tunggakan</th><th class="num">Realisasi</th><th class="num">Nominal Terbit</th><th class="num">Nominal Lunas</th><th class="num">Pokok Tunggakan</th><th class="num">Denda</th><th class="num">Total Tunggakan</th></tr>
    </thead>
    <tbody>
      @foreach ($rekap['per_blok'] as $b)
        @php $pBlok = $b['terbit'] > 0 ? round($b['lunas'] / $b['terbit'] * 100) : 0; @endphp
        <tr>
          <td><strong>{{ $b['nama'] }}</strong></td>
          <td class="num">{{ number_format($b['terbit'], 0, ',', '.') }}</td>
          <td class="num">{{ number_format($b['lunas'], 0, ',', '.') }}</td>
          <td class="num">{{ number_format($b['belum'], 0, ',', '.') }}</td>
          <td class="num">{{ number_format($b['tunggakan'], 0, ',', '.') }}</td>
          <td class="num">{{ $pBlok }}%</td>
          <td class="num">Rp {{ number_format($b['nominal_terbit'], 0, ',', '.') }}</td>
          <td class="num">Rp {{ number_format($b['nominal_lunas'], 0, ',', '.') }}</td>
          <td class="num">Rp {{ number_format($b['nominal_tunggakan'], 0, ',', '.') }}</td>
            <td class="num">Rp {{ number_format($b['denda_tunggakan'], 0, ',', '.') }}</td>
            <td class="num"><b>Rp {{ number_format($b['nominal_tunggakan'] + $b['denda_tunggakan'], 0, ',', '.') }}</b></td>
        </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr>
        <td>Total</td>
        <td class="num">{{ number_format($tot['terbit'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($tot['lunas'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($tot['belum'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($tot['tunggakan'], 0, ',', '.') }}</td>
        <td class="num">{{ $persenTotal }}%</td>
        <td class="num">Rp {{ number_format($tot['nominal_terbit'], 0, ',', '.') }}</td>
        <td class="num">Rp {{ number_format($tot['nominal_lunas'], 0, ',', '.') }}</td>
        <td class="num">Rp {{ number_format($tot['nominal_tunggakan'], 0, ',', '.') }}</td>
        <td class="num">Rp {{ number_format($tot['denda_tunggakan'], 0, ',', '.') }}</td>
        <td class="num">Rp {{ number_format($tot['nominal_tunggakan'] + $tot['denda_tunggakan'], 0, ',', '.') }}</td>
      </tr>
    </tfoot>
  </table>

  <table class="sign">
    <tr>
      <td></td>
      <td class="r">
        Palembang, {{ now()->translatedFormat('j F Y') }}<br>
        Kepala UPTD Pemakaman Kota Palembang,
        <div class="sign-gap"></div>
        <strong>( ___________________________ )</strong>
      </td>
    </tr>
  </table>

  <p class="meta">Dicetak otomatis dari SIMAKAM pada {{ now()->translatedFormat('j F Y, H:i') }} WIB.</p>
</body>
</html>
