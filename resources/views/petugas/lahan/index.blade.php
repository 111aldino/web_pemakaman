@extends('layouts.app')

@section('title', 'Lahan Makam')
@section('page-title', 'Lahan Makam')

@section('content')
<div class="page-head">
  <div>
    <h2>Lahan Makam</h2>
    <p>Secara bawaan hanya lahan kosong yang ditampilkan. Lahan dipesan dan terisi tidak dapat dipilih untuk pendaftaran baru.</p>
  </div>
</div>

<div class="grid" style="margin-bottom:16px">
  @foreach ($blok as $b)
    <div class="kpi" style="grid-column:span 2">
      <div class="val" style="font-size:22px">{{ number_format($b->kosong_count, 0, ',', '.') }}</div>
      <div class="lbl">{{ $b->nama_blok }} kosong</div>
      <div class="sub">jenis {{ $b->jenis }}</div>
    </div>
  @endforeach
</div>

<form class="toolbar" method="GET" action="{{ route('petugas.lahan.index') }}">
  <select name="blok_id">
    <option value="">Semua blok</option>
    @foreach ($blok as $b)
      <option value="{{ $b->id }}" @selected(request('blok_id') == $b->id)>{{ $b->nama_blok }}</option>
    @endforeach
  </select>
  <select name="status">
    <option value="kosong" @selected(request('status', 'kosong') === 'kosong')>Kosong</option>
    <option value="dipesan" @selected(request('status') === 'dipesan')>Dipesan</option>
    <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
  </select>
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
</form>

<div class="card">
  @if ($lahan->isEmpty())
    <div class="empty">Tidak ada lahan pada saringan ini.</div>
  @else
    <table>
      <thead>
        <tr><th>Lahan</th><th>Blok</th><th>Jenis Blok</th><th>Status</th></tr>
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
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $lahan->links() }}
  @endif
</div>
@endsection
