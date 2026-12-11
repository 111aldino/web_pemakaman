<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 28px 34px; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #18231E; line-height: 1.5; }
  .kop { border-bottom: 2.5px solid #16332B; padding-bottom: 10px; margin-bottom: 18px; }
  .kop-table { width: 100%; border-collapse: collapse; }
  .kop-table td { border: none; padding: 0; vertical-align: middle; }
  .kop-title { font-size: 11px; font-weight: bold; letter-spacing: 0.05em; color: #244D41; text-transform: uppercase; }
  .kop-main { font-size: 15px; font-weight: bold; color: #142B24; margin: 2px 0; }
  .kop-sub { font-size: 9.5px; color: #52645D; }
  .doc-badge { text-align: right; }
  .doc-badge span { display: inline-block; background: #DCFCE7; color: #166534; border: 1.5px solid #166534; font-weight: bold; font-size: 12px; padding: 4px 12px; border-radius: 6px; letter-spacing: 0.08em; }
  .doc-no { font-size: 10px; color: #52645D; margin-top: 4px; }

  .heading { text-align: center; margin-bottom: 18px; }
  .heading h1 { font-size: 14px; color: #142B24; margin: 0 0 3px; text-transform: uppercase; letter-spacing: 0.04em; }
  .heading p { font-size: 10px; color: #52645D; margin: 0; }

  .box { border: 1px solid #CBD8D1; border-radius: 6px; overflow: hidden; margin-bottom: 18px; }
  .info-table { width: 100%; border-collapse: collapse; }
  .info-table td { padding: 8px 12px; border-bottom: 1px solid #E9EFE8; vertical-align: top; }
  .info-table tr:last-child td { border-bottom: none; }
  .info-table .lbl { width: 34%; font-weight: bold; color: #46574E; background: #F6F8F5; }
  .info-table .val { color: #142B24; }

  .total-box { background: #16332B; color: #FFFFFF; padding: 14px 16px; border-radius: 6px; margin-bottom: 22px; }
  .total-table { width: 100%; border-collapse: collapse; }
  .total-table td { border: none; padding: 0; }
  .total-lbl { font-size: 10px; color: #B9D1C3; text-transform: uppercase; letter-spacing: 0.05em; }
  .total-amt { font-size: 18px; font-weight: bold; color: #FFFFFF; text-align: right; }

  .sign-table { width: 100%; border-collapse: collapse; margin-top: 24px; }
  .sign-table td { border: none; width: 50%; vertical-align: top; font-size: 10.5px; }
  .sign-right { text-align: center; }
  .sign-space { height: 54px; }
  .sign-name { font-weight: bold; border-top: 1px solid #99A9A1; display: inline-block; padding-top: 4px; min-width: 170px; }

  .foot { margin-top: 26px; padding-top: 8px; border-top: 1px dashed #CBD8D1; font-size: 9px; color: #71837A; text-align: center; }
</style>
</head>
<body>
  <div class="kop">
    <table class="kop-table">
      <tr>
        <td>
          <div class="kop-title">Pemerintah Kota Palembang</div>
          <div class="kop-main">UPTD PEMAKAMAN &mdash; TPU KAMBOJA</div>
          <div class="kop-sub">Jl. Mayor Santoso, Palembang, Sumatera Selatan &middot; SIMAKAM</div>
        </td>
        <td class="doc-badge">
          <span>LUNAS</span>
          <div class="doc-no">No: {{ $retribusi->nomorKuitansi() }}</div>
        </td>
      </tr>
    </table>
  </div>

  <div class="heading">
    <h1>Kuitansi Pembayaran Retribusi Makam</h1>
    <p>Bukti sah pembayaran retribusi tahunan pelayanan pemakaman umum</p>
  </div>

  <div class="box">
    <table class="info-table">
      <tr>
        <td class="lbl">Nomor Kuitansi</td>
        <td class="val"><strong>{{ $retribusi->nomorKuitansi() }}</strong></td>
      </tr>
      <tr>
        <td class="lbl">Telah Diterima Dari</td>
        <td class="val"><strong>{{ $retribusi->dibayar_oleh }}</strong></td>
      </tr>
      <tr>
        <td class="lbl">Untuk Pembayaran</td>
        <td class="val">Retribusi Tahunan Lahan Makam Tahun {{ $retribusi->tahun }}</td>
      </tr>
      <tr>
        <td class="lbl">Nama Jenazah</td>
        <td class="val">{{ $retribusi->lahanMakam->jenazah?->nama ?? '-' }}</td>
      </tr>
      <tr>
        <td class="lbl">Lokasi Lahan Makam</td>
        <td class="val"><strong>{{ $retribusi->lahanMakam->label() }}</strong> ({{ $retribusi->lahanMakam->blok->nama_blok }} &mdash; Blok {{ ucfirst($retribusi->lahanMakam->blok->jenis) }})</td>
      </tr>
      <tr>
        <td class="lbl">Tanggal Jatuh Tempo</td>
        <td class="val">{{ $retribusi->jatuh_tempo->translatedFormat('j F Y') }}</td>
      </tr>
      <tr>
        <td class="lbl">Tanggal Pembayaran</td>
        <td class="val"><strong>{{ $retribusi->tgl_bayar?->translatedFormat('j F Y') ?? '-' }}</strong></td>
      </tr>
      <tr>
        <td class="lbl">Dicatat Oleh Petugas</td>
        <td class="val">{{ $retribusi->pencatat?->nama ?? 'Petugas UPTD Pemakaman' }}</td>
      </tr>
    </table>
  </div>

  <div class="total-box">
    <table class="total-table">
      <tr>
        <td>
          <div class="total-lbl">Jumlah Dibayarkan (Lunas)</div>
          <div style="font-size:10px;color:#DCE8DA;margin-top:2px">Perda Kota Palembang No. 12 Tahun 2015</div>
        </td>
        <td class="total-amt">Rp {{ number_format($retribusi->nominal, 0, ',', '.') }},-</td>
      </tr>
    </table>
  </div>

  <table class="sign-table">
    <tr>
      <td>
        <strong>Catatan:</strong><br>
        Simpan kuitansi ini sebagai bukti pembayaran resmi retribusi tahun {{ $retribusi->tahun }}.
      </td>
      <td class="sign-right">
        Palembang, {{ $retribusi->tgl_bayar?->translatedFormat('j F Y') ?? now()->translatedFormat('j F Y') }}<br>
        Petugas Pencatat UPTD Pemakaman,
        <div class="sign-space"></div>
        <span class="sign-name">{{ $retribusi->pencatat?->nama ?? 'Petugas Loket UPTD' }}</span>
      </td>
    </tr>
  </table>

  <div class="foot">
    Dokumen ini diterbitkan secara elektronik oleh SIMAKAM (Sistem Informasi Pemakaman Kota Palembang) pada {{ now()->translatedFormat('j F Y, H:i') }} WIB.
  </div>
</body>
</html>
