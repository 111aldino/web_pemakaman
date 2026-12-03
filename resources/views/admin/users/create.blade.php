@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@section('content')
<div class="card" style="max-width:560px">
  <form method="POST" action="{{ route('admin.users.store') }}">
    @csrf
    <div class="field" style="margin-bottom:14px">
      <label for="nama">Nama</label>
      <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required>
      @error('nama')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field" style="margin-bottom:14px">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required>
      @error('email')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field" style="margin-bottom:14px">
      <label for="role">Peran</label>
      <select id="role" name="role" required>
        <option value="petugas" @selected(old('role') === 'petugas')>Petugas Makam</option>
        <option value="admin" @selected(old('role') === 'admin')>Admin TPU</option>
        <option value="ahli_waris" @selected(old('role') === 'ahli_waris')>Ahli Waris / Keluarga</option>
      </select>
      @error('role')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="form-grid">
      <div class="field">
        <label for="password">Kata Sandi</label>
        <input id="password" type="password" name="password" required>
        @error('password')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
      <a class="btn btn-ghost" href="{{ route('admin.users.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
