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

class ImprovementTest extends TestCase
{
    use RefreshDatabase;

    public function test_tambah_lahan_massal_melanjutkan_nomor_numerik_di_atas_99(): void
    {
        $admin = User::factory()->admin()->create();
        $blok = Blok::factory()->create(['nama_blok' => 'Blok A', 'jenis' => 'umum']);

        // Simulasikan nomor '99' dan '260' yang sebelumnya memicu bug MAX string ('99' > '260').
        LahanMakam::factory()->create(['blok_id' => $blok->id, 'nomor_lahan' => '99']);
        LahanMakam::factory()->create(['blok_id' => $blok->id, 'nomor_lahan' => '100']);
        LahanMakam::factory()->create(['blok_id' => $blok->id, 'nomor_lahan' => '260']);

        $this->actingAs($admin)->post(route('admin.lahan.store'), [
            'blok_id' => $blok->id,
            'jumlah' => 2,
        ])->assertRedirect(route('admin.lahan.index'));

        $this->assertDatabaseHas('lahan_makam', ['blok_id' => $blok->id, 'nomor_lahan' => '261']);
        $this->assertDatabaseHas('lahan_makam', ['blok_id' => $blok->id, 'nomor_lahan' => '262']);
    }

    public function test_batas_tanggal_tunggakan_konsisten_pada_hari_jatuh_tempo(): void
    {
        $lahan = LahanMakam::factory()->terisi()->create();

        $jatuhHariIni = Retribusi::factory()->create([
            'lahan_makam_id' => $lahan->id,
            'tahun' => now()->year,
            'status' => Retribusi::BELUM,
            'jatuh_tempo' => now()->format('Y-m-d'),
        ]);

        $lewatKemarin = Retribusi::factory()->create([
            'lahan_makam_id' => $lahan->id,
            'tahun' => now()->year - 1,
            'status' => Retribusi::BELUM,
            'jatuh_tempo' => now()->subDay()->format('Y-m-d'),
        ]);

        $this->assertFalse($jatuhHariIni->isTunggakan());
        $this->assertTrue($lewatKemarin->isTunggakan());
    }

    public function test_kuitansi_pdf_retribusi_lunas_dan_isolasi_keluarga(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();
        $keluargaA = User::factory()->ahliWaris()->create();
        $keluargaB = User::factory()->ahliWaris()->create();

        $lahanA = LahanMakam::factory()->terisi()->create();
        $jenazahA = Jenazah::factory()->disetujui()->create(['lahan_makam_id' => $lahanA->id]);
        AhliWaris::factory()->create(['jenazah_id' => $jenazahA->id, 'user_id' => $keluargaA->id]);

        $retribusiLunas = Retribusi::factory()->create([
            'lahan_makam_id' => $lahanA->id,
            'tahun' => now()->year,
            'status' => Retribusi::LUNAS,
            'tgl_bayar' => now()->format('Y-m-d'),
            'dibayar_oleh' => 'Keluarga A',
            'dicatat_oleh' => $petugas->id,
        ]);

        $retribusiBelum = Retribusi::factory()->create([
            'lahan_makam_id' => $lahanA->id,
            'tahun' => now()->year - 1,
            'status' => Retribusi::BELUM,
        ]);

        // Admin, Petugas, dan Keluarga A dapat mengunduh kuitansi lunas.
        $pdfAdmin = $this->actingAs($admin)->get(route('admin.retribusi.kuitansi', $retribusiLunas));
        $pdfAdmin->assertOk();
        $this->assertStringContainsString('application/pdf', $pdfAdmin->headers->get('Content-Type'));

        $pdfPetugas = $this->actingAs($petugas)->get(route('petugas.retribusi.kuitansi', $retribusiLunas));
        $pdfPetugas->assertOk();
        $this->assertStringContainsString('application/pdf', $pdfPetugas->headers->get('Content-Type'));

        $pdfKeluarga = $this->actingAs($keluargaA)->get(route('keluarga.retribusi.kuitansi', $retribusiLunas));
        $pdfKeluarga->assertOk();
        $this->assertStringContainsString('application/pdf', $pdfKeluarga->headers->get('Content-Type'));

        // Keluarga B dilarang mengunduh kuitansi milik Keluarga A.
        $this->actingAs($keluargaB)->get(route('keluarga.retribusi.kuitansi', $retribusiLunas))->assertForbidden();

        // Tagihan belum lunas tidak dapat dicetak kuitansinya.
        $this->actingAs($admin)->get(route('admin.retribusi.kuitansi', $retribusiBelum))
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_ekspor_csv_laporan_lahan_dan_retribusi(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();
        $blok = Blok::factory()->create(['nama_blok' => 'Blok A', 'jenis' => 'umum']);
        $lahan = LahanMakam::factory()->terisi()->create(['blok_id' => $blok->id]);
        Retribusi::factory()->create(['lahan_makam_id' => $lahan->id, 'tahun' => now()->year]);

        $csvLahan = $this->actingAs($admin)->get(route('admin.laporan.lahan.csv'));
        $csvLahan->assertOk();
        $this->assertStringContainsString('text/csv', $csvLahan->headers->get('Content-Type'));
        $this->assertStringContainsString('Blok A', $csvLahan->streamedContent());

        $csvRetribusi = $this->actingAs($admin)->get(route('admin.laporan.retribusi.csv', ['tahun' => now()->year]));
        $csvRetribusi->assertOk();
        $this->assertStringContainsString('text/csv', $csvRetribusi->headers->get('Content-Type'));
        $this->assertStringContainsString('Blok A', $csvRetribusi->streamedContent());

        // Petugas ditolak mengekspor laporan admin.
        $this->actingAs($petugas)->get(route('admin.laporan.lahan.csv'))->assertForbidden();
    }

    public function test_pencarian_jenazah_petugas_mendukung_nomor_lahan(): void
    {
        $petugas = User::factory()->petugas()->create();
        $blok = Blok::factory()->create(['nama_blok' => 'Blok C', 'jenis' => 'umum']);
        $lahan = LahanMakam::factory()->terisi()->create(['blok_id' => $blok->id, 'nomor_lahan' => '77']);
        Jenazah::factory()->disetujui()->create(['lahan_makam_id' => $lahan->id, 'nama' => 'Hendra Wijaya']);

        $this->actingAs($petugas)->get(route('petugas.jenazah.index', ['q' => '77']))
            ->assertOk()
            ->assertSee('Hendra Wijaya');
    }

    public function test_mode_denah_dan_filter_blok_pencarian_publik(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();
        $blokA = Blok::factory()->create(['nama_blok' => 'Blok A', 'jenis' => 'umum']);
        $blokB = Blok::factory()->create(['nama_blok' => 'Blok B', 'jenis' => 'khusus']);
        $lahanA = LahanMakam::factory()->terisi()->create(['blok_id' => $blokA->id, 'nomor_lahan' => '01']);
        $lahanKosong = LahanMakam::factory()->create(['blok_id' => $blokB->id, 'nomor_lahan' => '02', 'status' => 'kosong']);
        Jenazah::factory()->disetujui()->create(['lahan_makam_id' => $lahanA->id, 'nama' => 'Hasan Basri']);

        $this->get(route('cari-makam', ['blok_id' => $blokA->id]))
            ->assertOk()
            ->assertSee('Hasan Basri');

        $this->actingAs($admin)->get(route('admin.lahan.index', ['view' => 'denah']))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.lahan.index', ['view' => 'denah']))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.pendaftaran.create', ['lahan_id' => $lahanKosong->id]))->assertOk();
    }
}
