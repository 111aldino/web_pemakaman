@extends('layouts.app')

@section('title', 'Akun Pengguna')
@section('page-title', 'Akun Pengguna')

@section('content')
<div class="page-head">
  <div>
    <h2>Akun Pengguna</h2>
    <p>Kelola akun tiga peran: Admin TPU, Petugas Makam, dan Ahli Waris / Keluarga.</p>
  </div>
  <a class="btn btn-primary" href="{{ route('admin.users.create') }}">+ Tambah Pengguna</a>
</div>

<form class="toolbar" method="GET" action="{{ route('admin.users.index') }}">
  <select name="role">
    <option value="">Semua peran</option>
    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
    <option value="petugas" @selected(request('role') === 'petugas')>Petugas</option>
    <option value="ahli_waris" @selected(request('role') === 'ahli_waris')>Ahli Waris</option>
  </select>
  <input type="text" name="q" placeholder="Nama atau email..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.users.index') }}">Atur ulang</a>
</form>

<div class="card">
  @if ($users->isEmpty())
    <div class="empty">Tidak ada pengguna yang cocok.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Nama</th><th>Email</th><th>Peran</th><th style="text-align:right">Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($users as $u)
            <tr>
              <td><span class="name">{{ $u->nama }}</span>@if ($u->id === auth()->id()) <span class="pill info">Anda</span>@endif</td>
              <td>{{ $u->email }}</td>
              <td>
                @if ($u->role === 'admin')<span class="pill info">Admin</span>
                @elseif ($u->role === 'petugas')<span class="pill done">Petugas</span>
                @else<span class="pill ok">Ahli Waris</span>@endif
              </td>
              <td style="text-align:right;white-space:nowrap">
                <a class="btn btn-ghost btn-sm" href="{{ route('admin.users.edit', $u) }}">Ubah</a>
                @if ($u->id !== auth()->id())
                  <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="display:inline" onsubmit="return confirm('Hapus pengguna {{ $u->nama }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $users->links() }}
  @endif
</div>
@endsection
