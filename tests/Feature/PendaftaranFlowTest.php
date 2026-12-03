<?php

namespace Tests\Feature;

use App\Models\Blok;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\Retribusi;
use App\Models\TarifRetribusi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendaftaranFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $adminLain;
    private User $petugas;
    private Blok $blokUmum;
    private Blok $blokKhusus;
    private LahanMakam $lahanUmum;
    private LahanMakam $lahanKhusus;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->adminLain = User::factory()->admin()->create();
        $this->petugas = User::factory()->petugas()->create();

        $this->blokUmum = Blok::factory()->create(['nama_blok' => 'Blok A', 'jenis' => 'umum']);
        $this->blokKhusus = Blok::factory()->create(['nama_blok' => 'Blok K', 'jenis' => 'khusus']);
        $this->lahanUmum = LahanMakam::factory()->create(['blok_id' => $this->blokUmum->id, 'nomor_lahan' => '01']);
        $this->lahanKhusus = LahanMakam::factory()->create(['blok_id' => $this->blokKhusus->id, 'nomor_lahan' => '01']);

        $tahun = (int) now()->format('Y');
        TarifRetribusi::factory()->create(['tahun' => $tahun, 'jenis_blok' => 'umum', 'nominal' => 150000, 'jatuh_tempo' => $tahun.'-03-31']);
        TarifRetribusi::factory()->create(['tahun' => $tahun, 'jenis_blok' => 'khusus', 'nominal' => 300000, 'jatuh_tempo' => $tahun.'-03-31']);
    }

    private function payloadPendaftaran(LahanMakam $lahan): array
    {
        return [
            'nama' => 'Budi Santoso',
            'tanggal_wafat' => now()->subDay()->format('Y-m-d'),
            'tanggal_dimakamkan' => now()->format('Y-m-d'),
            'lahan_makam_id' => $lahan->id,
            'ahli_waris' => [
                ['nama' => 'Keluarga Santoso', 'no_hp' => '081234567890', 'alamat' => 'Jl. Merdeka No. 1, Palembang'],
            ],
        ];
    }

    public function test_alur_utama_dari_pendaftaran_sampai_lunas(): void
    {
        // 1) Petugas mengajukan pendaftaran -> lahan dipesan, jenazah menunggu.
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum))
            ->assertRedirect(route('petugas.pendaftaran.index'));

        $this->assertDatabaseHas('lahan_makam', ['id' => $this->lahanUmum->id, 'status' => 'dipesan']);
        $jenazah = Jenazah::where('nama', 'Budi Santoso')->firstOrFail();
        $this->assertSame('menunggu', $jenazah->status_pendaftaran);
        $this->assertDatabaseHas('ahli_waris', ['jenazah_id' => $jenazah->id, 'nama' => 'Keluarga Santoso']);

        // 2) Admin menyetujui -> lahan terisi + retribusi tahun berjalan terbit.
        $this->actingAs($this->admin)
            ->post(route('admin.verifikasi.setujui', $jenazah))
            ->assertRedirect(route('admin.verifikasi.index'));

        $this->assertDatabaseHas('lahan_makam', ['id' => $this->lahanUmum->id, 'status' => 'terisi']);
        $this->assertDatabaseHas('jenazah', [
            'id' => $jenazah->id,
            'status_pendaftaran' => 'disetujui',
            'diverifikasi_oleh' => $this->admin->id,
        ]);
        $retribusi = Retribusi::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();
        $this->assertSame(150000, $retribusi->nominal);
        $this->assertSame('belum', $retribusi->status);

        // 3) Petugas mencatat pembayaran -> lunas dengan jejak pencatat.
        $this->actingAs($this->petugas)
            ->post(route('petugas.retribusi.bayar', $retribusi), [
                'tgl_bayar' => now()->format('Y-m-d'),
                'dibayar_oleh' => 'Keluarga Santoso',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('retribusi', [
            'id' => $retribusi->id,
            'status' => 'lunas',
            'dibayar_oleh' => 'Keluarga Santoso',
            'dicatat_oleh' => $this->petugas->id,
        ]);
    }

    public function test_nominal_retribusi_mengikuti_jenis_blok(): void
    {
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanKhusus));

        $jenazah = Jenazah::where('lahan_makam_id', $this->lahanKhusus->id)->firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.verifikasi.setujui', $jenazah));

        $this->assertDatabaseHas('retribusi', [
            'lahan_makam_id' => $this->lahanKhusus->id,
            'nominal' => 300000,
        ]);
    }

    public function test_penolakan_mengembalikan_lahan_kosong_dan_menyimpan_alasan(): void
    {
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum));

        $jenazah = Jenazah::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.verifikasi.tolak', $jenazah), ['alasan' => 'Berkas tidak lengkap'])
            ->assertRedirect(route('admin.verifikasi.index'));

        $this->assertDatabaseHas('lahan_makam', ['id' => $this->lahanUmum->id, 'status' => 'kosong']);
        $this->assertDatabaseHas('jenazah', [
            'id' => $jenazah->id,
            'status_pendaftaran' => 'ditolak',
            'alasan_penolakan' => 'Berkas tidak lengkap',
        ]);
        $this->assertDatabaseMissing('retribusi', ['lahan_makam_id' => $this->lahanUmum->id]);

        // Lahan yang kembali kosong dapat dipakai pendaftaran berikutnya.
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum))
            ->assertRedirect(route('petugas.pendaftaran.index'));
        $this->assertDatabaseHas('lahan_makam', ['id' => $this->lahanUmum->id, 'status' => 'dipesan']);
    }

    public function test_admin_tidak_dapat_memverifikasi_pendaftaran_sendiri(): void
    {
        // Admin mengajukan pendaftaran sendiri.
        $this->actingAs($this->admin)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum));

        $jenazah = Jenazah::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();

        // Admin yang sama ditolak memverifikasi.
        $this->actingAs($this->admin)
            ->post(route('admin.verifikasi.setujui', $jenazah))
            ->assertForbidden();

        // Admin lain dapat memverifikasi.
        $this->actingAs($this->adminLain)
            ->post(route('admin.verifikasi.setujui', $jenazah))
            ->assertRedirect(route('admin.verifikasi.index'));

        $this->assertDatabaseHas('jenazah', ['id' => $jenazah->id, 'status_pendaftaran' => 'disetujui']);
    }

    public function test_verifikasi_ditahan_bila_tarif_belum_ditetapkan(): void
    {
        TarifRetribusi::query()->delete();

        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum));

        $jenazah = Jenazah::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.verifikasi.setujui', $jenazah))
            ->assertSessionHasErrors('pendaftaran');

        $this->assertDatabaseHas('lahan_makam', ['id' => $this->lahanUmum->id, 'status' => 'dipesan']);
        $this->assertDatabaseHas('jenazah', ['id' => $jenazah->id, 'status_pendaftaran' => 'menunggu']);
    }

    public function test_lahan_yang_sudah_dipesan_tidak_dapat_dipilih_lagi(): void
    {
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum));

        // Pendaftaran kedua pada lahan yang sama ditolak.
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum))
            ->assertSessionHasErrors('lahan_makam_id');

        $this->assertSame(1, Jenazah::where('lahan_makam_id', $this->lahanUmum->id)->count());
    }

    public function test_validasi_formulir_pendaftaran(): void
    {
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), [])
            ->assertSessionHasErrors(['nama', 'tanggal_wafat', 'tanggal_dimakamkan', 'lahan_makam_id', 'ahli_waris']);

        $this->assertDatabaseCount('jenazah', 0);
    }

    public function test_petugas_tidak_dapat_memverifikasi(): void
    {
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum));

        $jenazah = Jenazah::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();

        $this->actingAs($this->petugas)
            ->post(route('admin.verifikasi.setujui', $jenazah))
            ->assertForbidden();
    }

    public function test_penerbitan_tahunan_tidak_membuat_tagihan_ganda(): void
    {
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum));
        $jenazah = Jenazah::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();
        $this->actingAs($this->admin)->post(route('admin.verifikasi.setujui', $jenazah));

        $tahun = (int) now()->format('Y');
        $this->artisan('retribusi:terbitkan', ['tahun' => $tahun])->assertSuccessful();
        $this->artisan('retribusi:terbitkan', ['tahun' => $tahun])->assertSuccessful();

        $this->assertSame(1, Retribusi::where('lahan_makam_id', $this->lahanUmum->id)->where('tahun', $tahun)->count());
    }

    public function test_blok_yang_memiliki_lahan_tidak_dapat_dihapus(): void
    {
        $this->actingAs($this->admin)
            ->delete(route('admin.blok.destroy', $this->blokUmum))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('blok', ['id' => $this->blokUmum->id]);
    }

    public function test_pembatalan_pendaftaran_disetujui_tanpa_pembayaran(): void
    {
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum));
        $jenazah = Jenazah::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();
        $this->actingAs($this->admin)->post(route('admin.verifikasi.setujui', $jenazah));

        $this->actingAs($this->admin)
            ->post(route('admin.verifikasi.batalkan', $jenazah), ['alasan' => 'Salah input lahan'])
            ->assertRedirect(route('admin.verifikasi.index'));

        $this->assertDatabaseHas('lahan_makam', ['id' => $this->lahanUmum->id, 'status' => 'kosong']);
        $this->assertDatabaseMissing('retribusi', ['lahan_makam_id' => $this->lahanUmum->id]);
    }

    public function test_pembatalan_ditolak_bila_sudah_ada_pembayaran_lunas(): void
    {
        $this->actingAs($this->petugas)
            ->post(route('petugas.pendaftaran.store'), $this->payloadPendaftaran($this->lahanUmum));
        $jenazah = Jenazah::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();
        $this->actingAs($this->admin)->post(route('admin.verifikasi.setujui', $jenazah));

        $retribusi = Retribusi::where('lahan_makam_id', $this->lahanUmum->id)->firstOrFail();
        $this->actingAs($this->petugas)->post(route('petugas.retribusi.bayar', $retribusi), [
            'tgl_bayar' => now()->format('Y-m-d'),
            'dibayar_oleh' => 'Keluarga Santoso',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.verifikasi.batalkan', $jenazah), ['alasan' => 'Coba batalkan'])
            ->assertSessionHasErrors('pendaftaran');

        $this->assertDatabaseHas('lahan_makam', ['id' => $this->lahanUmum->id, 'status' => 'terisi']);
    }
}
