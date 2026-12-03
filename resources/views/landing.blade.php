@extends('layouts.public')

@section('title', 'SIMAKAM — Sistem Informasi Pemakaman Kota Palembang')

@section('content')

{{-- ===== Hero ===== --}}
<div class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="kicker">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
        UPTD Pemakaman · Kota Palembang
      </span>
      <h1>Peristirahatan terakhir yang terawat, <em>terdata rapi</em>, dan mudah diakses keluarga.</h1>
      <p class="lead">SIMAKAM membantu keluarga mengurus pendaftaran pemakaman, memeriksa ketersediaan lahan, dan memantau retribusi. Keluarga bisa mendaftar sendiri, atau dibantu petugas lewat telepon dan di kantor.</p>
      <div class="hero-cta">
        <a class="btn btn-pine" href="#ketersediaan">Cek Ketersediaan Lahan</a>
        <a class="btn btn-ghost" href="#prosedur">Lihat Prosedur</a>
      </div>
      <div class="hero-note">
        <span><b>24 jam</b> layanan darurat</span>
        <span><b>Hari yang sama</b> verifikasi berkas</span>
        <span><b>Dibantu petugas</b> bagi yang kesulitan daring</span>
      </div>
    </div>
    <div class="hero-art" aria-hidden="true">
      <svg viewBox="0 0 560 420">
        <rect width="560" height="420" fill="#EAF1E7"/>
        <circle cx="418" cy="108" r="52" fill="#E8D9AE"/>
        <circle cx="418" cy="108" r="78" fill="#E8D9AE" opacity=".28"/>
        <path d="M0 210 Q140 150 280 196 T560 180 V420 H0 Z" fill="#BCD2B4"/>
        <path d="M0 262 Q160 210 320 250 T560 238 V420 H0 Z" fill="#8FB08A"/>
        <path d="M0 320 Q180 278 340 308 T560 300 V420 H0 Z" fill="#4E7263"/>
        <path d="M262 420 Q286 360 300 318 Q310 288 306 262" stroke="#E9E4D2" stroke-width="13" fill="none" stroke-linecap="round"/>
        <g fill="#2C4F43">
          <path d="M96 300 l14-34 14 34 z"/><rect x="108" y="300" width="4" height="12"/>
          <path d="M140 314 l11-27 11 27 z"/><rect x="149" y="314" width="3.4" height="10"/>
          <path d="M452 296 l13-32 13 32 z"/><rect x="463" y="296" width="4" height="12"/>
          <path d="M486 310 l10-24 10 24 z"/><rect x="494" y="310" width="3.2" height="9"/>
        </g>
        <g fill="#E9E4D2">
          <rect x="196" y="330" width="15" height="20" rx="6"/>
          <rect x="226" y="342" width="13" height="17" rx="5"/>
          <rect x="352" y="336" width="14" height="19" rx="6"/>
          <rect x="380" y="348" width="12" height="16" rx="5"/>
          <rect x="168" y="350" width="12" height="15" rx="5"/>
        </g>
        <g stroke="#2C4F43" stroke-width="2" fill="none" stroke-linecap="round">
          <path d="M120 96 q6-6 12 0 q6-6 12 0"/>
          <path d="M160 118 q5-5 10 0 q5-5 10 0"/>
        </g>
      </svg>
    </div>
  </div>
</div>

{{-- ===== Stats (data langsung dari basis data) ===== --}}
<div class="stats">
  <div class="wrap stats-in">
    <div class="stat"><div class="n">{{ number_format($totalLahan, 0, ',', '.') }}</div><div class="t">Total lahan makam</div></div>
    <div class="stat"><div class="n">{{ number_format($kosong, 0, ',', '.') }}</div><div class="t">Lahan masih tersedia</div></div>
    <div class="stat"><div class="n">{{ number_format($totalJenazah, 0, ',', '.') }}</div><div class="t">Jenazah terdaftar</div></div>
    <div class="stat"><div class="n">24 jam</div><div class="t">Layanan pemakaman darurat</div></div>
  </div>
</div>

{{-- ===== Layanan ===== --}}
<section id="layanan">
  <div class="wrap">
    <div class="sec-head">
      <h2>Layanan untuk keluarga</h2>
      <p>Empat layanan utama yang bisa diurus dari rumah, tanpa harus datang berkali-kali ke kantor UPTD.</p>
    </div>

    <div class="svc">
      <div class="svc-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></div>
      <div>
        <h3>Pendaftaran Pemakaman</h3>
        <p>Daftarkan pemakaman keluarga melalui petugas — secara daring, lewat telepon, atau di kantor. Lahan langsung ditahan atas nama keluarga dan verifikasi berkas dilakukan pada hari yang sama.</p>
      </div>
      <a class="more" href="{{ route('login') }}">Masuk untuk mendaftar</a>
    </div>

    <div class="svc">
      <div class="svc-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
      <div>
        <h3>Cek Ketersediaan Lahan</h3>
        <p>Lihat lahan yang masih kosong di setiap blok beserta denahnya, sebelum keluarga memutuskan lokasi pemakaman.</p>
      </div>
      <a class="more" href="#ketersediaan">Lihat denah</a>
    </div>

    <div class="svc">
      <div class="svc-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg></div>
      <div>
        <h3>Retribusi Tahunan</h3>
        <p>Setiap lahan terisi dikenai retribusi tahunan sesuai jenis blok. Pembayaran dicatat oleh petugas dan statusnya dapat dipantau keluarga melalui akun ahli waris.</p>
      </div>
      <a class="more" href="#tarif">Cek tarif</a>
    </div>

    <div class="svc">
      <div class="svc-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></div>
      <div>
        <h3>Pencarian Makam</h3>
        <p>Cari lokasi makam keluarga berdasarkan nama jenazah. Hasil pencarian menunjukkan blok dan nomor lahan; data ahli waris tidak ditampilkan ke publik.</p>
      </div>
      <a class="more" href="{{ route('cari-makam') }}">Cari makam</a>
    </div>
  </div>
</section>

{{-- ===== Prosedur (sesuai proses bisnis proposal) ===== --}}
<section id="prosedur" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head">
      <h2>Prosedur pemakaman</h2>
      <p>Empat langkah dari pendaftaran sampai pemakaman selesai dicatat. Untuk keadaan darurat, petugas siaga 24 jam.</p>
    </div>
    <div class="steps">
      <div class="step">
        <div class="no">1</div>
        <h3>Daftar &amp; lahan ditahan</h3>
        <p>Petugas mencatat data jenazah dan ahli waris, lalu lahan kosong yang dipilih langsung ditahan (berstatus dipesan) agar tidak diambil pihak lain.</p>
      </div>
      <div class="step">
        <div class="no">2</div>
        <h3>Verifikasi Admin</h3>
        <p>Admin memeriksa pendaftaran. Bila disetujui, lahan berubah menjadi terisi; bila ditolak, lahan kembali kosong dan keluarga memilih lahan lain.</p>
      </div>
      <div class="step">
        <div class="no">3</div>
        <h3>Pemakaman dilaksanakan</h3>
        <p>Pemakaman dilaksanakan sesuai jadwal yang disepakati keluarga. Data jenazah terhubung tetap dengan lahan yang ditempati.</p>
      </div>
      <div class="step">
        <div class="no">4</div>
        <h3>Retribusi &amp; pencatatan</h3>
        <p>Retribusi tahun berjalan diterbitkan otomatis sesuai tarif jenis blok. Pembayaran dicatat petugas; keluarga dapat memantau statusnya kapan pun.</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== Ketersediaan ===== --}}
<section id="ketersediaan" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head">
      <h2>Ketersediaan lahan per blok</h2>
      <p>Data diperbarui langsung dari sistem setiap ada pendaftaran baru.</p>
    </div>
    <div class="avail-grid">
      <div>
        @foreach ($blokStats as $blok)
          <div class="blok">
            <span class="tag">{{ $blok['nama'] }}</span>
            <div class="track"><div class="fill {{ $blok['persen'] >= 90 ? 'hot' : ($blok['persen'] >= 80 ? 'mid' : '') }}" style="width:{{ $blok['persen'] }}%"></div></div>
            <span class="pct"><b>{{ number_format($blok['terisi'], 0, ',', '.') }}</b>/{{ number_format($blok['total'], 0, ',', '.') }} · {{ $blok['persen'] }}% terisi</span>
          </div>
        @endforeach

        @if ($blokDenahList->isNotEmpty())
          <div class="denah">
            <h4>Denah petak per blok</h4>
            <p>Setiap petak adalah satu lahan. Keluarga memilih petak yang masih kosong, bukan sekadar blok. Pilih blok untuk melihat denahnya.</p>
            <div class="denah-tabs" role="tablist">
              @foreach ($blokDenahList as $blok)
                <button type="button" role="tab" class="denah-tab {{ $blok->id === $blokDenahAktifId ? 'active' : '' }}" data-denah-tab="{{ $blok->id }}">
                  {{ $blok->nama_blok }} <small>({{ $blok->lahanMakam->where('status', 'kosong')->count() }} kosong)</small>
                </button>
              @endforeach
            </div>
            @foreach ($blokDenahList as $blok)
              <div class="denah-panel {{ $blok->id === $blokDenahAktifId ? 'active' : '' }}" data-denah-panel="{{ $blok->id }}">
                <div class="grid">
                  @foreach ($blok->lahanMakam->take(120) as $lahan)
                    <div class="cell {{ $lahan->status === 'terisi' ? 'isi' : ($lahan->status === 'dipesan' ? 'pesan' : '') }}" title="{{ $lahan->label() }} — {{ $lahan->status }}"></div>
                  @endforeach
                </div>
                @if ($blok->lahanMakam->count() > 120)
                  <p class="denah-note">Menampilkan 120 petak pertama dari {{ number_format($blok->lahanMakam->count(), 0, ',', '.') }} lahan di {{ $blok->nama_blok }}.</p>
                @endif
              </div>
            @endforeach
            <div class="legend">
              <span><i style="background:#2C4F43"></i>Terisi</span>
              <span><i style="background:#E3C98F"></i>Dipesan</span>
              <span><i style="background:#fff;border:1px solid #C9D6C6"></i>Kosong</span>
            </div>
          </div>
          <script>
            document.querySelectorAll('[data-denah-tab]').forEach(function (tab) {
              tab.addEventListener('click', function () {
                document.querySelectorAll('[data-denah-tab]').forEach(function (t) { t.classList.remove('active'); });
                document.querySelectorAll('[data-denah-panel]').forEach(function (p) { p.classList.remove('active'); });
                tab.classList.add('active');
                document.querySelector('[data-denah-panel="' + tab.dataset.denahTab + '"]').classList.add('active');
              });
            });
          </script>
        @endif
      </div>
      <div class="avail-note">
        <h3>Masih tersedia</h3>
        <div class="big">{{ number_format($kosong, 0, ',', '.') }} <small>lahan kosong</small></div>
        <p style="margin-top:10px">Dari total {{ number_format($totalLahan, 0, ',', '.') }} lahan di {{ $blokStats->count() }} blok TPU Kamboja. Ketersediaan berubah setiap hari — daftar lebih awal untuk mengamankan lahan di blok pilihan keluarga.</p>
        <a class="btn btn-pine btn-sm" href="{{ route('login') }}">Daftarkan Pemakaman</a>
      </div>
    </div>
  </div>
</section>

{{-- ===== Tarif ===== --}}
<section id="tarif" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head">
      <h2>Tarif retribusi {{ $tahun }}</h2>
      <p>Retribusi tahunan dibedakan menurut jenis blok, mengacu pada Peraturan Daerah Kota Palembang Nomor 12 Tahun 2015 tentang Retribusi Pelayanan Pemakaman dan Pengabuan Mayat. Nominal pada sistem ini adalah asumsi rancangan untuk keperluan studi kasus.</p>
    </div>
    <div class="tarif">
      <table>
        <thead><tr><th>Jenis Blok</th><th>Keterangan</th><th>Jatuh Tempo</th><th style="text-align:right">Tarif per Tahun</th></tr></thead>
        <tbody>
          <tr>
            <td>Blok Umum<small>Lahan makam standar</small></td>
            <td>Per lahan per tahun</td>
            <td>{{ $tarifUmum?->jatuh_tempo->translatedFormat('j F Y') ?? '-' }}</td>
            <td class="rp">{{ $tarifUmum ? 'Rp '.number_format($tarifUmum->nominal, 0, ',', '.') : 'Belum ditetapkan' }}</td>
          </tr>
          <tr>
            <td>Blok Khusus<small>Lahan makam dengan lokasi khusus</small></td>
            <td>Per lahan per tahun</td>
            <td>{{ $tarifKhusus?->jatuh_tempo->translatedFormat('j F Y') ?? '-' }}</td>
            <td class="rp">{{ $tarifKhusus ? 'Rp '.number_format($tarifKhusus->nominal, 0, ',', '.') : 'Belum ditetapkan' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

{{-- ===== CTA ===== --}}
<div class="wrap">
  <div class="cta">
    <div>
      <h2>Butuh bantuan mengurus pemakaman?</h2>
      <p>Petugas kami siaga setiap hari, termasuk malam hari untuk keadaan darurat. Tidak bisa mengisi formulir daring? Petugas kami yang akan mengisikan untuk Anda.</p>
    </div>
    <div class="acts">
      <a class="btn btn-light" href="#">Hubungi via WhatsApp</a>
      <a class="btn btn-outline" href="#">Telepon (0711) 000-000</a>
    </div>
  </div>
</div>

@endsection
