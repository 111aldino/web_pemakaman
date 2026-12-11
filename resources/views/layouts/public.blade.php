<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'SIMAKAM — Sistem Informasi Pemakaman Kota Palembang')</title>
<meta name="description" content="Sistem Informasi Manajemen Tempat Pemakaman Umum (TPU Kamboja) Kota Palembang — cek ketersediaan lahan, pencarian makam, dan informasi retribusi tahunan.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@500;600&family=Lora:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
@stack('styles')
</head>
<body>

<header class="nav">
  <div class="wrap nav-in">
    <a class="logo" href="{{ route('landing') }}">
      <span class="logo-mark" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22v-7"/><path d="M9 8V2"/><path d="M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"/></svg>
      </span>
      <span><b>SIMAKAM</b><small>UPTD Pemakaman Palembang</small></span>
    </a>

    <nav class="menu" aria-label="Navigasi utama">
      <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'on' : '' }}">Beranda</a>
      <a href="{{ route('landing') }}#layanan">Layanan</a>
      <a href="{{ route('landing') }}#prosedur">Prosedur</a>
      <a href="{{ route('landing') }}#ketersediaan">Ketersediaan Lahan</a>
      <a href="{{ route('landing') }}#faq">FAQ</a>
      <a href="{{ route('cari-makam') }}" class="{{ request()->routeIs('cari-makam') ? 'on' : '' }}">Pencarian Makam</a>
    </nav>

    <div class="nav-actions">
      @auth
        <a class="btn btn-pine btn-sm" href="{{ \App\Http\Controllers\Auth\LoginController::homeFor(auth()->user()->role) }}">Dashboard</a>
      @else
        <a class="btn btn-pine btn-sm" href="{{ route('login') }}">Masuk</a>
      @endauth
      <button type="button" class="nav-toggle" id="pubNavToggle" aria-label="Buka menu navigasi" aria-expanded="false">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
      </button>
    </div>
  </div>

  <nav class="mobile-menu" id="pubMobileMenu" aria-label="Navigasi seluler">
    <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'on' : '' }}">Beranda</a>
    <a href="{{ route('landing') }}#layanan">Layanan</a>
    <a href="{{ route('landing') }}#prosedur">Prosedur</a>
    <a href="{{ route('landing') }}#ketersediaan">Ketersediaan Lahan</a>
    <a href="{{ route('landing') }}#tarif">Tarif Retribusi</a>
    <a href="{{ route('landing') }}#faq">Pertanyaan Umum</a>
    <a href="{{ route('cari-makam') }}" class="{{ request()->routeIs('cari-makam') ? 'on' : '' }}">Pencarian Makam</a>
  </nav>
</header>

@yield('content')

<footer>
  <div class="wrap">
    <div class="foot-in">
      <div>
        <h4>SIMAKAM Palembang</h4>
        <p>Sistem Informasi Manajemen Tempat Pemakaman Umum Kota Palembang. Dikelola oleh UPTD Pemakaman, Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan Kota Palembang.</p>
      </div>
      <div>
        <h4>Layanan Publik</h4>
        <a href="{{ route('landing') }}#layanan">Pendaftaran Pemakaman</a>
        <a href="{{ route('landing') }}#ketersediaan">Cek Ketersediaan &amp; Denah</a>
        <a href="{{ route('landing') }}#tarif">Tarif Retribusi</a>
        <a href="{{ route('cari-makam') }}">Pencarian Lokasi Makam</a>
      </div>
      <div>
        <h4>Panduan &amp; Akses</h4>
        <a href="{{ route('landing') }}#prosedur">Prosedur Pemakaman</a>
        <a href="{{ route('landing') }}#faq">Pertanyaan Umum (FAQ)</a>
        <a href="{{ route('login') }}">Portal Admin, Petugas &amp; Keluarga</a>
      </div>
      <div>
        <h4>Kantor &amp; Layanan</h4>
        <p>TPU Kamboja, Jl. Mayor Santoso<br>Palembang, Sumatera Selatan<br><br>Loket: Senin–Jumat 08.00–16.00 WIB<br>Darurat Pemakaman: Siaga 24 Jam</p>
      </div>
    </div>
    <div class="foot-bot">
      <span>&copy; {{ now()->year }} UPTD Pemakaman Kota Palembang</span>
      <span>SIMAKAM v2.0 &middot; TPU Kamboja</span>
    </div>
  </div>
</footer>

<script>
  (function () {
    const toggle = document.getElementById('pubNavToggle');
    const menu = document.getElementById('pubMobileMenu');
    if (toggle && menu) {
      toggle.addEventListener('click', function () {
        const open = menu.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      menu.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () { menu.classList.remove('open'); });
      });
    }
  })();
</script>
@stack('scripts')
</body>
</html>
