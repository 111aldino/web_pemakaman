@extends('layouts.public')

@section('title', 'Pencarian Makam — SIMAKAM')

@section('content')
<section>
  <div class="wrap" style="max-width:820px">
    <div class="sec-head">
      <h2>Pencarian makam</h2>
      <p>Masukkan nama jenazah untuk menemukan blok dan nomor lahannya. Demi privasi keluarga, data ahli waris tidak ditampilkan di halaman ini.</p>
    </div>

    <form method="GET" action="{{ route('cari-makam') }}" style="display:flex;gap:10px;margin-bottom:28px">
      <input type="text" name="q" value="{{ $keyword }}" placeholder="Nama jenazah, misalnya: Budi Santoso"
             style="flex:1;font-family:inherit;font-size:15px;padding:13px 16px;border:1px solid var(--line);border-radius:11px;background:#fff;outline:none;color:var(--ink)">
      <button type="submit" class="btn btn-pine">Cari</button>
    </form>

    @if ($keyword !== '')
      @if ($hasil->isEmpty())
        <div style="background:var(--paper);border:1px solid var(--line);border-radius:14px;padding:28px;text-align:center;color:var(--ink-2)">
          Tidak ditemukan makam dengan nama “{{ $keyword }}”. Periksa kembali ejaan nama, atau hubungi petugas di kantor UPTD.
        </div>
      @else
        <div class="tarif">
          <table>
            <thead><tr><th>Nama Jenazah</th><th>Tanggal Dimakamkan</th><th>Blok</th><th>Nomor Lahan</th></tr></thead>
            <tbody>
              @foreach ($hasil as $jenazah)
                <tr>
                  <td>{{ $jenazah->nama }}</td>
                  <td>{{ $jenazah->tanggal_dimakamkan->translatedFormat('j F Y') }}</td>
                  <td>{{ $jenazah->lahanMakam?->blok->nama_blok ?? '-' }}</td>
                  <td class="rp" style="text-align:left">{{ $jenazah->lahanMakam?->nomor_lahan ?? '-' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <p style="font-size:13px;color:var(--ink-3);margin-top:14px">Menampilkan {{ $hasil->count() }} hasil untuk “{{ $keyword }}”.</p>
      @endif
    @endif
  </div>
</section>
@endsection
