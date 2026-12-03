<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — SIMAKAM</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<style>
  body{display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--primary)}
  .login-card{background:#fff;border-radius:16px;padding:36px;width:100%;max-width:400px;margin:20px}
  .login-brand{display:flex;align-items:center;gap:12px;margin-bottom:8px}
  .login-brand .brand-mark{width:42px;height:42px;border-radius:11px;background:var(--accent);display:flex;align-items:center;justify-content:center}
  .login-brand b{font-size:19px;color:var(--primary);display:block;line-height:1.2}
  .login-brand span{font-size:12px;color:var(--muted-fg)}
  .demo-box{background:var(--bg);border:1px solid var(--border);border-radius:10px;padding:12px 14px;font-size:12px;color:var(--muted-fg);margin-top:20px;line-height:1.7}
  .demo-box b{color:var(--primary)}
  .demo-box code{font-family:'Fira Code',monospace;font-size:11.5px}
</style>
</head>
<body>
<div class="login-card">
  <div class="login-brand">
    <div class="brand-mark">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22v-7"/><path d="M9 8V2"/><path d="M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"/></svg>
    </div>
    <div><b>SIMAKAM</b><span>Sistem Informasi Pemakaman</span></div>
  </div>

  <p style="font-size:13.5px;color:var(--muted-fg);margin-bottom:22px">Masuk dengan akun Admin, Petugas, atau Ahli Waris yang diberikan UPTD Pemakaman.</p>

  @include('partials.flash')

  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="field" style="margin-bottom:14px">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
    </div>
    <div class="field" style="margin-bottom:18px">
      <label for="password">Kata Sandi</label>
      <input id="password" type="password" name="password" required autocomplete="current-password">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">Masuk</button>
  </form>

  <div class="demo-box">
    <b>Akun demo</b> (kata sandi semua: <code>password</code>)<br>
    Admin: <code>admin1@simakam.test</code> · <code>admin2@simakam.test</code><br>
    Petugas: <code>petugas@simakam.test</code><br>
    Keluarga: <code>santoso@simakam.test</code> · <code>aminah@simakam.test</code>
  </div>

  <p style="text-align:center;margin-top:18px;font-size:13px"><a href="{{ route('landing') }}" style="color:var(--accent);font-weight:600;text-decoration:none">Kembali ke halaman publik</a></p>
</div>
</body>
</html>
