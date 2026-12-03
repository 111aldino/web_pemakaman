<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard') — SIMAKAM</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
</head>
<body>
<div class="layout">

  <aside class="sidebar">
    <div class="brand">
      <div class="brand-mark">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22v-7"/><path d="M9 8V2"/><path d="M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"/></svg>
      </div>
      <div>
        <h1>SIMAKAM</h1>
        <p>UPTD Pemakaman Palembang</p>
      </div>
    </div>

    <nav class="nav">
      @if (auth()->user()->isAdmin())
        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
          Dashboard
        </a>
        <a href="{{ route('admin.verifikasi.index') }}" class="{{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          Verifikasi Pendaftaran
          @php $jmlMenunggu = \App\Models\Jenazah::where('status_pendaftaran', 'menunggu')->count(); @endphp
          @if ($jmlMenunggu > 0)<span class="badge">{{ $jmlMenunggu }}</span>@endif
        </a>
        <a href="{{ route('petugas.pendaftaran.index') }}" class="{{ request()->routeIs('petugas.pendaftaran.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
          Pendaftaran
        </a>
        <a href="{{ route('petugas.jenazah.index') }}" class="{{ request()->routeIs('petugas.jenazah.*', 'petugas.ahli-waris.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Data Jenazah
        </a>
        <div class="nav-label">Data Master</div>
        <a href="{{ route('admin.blok.index') }}" class="{{ request()->routeIs('admin.blok.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M3 15h18"/><path d="M9 3v18"/><path d="M15 3v18"/></svg>
          Blok
        </a>
        <a href="{{ route('admin.lahan.index') }}" class="{{ request()->routeIs('admin.lahan.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          Lahan Makam
        </a>
        <a href="{{ route('admin.tarif.index') }}" class="{{ request()->routeIs('admin.tarif.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          Tarif Retribusi
        </a>
        <a href="{{ route('admin.retribusi.index') }}" class="{{ request()->routeIs('admin.retribusi.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
          Retribusi
        </a>
        <div class="nav-label">Laporan</div>
        <a href="{{ route('admin.laporan.lahan') }}" class="{{ request()->routeIs('admin.laporan.lahan*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
          Rekap Lahan
        </a>
        <a href="{{ route('admin.laporan.retribusi') }}" class="{{ request()->routeIs('admin.laporan.retribusi*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
          Rekap Retribusi
        </a>
        <div class="nav-label">Sistem</div>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 1v4"/><path d="M12 19v4"/><path d="M4.2 4.2l2.8 2.8"/><path d="M17 17l2.8 2.8"/><path d="M1 12h4"/><path d="M19 12h4"/><path d="M4.2 19.8 7 17"/><path d="M17 7l2.8-2.8"/></svg>
          Akun Pengguna
        </a>
      @elseif (auth()->user()->isPetugas())
        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
          Dashboard
        </a>
        <a href="{{ route('petugas.pendaftaran.create') }}" class="{{ request()->routeIs('petugas.pendaftaran.create') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          Pendaftaran Baru
        </a>
        <a href="{{ route('petugas.pendaftaran.index') }}" class="{{ request()->routeIs('petugas.pendaftaran.index', 'petugas.pendaftaran.edit') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
          Pendaftaran Saya
        </a>
        <a href="{{ route('petugas.jenazah.index') }}" class="{{ request()->routeIs('petugas.jenazah.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          Cari Jenazah
        </a>
        <a href="{{ route('petugas.ahli-waris.index') }}" class="{{ request()->routeIs('petugas.ahli-waris.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Cari Ahli Waris
        </a>
        <a href="{{ route('petugas.lahan.index') }}" class="{{ request()->routeIs('petugas.lahan.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          Lahan Kosong
        </a>
        <a href="{{ route('petugas.retribusi.index') }}" class="{{ request()->routeIs('petugas.retribusi.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
          Retribusi
        </a>
      @else
        <div class="nav-label">Keluarga</div>
        <a href="{{ route('keluarga.beranda') }}" class="{{ request()->routeIs('keluarga.*') ? 'active' : '' }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
          Beranda Keluarga
        </a>
        <a href="{{ route('cari-makam') }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          Pencarian Makam
        </a>
      @endif

      <div class="nav-label">Lainnya</div>
      <a href="{{ route('landing') }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
        Halaman Publik
      </a>
    </nav>

    <div class="side-foot">
      @php
        $totalLahanSemua = \App\Models\LahanMakam::count();
        $terisiSemua = \App\Models\LahanMakam::where('status', 'terisi')->count();
        $persenTerisi = $totalLahanSemua > 0 ? (int) round($terisiSemua / $totalLahanSemua * 100) : 0;
      @endphp
      <div class="side-card">
        <h4>Kapasitas TPU</h4>
        <p>{{ number_format($terisiSemua, 0, ',', '.') }} dari {{ number_format($totalLahanSemua, 0, ',', '.') }} lahan sudah terisi.</p>
        <div class="bar"><i style="width:{{ $persenTerisi }}%"></i></div>
        <div class="cap"><span>Terisi</span><b>{{ $persenTerisi }}%</b></div>
      </div>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <div>
        <h2>@yield('page-title', 'Dashboard')</h2>
        <div class="date">{{ now()->translatedFormat('l, j F Y') }} · TPU Kamboja, Palembang</div>
      </div>
      @if (auth()->user()->isAdmin() || auth()->user()->isPetugas())
        <form class="search" method="GET" action="{{ route('petugas.jenazah.index') }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="text" name="q" placeholder="Cari jenazah atau nomor lahan..." value="{{ request('q') }}">
        </form>
      @endif
      <div class="user">
        <div class="avatar">{{ collect(explode(' ', auth()->user()->nama))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}</div>
        <div>
          <b>{{ auth()->user()->nama }}</b>
          <span>{{ ['admin' => 'Admin TPU', 'petugas' => 'Petugas Makam', 'ahli_waris' => 'Ahli Waris'][auth()->user()->role] }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-left:8px">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm">Keluar</button>
        </form>
      </div>
    </header>

    <div class="content">
      @include('partials.flash')
      @yield('content')
    </div>
  </div>
</div>
@stack('scripts')
</body>
</html>
