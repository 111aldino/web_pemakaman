@extends('layouts.public')

@section('title', 'SIMAKAM — Sistem Informasi Pemakaman Kota Palembang')

@section('content')

{{-- ===== Hero ===== --}}
<div class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="kicker">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
        UPTD Pemakaman &middot; TPU Kamboja, Kota Palembang
      </span>
      <h1>Peristirahatan terakhir yang terawat, <em>terdata rapi</em>, dan mudah diakses keluarga.</h1>
      <p class="lead">SIMAKAM membantu keluarga memeriksa ketersediaan lahan secara langsung, menemukan lokasi makam, mengurus pendaftaran pemakaman, serta memantau status retribusi tahunan.</p>

      <form class="hero-search" method="GET" action="{{ route('cari-makam') }}" role="search" aria-label="Pencarian cepat lokasi makam">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" name="q" placeholder="Cari lokasi makam berdasarkan nama jenazah..." aria-label="Nama jenazah">
        <button type="submit" class="btn btn-pine btn-sm">Cari Makam</button>
      </form>

      <div class="hero-cta">
        <a class="btn btn-pine" href="#ketersediaan">Cek Ketersediaan Lahan</a>
        <a class="btn btn-ghost" href="#prosedur">Lihat Prosedur</a>
      </div>

      <div class="hero-note">
        <span><b>24 jam</b> layanan darurat</span>
        <span><b>Hari yang sama</b> verifikasi berkas</span>
        <span><b>Dibantu petugas</b> bila kesulitan daring</span>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-card">
        <div class="hero-art" aria-hidden="true">
          <svg viewBox="0 0 560 390">
            <rect width="560" height="390" fill="#E7EFE5"/>
            <circle cx="422" cy="96" r="50" fill="#E9D6A4"/>
            <circle cx="422" cy="96" r="78" fill="#E9D6A4" opacity=".26"/>
            <path d="M0 192 Q140 138 280 180 T560 164 V390 H0 Z" fill="#B7CEB0"/>
            <path d="M0 242 Q160 194 320 232 T560 218 V390 H0 Z" fill="#82A77F"/>
            <path d="M0 298 Q180 256 340 286 T560 278 V390 H0 Z" fill="#3D6557"/>
            <path d="M262 390 Q286 334 300 296 Q310 268 306 242" stroke="#EFEAE0" stroke-width="13" fill="none" stroke-linecap="round"/>
            <g fill="#1F4337">
              <path d="M96 278 l14-34 14 34 z"/><rect x="108" y="278" width="4" height="12"/>
              <path d="M140 292 l11-27 11 27 z"/><rect x="149" y="292" width="3.4" height="10"/>
              <path d="M452 274 l13-32 13 32 z"/><rect x="463" y="274" width="4" height="12"/>
              <path d="M486 288 l10-24 10 24 z"/><rect x="494" y="288" width="3.2" height="9"/>
            </g>
            <g fill="#F0ECE2">
              <rect x="196" y="308" width="15" height="20" rx="6"/>
              <rect x="226" y="320" width="13" height="17" rx="5"/>
              <rect x="352" y="314" width="14" height="19" rx="6"/>
              <rect x="380" y="326" width="12" height="16" rx="5"/>
              <rect x="168" y="328" width="12" height="15" rx="5"/>
            </g>
            <g stroke="#244D41" stroke-width="2" fill="none" stroke-linecap="round">
              <path d="M118 88 q6-6 12 0 q6-6 12 0"/>
              <path d="M158 110 q5-5 10 0 q5-5 10 0"/>
            </g>
          </svg>
        </div>
        <div class="hero-card-bar">
          <div class="hf-left">
            <span class="hf-dot" aria-hidden="true"></span>
            <div>
              <b>Status Lahan Real-Time</b>
              <small>TPU Kamboja &middot; {{ $blokStats->count() }} Blok Aktif</small>
            </div>
          </div>
          <span class="hf-pill">{{ number_format($kosong, 0, ',', '.') }} Kosong</span>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ===== Stats ===== --}}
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
      <span class="sec-kicker">Layanan Utama</span>
      <h2>Kemudahan layanan pemakaman untuk keluarga</h2>
      <p>Empat layanan utama UPTD Pemakaman Kota Palembang yang transparan, terstruktur, dan dapat dipantau secara daring.</p>
    </div>

    <div class="svc-grid">
      <div class="svc-card">
        <div class="svc-top">
          <div class="svc-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></div>
          <span class="pub-badge umum">Terverifikasi</span>
        </div>
        <h3>Pendaftaran Pemakaman</h3>
        <p>Pendaftaran melalui petugas di kantor atau telepon. Lahan langsung ditahan (status dipesan) agar tidak tertukar dan diverifikasi Admin pada hari yang sama.</p>
        <a class="more" href="{{ route('login') }}">Masuk portal pendaftaran &rarr;</a>
      </div>

      <div class="svc-card">
        <div class="svc-top">
          <div class="svc-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
          <span class="pub-badge umum">Data Live</span>
        </div>
        <h3>Cek Ketersediaan &amp; Denah Lahan</h3>
        <p>Pantau jumlah lahan kosong di setiap blok beserta denah petak interaktif sebelum keluarga menentukan lokasi peristirahatan.</p>
        <a class="more" href="#ketersediaan">Buka denah interaktif &rarr;</a>
      </div>

      <div class="svc-card">
        <div class="svc-top">
          <div class="svc-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg></div>
          <span class="pub-badge khusus">Kuitansi PDF</span>
        </div>
        <h3>Retribusi Tahunan &amp; Kuitansi</h3>
        <p>Tagihan retribusi terbit otomatis sesuai jenis blok. Keluarga dapat memantau status lunas/tunggakan dan mengunduh bukti pembayaran PDF melalui akun ahli waris.</p>
        <a class="more" href="#tarif">Lihat daftar tarif &rarr;</a>
      </div>

      <div class="svc-card">
        <div class="svc-top">
          <div class="svc-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></div>
          <span class="pub-badge umum">Privasi Terjaga</span>
        </div>
        <h3>Pencarian Lokasi Makam</h3>
        <p>Temukan blok dan nomor lahan makam keluarga dengan cepat berdasarkan nama jenazah. Data kontak ahli waris tetap dijaga kerahasiaannya.</p>
        <a class="more" href="{{ route('cari-makam') }}">Mulai pencarian makam &rarr;</a>
      </div>
    </div>
  </div>
</section>

{{-- ===== Prosedur ===== --}}
<section id="prosedur" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-kicker">Alur Layanan</span>
      <h2>Prosedur pemakaman</h2>
      <p>Empat langkah transparan dari pencatatan hingga penerbitan retribusi. Untuk kondisi darurat, petugas lapangan siaga 24 jam.</p>
    </div>
    <div class="steps">
      <div class="step">
        <div class="no">1</div>
        <h3>Daftar &amp; lahan ditahan</h3>
        <p>Petugas mencatat data jenazah dan ahli waris, lalu lahan kosong yang dipilih otomatis dikunci (berstatus dipesan) agar tidak digunakan pihak lain.</p>
      </div>
      <div class="step">
        <div class="no">2</div>
        <h3>Verifikasi Admin</h3>
        <p>Admin memeriksa kelengkapan data secara silang. Bila disetujui, lahan berubah menjadi terisi; bila ditolak, lahan segera kembali tersedia.</p>
      </div>
      <div class="step">
        <div class="no">3</div>
        <h3>Pemakaman dilaksanakan</h3>
        <p>Pemakaman dilaksanakan sesuai jadwal keluarga. Data jenazah terhubung permanen dengan blok dan nomor lahan yang ditempati.</p>
      </div>
      <div class="step">
        <div class="no">4</div>
        <h3>Retribusi &amp; bukti bayar</h3>
        <p>Retribusi tahun berjalan terbit sesuai jenis blok. Pembayaran dicatat petugas dan kuitansi PDF dapat diunduh kapan saja oleh keluarga.</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== Ketersediaan & Denah Interaktif ===== --}}
<section id="ketersediaan" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-kicker">Pemetaan Lahan</span>
      <h2>Ketersediaan lahan per blok</h2>
      <p>Data diperbarui langsung dari basis data SIMAKAM setiap kali pendaftaran atau verifikasi diproses.</p>
    </div>

    <div class="avail-grid">
      <div>
        <div class="blok-card">
          @foreach ($blokStats as $blok)
            <div class="blok">
              <div class="tag-wrap">
                <span class="tag">{{ $blok['nama'] }}</span>
                <span class="subtag">Blok {{ $blok['jenis'] }}</span>
              </div>
              <div class="track">
                <div class="fill {{ $blok['persen'] >= 90 ? 'hot' : ($blok['persen'] >= 80 ? 'mid' : '') }}" style="width:{{ $blok['persen'] }}%"></div>
              </div>
              <span class="pct"><b>{{ number_format($blok['terisi'], 0, ',', '.') }}</b>/{{ number_format($blok['total'], 0, ',', '.') }} &middot; {{ $blok['persen'] }}%</span>
            </div>
          @endforeach
        </div>

        @if ($blokDenahList->isNotEmpty())
          <div class="denah" id="denahInteraktif">
            <div class="denah-head">
              <div>
                <h4>Denah Petak Interaktif</h4>
                <p class="denah-sub">Klik atau arahkan kursor ke petak untuk memeriksa kode lahan dan status ketersediaannya.</p>
              </div>
            </div>

            <div class="denah-tabs" role="tablist">
              @foreach ($blokDenahList as $blok)
                @php $jmlKosongBlok = $blok->lahanMakam->where('status', 'kosong')->count(); @endphp
                <button type="button" role="tab" class="denah-tab {{ $blok->id === $blokDenahAktifId ? 'active' : '' }}" data-denah-tab="{{ $blok->id }}">
                  {{ $blok->nama_blok }} <small>({{ $jmlKosongBlok }} kosong &middot; {{ $blok->jenis }})</small>
                </button>
              @endforeach
            </div>

            <div class="denah-controls">
              <div class="denah-filters" role="group" aria-label="Saring status petak">
                <button type="button" class="df-btn active" data-status-filter="all">Semua</button>
                <button type="button" class="df-btn" data-status-filter="kosong">Kosong</button>
                <button type="button" class="df-btn" data-status-filter="dipesan">Dipesan</button>
                <button type="button" class="df-btn" data-status-filter="terisi">Terisi</button>
              </div>
              <input type="text" class="denah-find" id="denahFindInput" placeholder="Cari no. petak (mis: 01)..." aria-label="Cari nomor petak">
            </div>

            @foreach ($blokDenahList as $blok)
              @php $totalPetak = $blok->lahanMakam->count(); @endphp
              <div class="denah-panel {{ $blok->id === $blokDenahAktifId ? 'active' : '' }}" data-denah-panel="{{ $blok->id }}">
                <div class="grid">
                  @foreach ($blok->lahanMakam as $index => $lahan)
                    @php $extraClass = $index >= 120 ? 'hidden-extra' : ''; @endphp
                    <button
                      type="button"
                      class="cell {{ $lahan->status === 'terisi' ? 'isi' : ($lahan->status === 'dipesan' ? 'pesan' : '') }} {{ $extraClass }}"
                      data-status="{{ $lahan->status }}"
                      data-nomor="{{ $lahan->nomor_lahan }}"
                      data-label="{{ $blok->nama_blok }}-{{ $lahan->nomor_lahan }}"
                      data-jenis="{{ ucfirst($blok->jenis) }}"
                      title="{{ $blok->nama_blok }}-{{ $lahan->nomor_lahan }} ({{ ucfirst($lahan->status) }})"
                      aria-label="{{ $blok->nama_blok }}-{{ $lahan->nomor_lahan }} status {{ $lahan->status }}"
                    ></button>
                  @endforeach
                </div>
                @if ($totalPetak > 120)
                  <div class="denah-foot">
                    <span class="denah-note" data-denah-counter>Menampilkan 120 dari {{ number_format($totalPetak, 0, ',', '.') }} petak di {{ $blok->nama_blok }}.</span>
                    <button type="button" class="btn btn-soft btn-sm" data-toggle-all="{{ $blok->id }}" data-total="{{ $totalPetak }}">Tampilkan semua {{ $totalPetak }} petak</button>
                  </div>
                @endif
              </div>
            @endforeach

            <div class="denah-inspector" id="denahInspector">
              <span>Pilih salah satu petak pada denah di atas untuk melihat detail kode dan statusnya.</span>
              <span class="mono" style="font-size:12px;color:var(--ink-3)">TPU Kamboja</span>
            </div>

            <div class="legend" style="margin-top:14px">
              <span><i style="background:#244D41"></i>Terisi</span>
              <span><i style="background:#E3BE72"></i>Dipesan</span>
              <span><i style="background:#fff;border:1.5px solid #B7CBB5"></i>Kosong (Tersedia)</span>
            </div>
          </div>
        @endif
      </div>

      <div class="avail-note">
        <span class="sec-kicker">Ringkasan Kapasitas</span>
        <h3>Lahan Masih Tersedia</h3>
        <div class="big">{{ number_format($kosong, 0, ',', '.') }} <small>petak kosong</small></div>
        <p style="margin-top:12px">Dari total {{ number_format($totalLahan, 0, ',', '.') }} lahan yang dikelola di {{ $blokStats->count() }} blok TPU Kamboja. Ketersediaan terus diperbarui secara otomatis.</p>

        <div class="avail-breakdown">
          <div class="ab-item">
            <b>{{ number_format($terisi, 0, ',', '.') }}</b>
            <span>Terisi</span>
          </div>
          <div class="ab-item">
            <b>{{ number_format($dipesan, 0, ',', '.') }}</b>
            <span>Dipesan</span>
          </div>
          <div class="ab-item">
            <b>{{ $totalLahan > 0 ? round($kosong / $totalLahan * 100) : 0 }}%</b>
            <span>Sisa Kuota</span>
          </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:9px">
          <a class="btn btn-pine btn-sm" href="{{ route('login') }}">Masuk untuk Pendaftaran</a>
          <a class="btn btn-soft btn-sm" href="{{ route('cari-makam') }}">Cari Lokasi Makam</a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== Tarif ===== --}}
<section id="tarif" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-kicker">Transparansi Biaya</span>
      <h2>Tarif retribusi tahun {{ $tahun }}</h2>
      <p>Retribusi tahunan dibedakan menurut jenis blok mengacu pada Peraturan Daerah Kota Palembang Nomor 12 Tahun 2015 tentang Retribusi Pelayanan Pemakaman dan Pengabuan Mayat.</p>
    </div>
    <div class="tarif">
      <table>
        <thead>
          <tr><th>Jenis Blok</th><th>Keterangan</th><th>Jatuh Tempo</th><th style="text-align:right">Tarif per Tahun</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Blok Umum</strong><small>Lahan makam standar (Blok A, B, C, D)</small></td>
            <td>Per lahan per tahun</td>
            <td>{{ $tarifUmum?->jatuh_tempo->translatedFormat('j F Y') ?? '-' }}</td>
            <td class="rp">{{ $tarifUmum ? 'Rp '.number_format($tarifUmum->nominal, 0, ',', '.') : 'Belum ditetapkan' }}</td>
          </tr>
          <tr>
            <td><strong>Blok Khusus</strong><small>Lahan makam lokasi khusus (Blok E)</small></td>
            <td>Per lahan per tahun</td>
            <td>{{ $tarifKhusus?->jatuh_tempo->translatedFormat('j F Y') ?? '-' }}</td>
            <td class="rp">{{ $tarifKhusus ? 'Rp '.number_format($tarifKhusus->nominal, 0, ',', '.') : 'Belum ditetapkan' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

{{-- ===== FAQ ===== --}}
<section id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-kicker">Bantuan Keluarga</span>
      <h2>Pertanyaan yang sering diajukan</h2>
      <p>Informasi ringkas mengenai syarat pendaftaran, pembayaran retribusi, dan akses akun keluarga.</p>
    </div>
    <div class="faq-list">
      <details class="faq-item" open>
        <summary>Dokumen apa saja yang diperlukan saat mendaftarkan pemakaman?</summary>
        <div class="faq-body">Keluarga cukup menyiapkan surat keterangan kematian dari rumah sakit/kelurahan, fotokopi KTP almarhum/almarhumah, serta identitas dan nomor kontak ahli waris penanggung jawab. Untuk kondisi darurat di luar jam kerja, petugas lapangan tetap membantu pengurusan lahan terlebih dahulu.</div>
      </details>
      <details class="faq-item">
        <summary>Bagaimana cara membayar retribusi tahunan dan mendapatkan kuitansi?</summary>
        <div class="faq-body">Pembayaran retribusi dilakukan langsung di loket UPTD Pemakaman TPU Kamboja dengan menyebutkan nama jenazah atau kode lahan (contoh: Blok A-01). Setelah dicatat oleh petugas, status tagihan langsung berubah menjadi Lunas dan kuitansi PDF resmi dapat diunduh melalui akun Ahli Waris.</div>
      </details>
      <details class="faq-item">
        <summary>Bagaimana cara mendapatkan akun Ahli Waris untuk memantau makam keluarga?</summary>
        <div class="faq-body">Admin UPTD Pemakaman dapat membuatkan akun Ahli Waris dan menghubungkannya dengan data jenazah keluarga Anda. Setiap akun terisolasi secara ketat sehingga hanya dapat melihat informasi lahan dan riwayat retribusi milik keluarga sendiri.</div>
      </details>
      <details class="faq-item">
        <summary>Mengapa data ahli waris tidak muncul pada fitur Pencarian Makam publik?</summary>
        <div class="faq-body">Demi melindungi privasi keluarga, halaman Pencarian Makam publik hanya menampilkan nama jenazah, tanggal pemakaman, nama blok, dan nomor lahan. Nomor telepon dan alamat ahli waris hanya dapat diakses oleh petugas/admin yang berwenang.</div>
      </details>
    </div>
  </div>
</section>

{{-- ===== CTA ===== --}}
<div class="wrap">
  <div class="cta">
    <div>
      <h2>Butuh bantuan mengurus pemakaman?</h2>
      <p>Petugas UPTD Pemakaman TPU Kamboja siaga setiap hari, termasuk malam hari untuk keadaan darurat. Tidak perlu khawatir bila kesulitan mengisi formulir secara mandiri.</p>
    </div>
    <div class="acts">
      <a class="btn btn-light" href="https://wa.me/628117110240?text=Halo%20UPTD%20Pemakaman%20Palembang%2C%20saya%20memerlukan%20informasi%20layanan%20TPU%20Kamboja." target="_blank" rel="noopener noreferrer">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
        Hubungi via WhatsApp
      </a>
      <a class="btn btn-outline" href="tel:+62711351234">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Telepon (0711) 351-234
      </a>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
  const root = document.getElementById('denahInteraktif');
  if (!root) return;

  let activeStatus = 'all';
  let searchQuery = '';
  const inspector = document.getElementById('denahInspector');
  const findInput = document.getElementById('denahFindInput');

  function applyFilters() {
    const activePanel = root.querySelector('.denah-panel.active');
    if (!activePanel) return;

    const q = searchQuery.trim().toLowerCase();
    if (q !== '') {
      activePanel.classList.add('show-all');
    }

    activePanel.querySelectorAll('.cell').forEach(function (cell) {
      const matchStatus = activeStatus === 'all' || cell.dataset.status === activeStatus;
      const matchQuery = q === '' || cell.dataset.nomor.toLowerCase().includes(q) || cell.dataset.label.toLowerCase().includes(q);
      cell.classList.toggle('dim', !(matchStatus && matchQuery));
    });
  }

  root.querySelectorAll('[data-denah-tab]').forEach(function (tab) {
    tab.addEventListener('click', function () {
      root.querySelectorAll('[data-denah-tab]').forEach(function (t) { t.classList.remove('active'); });
      root.querySelectorAll('[data-denah-panel]').forEach(function (p) { p.classList.remove('active'); });
      tab.classList.add('active');
      const panel = root.querySelector('[data-denah-panel="' + tab.dataset.denahTab + '"]');
      if (panel) panel.classList.add('active');
      applyFilters();
    });
  });

  root.querySelectorAll('[data-status-filter]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      root.querySelectorAll('[data-status-filter]').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      activeStatus = btn.dataset.statusFilter;
      applyFilters();
    });
  });

  if (findInput) {
    findInput.addEventListener('input', function () {
      searchQuery = findInput.value;
      applyFilters();
    });
  }

  root.querySelectorAll('[data-toggle-all]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const panel = root.querySelector('[data-denah-panel="' + btn.dataset.toggleAll + '"]');
      if (!panel) return;
      const expanded = panel.classList.toggle('show-all');
      const total = btn.dataset.total;
      const counter = panel.querySelector('[data-denah-counter]');
      btn.textContent = expanded ? 'Ringkas ke 120 petak' : 'Tampilkan semua ' + total + ' petak';
      if (counter) {
        counter.textContent = expanded
          ? 'Menampilkan seluruh ' + total + ' petak pada blok ini.'
          : 'Menampilkan 120 dari ' + total + ' petak pada blok ini.';
      }
    });
  });

  const statusText = {
    kosong: 'Kosong — tersedia untuk pendaftaran baru',
    dipesan: 'Dipesan — sedang menunggu verifikasi Admin',
    terisi: 'Terisi — sudah digunakan',
  };

  root.addEventListener('click', function (e) {
    const cell = e.target.closest('.cell');
    if (!cell || !inspector) return;
    root.querySelectorAll('.cell.selected').forEach(function (c) { c.classList.remove('selected'); });
    cell.classList.add('selected');
    const st = cell.dataset.status;
    inspector.innerHTML =
      '<span>Petak <b class="mono">' + cell.dataset.label + '</b> (Blok ' + cell.dataset.jenis + ') &mdash; ' + (statusText[st] || st) + '</span>' +
      (st === 'kosong'
        ? '<a href="{{ route('login') }}" style="font-weight:600;color:var(--pine);text-decoration:underline;white-space:nowrap">Daftarkan via Petugas &rarr;</a>'
        : '<span class="pub-badge ' + (st === 'terisi' ? 'umum' : 'khusus') + '">' + st.toUpperCase() + '</span>');
  });
})();
</script>
@endpush
