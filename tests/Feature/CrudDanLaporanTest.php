<?php

namespace Tests\Feature;

use App\Models\Blok;
use App\Models\LahanMakam;
use App\Models\TarifRetribusi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudDanLaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_menambah_blok_dan_lahan(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.blok.store'), [
            'nama_blok' => 'Blok F',
            'jenis' => 'khusus',
        ])->assertRedirect(route('admin.blok.index'));

        $blok = Blok::where('nama_blok', 'Blok F')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.lahan.store'), [
            'blok_id' => $blok->id,
            'jumlah' => 10,
        ])->assertRedirect(route('admin.lahan.index'));

        $this->assertSame(10, LahanMakam::where('blok_id', $blok->id)->count());
        $this->assertSame(10, LahanMakam::where('blok_id', $blok->id)->where('status', 'kosong')->count());
    }

    public function test_validasi_blok_nama_unik(): void
    {
        $admin = User::factory()->admin()->create();
        Blok::factory()->create(['nama_blok' => 'Blok A']);

        $this->actingAs($admin)->post(route('admin.blok.store'), [
            'nama_blok' => 'Blok A',
            'jenis' => 'umum',
        ])->assertSessionHasErrors('nama_blok');
    }

    public function test_validasi_tarif_pasangan_unik(): void
    {
        $admin = User::factory()->admin()->create();
        $tahun = (int) now()->format('Y');
        TarifRetribusi::factory()->create(['tahun' => $tahun, 'jenis_blok' => 'umum']);

        $this->actingAs($admin)->post(route('admin.tarif.store'), [
            'tahun' => $tahun,
            'jenis_blok' => 'umum',
            'nominal' => 200000,
            'jatuh_tempo' => $tahun.'-03-31',
        ])->assertSessionHasErrors('pasangan');
    }

    public function test_admin_dapat_membuat_akun_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'nama' => 'Petugas Baru',
            'email' => 'baru@simakam.test',
            'role' => 'petugas',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'baru@simakam.test', 'role' => 'petugas']);
    }

    public function test_laporan_dan_ekspor_pdf_dapat_diakses_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $blok = Blok::factory()->create(['jenis' => 'umum']);
        LahanMakam::factory()->count(3)->create(['blok_id' => $blok->id]);

        $this->actingAs($admin)->get(route('admin.laporan.lahan'))->assertOk()->assertSee('Rekap Lahan');
        $this->actingAs($admin)->get(route('admin.laporan.retribusi'))->assertOk();

        $pdf = $this->actingAs($admin)->get(route('admin.laporan.lahan.pdf'));
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('Content-Type'));

        $pdf2 = $this->actingAs($admin)->get(route('admin.laporan.retribusi.pdf'));
        $pdf2->assertOk();
        $this->assertStringContainsString('application/pdf', $pdf2->headers->get('Content-Type'));
    }

    public function test_pencarian_makam_publik_hanya_menampilkan_blok_dan_nomor(): void
    {
        $blok = Blok::factory()->create(['nama_blok' => 'Blok A', 'jenis' => 'umum']);
        $lahan = LahanMakam::factory()->terisi()->create(['blok_id' => $blok->id, 'nomor_lahan' => '07']);
        $jenazah = \App\Models\Jenazah::factory()->disetujui()->create([
            'lahan_makam_id' => $lahan->id,
            'nama' => 'Budi Santoso',
        ]);
        \App\Models\AhliWaris::factory()->create([
            'jenazah_id' => $jenazah->id,
            'nama' => 'Rahasia Keluarga',
            'no_hp' => '081299988877',
        ]);

        $this->get(route('cari-makam', ['q' => 'Budi Santoso']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Blok A')
            ->assertSee('07')
            ->assertDontSee('Rahasia Keluarga')
            ->assertDontSee('081299988877');
    }

    public function test_pencarian_jenazah_petugas(): void
    {
        $petugas = User::factory()->petugas()->create();
        \App\Models\Jenazah::factory()->create(['nama' => 'Slamet Riyadi']);
        \App\Models\Jenazah::factory()->create(['nama' => 'Joko Prasetyo']);

        $this->actingAs($petugas)->get(route('petugas.jenazah.index', ['q' => 'Slamet']))
            ->assertOk()
            ->assertSee('Slamet Riyadi')
            ->assertDontSee('Joko Prasetyo');
    }
}
