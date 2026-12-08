<?php

namespace Tests\Feature\Keamanan;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PencarianBukuTest extends TestCase
{
    use RefreshDatabase;

    public function test_pencarian_judul_dan_pengarang_mengembalikan_buku_yang_sesuai(): void
    {
        $anggota = User::factory()->create();
        Buku::factory()->create([
            'judul' => 'Kriptografi Praktis',
            'pengarang' => 'Penulis Satu',
        ]);
        Buku::factory()->create([
            'judul' => 'Jaringan Komputer',
            'pengarang' => 'Penulis Dua',
        ]);

        $this->actingAs($anggota)
            ->get('/buku?q=Kriptografi')
            ->assertOk()
            ->assertSee('Kriptografi Praktis')
            ->assertDontSee('Jaringan Komputer');

        $this->actingAs($anggota)
            ->get('/buku?q=Penulis Dua')
            ->assertOk()
            ->assertSee('Jaringan Komputer')
            ->assertDontSee('Kriptografi Praktis');
    }

    public function test_input_berbahaya_diperlakukan_sebagai_teks_biasa(): void
    {
        $anggota = User::factory()->create();
        Buku::factory()->create([
            'judul' => 'Buku Rahasia',
            'pengarang' => 'Penulis Normal',
        ]);

        $payloadSqlInjection = "' OR 1=1 --";
        $payloadUnion = "%' UNION SELECT ...";

        $this->actingAs($anggota)
            ->get('/buku?'.http_build_query(['q' => $payloadSqlInjection]))
            ->assertOk()
            ->assertDontSee('Buku Rahasia');

        $this->actingAs($anggota)
            ->get('/buku?'.http_build_query(['q' => $payloadUnion]))
            ->assertOk()
            ->assertDontSee('Buku Rahasia');
    }
}
