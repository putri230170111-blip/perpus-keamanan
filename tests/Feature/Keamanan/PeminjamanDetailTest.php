<?php

namespace Tests\Feature\Keamanan;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemilik_dapat_melihat_dan_mengubah_catatan(): void
    {
        $anggota = User::factory()->create();
        $peminjaman = Peminjaman::factory()->create([
            'user_id' => $anggota->id,
            'catatan' => 'Catatan lama',
        ]);

        $this->actingAs($anggota)->get('/peminjaman/'.$peminjaman->id)
            ->assertOk()
            ->assertSee('Catatan lama');

        $this->actingAs($anggota)->get('/peminjaman/'.$peminjaman->id.'/edit')
            ->assertOk();

        $this->actingAs($anggota)->put('/peminjaman/'.$peminjaman->id, [
            'catatan' => '<script>alert("XSS")</script>',
            'status' => 'dikembalikan',
        ])->assertRedirect('/peminjaman/'.$peminjaman->id);

        $peminjaman->refresh();
        $this->assertSame('<script>alert("XSS")</script>', $peminjaman->catatan);
        $this->assertSame('dipinjam', $peminjaman->status);

        $this->actingAs($anggota)->get('/peminjaman/'.$peminjaman->id)
            ->assertSee('&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;', false);
    }

    public function test_kembalikan_mengubah_status_dan_menambah_stok(): void
    {
        $anggota = User::factory()->create();
        $buku = Buku::factory()->create(['stok' => 1]);
        $peminjaman = Peminjaman::factory()->create([
            'user_id' => $anggota->id,
            'buku_id' => $buku->id,
            'status' => 'dipinjam',
        ]);

        $this->actingAs($anggota)
            ->post('/peminjaman/'.$peminjaman->id.'/kembalikan')
            ->assertRedirect('/peminjaman/'.$peminjaman->id);

        $peminjaman->refresh();
        $this->assertSame('dikembalikan', $peminjaman->status);
        $this->assertNotNull($peminjaman->tanggal_kembali);
        $this->assertSame(2, $buku->refresh()->stok);
    }

    public function test_hapus_peminjaman_yang_dipinjam_mengembalikan_stok(): void
    {
        $anggota = User::factory()->create();
        $buku = Buku::factory()->create(['stok' => 2]);
        $peminjaman = Peminjaman::factory()->create([
            'user_id' => $anggota->id,
            'buku_id' => $buku->id,
            'status' => 'dipinjam',
        ]);

        $this->actingAs($anggota)
            ->delete('/peminjaman/'.$peminjaman->id)
            ->assertRedirect('/peminjaman');

        $this->assertDatabaseMissing('peminjaman', ['id' => $peminjaman->id]);
        $this->assertSame(3, $buku->refresh()->stok);
    }

    public function test_admin_dapat_mengubah_status_dan_menambah_stok_saat_kembali(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create(['stok' => 1]);
        $peminjaman = Peminjaman::factory()->create([
            'buku_id' => $buku->id,
            'status' => 'dipinjam',
        ]);

        $this->actingAs($admin)->put('/peminjaman/'.$peminjaman->id, [
            'catatan' => 'Dikembalikan oleh admin',
            'status' => 'dikembalikan',
        ])->assertRedirect('/peminjaman/'.$peminjaman->id);

        $peminjaman->refresh();
        $this->assertSame('dikembalikan', $peminjaman->status);
        $this->assertNotNull($peminjaman->tanggal_kembali);
        $this->assertSame(2, $buku->refresh()->stok);
    }
}
