<?php

namespace Tests\Feature\Keamanan;

use App\Models\Peminjaman;
use App\Models\User;
use App\Services\AesGcmService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManajemenAnggotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_melihat_mengubah_dan_menghapus_anggota(): void
    {
        $admin = User::factory()->admin()->create();
        $anggota = User::factory()->create([
            'telepon_enc' => app(AesGcmService::class)->encrypt('081234567890'),
        ]);

        $this->actingAs($admin)->get('/anggota')->assertOk()->assertSee($anggota->name);
        $this->actingAs($admin)->get('/anggota/'.$anggota->id)
            ->assertOk()
            ->assertSee('081234567890');

        $this->actingAs($admin)->put('/anggota/'.$anggota->id, [
            'name' => 'Nama Anggota Baru',
            'telepon' => '081399998888',
        ])->assertRedirect('/anggota/'.$anggota->id)
            ->assertSessionHasNoErrors();

        $anggota->refresh();
        $this->assertSame('Nama Anggota Baru', $anggota->name);
        $this->assertSame('081399998888', $anggota->teleponTerdekripsi());

        Peminjaman::factory()->create(['user_id' => $anggota->id]);

        $this->actingAs($admin)->delete('/anggota/'.$anggota->id)
            ->assertRedirect('/anggota')
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $anggota->id]);
        $this->assertDatabaseMissing('peminjaman', ['user_id' => $anggota->id]);
    }

    public function test_anggota_biasa_ditolak_mengakses_semua_route_manajemen(): void
    {
        $anggota = User::factory()->create();
        $target = User::factory()->create();

        $this->actingAs($anggota)->get('/anggota')->assertForbidden();
        $this->actingAs($anggota)->get('/anggota/'.$target->id)->assertForbidden();
        $this->actingAs($anggota)->put('/anggota/'.$target->id, [
            'name' => 'Tidak Diizinkan',
            'telepon' => '081234567890',
        ])->assertForbidden();
        $this->actingAs($anggota)->delete('/anggota/'.$target->id)->assertForbidden();
    }

    public function test_admin_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete('/anggota/'.$admin->id)
            ->assertRedirect('/anggota')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_tamu_ditolak_mengakses_manajemen_anggota(): void
    {
        $target = User::factory()->create();

        $this->get('/anggota')->assertRedirect('/login');
        $this->get('/anggota/'.$target->id)->assertRedirect('/login');
        $this->put('/anggota/'.$target->id, [
            'name' => 'Tamu',
            'telepon' => '081234567890',
        ])->assertRedirect('/login');
    }
}
