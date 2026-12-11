<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 28px 32px; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #18231E; line-height: 1.45; }
  .kop { border-bottom: 2.5px solid #16332B; padding-bottom: 10px; margin-bottom: 16px; text-align: center; }
  .kop .inst { font-size: 10px; font-weight: bold; letter-spacing: 0.06em; color: #244D41; text-transform: uppercase; }
  .kop .unit { font-size: 15px; font-weight: bold; color: #142B24; margin: 2px 0; }
  .kop .addr { font-size: 9px; color: #52645D; }
  h2 { font-size: 13px; text-align: center; color: #142B24; margin: 0 0 4px; text-transform: uppercase; }
  .sub { font-size: 9.5px; text-align: center; color: #52645D; margin: 0 0 16px; }
  table.data { width: 100%; border-collapse: collapse; }
  table.data th, table.data td { border: 1px solid #C6D3CC; padding: 7px 9px; text-align: left; }
  table.data th { background: #16332B; color: #FFFFFF; font-size: 10px; text-transform: uppercase; }
  table.data tbody tr:nth-child(even) { background: #F6F8F5; }
  table.data td.num, table.data th.num { text-align: right; }
  table.data tfoot td { font-weight: bold; background: #E3F1EC; color: #142B24; }
  .sign { width: 100%; margin-top: 28px; border-collapse: collapse; }
  .sign td { border: none; width: 55%; vertical-align: top; }
  .sign td.r { width: 45%; text-align: center; }
  .sign-gap { height: 52px; }
  .meta { margin-top: 20px; font-size: 9px; color: #71837A; border-top: 1px dashed #CBD8D1; padding-top: 6px; }
</style>
</head>
<body>
  <div class="kop">
    <div class="inst">Pemerintah Kota Palembang &middot; Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan</div>
    <div class="unit">UPTD PEMAKAMAN KOTA PALEMBANG (TPU KAMBOJA)</div>
    <div class="addr">Jl. Mayor Santoso, Palembang, Sumatera Selatan &middot; SIMAKAM</div>
  </div>

  <h2>Laporan Rekap Ketersediaan Lahan per Blok</h2>
  <p class="sub">Kondisi data per {{ now()->translatedFormat('j F Y, H:i') }} WIB</p>

  <table class="data">
    <thead>
      <tr><th>Blok</th><th>Jenis</th><th class="num">Total</th><th class="num">Kosong</th><th class="num">Dipesan</th><th class="num">Terisi</th><th class="num">Okupansi (%)</th></tr>
    </thead>
    <tbody>
      @foreach ($rekap['baris'] as $b)
        <tr>
          <td><strong>{{ $b['nama'] }}</strong></td>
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
        <td colspan="2">Total Keseluruhan</td>
        <td class="num">{{ number_format($rekap['total']['total'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['kosong'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['dipesan'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['terisi'], 0, ',', '.') }}</td>
        <td class="num">{{ $rekap['total']['total'] > 0 ? round($rekap['total']['terisi'] / $rekap['total']['total'] * 100) : 0 }}%</td>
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
