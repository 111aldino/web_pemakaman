@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid">

  {{-- KPI --}}
  <div class="kpi">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:#E0F2FE;color:#0369A1">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
      </div>
    </div>
    <div class="val">{{ number_format($totalLahan, 0, ',', '.') }}</div>
    <div class="lbl">Total Lahan Makam</div>
    <div class="sub">{{ $blokStats->count() }} blok · TPU Kamboja</div>
  </div>

  <div class="kpi">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:#DCFCE7;color:#166534">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
    </div>
    <div class="val">{{ number_format($kosong, 0, ',', '.') }}</div>
    <div class="lbl">Lahan Tersedia</div>
    <div class="sub">{{ $totalLahan > 0 ? round($kosong / $totalLahan * 100) : 0 }}% dari total kapasitas · {{ $dipesan }} dipesan</div>
  </div>

  <div class="kpi">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:#FEF3C7;color:#92400E">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      @if ($menunggu > 0)<span class="delta down">{{ $menunggu }} menunggu</span>@endif
    </div>
    <div class="val">{{ number_format($totalJenazah, 0, ',', '.') }}</div>
    <div class="lbl">Jenazah Terdaftar</div>
    <div class="sub">{{ $menunggu }} pendaftaran menunggu verifikasi</div>
  </div>

  <div class="kpi">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:#E8ECF1;color:#334155">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
      </div>
    </div>
    <div class="val">Rp {{ number_format($penerimaanBulanIni, 0, ',', '.') }}</div>
    <div class="lbl">Penerimaan Retribusi Bulan Ini</div>
    <div class="sub">{{ $lunas }} dari {{ $terbit }} tagihan {{ $tahun }} lunas · tunggakan Rp {{ number_format($nominalTunggakan, 0, ',', '.') }}</div>
  </div>

  {{-- Grafik pemakaman per bulan --}}
  <div class="card span8">
    <div class="card-h">
      <div>
        <h3>Pemakaman per Bulan</h3>
        <p>Jumlah pemakaman terdaftar sepanjang {{ $tahun }}</p>
      </div>
      <a class="link" href="{{ route('admin.laporan.lahan') }}">Lihat laporan</a>
    </div>
    @php
      $maxBulan = max(1, $pemakamanPerBulan->max() ?? 1);
      $namaBulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    @endphp
    <div class="bars">
      @for ($b = 1; $b <= 12; $b++)
        @php $jml = $pemakamanPerBulan[$b] ?? 0; @endphp
        <div class="bar-col">
          <span class="bar-val">{{ $jml }}</span>
          <div class="bar" style="height:{{ max(2, (int) round($jml / $maxBulan * 130)) }}px;{{ $b === (int) now()->format('n') ? 'background:#0369A1' : 'background:#0F172A' }}"></div>
          <span class="bar-lbl">{{ $namaBulan[$b - 1] }}</span>
        </div>
      @endfor
    </div>
    <p style="font-size:11.5px;color:#94A3B8;margin-top:6px">Rata-rata {{ $tahun }}: <span class="num" style="color:#334155">{{ $pemakamanPerBulan->count() > 0 ? round($pemakamanPerBulan->avg()) : 0 }} pemakaman/bulan</span>.</p>
  </div>

  {{-- Ketersediaan lahan --}}
  <div class="card span4">
    <div class="card-h">
      <div>
        <h3>Ketersediaan Lahan</h3>
        <p>Persentase lahan terisi per blok</p>
      </div>
    </div>
    @php $persenTerisi = $totalLahan > 0 ? (int) round($terisi / $totalLahan * 100) : 0; @endphp
    <div class="donut-wrap">
      <svg width="76" height="76" viewBox="0 0 76 76">
        <circle cx="38" cy="38" r="30" fill="none" stroke="#E8ECF1" stroke-width="9"/>
        <circle cx="38" cy="38" r="30" fill="none" stroke="#0369A1" stroke-width="9" stroke-linecap="round"
                stroke-dasharray="188.5" stroke-dashoffset="{{ 188.5 * (1 - $persenTerisi / 100) }}" transform="rotate(-90 38 38)"/>
        <text x="38" y="43" text-anchor="middle" font-family="Fira Code, monospace" font-size="15" font-weight="600" fill="#0F172A">{{ $persenTerisi }}%</text>
      </svg>
      <div class="donut-txt">
        <b>{{ number_format($kosong, 0, ',', '.') }} lahan</b>
        <p>masih tersedia dari total {{ number_format($totalLahan, 0, ',', '.') }} lahan di {{ $blokStats->count() }} blok.</p>
      </div>
    </div>
    @foreach ($blokStats as $blok)
      <div class="blok"><span class="tag">{{ $blok['nama'] }}</span><div class="track"><div class="fill {{ $blok['persen'] >= 90 ? 'hot' : ($blok['persen'] >= 80 ? 'mid' : '') }}" style="width:{{ $blok['persen'] }}%"></div></div><span class="pct"><b>{{ $blok['terisi'] }}</b>/{{ $blok['total'] }} · {{ $blok['persen'] }}%</span></div>
    @endforeach
  </div>

  {{-- Pendaftaran menunggu --}}
  <div class="card span8">
    <div class="card-h">
      <div>
        <h3>Pendaftaran Menunggu Verifikasi</h3>
        <p>{{ $menunggu }} pendaftaran menunggu keputusan Admin</p>
      </div>
      <a class="link" href="{{ route('admin.verifikasi.index') }}">Lihat semua</a>
    </div>
    @if ($pendaftaranMenunggu->isEmpty())
      <div class="empty">Tidak ada pendaftaran yang menunggu verifikasi.</div>
    @else
      <table>
        <thead>
          <tr><th>Nama Jenazah</th><th>Lahan</th><th>Tanggal Daftar</th><th>Dicatat Oleh</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
          @foreach ($pendaftaranMenunggu as $p)
            <tr>
              <td><span class="name">{{ $p->nama }}</span></td>
              <td><span class="code">{{ $p->labelLahan() }}</span></td>
              <td>{{ $p->created_at->translatedFormat('j M Y') }}</td>
              <td>{{ $p->pencatat->nama }}</td>
              <td><span class="pill wait">Menunggu</span></td>
              <td><a class="btn btn-ghost btn-sm" href="{{ route('admin.verifikasi.show', $p) }}">Periksa</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  {{-- Ringkasan retribusi --}}
  <div class="card span4">
    <div class="card-h">
      <div>
        <h3>Retribusi {{ $tahun }}</h3>
        <p>Status tagihan tahun berjalan</p>
      </div>
      <a class="link" href="{{ route('admin.retribusi.index') }}">Kelola</a>
    </div>
    <div class="due"><div><b>Tagihan terbit</b><span>Semua lahan terisi</span></div><span class="amt">{{ number_format($terbit, 0, ',', '.') }}</span></div>
    <div class="due"><div><b>Sudah lunas</b><span>Pembayaran tercatat</span></div><span class="amt">{{ number_format($lunas, 0, ',', '.') }}</span></div>
    <div class="due"><div><b>Belum lunas</b><span>Menunggu pembayaran</span></div><span class="amt">{{ number_format($terbit - $lunas, 0, ',', '.') }}</span></div>
    <div class="due"><div><b>Tunggakan</b><span>Melewati jatuh tempo</span></div><span class="amt">{{ number_format($tunggakan, 0, ',', '.') }} · Rp {{ number_format($nominalTunggakan, 0, ',', '.') }}</span></div>
  </div>

</div>
@endsection
