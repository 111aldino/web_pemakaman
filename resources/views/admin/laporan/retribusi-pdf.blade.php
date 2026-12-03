<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#111}
  h1{font-size:16px;margin:0 0 2px}
  h2{font-size:13px;margin:0 0 12px;font-weight:normal;color:#444}
  table{width:100%;border-collapse:collapse}
  th,td{border:1px solid #999;padding:6px 8px;text-align:left}
  th{background:#eee}
  td.num,th.num{text-align:right}
  tfoot td{font-weight:bold;background:#f5f5f5}
  .meta{margin-top:14px;font-size:10px;color:#555}
</style>
</head>
<body>
  <h1>SIMAKAM — UPTD Pemakaman Kota Palembang</h1>
  <h2>Laporan Rekap Retribusi Tahun {{ $tahun }}</h2>
  <table>
    <thead>
      <tr><th>Blok</th><th class="num">Terbit</th><th class="num">Lunas</th><th class="num">Belum</th><th class="num">Tunggakan</th><th class="num">Nominal Terbit</th><th class="num">Nominal Lunas</th><th class="num">Nominal Tunggakan</th></tr>
    </thead>
    <tbody>
      @foreach ($rekap['per_blok'] as $b)
        <tr>
          <td>{{ $b['nama'] }}</td>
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
        <td>Total</td>
        <td class="num">{{ number_format($rekap['total']['terbit'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['lunas'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['belum'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['tunggakan'], 0, ',', '.') }}</td>
        <td class="num">Rp {{ number_format($rekap['total']['nominal_terbit'], 0, ',', '.') }}</td>
        <td class="num">Rp {{ number_format($rekap['total']['nominal_lunas'], 0, ',', '.') }}</td>
        <td class="num">Rp {{ number_format($rekap['total']['nominal_tunggakan'], 0, ',', '.') }}</td>
      </tr>
    </tfoot>
  </table>
  <p class="meta">Dicetak dari SIMAKAM pada {{ now()->translatedFormat('j F Y, H:i') }} WIB.</p>
</body>
</html>
