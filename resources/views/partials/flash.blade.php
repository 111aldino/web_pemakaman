@if (session('success'))
  <div class="alert alert-success" role="status">
    <span class="alert-ic" aria-hidden="true">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
    </span>
    <div class="alert-body">{{ session('success') }}</div>
    <button type="button" class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Tutup notifikasi">&times;</button>
  </div>
@endif

@if (session('error'))
  <div class="alert alert-error" role="alert">
    <span class="alert-ic" aria-hidden="true">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
    </span>
    <div class="alert-body">{{ session('error') }}</div>
    <button type="button" class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Tutup notifikasi">&times;</button>
  </div>
@endif

@if ($errors->any())
  <div class="alert alert-error" role="alert">
    <span class="alert-ic" aria-hidden="true">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
    </span>
    <div class="alert-body">
      <strong>Periksa kembali isian formulir:</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    <button type="button" class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Tutup notifikasi">&times;</button>
  </div>
@endif
