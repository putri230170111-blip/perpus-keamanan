<?php

namespace Tests\Feature\Keamanan;

use App\Models\User;
use App\Services\AesGcmService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProfilTeleponTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_profil(): void
    {
        $this->get('/profil')->assertRedirect('/login');
        $this->patch('/profil', [
            'name' => 'Tamu',
            'telepon' => '081234567890',
        ])->assertRedirect('/login');
    }

    public function test_pemilik_dapat_melihat_telepon_terdekripsi_di_profil(): void
    {
        $teleponAsli = '081234567890';
        $pemilik = User::factory()->create([
            'telepon_enc' => app(AesGcmService::class)->encrypt($teleponAsli),
        ]);

        $response = $this->actingAs($pemilik)->get('/profil');

        $response->assertOk();
        $response->assertSee($teleponAsli);
        $this->assertNotSame($teleponAsli, $pemilik->telepon_enc);
    }

    public function test_pemilik_dan_admin_diizinkan_policy_lihat_telepon(): void
    {
        $pemilik = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($pemilik)->allows('lihatTelepon', $pemilik));
        $this->assertTrue(Gate::forUser($admin)->allows('lihatTelepon', $pemilik));
    }

    public function test_anggota_lain_ditolak_403_saat_melihat_telepon_bukan_miliknya(): void
    {
        $pemilik = User::factory()->create();
        $anggotaLain = User::factory()->create();

        $this->assertTrue(Gate::forUser($anggotaLain)->denies('lihatTelepon', $pemilik));

        Route::middleware(['web', 'auth'])
            ->get('/_uji-telepon/{user}', function (User $user) {
                Gate::authorize('lihatTelepon', $user);

                return response($user->teleponTerdekripsi(), 200);
            });

        $this->actingAs($anggotaLain)
            ->get('/_uji-telepon/'.$pemilik->id)
            ->assertForbidden();

        $this->expectException(AuthorizationException::class);
        Gate::forUser($anggotaLain)->authorize('lihatTelepon', $pemilik);
    }

    public function test_mengubah_telepon_memperbarui_ciphertext_dengan_nonce_baru(): void
    {
        $aes = app(AesGcmService::class);
        $teleponAwal = '081211112222';
        $teleponBaru = '081399998888';

        $pemilik = User::factory()->create([
            'name' => 'Nama Awal',
            'telepon_enc' => $aes->encrypt($teleponAwal),
        ]);
        $ciphertextAwal = $pemilik->telepon_enc;

        $response = $this->actingAs($pemilik)->patch('/profil', [
            'name' => 'Nama Baru',
            'telepon' => $teleponBaru,
        ]);

        $response->assertRedirect('/profil');
        $response->assertSessionHasNoErrors();

        $pemilik->refresh();
        $this->assertSame('Nama Baru', $pemilik->name);
        $this->assertNotSame($ciphertextAwal, $pemilik->telepon_enc);
        $this->assertNotSame($teleponBaru, $pemilik->telepon_enc);
        $this->assertSame($teleponBaru, $pemilik->teleponTerdekripsi());

        // Simpan ulang nomor yang sama tetap menghasilkan ciphertext baru karena nonce acak.
        $ciphertextKedua = $pemilik->telepon_enc;
        $this->actingAs($pemilik)->patch('/profil', [
            'name' => 'Nama Baru',
            'telepon' => $teleponBaru,
        ])->assertRedirect('/profil');

        $pemilik->refresh();
        $this->assertNotSame($ciphertextKedua, $pemilik->telepon_enc);
        $this->assertSame($teleponBaru, $pemilik->teleponTerdekripsi());
    }
}
