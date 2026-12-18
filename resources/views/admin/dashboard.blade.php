@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="quick-strip">
  <a class="btn btn-primary btn-sm" href="{{ route('admin.verifikasi.index') }}">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
    Verifikasi ({{ $menunggu }})
  </a>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.lahan.create') }}">+ Tambah Lahan</a>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.retribusi.index', ['status' => 'tunggakan']) }}">Cek Tunggakan</a>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.laporan.lahan.pdf') }}">Unduh Rekap Lahan PDF</a>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.laporan.retribusi.pdf', ['tahun' => $tahun]) }}">Unduh Rekap Retribusi PDF</a>
</div>

<div class="grid">
  {{-- KPI --}}
  <a class="kpi" href="{{ route('admin.lahan.index') }}">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:var(--accent-tint);color:var(--accent)">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
      </div>
      <span class="delta up">{{ $blokStats->count() }} blok</span>
    </div>
    <div class="val">{{ number_format($totalLahan, 0, ',', '.') }}</div>
    <div class="lbl">Total Lahan Makam</div>
    <div class="sub">{{ number_format($terisi, 0, ',', '.') }} terisi &middot; {{ number_format($dipesan, 0, ',', '.') }} dipesan</div>
  </a>

  <a class="kpi" href="{{ route('admin.lahan.index', ['status' => 'kosong']) }}">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:var(--green-bg);color:var(--green)">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <span class="delta up">{{ $totalLahan > 0 ? round($kosong / $totalLahan * 100) : 0 }}% sisa</span>
    </div>
    <div class="val">{{ number_format($kosong, 0, ',', '.') }}</div>
    <div class="lbl">Lahan Tersedia</div>
    <div class="sub">Siap digunakan untuk pendaftaran baru</div>
  </a>

  <a class="kpi" href="{{ route('admin.verifikasi.index') }}">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:var(--amber-bg);color:var(--amber)">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      @if ($menunggu > 0)
        <span class="delta down">{{ $menunggu }} menunggu</span>
      @else
        <span class="delta up">Semua beres</span>
      @endif
    </div>
    <div class="val">{{ number_format($totalJenazah, 0, ',', '.') }}</div>
    <div class="lbl">Jenazah Terdaftar</div>
    <div class="sub">{{ $menunggu }} pendaftaran menunggu keputusan Admin</div>
  </a>

  <a class="kpi" href="{{ route('admin.retribusi.index', ['tahun' => $tahun]) }}">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:var(--brass-soft);color:#7C5A21">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
      </div>
      <span class="delta {{ $persenLunas >= 70 ? 'up' : 'warn' }}">{{ $persenLunas }}% lunas</span>
    </div>
    <div class="val">Rp {{ number_format($penerimaanBulanIni, 0, ',', '.') }}</div>
    <div class="lbl">Penerimaan Bulan Ini</div>
    <div class="sub">{{ number_format($lunas, 0, ',', '.') }}/{{ number_format($terbit, 0, ',', '.') }} tagihan {{ $tahun }} lunas</div>
  </a>

  {{-- Grafik pemakaman per bulan --}}
  <div class="card span8">
    <div class="card-h">
      <div>
        <h3>Tren Pemakaman per Bulan</h3>
        <p>Jumlah pemakaman disetujui sepanjang tahun {{ $tahun }}</p>
      </div>
      <a class="link" href="{{ route('admin.laporan.lahan') }}">Lihat laporan &rarr;</a>
    </div>
    @php
      $maxBulan = max(1, $pemakamanPerBulan->max() ?? 1);
      $namaBulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
      $bulanSekarang = (int) now()->format('n');
    @endphp
    <div class="bars">
      @for ($b = 1; $b <= 12; $b++)
        @php $jml = $pemakamanPerBulan[$b] ?? 0; @endphp
        <div class="bar-col" title="{{ $namaBulan[$b - 1] }} {{ $tahun }}: {{ $jml }} pemakaman">
          <span class="bar-val">{{ $jml }}</span>
          <div class="bar {{ $b === $bulanSekarang ? 'current' : '' }}" style="height:{{ max(4, (int) round($jml / $maxBulan * 135)) }}px"></div>
          <span class="bar-lbl">{{ $namaBulan[$b - 1] }}</span>
        </div>
      @endfor
    </div>
    <p style="font-size:12px;color:var(--muted-fg);margin-top:10px">
      Total tercatat {{ $tahun }}: <strong class="num" style="color:var(--primary)">{{ number_format($pemakamanPerBulan->sum(), 0, ',', '.') }} pemakaman</strong>
      &middot; Rata-rata: <strong class="num" style="color:var(--primary)">{{ $pemakamanPerBulan->count() > 0 ? round($pemakamanPerBulan->avg(), 1) : 0 }}/bulan</strong>.
    </p>
  </div>

  {{-- Ketersediaan lahan --}}
  <div class="card span4">
    <div class="card-h">
      <div>
        <h3>Ketersediaan Lahan</h3>
        <p>Okupansi lahan terisi per blok</p>
      </div>
      <a class="link" href="{{ route('admin.lahan.index', ['view' => 'denah']) }}">Denah &rarr;</a>
    </div>
    @php $persenTerisi = $totalLahan > 0 ? (int) round($terisi / $totalLahan * 100) : 0; @endphp
    <div class="donut-wrap">
      <svg width="78" height="78" viewBox="0 0 76 76">
        <circle cx="38" cy="38" r="30" fill="none" stroke="#E6ECE8" stroke-width="9"/>
        <circle cx="38" cy="38" r="30" fill="none" stroke="#1E5F4E" stroke-width="9" stroke-linecap="round"
                stroke-dasharray="188.5" stroke-dashoffset="{{ 188.5 * (1 - $persenTerisi / 100) }}" transform="rotate(-90 38 38)"/>
        <text x="38" y="43" text-anchor="middle" font-family="Fira Code, monospace" font-size="14.5" font-weight="600" fill="#142B24">{{ $persenTerisi }}%</text>
      </svg>
      <div class="donut-txt">
        <b>{{ number_format($kosong, 0, ',', '.') }} lahan</b>
        <p>tersedia dari {{ number_format($totalLahan, 0, ',', '.') }} lahan di {{ $blokStats->count() }} blok TPU Kamboja.</p>
      </div>
    </div>
    @foreach ($blokStats as $blok)
      <div class="blok">
        <span class="tag">{{ $blok['nama'] }}</span>
        <div class="track"><div class="fill {{ $blok['persen'] >= 90 ? 'hot' : ($blok['persen'] >= 80 ? 'mid' : '') }}" style="width:{{ $blok['persen'] }}%"></div></div>
        <span class="pct"><b>{{ $blok['terisi'] }}</b>/{{ $blok['total'] }} &middot; {{ $blok['persen'] }}%</span>
      </div>
    @endforeach
  </div>

  {{-- Pendaftaran menunggu --}}
  <div class="card span8">
    <div class="card-h">
      <div>
        <h3>Pendaftaran Menunggu Verifikasi</h3>
        <p>{{ $menunggu }} pendaftaran menunggu pemeriksaan Admin</p>
      </div>
      <a class="link" href="{{ route('admin.verifikasi.index') }}">Lihat semua &rarr;</a>
    </div>
    @if ($pendaftaranMenunggu->isEmpty())
      <div class="empty">Tidak ada pendaftaran yang menunggu verifikasi saat ini.</div>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Nama Jenazah</th><th>Lahan</th><th>Tanggal Daftar</th><th>Dicatat Oleh</th><th>Status</th><th style="text-align:right">Aksi</th></tr>
          </thead>
          <tbody>
            @foreach ($pendaftaranMenunggu as $p)
              <tr>
                <td><span class="name">{{ $p->nama }}</span></td>
                <td><span class="code">{{ $p->labelLahan() }}</span></td>
                <td>{{ $p->created_at->translatedFormat('j M Y') }}</td>
                <td>{{ $p->pencatat->nama }}</td>
                <td><span class="pill wait">Menunggu</span></td>
                <td style="text-align:right"><a class="btn btn-primary btn-sm" href="{{ route('admin.verifikasi.show', $p) }}">Periksa</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  {{-- Ringkasan retribusi --}}
  <div class="card span4">
    <div class="card-h">
      <div>
        <h3>Realisasi Retribusi {{ $tahun }}</h3>
        <p>Capaian penerimaan tahun berjalan</p>
      </div>
      <a class="link" href="{{ route('admin.retribusi.index', ['tahun' => $tahun]) }}">Kelola &rarr;</a>
    </div>

    <div style="margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:4px">
        <span style="color:var(--muted-fg)">Tingkat Pelunasan</span>
        <strong class="num" style="color:var(--primary)">{{ $persenLunas }}%</strong>
      </div>
      <div class="prog-bar"><i style="width:{{ $persenLunas }}%"></i></div>
    </div>

    <div class="due"><div><b>Tagihan terbit</b><span>Rp {{ number_format($nominalTerbit, 0, ',', '.') }}</span></div><span class="amt">{{ number_format($terbit, 0, ',', '.') }}</span></div>
    <div class="due"><div><b>Sudah lunas</b><span>Rp {{ number_format($nominalLunas, 0, ',', '.') }}</span></div><span class="amt" style="color:var(--green)">{{ number_format($lunas, 0, ',', '.') }}</span></div>
    <div class="due"><div><b>Belum lunas</b><span>Menunggu pembayaran</span></div><span class="amt">{{ number_format($terbit - $lunas, 0, ',', '.') }}</span></div>
    <div class="due"><div><b>Tunggakan aktif</b><span>Melewati jatuh tempo, termasuk denda Rp {{ number_format($dendaTunggakan, 0, ',', '.') }}</span></div><span class="amt" style="color:var(--red)">{{ number_format($tunggakan, 0, ',', '.') }} &middot; Rp {{ number_format($nominalTunggakan, 0, ',', '.') }}</span></div>
    @if ($daftarTunggakan->isNotEmpty())
      <table style="margin-top:10px">
        <thead><tr><th>Lahan</th><th>Jenazah</th><th>Tahun</th><th>Total + Denda</th></tr></thead>
        <tbody>
          @foreach ($daftarTunggakan->take(10) as $r)
            <tr>
              <td><span class="code">{{ $r->lahanMakam->label() }}</span></td>
              <td>{{ $r->lahanMakam->jenazah?->nama ?? '-' }}</td>
              <td class="num">{{ $r->tahun }}</td>
              <td class="num">Rp {{ number_format($r->totalTagihan(), 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($daftarTunggakan->count() > 10)<p style="font-size:12px">dan {{ $daftarTunggakan->count() - 10 }} tunggakan lainnya — lihat menu Retribusi.</p>@endif
    @endif
  </div>
</div>
@endsection
