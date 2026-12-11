@extends('layouts.public')

@section('title', 'Pencarian Makam — SIMAKAM')

@section('content')
<section>
  <div class="wrap" style="max-width:880px">
    <div class="sec-head" style="margin-bottom:24px">
      <span class="sec-kicker">Direktori Makam Publik</span>
      <h2>Pencarian lokasi makam</h2>
      <p>Cari lokasi makam keluarga di TPU Kamboja berdasarkan nama jenazah atau saring berdasarkan blok makam.</p>
    </div>

    <div class="privacy-banner">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <span><strong>Privasi keluarga terjaga:</strong> Hasil pencarian publik hanya menampilkan nama jenazah, tanggal dimakamkan, blok, dan nomor lahan. Data pribadi ahli waris tidak ditampilkan.</span>
    </div>

    <div class="search-bar-card">
      <form method="GET" action="{{ route('cari-makam') }}" class="search-bar-form">
        <input type="text" name="q" value="{{ $keyword }}" placeholder="Masukkan nama jenazah, misalnya: Budi Santoso" autofocus>
        <select name="blok_id" aria-label="Saring berdasarkan blok">
          <option value="">Semua blok</option>
          @foreach ($blokList as $b)
            <option value="{{ $b->id }}" @selected((string) $blokId === (string) $b->id)>{{ $b->nama_blok }} ({{ ucfirst($b->jenis) }})</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-pine">Cari Makam</button>
        @if ($keyword !== '' || ! empty($blokId))
          <a href="{{ route('cari-makam') }}" class="btn btn-soft">Reset</a>
        @endif
      </form>
    </div>

    @if ($hasil !== null)
      @if ($hasil->isEmpty())
        <div style="background:var(--paper);border:1px solid var(--line);border-radius:16px;padding:36px 24px;text-align:center;color:var(--ink-2)">
          <p style="font-size:16px;font-weight:600;color:var(--pine);margin-bottom:6px">Data makam tidak ditemukan</p>
          <p style="font-size:14px">Tidak ditemukan makam yang cocok{{ $keyword !== '' ? ' untuk kata kunci "'.$keyword.'"' : '' }}. Periksa kembali ejaan nama atau hubungi petugas di kantor UPTD Pemakaman.</p>
        </div>
      @else
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:12px;font-size:13.5px;color:var(--ink-2)">
          <span>Ditemukan <strong style="color:var(--pine)">{{ number_format($hasil->total(), 0, ',', '.') }}</strong> makam{{ $keyword !== '' ? ' untuk "'.$keyword.'"' : '' }}.</span>
        </div>

        <div class="tarif">
          <table>
            <thead>
              <tr>
                <th>Nama Jenazah</th>
                <th>Tanggal Dimakamkan</th>
                <th>Blok</th>
                <th>Nomor Lahan</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($hasil as $jenazah)
                <tr>
                  <td><strong style="color:var(--pine)">{{ $jenazah->nama }}</strong></td>
                  <td>{{ $jenazah->tanggal_dimakamkan->translatedFormat('j F Y') }}</td>
                  <td>
                    {{ $jenazah->lahanMakam?->blok->nama_blok ?? '-' }}
                    @if ($jenazah->lahanMakam?->blok)
                      <span class="pub-badge {{ $jenazah->lahanMakam->blok->jenis }}" style="margin-left:6px">{{ ucfirst($jenazah->lahanMakam->blok->jenis) }}</span>
                    @endif
                  </td>
                  <td>
                    <span class="pub-code">{{ $jenazah->lahanMakam?->nomor_lahan ?? '-' }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{ $hasil->links() }}
      @endif
    @else
      <div style="background:var(--paper);border:1px solid var(--line);border-radius:16px;padding:32px 24px;text-align:center;color:var(--ink-2)">
        <p style="font-size:14.5px">Ketik sebagian atau seluruh nama jenazah (contoh: <strong>Budi Santoso</strong> atau <strong>Siti Aminah</strong>), atau pilih blok makam untuk melihat daftar lokasi.</p>
      </div>
    @endif
  </div>
</section>
@endsection
