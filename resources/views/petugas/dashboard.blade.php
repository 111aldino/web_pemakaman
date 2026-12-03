@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid">

  <div class="kpi">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:#DCFCE7;color:#166534">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
      </div>
    </div>
    <div class="val">{{ number_format($kosong, 0, ',', '.') }}</div>
    <div class="lbl">Lahan Kosong</div>
    <div class="sub">Siap dipilih untuk pendaftaran baru</div>
  </div>

  <div class="kpi">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:#FEF3C7;color:#92400E">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
      </div>
    </div>
    <div class="val">{{ number_format($dipesan, 0, ',', '.') }}</div>
    <div class="lbl">Lahan Dipesan</div>
    <div class="sub">{{ $menunggu }} pendaftaran menunggu verifikasi</div>
  </div>

  <div class="kpi">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:#E0F2FE;color:#0369A1">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
      </div>
    </div>
    <div class="val">{{ number_format($belumLunas, 0, ',', '.') }}</div>
    <div class="lbl">Retribusi Belum Lunas</div>
    <div class="sub">{{ number_format($tunggakan, 0, ',', '.') }} di antaranya tunggakan</div>
  </div>

  <div class="kpi">
    <div class="kpi-top">
      <div class="kpi-ic" style="background:#E8ECF1;color:#334155">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      </div>
    </div>
    <div class="val" style="font-size:17px;margin-top:18px">Pendaftaran Baru</div>
    <div class="lbl">Catat jenazah, ahli waris, dan lahan</div>
    <div class="sub"><a href="{{ route('petugas.pendaftaran.create') }}" style="color:var(--accent);font-weight:600;text-decoration:none">Buka formulir pendaftaran</a></div>
  </div>

  <div class="card span8">
    <div class="card-h">
      <div>
        <h3>Pendaftaran Terakhir Saya</h3>
        <p>Pendaftaran yang Anda catat</p>
      </div>
      <a class="link" href="{{ route('petugas.pendaftaran.index') }}">Lihat semua</a>
    </div>
    @if ($pendaftaranSaya->isEmpty())
      <div class="empty">Belum ada pendaftaran yang Anda catat.</div>
    @else
      <table>
        <thead>
          <tr><th>Nama Jenazah</th><th>Lahan</th><th>Tanggal Daftar</th><th>Status</th></tr>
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
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  <div class="card span4">
    <div class="card-h">
      <div>
        <h3>Aksi Cepat</h3>
        <p>Tugas yang paling sering dilakukan</p>
      </div>
    </div>
    <div style="display:flex;flex-direction:column;gap:10px">
      <a class="btn btn-primary" href="{{ route('petugas.pendaftaran.create') }}" style="justify-content:center">Pendaftaran Pemakaman Baru</a>
      <a class="btn btn-ghost" href="{{ route('petugas.lahan.index') }}" style="justify-content:center">Lihat Lahan Kosong</a>
      <a class="btn btn-ghost" href="{{ route('petugas.retribusi.index', ['status' => 'belum']) }}" style="justify-content:center">Catat Pembayaran Retribusi</a>
      <a class="btn btn-ghost" href="{{ route('petugas.jenazah.index') }}" style="justify-content:center">Cari Data Jenazah</a>
    </div>
  </div>

</div>
@endsection
