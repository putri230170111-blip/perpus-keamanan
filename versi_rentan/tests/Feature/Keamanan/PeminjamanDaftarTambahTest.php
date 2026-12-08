<?php

namespace Tests\Feature\Keamanan;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanDaftarTambahTest extends TestCase
{
    use RefreshDatabase;

    public function test_anggota_hanya_melihat_peminjaman_miliknya(): void
    {
        $anggotaA = User::factory()->create();
        $anggotaB = User::factory()->create();

        $peminjamanA = Peminjaman::factory()->create([
            'user_id' => $anggotaA->id,
            'catatan' => 'Peminjaman milik anggota A',
        ]);
        Peminjaman::factory()->create([
            'user_id' => $anggotaB->id,
            'catatan' => 'Peminjaman milik anggota B',
        ]);

        $response = $this->actingAs($anggotaA)->get('/peminjaman');

        $response->assertOk();
        $response->assertSee('Peminjaman milik anggota A');
        $response->assertDontSee('Peminjaman milik anggota B');
        $this->assertDatabaseHas('peminjaman', ['id' => $peminjamanA->id]);
    }

    public function test_peminjaman_mengambil_user_dari_login_dan_mengurangi_stok(): void
    {
        $anggota = User::factory()->create();
        $buku = Buku::factory()->create(['stok' => 3]);

        $this->actingAs($anggota)->from('/peminjaman/create')->post('/peminjaman', [
            'buku_id' => $buku->id,
            'catatan' => '<script>alert("XSS")</script>',
            'user_id' => User::factory()->create()->id,
        ])->assertRedirect('/peminjaman');

        $this->assertDatabaseHas('peminjaman', [
            'user_id' => $anggota->id,
            'buku_id' => $buku->id,
            'status' => 'dipinjam',
        ]);

        $this->assertSame(2, $buku->refresh()->stok);

        $this->actingAs($anggota)->get('/peminjaman')
            ->assertSee('&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;', false);
    }

    public function test_peminjaman_ditolak_jika_stok_habis(): void
    {
        $anggota = User::factory()->create();
        $buku = Buku::factory()->create(['stok' => 0]);

        $this->actingAs($anggota)->from('/peminjaman/create')->post('/peminjaman', [
            'buku_id' => $buku->id,
            'catatan' => 'Tidak boleh tersimpan',
        ])->assertRedirect('/peminjaman/create')
            ->assertSessionHasErrors('buku_id');

        $this->assertDatabaseMissing('peminjaman', [
            'user_id' => $anggota->id,
            'buku_id' => $buku->id,
        ]);
        $this->assertSame(0, $buku->refresh()->stok);
    }

    public function test_admin_dapat_melihat_semua_peminjaman(): void
    {
        $admin = User::factory()->admin()->create();
        Peminjaman::factory()->count(2)->create();

        $this->actingAs($admin)->get('/peminjaman')
            ->assertOk()
            ->assertSee('Anggota');
    }
}
