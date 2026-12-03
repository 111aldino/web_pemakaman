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
  <h2>Laporan Rekap Lahan per Blok</h2>
  <table>
    <thead>
      <tr><th>Blok</th><th>Jenis</th><th class="num">Total</th><th class="num">Kosong</th><th class="num">Dipesan</th><th class="num">Terisi</th><th class="num">Terisi (%)</th></tr>
    </thead>
    <tbody>
      @foreach ($rekap['baris'] as $b)
        <tr>
          <td>{{ $b['nama'] }}</td>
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
        <td colspan="2">Total</td>
        <td class="num">{{ number_format($rekap['total']['total'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['kosong'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['dipesan'], 0, ',', '.') }}</td>
        <td class="num">{{ number_format($rekap['total']['terisi'], 0, ',', '.') }}</td>
        <td class="num">{{ $rekap['total']['total'] > 0 ? round($rekap['total']['terisi'] / $rekap['total']['total'] * 100) : 0 }}%</td>
      </tr>
    </tfoot>
  </table>
  <p class="meta">Dicetak dari SIMAKAM pada {{ now()->translatedFormat('j F Y, H:i') }} WIB.</p>
</body>
</html>
