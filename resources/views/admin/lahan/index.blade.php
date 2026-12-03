@extends('layouts.app')

@section('title', 'Data Lahan Makam')
@section('page-title', 'Data Lahan Makam')

@section('content')
<div class="page-head">
  <div>
    <h2>Data Lahan Makam</h2>
    <p>Status lahan: kosong (tersedia), dipesan (ditahan pendaftaran), terisi (sudah dimakamkan).</p>
  </div>
  <a class="btn btn-primary" href="{{ route('admin.lahan.create') }}">Tambah Lahan</a>
</div>

<form class="toolbar" method="GET" action="{{ route('admin.lahan.index') }}">
  <select name="blok_id">
    <option value="">Semua blok</option>
    @foreach ($blok as $b)
      <option value="{{ $b->id }}" @selected(request('blok_id') == $b->id)>{{ $b->nama_blok }}</option>
    @endforeach
  </select>
  <select name="status">
    <option value="">Semua status</option>
    <option value="kosong" @selected(request('status') === 'kosong')>Kosong</option>
    <option value="dipesan" @selected(request('status') === 'dipesan')>Dipesan</option>
    <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
  </select>
  <input type="text" name="q" placeholder="Nomor lahan..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.lahan.index') }}">Atur ulang</a>
</form>

<div class="card">
  @if ($lahan->isEmpty())
    <div class="empty">Tidak ada lahan yang cocok dengan saringan.</div>
  @else
    <table>
      <thead>
        <tr><th>Lahan</th><th>Blok</th><th>Jenis Blok</th><th>Status</th><th style="text-align:right">Aksi</th></tr>
      </thead>
      <tbody>
        @foreach ($lahan as $l)
          <tr>
            <td><span class="code">{{ $l->label() }}</span></td>
            <td>{{ $l->blok->nama_blok }}</td>
            <td>{{ ucfirst($l->blok->jenis) }}</td>
            <td>
              @if ($l->status === 'kosong')<span class="pill ok">Kosong</span>
              @elseif ($l->status === 'dipesan')<span class="pill wait">Dipesan</span>
              @else<span class="pill done">Terisi</span>@endif
            </td>
            <td style="text-align:right">
              @can('delete', $l)
                <form method="POST" action="{{ route('admin.lahan.destroy', $l) }}" style="display:inline" onsubmit="return confirm('Hapus lahan {{ $l->label() }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                </form>
              @endcan
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $lahan->links() }}
  @endif
</div>
@endsection
