<?php

namespace Tests\Feature\Keamanan;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PeranAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Daftarkan route uji sementara untuk memverifikasi alias middleware 'admin'.
        Route::middleware(['web', 'auth', 'admin'])
            ->get('/_uji-khusus-admin', fn () => response('khusus-admin', 200));
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_route_admin(): void
    {
        $response = $this->get('/_uji-khusus-admin');

        $response->assertRedirect('/login');
    }

    public function test_anggota_ditolak_dengan_403_saat_membuka_route_admin(): void
    {
        $anggota = User::factory()->create();

        $response = $this->actingAs($anggota)->get('/_uji-khusus-admin');

        $response->assertForbidden();
    }

    public function test_admin_diizinkan_dengan_200_saat_membuka_route_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/_uji-khusus-admin');

        $response->assertOk();
        $response->assertSee('khusus-admin');
    }
}
