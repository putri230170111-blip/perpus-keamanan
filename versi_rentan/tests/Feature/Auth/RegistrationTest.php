<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\AesGcmService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_with_encrypted_phone_and_bcrypt_hash(): void
    {
        $teleponFiktif = '081234567890';
        $passwordSama = 'sandi-uji-aman-123';

        $response = $this->post('/register', [
            'name' => 'Anggota Baru',
            'username' => 'anggota_baru_1',
            'telepon' => $teleponFiktif,
            'password' => $passwordSama,
            'password_confirmation' => $passwordSama,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('username', 'anggota_baru_1')->firstOrFail();
        $this->assertSame('anggota', $user->role);
        $this->assertNotSame($passwordSama, $user->password);
        $this->assertTrue(Hash::check($passwordSama, $user->password));
        $this->assertNotSame($teleponFiktif, $user->telepon_enc);
        $this->assertSame($teleponFiktif, app(AesGcmService::class)->decrypt($user->telepon_enc));

        // Daftar pengguna kedua dengan password sama untuk memastikan salt bcrypt menghasilkan hash berbeda.
        $this->post('/logout');
        $this->post('/register', [
            'name' => 'Anggota Kedua',
            'username' => 'anggota_baru_2',
            'telepon' => '081298765432',
            'password' => $passwordSama,
            'password_confirmation' => $passwordSama,
        ]);

        $userKedua = User::where('username', 'anggota_baru_2')->firstOrFail();
        $this->assertNotSame($user->password, $userKedua->password);
    }

    public function test_registration_rejects_password_shorter_than_eight_characters(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Anggota Pendek',
            'username' => 'anggota_pendek',
            'telepon' => '081234567890',
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['username' => 'anggota_pendek']);
    }

    public function test_registration_ignores_role_input_and_always_assigns_anggota(): void
    {
        $response = $this->post('/register', [
            'name' => 'Percobaan Admin',
            'username' => 'coba_admin',
            'telepon' => '081234567890',
            'password' => 'sandi-kuat-890',
            'password_confirmation' => 'sandi-kuat-890',
            'role' => 'admin',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('username', 'coba_admin')->firstOrFail();
        $this->assertSame('anggota', $user->role);
        $this->assertFalse($user->isAdmin());
    }
}
