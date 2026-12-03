<?php

namespace Database\Seeders;

use App\Models\Blok;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\Retribusi;
use App\Models\TarifRetribusi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data demonstrasi fiktif (Lampiran A proposal) dalam skala demo:
 * 936 lahan terisi dari 1.248 lahan (±75%), 3 pendaftaran menunggu,
 * retribusi tahun berjalan campuran lunas/belum (sebagian tunggakan).
 */
class DemoDataSeeder extends Seeder
{
    /** Jumlah lahan terisi per blok pada data demo. */
    private const TERISI = [
        'Blok A' => 240,
        'Blok B' => 198,
        'Blok C' => 176,
        'Blok D' => 164,
        'Blok E' => 158,
    ];

    private array $namaDepan = [
        'Agus', 'Budi', 'Slamet', 'Joko', 'Bambang', 'Hendra', 'Rudi', 'Dedi', 'Eko', 'Fajar',
        'Siti', 'Sri', 'Ani', 'Dewi', 'Rina', 'Fitri', 'Nur', 'Wati', 'Yuni', 'Ratna',
        'Ahmad', 'Muhammad', 'Abdul', 'Hasan', 'Ibrahim', 'Yusuf', 'Rahman', 'Hamzah', 'Salim', 'Umar',
        'Fatimah', 'Aisyah', 'Khadijah', 'Maryam', 'Hafsah', 'Zainab', 'Halimah', 'Aminah', 'Rohana', 'Salma',
        'Anton', 'Yanto', 'Sugeng', 'Wawan', 'Dedi', 'Tono', 'Bowo', 'Jajang', 'Udin', 'Cecep',
        'Lastri', 'Painem', 'Tukinem', 'Suminah', 'Wagiyem', 'Poniyem', 'Sari', 'Endang', 'Tuti', 'Lilis',
    ];

    private array $namaBelakang = [
        'Santoso', 'Wijaya', 'Saputra', 'Hidayat', 'Nugroho', 'Prasetyo', 'Kusuma', 'Rahmawati',
        'Sari', 'Putri', 'Lestari', 'Anggraini', 'Firmansyah', 'Setiawan', 'Gunawan', 'Hartono',
        'Salim', 'Hakim', 'Rasyid', 'Fauzi', 'Ramadhan', 'Mahmud', 'Sulaiman', 'Arifin',
        'Palembang', 'Azzahra', 'Kurnia', 'Puspita', 'Utama', 'Perdana', 'Nugraha', 'Syahputra',
    ];

    private array $jalan = [
        'Jl. Merdeka', 'Jl. Sudirman', 'Jl. Demang Lebar Daun', 'Jl. Kapten A. Rivai',
        'Jl. Basuki Rahmat', 'Jl. Radial', 'Jl. Angkatan 45', 'Jl. Letkol Iskandar',
        'Jl. Veteran', 'Jl. A. Yani', 'Jl. Plaju', 'Jl. Kertapati',
    ];

    public function run(): void
    {
        if (Jenazah::count() > 0) {
            return;
        }

        mt_srand(20261203); // deterministik agar demo konsisten

        $tahun = (int) now()->format('Y');
        $admin = User::where('email', 'admin1@simakam.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@simakam.test')->firstOrFail();
        $santoso = User::where('email', 'santoso@simakam.test')->firstOrFail();
        $aminah = User::where('email', 'aminah@simakam.test')->firstOrFail();

        $tarifUmum = TarifRetribusi::untuk($tahun, 'umum');
        $tarifKhusus = TarifRetribusi::untuk($tahun, 'khusus');
        $tarifUmumLalu = TarifRetribusi::untuk($tahun - 1, 'umum');
        $tarifKhususLalu = TarifRetribusi::untuk($tahun - 1, 'khusus');

        DB::transaction(function () use ($tahun, $admin, $petugas, $santoso, $aminah, $tarifUmum, $tarifKhusus, $tarifUmumLalu, $tarifKhususLalu) {
            $ahliWarisRows = [];
            $retribusiRows = [];
            $now = now();

            foreach (Blok::with('lahanMakam')->orderBy('nama_blok')->get() as $blok) {
                $tarif = $blok->jenis === 'khusus' ? $tarifKhusus : $tarifUmum;
                $tarifLalu = $blok->jenis === 'khusus' ? $tarifKhususLalu : $tarifUmumLalu;
                $target = self::TERISI[$blok->nama_blok] ?? 0;

                $lahanTerisi = $blok->lahanMakam->sortBy('id')->take($target);

                foreach ($lahanTerisi as $lahan) {
                    $wafat = Carbon::create(2019, 1, 1)->addDays(mt_rand(0, 2800));
                    if ($wafat->isFuture()) {
                        $wafat = now()->subDays(mt_rand(30, 400));
                    }
                    $dimakamkan = $wafat->copy()->addDays(mt_rand(0, 2));

                    $jenazahId = DB::table('jenazah')->insertGetId([
                        'lahan_makam_id' => $lahan->id,
                        'dicatat_oleh' => $petugas->id,
                        'diverifikasi_oleh' => $admin->id,
                        'nama' => $this->namaAcak(),
                        'tanggal_wafat' => $wafat->format('Y-m-d'),
                        'tanggal_dimakamkan' => $dimakamkan->format('Y-m-d'),
                        'status_pendaftaran' => Jenazah::DISETUJUI,
                        'created_at' => $dimakamkan,
                        'updated_at' => $dimakamkan,
                    ]);

                    $ahliWarisRows[] = [
                        'jenazah_id' => $jenazahId,
                        'user_id' => null,
                        'nama' => $this->namaAcak(),
                        'no_hp' => '08'.str_pad((string) mt_rand(100000000, 999999999), 10, '0', STR_PAD_LEFT),
                        'alamat' => $this->jalan[array_rand($this->jalan)].' No. '.mt_rand(1, 200).', Palembang',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    // Retribusi tahun berjalan: ±65% lunas, sisanya belum (tunggakan).
                    $lunas = mt_rand(1, 100) <= 65;
                    $retribusiRows[] = [
                        'lahan_makam_id' => $lahan->id,
                        'tahun' => $tahun,
                        'nominal' => $tarif->nominal,
                        'jatuh_tempo' => $tarif->jatuh_tempo->format('Y-m-d'),
                        'status' => $lunas ? Retribusi::LUNAS : Retribusi::BELUM,
                        'tgl_bayar' => $lunas ? Carbon::create($tahun, mt_rand(1, 3), mt_rand(1, 28))->format('Y-m-d') : null,
                        'dibayar_oleh' => $lunas ? $this->namaAcak() : null,
                        'dicatat_oleh' => $lunas ? $petugas->id : null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    // Sebagian lahan juga punya riwayat tahun lalu (hampir semua lunas).
                    if (mt_rand(1, 100) <= 70) {
                        $lunasLalu = mt_rand(1, 100) <= 90;
                        $retribusiRows[] = [
                            'lahan_makam_id' => $lahan->id,
                            'tahun' => $tahun - 1,
                            'nominal' => $tarifLalu->nominal,
                            'jatuh_tempo' => $tarifLalu->jatuh_tempo->format('Y-m-d'),
                            'status' => $lunasLalu ? Retribusi::LUNAS : Retribusi::BELUM,
                            'tgl_bayar' => $lunasLalu ? Carbon::create($tahun - 1, mt_rand(1, 3), mt_rand(1, 28))->format('Y-m-d') : null,
                            'dibayar_oleh' => $lunasLalu ? $this->namaAcak() : null,
                            'dicatat_oleh' => $lunasLalu ? $petugas->id : null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                DB::table('lahan_makam')
                    ->whereIn('id', $lahanTerisi->pluck('id'))
                    ->update(['status' => LahanMakam::STATUS_TERISI]);
            }

            foreach (array_chunk($ahliWarisRows, 250) as $chunk) {
                DB::table('ahli_waris')->insert($chunk);
            }
            foreach (array_chunk($retribusiRows, 250) as $chunk) {
                DB::table('retribusi')->insert($chunk);
            }

            $this->contohLampiranA($tahun, $admin, $petugas, $santoso, $aminah);
        });
    }

    /** Contoh bernama dari Lampiran A proposal, untuk demo & kasus uji. */
    private function contohLampiranA(int $tahun, User $admin, User $petugas, User $santoso, User $aminah): void
    {
        $now = now();

        $ganti = function (string $blokNama, string $nomor, string $namaJenazah, string $status, ?User $akunKeluarga, ?string $statusRetribusi) use ($tahun, $admin, $petugas, $now) {
            $lahan = LahanMakam::whereHas('blok', fn ($q) => $q->where('nama_blok', $blokNama))
                ->where('nomor_lahan', $nomor)->firstOrFail();

            $jenazah = Jenazah::where('lahan_makam_id', $lahan->id)->first();

            if ($status === Jenazah::MENUNGGU) {
                // Lahan contoh ini harus berstatus dipesan, bukan terisi.
                if ($jenazah) {
                    $jenazah->ahliWaris()->delete();
                    Retribusi::where('lahan_makam_id', $lahan->id)->delete();
                    $jenazah->forceDelete();
                }
                $jenazah = Jenazah::create([
                    'lahan_makam_id' => $lahan->id,
                    'dicatat_oleh' => $petugas->id,
                    'nama' => $namaJenazah,
                    'tanggal_wafat' => now()->subDays(1)->format('Y-m-d'),
                    'tanggal_dimakamkan' => now()->format('Y-m-d'),
                    'status_pendaftaran' => Jenazah::MENUNGGU,
                ]);
                $lahan->update(['status' => LahanMakam::STATUS_DIPESAN]);
            } else {
                $jenazah->update(['nama' => $namaJenazah, 'status_pendaftaran' => Jenazah::DISETUJUI]);
                $lahan->update(['status' => LahanMakam::STATUS_TERISI]);
            }

            $waris = $jenazah->ahliWaris()->first();
            if ($waris) {
                $waris->update([
                    'nama' => 'Keluarga '.explode(' ', $namaJenazah)[1] ?? $namaJenazah,
                    'user_id' => $akunKeluarga?->id,
                ]);
            } else {
                $jenazah->ahliWaris()->create([
                    'nama' => 'Keluarga '.($namaJenazah),
                    'no_hp' => '081234567890',
                    'alamat' => 'Jl. Merdeka No. 10, Palembang',
                    'user_id' => $akunKeluarga?->id,
                ]);
            }

            if ($statusRetribusi) {
                Retribusi::where('lahan_makam_id', $lahan->id)->where('tahun', $tahun)->update([
                    'status' => $statusRetribusi,
                    'tgl_bayar' => $statusRetribusi === Retribusi::LUNAS ? Carbon::create($tahun, 2, 10)->format('Y-m-d') : null,
                    'dibayar_oleh' => $statusRetribusi === Retribusi::LUNAS ? $waris?->nama : null,
                    'dicatat_oleh' => $statusRetribusi === Retribusi::LUNAS ? $petugas->id : null,
                ]);
            }
        };

        // Budi Santoso — A-01, disetujui, retribusi lunas (akun Keluarga Santoso).
        $ganti('Blok A', '01', 'Budi Santoso', Jenazah::DISETUJUI, $santoso, Retribusi::LUNAS);
        // Siti Aminah — B-03, disetujui, retribusi belum (tunggakan).
        $ganti('Blok B', '03', 'Siti Aminah', Jenazah::DISETUJUI, $aminah, Retribusi::BELUM);
        // Ahmad Fauzi — E-02 (blok khusus), menunggu verifikasi, lahan dipesan.
        $ganti('Blok E', '02', 'Ahmad Fauzi', Jenazah::MENUNGGU, null, null);

        // Dua pendaftaran menunggu tambahan agar daftar verifikasi tidak kosong.
        $tambahan = [
            ['Blok A', 'H. Muhammad Ridwan'],
            ['Blok C', 'Hj. Fatimah Zahra'],
        ];
        foreach ($tambahan as [$blokNama, $nama]) {
            $lahan = LahanMakam::whereHas('blok', fn ($q) => $q->where('nama_blok', $blokNama))
                ->where('status', LahanMakam::STATUS_KOSONG)
                ->orderByDesc('nomor_lahan')->firstOrFail();
            $jenazah = Jenazah::create([
                'lahan_makam_id' => $lahan->id,
                'dicatat_oleh' => $petugas->id,
                'nama' => $nama,
                'tanggal_wafat' => now()->subDays(2)->format('Y-m-d'),
                'tanggal_dimakamkan' => now()->subDay()->format('Y-m-d'),
                'status_pendaftaran' => Jenazah::MENUNGGU,
            ]);
            $jenazah->ahliWaris()->create([
                'nama' => 'Keluarga '.$nama,
                'no_hp' => '081298765432',
                'alamat' => 'Jl. Sudirman No. 25, Palembang',
            ]);
            $lahan->update(['status' => LahanMakam::STATUS_DIPESAN]);
        }
    }

    private function namaAcak(): string
    {
        return $this->namaDepan[array_rand($this->namaDepan)].' '.$this->namaBelakang[array_rand($this->namaBelakang)];
    }
}
