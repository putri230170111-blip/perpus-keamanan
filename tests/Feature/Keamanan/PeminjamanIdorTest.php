<?php

namespace Tests\Feature\Keamanan;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanIdorTest extends TestCase
{
    use RefreshDatabase;

    public function test_anggota_a_tidak_dapat_mengakses_peminjaman_anggota_b(): void
    {
        $anggotaA = User::factory()->create();
        $anggotaB = User::factory()->create();
        $peminjamanB = Peminjaman::factory()->create([
            'user_id' => $anggotaB->id,
        ]);

        $this->actingAs($anggotaA)->get('/peminjaman/'.$peminjamanB->id)->assertForbidden();
        $this->actingAs($anggotaA)->get('/peminjaman/'.$peminjamanB->id.'/edit')->assertForbidden();
        $this->actingAs($anggotaA)->put('/peminjaman/'.$peminjamanB->id, [
            'catatan' => 'Percobaan IDOR',
        ])->assertForbidden();
        $this->actingAs($anggotaA)->post('/peminjaman/'.$peminjamanB->id.'/kembalikan')->assertForbidden();
        $this->actingAs($anggotaA)->delete('/peminjaman/'.$peminjamanB->id)->assertForbidden();
    }

    public function test_admin_dapat_mengakses_peminjaman_anggota_lain(): void
    {
        $admin = User::factory()->admin()->create();
        $anggota = User::factory()->create();
        $peminjaman = Peminjaman::factory()->create([
            'user_id' => $anggota->id,
        ]);

        $this->actingAs($admin)->get('/peminjaman/'.$peminjaman->id)->assertOk();
        $this->actingAs($admin)->get('/peminjaman/'.$peminjaman->id.'/edit')->assertOk();
        $this->actingAs($admin)->put('/peminjaman/'.$peminjaman->id, [
            'catatan' => 'Diperbarui admin',
            'status' => 'dipinjam',
        ])->assertRedirect('/peminjaman/'.$peminjaman->id);
        $this->actingAs($admin)->delete('/peminjaman/'.$peminjaman->id)
            ->assertRedirect('/peminjaman');
    }
}
