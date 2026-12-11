@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas')

@section('content')
<div class="grid">
  <a class="kpi" href="{{ route('petugas.lahan.index') }}">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:var(--green-bg);color:var(--green)">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
      </div>
      <span class="delta up">Tersedia</span>
    </div>
    <div class="val">{{ number_format($kosong, 0, ',', '.') }}</div>
    <div class="lbl">Lahan Kosong</div>
    <div class="sub">Siap dipilih untuk pendaftaran baru</div>
  </a>

  <a class="kpi" href="{{ route('petugas.pendaftaran.index', ['status' => 'menunggu']) }}">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:var(--amber-bg);color:var(--amber)">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
      </div>
      <span class="delta warn">{{ $menunggu }} menunggu</span>
    </div>
    <div class="val">{{ number_format($dipesan, 0, ',', '.') }}</div>
    <div class="lbl">Lahan Dipesan</div>
    <div class="sub">Menunggu persetujuan verifikasi Admin</div>
  </a>

  <a class="kpi" href="{{ route('petugas.retribusi.index', ['status' => 'tunggakan']) }}">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:var(--red-bg);color:var(--red)">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
      </div>
      <span class="delta down">{{ number_format($tunggakan, 0, ',', '.') }} tunggakan</span>
    </div>
    <div class="val">{{ number_format($belumLunas, 0, ',', '.') }}</div>
    <div class="lbl">Retribusi Belum Lunas</div>
    <div class="sub">Klik untuk mencatat pembayaran dari keluarga</div>
  </a>

  <a class="kpi" href="{{ route('petugas.pendaftaran.create') }}" style="background:linear-gradient(145deg, var(--primary), var(--primary-2));color:#fff;border-color:var(--primary)">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:rgba(255,255,255,.14);color:#6EE7B7">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      </div>
    </div>
    <div class="val" style="font-family:'Lora',serif;font-size:19px;color:#fff;margin-top:16px">Pendaftaran Baru</div>
    <div class="lbl" style="color:#D6E5DD">Catat jenazah, ahli waris &amp; lahan</div>
    <div class="sub" style="color:#DFC086;font-weight:600">Buka formulir pendaftaran &rarr;</div>
  </a>

  <div class="card span8">
    <div class="card-h">
      <div>
        <h3>Pendaftaran Terakhir Saya</h3>
        <p>Pendaftaran pemakaman yang Anda catat baru-baru ini</p>
      </div>
      <a class="link" href="{{ route('petugas.pendaftaran.index') }}">Lihat semua &rarr;</a>
    </div>
    @if ($pendaftaranSaya->isEmpty())
      <div class="empty">Belum ada pendaftaran yang Anda catat.</div>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Nama Jenazah</th><th>Lahan</th><th>Tanggal Daftar</th><th>Status</th><th style="text-align:right">Aksi</th></tr>
          </thead>
          <tbody>
            @foreach ($pendaftaranSaya as $p)
              <tr>
                <td><span class="name">{{ $p->nama }}</span></td>
                <td><span class="code">{{ $p->labelLahan() }}</span></td>
                <td>{{ $p->created_at->translatedFormat('j M Y') }}</td>
                <td>
                  @if ($p->status_pendaftaran === 'menunggu')<span class="pill wait">Menunggu</span>
                  @elseif ($p->status_pendaftaran === 'disetujui')<span class="pill ok">Disetujui</span>
                  @else<span class="pill bad">Ditolak</span>@endif
                </td>
                <td style="text-align:right">
                  @can('update', $p)
                    <a class="btn btn-ghost btn-sm" href="{{ route('petugas.pendaftaran.edit', $p) }}">Ubah</a>
                  @else
                    <span style="font-size:12px;color:var(--muted-fg)">—</span>
                  @endcan
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <div class="card span4">
    <div class="card-h">
      <div>
        <h3>Retribusi Prioritas</h3>
        <p>Tagihan jatuh tempo terdekat</p>
      </div>
      <a class="link" href="{{ route('petugas.retribusi.index', ['status' => 'belum']) }}">Semua &rarr;</a>
    </div>
    @if ($tunggakanTerbaru->isEmpty())
      <div class="empty" style="padding:22px">Semua retribusi sudah lunas.</div>
    @else
      @foreach ($tunggakanTerbaru as $r)
        <div class="due">
          <div>
            <b>{{ $r->lahanMakam->jenazah?->nama ?? '-' }}</b>
            <span><span class="num">{{ $r->lahanMakam->label() }}</span> &middot; {{ $r->tahun }} &middot; JT {{ $r->jatuh_tempo->translatedFormat('j M Y') }}</span>
          </div>
          <div style="text-align:right">
            <span class="amt" style="display:block">Rp {{ number_format($r->nominal, 0, ',', '.') }}</span>
            <a href="{{ route('petugas.retribusi.index', ['q' => $r->lahanMakam->nomor_lahan, 'status' => 'belum']) }}" style="font-size:11.5px;color:var(--accent);font-weight:600;text-decoration:none">Catat bayar &rarr;</a>
          </div>
        </div>
      @endforeach
    @endif
  </div>
</div>
@endsection
