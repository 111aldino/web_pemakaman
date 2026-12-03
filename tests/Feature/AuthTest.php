<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_login_dan_diarahkan_ke_dashboard_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_petugas_dapat_login_dan_diarahkan_ke_dashboard_petugas(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->post('/login', [
            'email' => $petugas->email,
            'password' => 'password',
        ])->assertRedirect(route('petugas.dashboard'));
    }

    public function test_ahli_waris_dapat_login_dan_diarahkan_ke_beranda_keluarga(): void
    {
        $keluarga = User::factory()->ahliWaris()->create();

        $this->post('/login', [
            'email' => $keluarga->email,
            'password' => 'password',
        ])->assertRedirect(route('keluarga.beranda'));
    }

    public function test_login_dengan_kata_sandi_salah_ditolak(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('landing'));
        $this->assertGuest();
    }

    public function test_halaman_login_dapat_dibuka_tamu(): void
    {
        $this->get('/login')->assertOk()->assertSee('SIMAKAM');
    }

    public function test_landing_page_dapat_dibuka_tamu(): void
    {
        $this->get('/')->assertOk()->assertSee('Peristirahatan terakhir');
    }
}
