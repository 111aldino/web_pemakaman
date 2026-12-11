@extends('layouts.app')

@section('title', 'Detail Pendaftaran')
@section('page-title', 'Detail Pendaftaran')

@section('content')
<div class="page-head">
  <div>
    <h2>{{ $jenazah->nama }}</h2>
    <p>Pendaftaran dicatat {{ $jenazah->created_at->translatedFormat('j F Y, H:i') }} oleh {{ $jenazah->pencatat->nama }}.</p>
  </div>
  <a class="btn btn-ghost" href="{{ route('admin.verifikasi.index') }}">&larr; Kembali</a>
</div>

<div class="grid">
  <div class="card span8">
    <div class="card-h">
      <div><h3>Data Pendaftaran</h3></div>
      @if ($jenazah->status_pendaftaran === 'menunggu')<span class="pill wait">Menunggu verifikasi</span>
      @elseif ($jenazah->status_pendaftaran === 'disetujui')<span class="pill ok">Disetujui</span>
      @else<span class="pill bad">Ditolak</span>@endif
    </div>
    <dl class="dl">
      <dt>Nama jenazah</dt><dd><strong>{{ $jenazah->nama }}</strong></dd>
      <dt>Tanggal wafat</dt><dd>{{ $jenazah->tanggal_wafat->translatedFormat('j F Y') }}</dd>
      <dt>Tanggal dimakamkan</dt><dd>{{ $jenazah->tanggal_dimakamkan->translatedFormat('j F Y') }}</dd>
      <dt>Lahan</dt><dd><span class="code">{{ $jenazah->labelLahan() }}</span> ({{ ucfirst($jenazah->lahanMakam?->blok->jenis ?? '-') }})</dd>
      <dt>Dicatat oleh</dt><dd>{{ $jenazah->pencatat->nama }}</dd>
      <dt>Diverifikasi oleh</dt><dd>{{ $jenazah->pemverifikasi?->nama ?? '-' }}</dd>
      @if ($jenazah->alasan_penolakan)
        <dt>Catatan / alasan</dt><dd style="color:var(--red)">{{ $jenazah->alasan_penolakan }}</dd>
      @endif
    </dl>

    <div class="card-h" style="margin-top:22px"><div><h3>Daftar Ahli Waris</h3></div></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Nama</th><th>Nomor HP</th><th>Alamat</th><th>Akun Keluarga</th></tr></thead>
        <tbody>
          @foreach ($jenazah->ahliWaris as $w)
            <tr>
              <td><span class="name">{{ $w->nama }}</span></td>
              <td class="num">{{ $w->no_hp }}</td>
              <td>{{ $w->alamat }}</td>
              <td>{{ $w->user?->email ?? '—' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="card span4">
    <div class="card-h"><div><h3>Keputusan Verifikasi</h3></div></div>

    @if ($jenazah->status_pendaftaran === 'menunggu')
      @can('verify', $jenazah)
        <form method="POST" action="{{ route('admin.verifikasi.setujui', $jenazah) }}" onsubmit="return confirm('Setujui pendaftaran ini? Lahan menjadi terisi dan retribusi tahun berjalan diterbitkan.')">
          @csrf
          <button type="submit" class="btn btn-green" style="width:100%;margin-bottom:16px">Setujui Pendaftaran</button>
        </form>

        <form method="POST" action="{{ route('admin.verifikasi.tolak', $jenazah) }}">
          @csrf
          <div class="field" style="margin-bottom:10px">
            <label for="alasan">Alasan penolakan</label>
            <textarea id="alasan" name="alasan" rows="3" required placeholder="Tulis alasan penolakan...">{{ old('alasan') }}</textarea>
            @error('alasan')<div class="err">{{ $message }}</div>@enderror
          </div>
          <button type="submit" class="btn btn-red" style="width:100%">Tolak Pendaftaran</button>
        </form>
        <p style="font-size:12px;color:var(--muted-fg);margin-top:12px">Penolakan otomatis mengembalikan lahan ke status kosong agar dapat digunakan pendaftar lain.</p>
      @else
        <div class="alert alert-error" style="margin:0">
          <div class="alert-body">Anda tidak dapat memverifikasi pendaftaran yang Anda ajukan sendiri (prinsip <em>four-eyes</em>). Minta Admin lain untuk memeriksanya.</div>
        </div>
      @endcan
    @elseif ($jenazah->status_pendaftaran === 'disetujui')
      <p style="font-size:13px;color:var(--muted-fg);margin-bottom:14px">Pendaftaran sudah disetujui. Pembatalan hanya diizinkan bila belum ada retribusi yang lunas.</p>
      @can('verify', $jenazah)
        <form method="POST" action="{{ route('admin.verifikasi.batalkan', $jenazah) }}">
          @csrf
          <div class="field" style="margin-bottom:10px">
            <label for="alasan">Alasan pembatalan</label>
            <textarea id="alasan" name="alasan" rows="3" required placeholder="Tulis alasan pembatalan...">{{ old('alasan') }}</textarea>
            @error('alasan')<div class="err">{{ $message }}</div>@enderror
          </div>
          <button type="submit" class="btn btn-red" style="width:100%">Batalkan Pendaftaran</button>
        </form>
      @endcan
    @else
      <p style="font-size:13px;color:var(--muted-fg)">Pendaftaran ini sudah berstatus ditolak/dibatalkan. Lahan telah kembali kosong.</p>
    @endif
  </div>
</div>
@endsection
