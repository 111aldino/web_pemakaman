<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — SIMAKAM</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Lora:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<style>
  body {
    min-height: 100vh;
    background: var(--bg);
    display: flex;
    align-items: stretch;
  }
  .auth-shell {
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    width: 100%;
    min-height: 100vh;
  }
  .auth-aside {
    background: linear-gradient(155deg, #11241E 0%, #1C3D33 58%, #285647 100%);
    color: #E3EDE8;
    padding: 48px 52px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }
  .auth-aside::after {
    content: '';
    position: absolute;
    width: 420px;
    height: 420px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(215, 180, 119, 0.16), transparent 70%);
    right: -120px;
    bottom: -120px;
    pointer-events: none;
  }
  .aside-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: #fff; }
  .aside-mark {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .aside-brand b { font-family: 'Lora', serif; font-size: 20px; display: block; line-height: 1.15; }
  .aside-brand span { font-size: 11px; color: #A6C0B4; letter-spacing: 0.06em; text-transform: uppercase; }
  .aside-copy { max-width: 460px; margin: 36px 0; position: relative; z-index: 1; }
  .aside-copy h2 { font-family: 'Lora', serif; font-size: 32px; line-height: 1.24; color: #fff; font-weight: 600; margin-bottom: 14px; }
  .aside-copy h2 em { font-style: italic; color: #DFC086; }
  .aside-copy p { font-size: 14.5px; color: #B8CEC4; line-height: 1.7; }
  .aside-list { margin-top: 26px; display: grid; gap: 11px; }
  .aside-item { display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #DCE9E3; }
  .aside-item i {
    width: 24px;
    height: 24px;
    border-radius: 99px;
    background: rgba(110, 231, 183, 0.16);
    color: #6EE7B7;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-style: normal;
    font-size: 12px;
    flex-shrink: 0;
  }
  .aside-foot { font-size: 12.5px; color: #8FA99D; position: relative; z-index: 1; }

  .auth-main {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 36px 24px;
  }
  .login-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 34px 36px;
    width: 100%;
    max-width: 440px;
    box-shadow: var(--shadow-md);
  }
  .login-head { margin-bottom: 22px; }
  .login-head h1 { font-family: 'Lora', serif; font-size: 24px; color: var(--primary); margin-bottom: 6px; }
  .login-head p { font-size: 13.5px; color: var(--muted-fg); }

  .pw-wrap { position: relative; }
  .pw-wrap input { padding-right: 44px; }
  .pw-toggle {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--muted-fg);
    width: 32px;
    height: 32px;
    border-radius: 7px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .pw-toggle:hover { background: var(--bg); color: var(--primary); }

  .remember-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 18px;
    font-size: 13px;
    color: var(--secondary);
  }
  .remember-row label { display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin: 0; font-weight: 500; }
  .remember-row input[type=checkbox] { width: 15px; height: 15px; accent-color: var(--accent); }

  .demo-box {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 14px 16px;
    margin-top: 22px;
  }
  .demo-head { display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: var(--muted-fg); margin-bottom: 10px; }
  .demo-head b { color: var(--primary); }
  .demo-chips { display: flex; flex-wrap: wrap; gap: 6px; }
  .demo-chip {
    font-family: inherit;
    font-size: 11.5px;
    font-weight: 600;
    padding: 6px 10px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: #fff;
    color: var(--primary);
    cursor: pointer;
    transition: all 0.14s ease;
  }
  .demo-chip:hover { border-color: var(--accent); background: var(--accent-tint); color: var(--primary); }
  .demo-chip small { font-weight: 400; color: var(--muted-fg); }

  @media (max-width: 900px) {
    .auth-shell { grid-template-columns: 1fr; }
    .auth-aside { padding: 28px 24px; }
    .aside-copy { margin: 20px 0 12px; }
    .aside-copy h2 { font-size: 24px; }
    .aside-list { display: none; }
    .login-card { padding: 26px 22px; }
  }
</style>
</head>
<body>
<div class="auth-shell">
  <aside class="auth-aside">
    <a class="aside-brand" href="{{ route('landing') }}">
      <div class="aside-mark" aria-hidden="true">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22v-7"/><path d="M9 8V2"/><path d="M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"/></svg>
      </div>
      <div><b>SIMAKAM</b><span>UPTD Pemakaman Palembang</span></div>
    </a>

    <div class="aside-copy">
      <h2>Portal Pengelolaan &amp; Layanan <em>TPU Kamboja</em>.</h2>
      <p>Satu portal terpadu untuk Admin UPTD, Petugas Lapangan, dan Keluarga Ahli Waris guna memastikan pencatatan pemakaman dan retribusi berjalan tertib serta transparan.</p>
      <div class="aside-list">
        <div class="aside-item"><i>&#10003;</i> Pemisahan tugas verifikasi silang antar Admin</div>
        <div class="aside-item"><i>&#10003;</i> Pemantauan okupansi lahan &amp; denah blok secara langsung</div>
        <div class="aside-item"><i>&#10003;</i> Kuitansi pembayaran retribusi PDF untuk keluarga</div>
      </div>
    </div>

    <div class="aside-foot">&copy; {{ now()->year }} UPTD Pemakaman Kota Palembang &middot; SIMAKAM</div>
  </aside>

  <main class="auth-main">
    <div class="login-card">
      <div class="login-head">
        <h1>Masuk ke SIMAKAM</h1>
        <p>Gunakan akun Admin, Petugas, atau Ahli Waris yang terdaftar di UPTD Pemakaman.</p>
      </div>

      @include('partials.flash')

      <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf
        <div class="field" style="margin-bottom:14px">
          <label for="email">Alamat Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@simakam.test" required autofocus autocomplete="username">
        </div>

        <div class="field" style="margin-bottom:14px">
          <label for="password">Kata Sandi</label>
          <div class="pw-wrap">
            <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password">
            <button type="button" class="pw-toggle" id="pwToggle" aria-label="Tampilkan atau sembunyikan kata sandi">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>

        <div class="remember-row">
          <label><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya di perangkat ini</label>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px">Masuk ke Portal</button>
      </form>

      <div class="demo-box">
        <div class="demo-head">
          <b>Isi cepat akun demo</b>
          <span>Sandi: <code class="num">password</code></span>
        </div>
        <div class="demo-chips">
          <button type="button" class="demo-chip" data-fill="admin1@simakam.test">Admin 1</button>
          <button type="button" class="demo-chip" data-fill="admin2@simakam.test">Admin 2</button>
          <button type="button" class="demo-chip" data-fill="petugas@simakam.test">Petugas</button>
          <button type="button" class="demo-chip" data-fill="santoso@simakam.test">Keluarga <small>(Lunas)</small></button>
          <button type="button" class="demo-chip" data-fill="aminah@simakam.test">Keluarga <small>(Tunggakan)</small></button>
        </div>
      </div>

      <p style="text-align:center;margin-top:20px;font-size:13px">
        <a href="{{ route('landing') }}" style="color:var(--accent);font-weight:600;text-decoration:none">&larr; Kembali ke halaman publik</a>
      </p>
    </div>
  </main>
</div>

<script>
  (function () {
    const emailInput = document.getElementById('email');
    const pwInput = document.getElementById('password');
    const pwToggle = document.getElementById('pwToggle');

    if (pwToggle && pwInput) {
      pwToggle.addEventListener('click', function () {
        pwInput.type = pwInput.type === 'password' ? 'text' : 'password';
      });
    }

    document.querySelectorAll('[data-fill]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        emailInput.value = btn.dataset.fill;
        pwInput.value = 'password';
        emailInput.focus();
      });
    });
  })();
</script>
</body>
</html>
