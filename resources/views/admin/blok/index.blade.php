@extends('layouts.app')

@section('title', 'Data Blok')
@section('page-title', 'Data Blok Makam')

@section('content')
<div class="page-head">
  <div>
    <h2>Data Blok Makam</h2>
    <p>Blok makam dibedakan menjadi jenis umum dan khusus dengan tarif retribusi tahunan berbeda.</p>
  </div>
  <a class="btn btn-primary" href="{{ route('admin.blok.create') }}">+ Tambah Blok</a>
</div>

<div class="card">
  @if ($blok->isEmpty())
    <div class="empty">Belum ada data blok.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Nama Blok</th><th>Jenis</th><th>Jumlah Lahan</th><th style="text-align:right">Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($blok as $b)
            <tr>
              <td><span class="name">{{ $b->nama_blok }}</span></td>
              <td>@if ($b->jenis === 'khusus')<span class="pill brass">Khusus</span>@else<span class="pill done">Umum</span>@endif</td>
              <td class="num">{{ number_format($b->lahan_makam_count, 0, ',', '.') }}</td>
              <td style="text-align:right;white-space:nowrap">
                <a class="btn btn-ghost btn-sm" href="{{ route('admin.lahan.index', ['blok_id' => $b->id]) }}">Lihat Lahan</a>
                <a class="btn btn-ghost btn-sm" href="{{ route('admin.blok.edit', $b) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.blok.destroy', $b) }}" style="display:inline" onsubmit="return confirm('Hapus blok {{ $b->nama_blok }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $blok->links() }}
  @endif
</div>
@endsection
