@extends('layouts.app')

@section('title', 'Data Ahli Waris')
@section('page-title', 'Data Ahli Waris')

@section('content')
<div class="page-head">
  <div>
    <h2>Data Ahli Waris</h2>
    <p>Cari berdasarkan nama, nomor HP, atau alamat ahli waris.</p>
  </div>
</div>

<form class="toolbar" method="GET" action="{{ route('petugas.ahli-waris.index') }}">
  <input type="text" name="q" placeholder="Nama, nomor HP, atau alamat..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Cari</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('petugas.ahli-waris.index') }}">Atur ulang</a>
</form>

<div class="card">
  @if ($ahliWaris->isEmpty())
    <div class="empty">Tidak ada data ahli waris yang cocok dengan pencarian.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Nama Ahli Waris</th><th>Nomor HP</th><th>Alamat</th><th>Jenazah</th><th>Lahan</th></tr>
        </thead>
        <tbody>
          @foreach ($ahliWaris as $w)
            <tr>
              <td><span class="name">{{ $w->nama }}</span></td>
              <td class="num"><a href="tel:{{ preg_replace('/\D+/', '', $w->no_hp) }}" style="color:var(--accent);text-decoration:none">{{ $w->no_hp }}</a></td>
              <td>{{ $w->alamat }}</td>
              <td>{{ $w->jenazah?->nama ?? '-' }}</td>
              <td><span class="code">{{ $w->jenazah?->labelLahan() ?? '-' }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $ahliWaris->links() }}
  @endif
</div>
@endsection
