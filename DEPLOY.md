# Panduan Deployment — web_pemakaman (SIMAKAM)

Aplikasi Laravel ini dideploy sebagai container Docker (file `Dockerfile` +
`docker/entrypoint.sh`). Saat container pertama kali jalan, entrypoint akan:
menyalin `.env.example` bila `.env` belum ada, membuat `APP_KEY` bila belum
diatur, menjalankan `migrate --seed` (database SQLite + data contoh), lalu
menjalankan server di port `$PORT`.

## Opsi A — Render (gratis, tanpa kartu kredit)

1. Daftar di https://render.com (login pakai GitHub).
2. **New → Web Service** → hubungkan repo `111aldino/web_pemakaman`.
3. Render mendeteksi `Dockerfile` otomatis. Pilih instance **Free**.
4. Tambahkan Environment Variables berikut:

   | Key | Value |
   |---|---|
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `DB_CONNECTION` | `sqlite` |
   | `DB_DATABASE` | `/var/www/html/database/database.sqlite` |
   | `SESSION_DRIVER` | `file` |
   | `CACHE_STORE` | `file` |
   | `LOG_CHANNEL` | `stderr` |

5. Klik **Create Web Service**. Tunggu build selesai (±5–10 menit),
   lalu buka URL `*.onrender.com` yang diberikan.

Catatan: tier gratis Render "tidur" setelah ±15 menit tidak ada akses;
akses pertama setelah tidur butuh ±30–60 detik. Data SQLite bersifat
sementara (reset saat redeploy) — cukup untuk demo, karena data contoh
selalu dibuat ulang oleh seeder saat container start.

## Opsi B — Railway

1. Daftar di https://railway.app (login pakai GitHub).
2. **New Project → Deploy from GitHub repo** → pilih `web_pemakaman`.
3. Railway membangun dari `Dockerfile`. Tambahkan environment variables
   yang sama seperti tabel di atas, lalu deploy.

## Opsi C — Lokal (Laragon/XAMPP)

Lihat bagian instalasi di `README.md`. Panduan tugas membolehkan
"bukti deployment lokal" sebagai luaran tahap deployment.

## Akun demo (setelah seed)

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin1@simakam.test | password |
| Petugas | petugas@simakam.test | password |
| Ahli Waris | santoso@simakam.test | password |
