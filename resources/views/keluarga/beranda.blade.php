@extends('layouts.app')

@section('title', 'Beranda Keluarga')
@section('page-title', 'Beranda Keluarga')

@section('content')
<div class="page-head">
  <div>
    <h2>Selamat datang, {{ auth()->user()->nama }}</h2>
    <p>Portal khusus ahli waris &mdash; hanya menampilkan lahan makam dan riwayat retribusi milik keluarga Anda.</p>
  </div>
  <button type="button" class="btn btn-ghost no-print" onclick="window.print()">Cetak Ringkasan</button>
</div>

<div class="stat-strip">
  <div class="stat-mini">
    <div class="val">{{ number_format($jenazahKeluarga->count(), 0, ',', '.') }}</div>
    <div class="lbl">Makam Keluarga Terhubung</div>
    <div class="sub">Data terisolasi khusus akun Anda</div>
  </div>
  <div class="stat-mini">
    <div class="val" style="color:var(--green)">{{ number_format($sudahLunas->count(), 0, ',', '.') }}</div>
    <div class="lbl">Tagihan Lunas</div>
    <div class="sub">Kuitansi PDF siap diunduh</div>
  </div>
  <div class="stat-mini">
    <div class="val" style="color:{{ $belumLunas->isNotEmpty() ? 'var(--red)' : 'var(--primary)' }}">{{ number_format($belumLunas->count(), 0, ',', '.') }}</div>
    <div class="lbl">Tagihan Belum Lunas</div>
    <div class="sub">Total Rp {{ number_format($belumLunas->sum('nominal'), 0, ',', '.') }}</div>
  </div>
</div>

@if ($belumLunas->isNotEmpty())
  <div class="alert alert-error">
    <span class="alert-ic" aria-hidden="true">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
    </span>
    <div class="alert-body">
      Anda memiliki <strong>{{ $belumLunas->count() }} tagihan retribusi</strong> yang belum lunas (total <strong>Rp {{ number_format($belumLunas->sum(fn ($r) => $r->totalTagihan()), 0, ',', '.') }}</strong> termasuk denda keterlambatan 2% per bulan). Selama tunggakan belum lunas, pengajuan layanan/pendaftaran pemakaman baru dibatasi. Pembayaran dilakukan di loket UPTD Pemakaman TPU Kamboja dengan menyebutkan kode lahan.
    </div>
  </div>
@endif

@if ($jenazahKeluarga->isEmpty())
  <div class="card">
    <div class="empty">Akun Anda belum terhubung ke data lahan makam. Silakan hubungi petugas UPTD Pemakaman TPU Kamboja agar akun keluarga Anda dihubungkan.</div>
  </div>
@else
  <div class="grid">
    @foreach ($jenazahKeluarga as $jenazah)
      <div class="card span6">
        <div class="card-h">
          <div>
            <h3>{{ $jenazah->nama }}</h3>
            <p>Dimakamkan {{ $jenazah->tanggal_dimakamkan->translatedFormat('j F Y') }}</p>
          </div>
          @if ($jenazah->status_pendaftaran === 'disetujui')<span class="pill ok">Terdaftar</span>
          @elseif ($jenazah->status_pendaftaran === 'menunggu')<span class="pill wait">Menunggu</span>
          @else<span class="pill bad">Ditolak</span>@endif
        </div>
        <dl class="dl">
          <dt>Kode Lahan</dt><dd><span class="code">{{ $jenazah->labelLahan() }}</span></dd>
          <dt>Blok &amp; Jenis</dt><dd>{{ $jenazah->lahanMakam?->blok->nama_blok ?? '-' }} ({{ ucfirst($jenazah->lahanMakam?->blok->jenis ?? '-') }})</dd>
          <dt>Status Lahan</dt><dd>{{ ucfirst($jenazah->lahanMakam?->status ?? '-') }}</dd>
          <dt>Ahli Waris Tercatat</dt><dd>{{ $jenazah->ahliWaris->pluck('nama')->implode(', ') }}</dd>
        </dl>
        @if ($jenazah->lahanMakam)
          <div style="margin-top:14px" class="no-print">
            <a class="btn btn-primary btn-sm" href="{{ route('keluarga.lahan', $jenazah->lahanMakam) }}">Detail Lahan &amp; Retribusi &rarr;</a>
          </div>
        @endif
      </div>
    @endforeach
  </div>

  <div class="card" style="margin-top:16px">
    <div class="card-h">
      <div>
        <h3>Riwayat Retribusi Keluarga</h3>
        <p>Tagihan retribusi tahunan beserta bukti pembayaran PDF</p>
      </div>
    </div>
    @if ($retribusi->isEmpty())
      <div class="empty">Belum ada tagihan retribusi untuk lahan keluarga Anda.</div>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Lahan</th><th>Tahun</th><th>Pokok</th><th>Denda</th><th>Total</th><th>Jatuh Tempo</th><th>Status</th><th>Tanggal Bayar</th><th style="text-align:right" class="no-print">Bukti Bayar</th></tr>
          </thead>
          <tbody>
            @foreach ($retribusi as $r)
              <tr>
                <td><span class="code">{{ $r->lahanMakam->label() }}</span></td>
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
                <td style="text-align:right" class="no-print">
                  @if ($r->status === 'lunas')
                    <a class="btn btn-brass btn-sm" href="{{ route('keluarga.retribusi.kuitansi', $r) }}">Kuitansi PDF</a>
                  @else
                    <span style="font-size:12px;color:var(--muted-fg)">Bayar di loket UPTD</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="card no-print" style="margin-top:16px;background:var(--bg)">
    <div class="card-h" style="margin-bottom:8px">
      <div>
        <h3>Panduan Pembayaran Retribusi</h3>
        <p>Kantor UPTD Pemakaman TPU Kamboja &middot; Senin–Jumat 08.00–16.00 WIB</p>
      </div>
    </div>
    <p style="font-size:13px;color:var(--secondary);line-height:1.65">
      Tunjukkan kode lahan keluarga Anda kepada petugas loket UPTD Pemakaman untuk melakukan pembayaran retribusi tahunan. Setelah pembayaran dicatat oleh petugas, tombol <strong>Kuitansi PDF</strong> akan otomatis muncul pada riwayat retribusi di atas.
    </p>
  </div>
@endif
@endsection
