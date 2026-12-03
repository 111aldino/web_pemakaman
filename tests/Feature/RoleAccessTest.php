<?php

namespace Tests\Feature;

use App\Models\AhliWaris;
use App\Models\Jenazah;
use App\Models\LahanMakam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_ditolak_mengakses_halaman_admin(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($petugas)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('admin.tarif.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('admin.laporan.lahan'))->assertForbidden();
        $this->actingAs($petugas)->get(route('admin.verifikasi.index'))->assertForbidden();
    }

    public function test_ahli_waris_ditolak_mengakses_halaman_pengelolaan(): void
    {
        $keluarga = User::factory()->ahliWaris()->create();

        $this->actingAs($keluarga)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($keluarga)->get(route('petugas.dashboard'))->assertForbidden();
        $this->actingAs($keluarga)->get(route('petugas.pendaftaran.create'))->assertForbidden();
        $this->actingAs($keluarga)->get(route('petugas.jenazah.index'))->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login_untuk_halaman_terproteksi(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('keluarga.beranda'))->assertRedirect(route('login'));
    }

    public function test_ahli_waris_tidak_dapat_melihat_lahan_keluarga_lain(): void
    {
        $keluargaA = User::factory()->ahliWaris()->create();
        $keluargaB = User::factory()->ahliWaris()->create();

        $lahanB = LahanMakam::factory()->terisi()->create();
        $jenazahB = Jenazah::factory()->disetujui()->create(['lahan_makam_id' => $lahanB->id]);
        AhliWaris::factory()->create(['jenazah_id' => $jenazahB->id, 'user_id' => $keluargaB->id]);

        // Keluarga A mengubah ID pada URL menjadi lahan keluarga B -> ditolak.
        $this->actingAs($keluargaA)->get(route('keluarga.lahan', $lahanB))->assertForbidden();

        // Keluarga B dapat membuka lahannya sendiri.
        $this->actingAs($keluargaB)->get(route('keluarga.lahan', $lahanB))->assertOk();
    }

    public function test_beranda_keluarga_hanya_menampilkan_data_sendiri(): void
    {
        $keluargaA = User::factory()->ahliWaris()->create();
        $keluargaB = User::factory()->ahliWaris()->create();

        $jenazahA = Jenazah::factory()->disetujui()->create(['nama' => 'Jenazah Keluarga A']);
        AhliWaris::factory()->create(['jenazah_id' => $jenazahA->id, 'user_id' => $keluargaA->id]);

        $jenazahB = Jenazah::factory()->disetujui()->create(['nama' => 'Jenazah Keluarga B']);
        AhliWaris::factory()->create(['jenazah_id' => $jenazahB->id, 'user_id' => $keluargaB->id]);

        $this->actingAs($keluargaA)->get(route('keluarga.beranda'))
            ->assertOk()
            ->assertSee('Jenazah Keluarga A')
            ->assertDontSee('Jenazah Keluarga B');
    }
}
