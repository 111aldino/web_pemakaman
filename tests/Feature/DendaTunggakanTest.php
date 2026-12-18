<?php

namespace Tests\Feature;

use App\Models\AhliWaris;
use App\Models\Blok;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\Retribusi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DendaTunggakanTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;
    private User $keluarga;
    private LahanMakam $lahanLama;
    private LahanMakam $lahanBaru;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::factory()->petugas()->create();
        $this->keluarga = User::factory()->ahliWaris()->create(['nama' => 'Keluarga Uji']);
        $blok = Blok::factory()->create(['nama_blok' => 'Blok A', 'jenis' => 'umum']);
        $this->lahanLama = LahanMakam::factory()->create(['blok_id' => $blok->id, 'nomor_lahan' => '01', 'status' => LahanMakam::STATUS_TERISI]);
        $this->lahanBaru = LahanMakam::factory()->create(['blok_id' => $blok->id, 'nomor_lahan' => '02', 'status' => LahanMakam::STATUS_KOSONG]);

        $jenazah = Jenazah::factory()->create(['lahan_makam_id' => $this->lahanLama->id]);
        AhliWaris::factory()->create(['jenazah_id' => $jenazah->id, 'user_id' => $this->keluarga->id]);
    }

    private function buatTunggakan(int $bulanLalu = 3): Retribusi
    {
        return Retribusi::factory()->create([
            'lahan_makam_id' => $this->lahanLama->id,
            'tahun' => (int) now()->format('Y'),
            'nominal' => 150000,
            'jatuh_tempo' => now()->subMonths($bulanLalu)->format('Y-m-d'),
            'status' => Retribusi::BELUM,
        ]);
    }

    private function payloadPendaftaranBaru(): array
    {
        return [
            'nama' => 'Jenazah Baru',
            'tanggal_wafat' => now()->subDay()->format('Y-m-d'),
            'tanggal_dimakamkan' => now()->format('Y-m-d'),
            'lahan_makam_id' => $this->lahanBaru->id,
            'ahli_waris' => [[
                'nama' => 'Keluarga Uji', 'no_hp' => '081234567890',
                'alamat' => 'Jl. Uji No. 1', 'user_id' => $this->keluarga->id,
            ]],
        ];
    }

    public function test_denda_dua_persen_per_bulan_terlambat(): void
    {
        $r = $this->buatTunggakan(3);

        $this->assertSame(3, $r->bulanTerlambat());
        $this->assertSame(9000, $r->denda());
        $this->assertSame(159000, $r->totalTagihan());
    }

    public function test_tanpa_denda_bila_belum_jatuh_tempo_atau_lunas(): void
    {
        $belumTempo = Retribusi::factory()->create([
            'lahan_makam_id' => $this->lahanLama->id, 'tahun' => (int) now()->format('Y') + 1, 'nominal' => 150000,
            'jatuh_tempo' => now()->addMonth()->format('Y-m-d'), 'status' => Retribusi::BELUM,
        ]);
        $this->assertSame(0, $belumTempo->denda());

        $lunas = $this->buatTunggakan(2);
        $lunas->update(['status' => Retribusi::LUNAS, 'tgl_bayar' => now()->format('Y-m-d')]);
        $this->assertSame(0, $lunas->fresh()->denda());
        $this->assertFalse($this->keluarga->punyaTunggakan());
    }

    public function test_keluarga_menunggak_dibatasi_pendaftaran_baru(): void
    {
        $this->buatTunggakan(1);

        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaranBaru())
            ->assertSessionHasErrors('ahli_waris');

        $this->assertDatabaseMissing('jenazah', ['nama' => 'Jenazah Baru']);
        $this->assertSame(LahanMakam::STATUS_KOSONG, $this->lahanBaru->fresh()->status);
    }

    public function test_pembatasan_lepas_setelah_tunggakan_lunas(): void
    {
        $r = $this->buatTunggakan(1);
        $r->update(['status' => Retribusi::LUNAS, 'tgl_bayar' => now()->format('Y-m-d')]);

        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaranBaru())
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('jenazah', ['nama' => 'Jenazah Baru']);
    }

    public function test_keluarga_melihat_pokok_denda_total_dan_peringatan(): void
    {
        $this->buatTunggakan(3);

        $this->actingAs($this->keluarga)->get(route('keluarga.beranda'))
            ->assertOk()
            ->assertSee('termasuk denda keterlambatan 2% per bulan')
            ->assertSee('9.000')
            ->assertSee('159.000');
    }
}
