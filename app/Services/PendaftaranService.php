<?php

namespace App\Services;

use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\Retribusi;
use App\Models\TarifRetribusi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Proses bisnis utama: pendaftaran pemakaman → penahanan lahan (dipesan)
 * → verifikasi Admin → lahan terisi → retribusi tahun berjalan terbit.
 * Seluruh langkah pendaftaran dibungkus satu transaksi basis data.
 */
class PendaftaranService
{
    /**
     * Petugas mengajukan pendaftaran: kunci baris lahan, pastikan masih
     * kosong, simpan jenazah (menunggu) + ahli waris, lahan menjadi dipesan.
     */
    public function ajukan(array $data, User $pencatat): Jenazah
    {
        return DB::transaction(function () use ($data, $pencatat) {
            $lahan = LahanMakam::whereKey($data['lahan_makam_id'])->lockForUpdate()->firstOrFail();

            if ($lahan->status !== LahanMakam::STATUS_KOSONG) {
                throw ValidationException::withMessages([
                    'lahan_makam_id' => 'Lahan '.$lahan->label().' sudah tidak kosong. Silakan pilih lahan lain.',
                ]);
            }

            $jenazah = Jenazah::create([
                'lahan_makam_id' => $lahan->id,
                'dicatat_oleh' => $pencatat->id,
                'nama' => $data['nama'],
                'tanggal_wafat' => $data['tanggal_wafat'],
                'tanggal_dimakamkan' => $data['tanggal_dimakamkan'],
                'status_pendaftaran' => Jenazah::MENUNGGU,
            ]);

            foreach ($data['ahli_waris'] as $waris) {
                $jenazah->ahliWaris()->create([
                    'nama' => $waris['nama'],
                    'no_hp' => $waris['no_hp'],
                    'alamat' => $waris['alamat'],
                    'user_id' => $waris['user_id'] ?? null,
                ]);
            }

            $lahan->update(['status' => LahanMakam::STATUS_DIPESAN]);

            return $jenazah;
        });
    }

    /**
     * Admin menyetujui: lahan terisi + retribusi tahun berjalan terbit
     * dengan nominal dari tarif sesuai jenis blok.
     */
    public function setujui(Jenazah $jenazah, User $admin): Jenazah
    {
        if ($jenazah->status_pendaftaran !== Jenazah::MENUNGGU) {
            throw ValidationException::withMessages([
                'pendaftaran' => 'Pendaftaran ini sudah diproses sebelumnya.',
            ]);
        }

        $lahan = $jenazah->lahanMakam;
        $tahun = (int) now()->format('Y');
        $tarif = TarifRetribusi::untuk($tahun, $lahan->blok->jenis);

        if (! $tarif) {
            throw ValidationException::withMessages([
                'pendaftaran' => 'Tarif retribusi tahun '.$tahun.' untuk blok '.$lahan->blok->jenis.' belum ditetapkan. Tetapkan tarif terlebih dahulu.',
            ]);
        }

        return DB::transaction(function () use ($jenazah, $admin, $lahan, $tahun, $tarif) {
            $jenazah->update([
                'status_pendaftaran' => Jenazah::DISETUJUI,
                'diverifikasi_oleh' => $admin->id,
                'alasan_penolakan' => null,
            ]);

            $lahan->update(['status' => LahanMakam::STATUS_TERISI]);

            Retribusi::firstOrCreate(
                ['lahan_makam_id' => $lahan->id, 'tahun' => $tahun],
                [
                    'nominal' => $tarif->nominal,
                    'jatuh_tempo' => $tarif->jatuh_tempo->format('Y-m-d'),
                    'status' => Retribusi::BELUM,
                ]
            );

            return $jenazah;
        });
    }

    /** Admin menolak: lahan kembali kosong, alasan tersimpan. */
    public function tolak(Jenazah $jenazah, User $admin, string $alasan): Jenazah
    {
        if ($jenazah->status_pendaftaran !== Jenazah::MENUNGGU) {
            throw ValidationException::withMessages([
                'pendaftaran' => 'Pendaftaran ini sudah diproses sebelumnya.',
            ]);
        }

        return DB::transaction(function () use ($jenazah, $admin, $alasan) {
            $lahan = $jenazah->lahanMakam;

            $jenazah->update([
                'status_pendaftaran' => Jenazah::DITOLAK,
                'diverifikasi_oleh' => $admin->id,
                'alasan_penolakan' => $alasan,
                'lahan_snapshot' => $lahan?->label(),
                'lahan_makam_id' => null,
            ]);

            $lahan?->update(['status' => LahanMakam::STATUS_KOSONG]);

            return $jenazah;
        });
    }

    /**
     * Admin membatalkan pendaftaran yang sudah disetujui — hanya bila
     * belum ada retribusi lunas. Lahan kembali kosong, tagihan belum
     * lunas dihapus.
     */
    public function batalkan(Jenazah $jenazah, User $admin, string $alasan): Jenazah
    {
        if ($jenazah->status_pendaftaran !== Jenazah::DISETUJUI) {
            throw ValidationException::withMessages([
                'pendaftaran' => 'Hanya pendaftaran yang sudah disetujui yang dapat dibatalkan.',
            ]);
        }

        $lahan = $jenazah->lahanMakam;

        if ($lahan && $lahan->retribusi()->where('status', Retribusi::LUNAS)->exists()) {
            throw ValidationException::withMessages([
                'pendaftaran' => 'Pendaftaran tidak dapat dibatalkan karena sudah ada retribusi yang lunas. Koreksi data sebagai gantinya.',
            ]);
        }

        return DB::transaction(function () use ($jenazah, $admin, $alasan, $lahan) {
            $lahan?->retribusi()->where('status', Retribusi::BELUM)->delete();

            $jenazah->update([
                'status_pendaftaran' => Jenazah::DITOLAK,
                'diverifikasi_oleh' => $admin->id,
                'alasan_penolakan' => 'Dibatalkan: '.$alasan,
                'lahan_snapshot' => $lahan?->label(),
                'lahan_makam_id' => null,
            ]);

            $lahan?->update(['status' => LahanMakam::STATUS_KOSONG]);

            return $jenazah;
        });
    }
}
