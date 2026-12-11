# SIMAKAM v2.0 — Sistem Informasi Pemakaman Kota Palembang

Aplikasi web manajemen Tempat Pemakaman Umum (TPU) untuk UPTD Pemakaman Kota
Palembang. Sistem mengelola blok dan lahan makam, pendaftaran pemakaman,
verifikasi, retribusi tahunan, kuitansi PDF, dan laporan rekap.

## Ringkasan Peningkatan (v2.0)

- **Desain Terpadu & Responsif Penuh**: Menyatukan identitas visual halaman publik dan dashboard (palet *Deep Pine & Emerald* + aksen *Brass*, font `Lora` & `Plus Jakarta Sans`), menghilangkan ketergantungan runtime Tailwind CDN, menambahkan navigasi mobile/drawer sidebar, tabel responsif, custom pagination, dan alert dengan tombol tutup.
- **Halaman Publik & Login**: Kotak pencarian makam cepat di Hero, denah petak interaktif (filter status, pencarian nomor petak, inspektor petak, tombol tampilkan semua petak), bagian FAQ interaktif, tautan kontak WhatsApp/Telepon aktif, filter blok & paginasi di Pencarian Makam, serta halaman Login split-screen dengan *Ingat Saya*, toggle kata sandi, dan isi cepat akun demo.
- **Dashboard & Alur Kerja Per Peran**:
  - **Admin**: KPI dapat diklik, bar aksi cepat, realisasi pelunasan retribusi, tab status verifikasi dengan jumlah, tampilan Tabel/Denah di Data Lahan (menampilkan nama jenazah), dan optimasi query `withCount`.
  - **Petugas**: Pemilih petak visual interaktif pada formulir pendaftaran (tersinkron dengan dropdown + pratinjau tarif + pra-pilih dari halaman Lahan), tambah/hapus dinamis baris ahli waris, widget retribusi prioritas, serta modal pencatatan pembayaran (menggantikan formulir inline di sel tabel).
  - **Keluarga (Ahli Waris)**: Ringkasan KPI keluarga, tombol unduh **Kuitansi Pembayaran PDF**, panduan loket pembayaran, dan fitur cetak ringkasan dengan isolasi data tetap terjaga.
- **Kuitansi PDF, Ekspor CSV & Laporan Berkop Surat**: Fitur unduh kuitansi PDF resmi (`KW-SIMAKAM-...`), ekspor CSV ramah Excel (UTF-8 BOM) untuk Rekap Lahan dan Rekap Retribusi, serta pembaruan template PDF berkop surat UPTD Pemakaman.
- **Perbaikan Bug**:
  - Memperbaiki perhitungan nomor maksimum lahan massal secara numerik (`Admin\LahanController::store`) yang sebelumnya memicu tabrakan nomor di atas `99` akibat perbandingan string SQL `MAX`.
  - Menyelaraskan batas tanggal `Retribusi::isTunggakan()` agar konsisten dengan filter SQL (`jatuh_tempo < hari ini`).
  - Memperbaiki pencarian global di topbar agar mendukung pencarian berdasarkan nama jenazah, nama blok, maupun nomor lahan.
  - Menghilangkan query duplikat di `LandingController` dan memindahkan metrik sidebar ke `AppServiceProvider` View Composer.

---

Proyek ini adalah implementasi dari proposal **"Sistem Informasi Manajemen
Tempat Pemakaman Umum (TPU) Berbasis Web"** untuk tugas UAS mata kuliah
Pemrograman Web (Laravel), Program Studi Sistem Informasi, UIN Raden Fatah
Palembang.


## Cara Menjalankan

### Opsi A — PHP + SQLite (cepat, untuk mencoba)

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Ubah `.env` untuk SQLite:

```dotenv
DB_CONNECTION=sqlite
```

Lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Buka <http://127.0.0.1:8000>.

### Opsi B — XAMPP (MySQL/MariaDB)

1. Nyalakan Apache dan MySQL dari XAMPP Control Panel.
2. Buat database `web_pemakaman` di phpMyAdmin (atau `CREATE DATABASE web_pemakaman;`).
3. `.env.example` sudah dikonfigurasi untuk MySQL:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=web_pemakaman
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jalankan:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

> Catatan: folder `vendor/` dan berkas `.env` tidak disimpan di Git.
> Setelah mengambil kode, selalu jalankan `composer install` dan buat `.env`
> dari `.env.example`.

## Akun Demo

Semua akun demo memakai kata sandi **`password`**.

| Peran | Email | Keterangan |
|---|---|---|
| Admin | `admin1@simakam.test` | Admin utama |
| Admin | `admin2@simakam.test` | Admin kedua (untuk verifikasi silang) |
| Petugas | `petugas@simakam.test` | Petugas pencatat pendaftaran & pembayaran |
| Ahli Waris | `santoso@simakam.test` | Keluarga Budi Santoso (retribusi lunas) |
| Ahli Waris | `aminah@simakam.test` | Keluarga Siti Aminah (retribusi belum lunas) |

## Data Demo (Seeder)

`php artisan migrate:fresh --seed` menghasilkan data contoh TPU Kamboja:

- 5 blok (A–E), campuran blok umum dan blok khusus;
- 1.248 lahan makam (935 terisi, 3 dipesan, 310 kosong);
- 938 jenazah terdaftar (3 menunggu verifikasi: Ahmad Fauzi — Blok E,
  H. Muhammad Ridwan — Blok A, Hj. Fatimah Zahra — Blok C);
- Tarif retribusi 2025 & 2026: blok umum Rp150.000/tahun, blok khusus
  Rp300.000/tahun, jatuh tempo 31 Maret;
- 1.570 baris retribusi (1.176 lunas, sisanya belum/tunggakan).

## Fitur

### Publik (tanpa login)

- Halaman utama: statistik live, layanan, prosedur pemakaman,
  ketersediaan lahan per blok (bar + denah petak), tabel tarif umum vs khusus.
- Pencarian makam berdasarkan nama jenazah — hasil hanya menampilkan
  **blok dan nomor lahan**; data ahli waris tidak ditampilkan ke publik.

### Admin

- Dashboard: KPI lahan/jenazah/retribusi, grafik pemakaman per bulan,
  daftar pendaftaran menunggu verifikasi.
- CRUD blok, lahan makam (termasuk tambah lahan massal), tarif retribusi,
  dan akun pengguna.
- Verifikasi pendaftaran: setujui (lahan menjadi *terisi* + retribusi tahun
  berjalan terbit otomatis), tolak (dengan alasan, lahan kembali *kosong*),
  batalkan pendaftaran yang sudah disetujui (hanya bila belum ada pembayaran
  lunas).
- Penerbitan retribusi tahunan manual (idempotent — tidak membuat tagihan
  ganda).
- Laporan: rekap lahan per blok dan rekap retribusi per tahun, masing-masing
  dengan ekspor PDF.

### Petugas

- Pendaftaran pemakaman: data jenazah + ahli waris (dapat lebih dari satu) +
  pilihan lahan kosong → lahan berstatus *dipesan*, pendaftaran *menunggu*.
- Pencatatan pembayaran retribusi (manual: tanggal bayar, nama pembayar,
  pencatat tercatat otomatis).
- Pencarian & penyaringan data jenazah, ahli waris, dan lahan.

### Ahli Waris (Keluarga)

- Melihat lahan makam keluarga sendiri dan riwayat retribusi
  (lunas / belum / tunggakan).
- Terisolasi: keluarga hanya dapat melihat data yang terhubung ke akunnya.

### Aturan Bisnis Utama

1. Lahan hanya dapat dipakai satu jenazah aktif (`jenazah.lahan_makam_id`
   unik); lahan *dipesan* dan *terisi* tidak dapat dipilih untuk pendaftaran
   baru.
2. Admin **tidak dapat memverifikasi pendaftaran yang dibuatnya sendiri**
   (pemisahan tugas / *four-eyes principle*).
3. Verifikasi ditahan bila tarif tahun berjalan untuk jenis blok terkait
   belum ditetapkan — tidak ada tagihan tanpa tarif.
4. Nominal retribusi mengikuti jenis blok (umum/khusus) dan **dibekukan**
   saat diterbitkan; perubahan tarif tidak mengubah tagihan lama.
5. Pembatalan pendaftaran yang sudah disetujui hanya boleh bila belum ada
   retribusi lunas.
6. Penerbitan retribusi tahunan bersifat idempotent dan terjadwal otomatis
   setiap 1 Januari (`php artisan retribusi:terbitkan`).

## Pemetaan ke Panduan Tugas

| Syarat panduan | Implementasi |
|---|---|
| Laravel + PHP, MySQL/MariaDB | Laravel 13, konfigurasi MySQL di `.env.example` |
| Blade + Tailwind/Bootstrap | Blade + Tailwind CDN + CSS kustom |
| Migration + Eloquent ORM | 7 tabel dengan relasi Eloquent |
| Git | Repositori Git lokal dengan commit bertahap |
| Autentikasi login/logout | Controller login manual, rate-limited |
| ≥ 2 peran, akses berbeda | 3 peran: Admin, Petugas, Ahli Waris (middleware + policy) |
| Dashboard per peran | Dashboard Admin, Petugas, Beranda Keluarga |
| CRUD | Blok, lahan, tarif, pengguna, pendaftaran |
| ≥ 3 entitas berelasi | users, blok, lahan_makam, jenazah, ahli_waris, tarif_retribusi, retribusi |
| Validasi formulir | FormRequest di semua formulir |
| Pencarian / filter | Jenazah, ahli waris, lahan, retribusi, pencarian makam publik |
| ≥ 1 laporan | Rekap lahan + rekap retribusi, ekspor PDF |
| Otorisasi berbasis peran | Middleware peran + Policy (isolasi data keluarga) |
| ≥ 1 proses bisnis lintas entitas | Pendaftaran → dipesan → verifikasi → terisi → retribusi → pembayaran |
| Dokumentasi penggunaan AI | Bagian "Penggunaan AI" di bawah |


