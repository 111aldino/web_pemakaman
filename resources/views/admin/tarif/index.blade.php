@extends('layouts.app')

@section('title', 'Tarif Retribusi')
@section('page-title', 'Tarif Retribusi')

@section('content')
<div class="page-head">
  <div>
    <h2>Tarif Retribusi</h2>
    <p>Nominal disalin ke tagihan saat diterbitkan, sehingga perubahan tarif tidak memengaruhi tagihan yang sudah ada.</p>
  </div>
  <a class="btn btn-primary" href="{{ route('admin.tarif.create') }}">+ Tambah Tarif</a>
</div>

<div class="card">
  @if ($tarif->isEmpty())
    <div class="empty">Belum ada tarif. Verifikasi pendaftaran akan ditahan sampai tarif tahun berjalan ditetapkan.</div>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Tahun</th><th>Jenis Blok</th><th>Nominal</th><th>Jatuh Tempo</th><th style="text-align:right">Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($tarif as $t)
            <tr>
              <td class="num">{{ $t->tahun }}</td>
              <td>@if ($t->jenis_blok === 'khusus')<span class="pill brass">Khusus</span>@else<span class="pill done">Umum</span>@endif</td>
              <td class="num">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
              <td>{{ $t->jatuh_tempo->translatedFormat('j F Y') }}</td>
              <td style="text-align:right;white-space:nowrap">
                <a class="btn btn-ghost btn-sm" href="{{ route('admin.tarif.edit', $t) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.tarif.destroy', $t) }}" style="display:inline" onsubmit="return confirm('Hapus tarif ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $tarif->links() }}
  @endif
</div>
@endsection
