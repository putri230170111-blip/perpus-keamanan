<?php

namespace Tests\Feature\Keamanan;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_buku(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/buku', [
            'judul' => 'Kriptografi Praktis',
            'pengarang' => 'Penulis Uji',
            'penerbit' => 'Penerbit Uji',
            'tahun' => 2026,
            'stok' => 3,
        ])->assertSessionHasNoErrors();

        $buku = Buku::where('judul', 'Kriptografi Praktis')->firstOrFail();

        $this->actingAs($admin)->put('/buku/'.$buku->id, [
            'judul' => 'Kriptografi Terapan',
            'pengarang' => 'Penulis Baru',
            'penerbit' => 'Penerbit Baru',
            'tahun' => 2025,
            'stok' => 5,
        ])->assertSessionHasNoErrors();

        $buku->refresh();
        $this->assertSame('Kriptografi Terapan', $buku->judul);
        $this->assertSame(5, $buku->stok);

        $this->actingAs($admin)->delete('/buku/'.$buku->id)
            ->assertRedirect('/buku')
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('buku', ['id' => $buku->id]);
    }

    public function test_anggota_hanya_dapat_melihat_daftar_dan_detail_buku(): void
    {
        $anggota = User::factory()->create();
        $buku = Buku::factory()->create();

        $this->actingAs($anggota)->get('/buku')->assertOk();
        $this->actingAs($anggota)->get('/buku/'.$buku->id)->assertOk();

        $this->actingAs($anggota)->get('/buku/create')->assertForbidden();
        $this->actingAs($anggota)->get('/buku/'.$buku->id.'/edit')->assertForbidden();
        $this->actingAs($anggota)->post('/buku', [
            'judul' => 'Tidak Diizinkan',
            'pengarang' => 'Penulis',
            'stok' => 1,
        ])->assertForbidden();
        $this->actingAs($anggota)->delete('/buku/'.$buku->id)->assertForbidden();
    }

    public function test_tamu_ditolak_mengakses_katalog_buku(): void
    {
        $buku = Buku::factory()->create();

        $this->get('/buku')->assertRedirect('/login');
        $this->get('/buku/'.$buku->id)->assertRedirect('/login');
        $this->get('/buku/create')->assertRedirect('/login');
    }

    public function test_validasi_menolak_data_buku_tidak_wajar(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->from('/buku/create')->post('/buku', [
            'judul' => '',
            'pengarang' => '',
            'tahun' => 1499,
            'stok' => -1,
        ])->assertRedirect('/buku/create')
            ->assertSessionHasErrors(['judul', 'pengarang', 'tahun', 'stok']);
    }

    public function test_buku_dengan_peminjaman_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create();
        Peminjaman::factory()->create([
            'buku_id' => $buku->id,
        ]);

        $this->actingAs($admin)->delete('/buku/'.$buku->id)
            ->assertRedirect('/buku')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('buku', ['id' => $buku->id]);
    }
}
