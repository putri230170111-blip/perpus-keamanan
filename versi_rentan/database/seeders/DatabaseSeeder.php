<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\AesGcmService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Isi basis data dengan akun uji fiktif, katalog buku, dan contoh peminjaman.
     */
    public function run(): void
    {
        $passwordAdmin = (string) env('SEED_PASSWORD_ADMIN', '');
        $passwordAnggota = (string) env('SEED_PASSWORD_ANGGOTA', '');

        if (strlen($passwordAdmin) < 8 || strlen($passwordAnggota) < 8) {
            throw new RuntimeException('SEED_PASSWORD_ADMIN dan SEED_PASSWORD_ANGGOTA minimal 8 karakter wajib diatur di .env.');
        }

        $aes = app(AesGcmService::class);

        $admin = User::create([
            'name' => 'Administrator Perpustakaan',
            'username' => 'admin@perpus.test',
            'password' => Hash::make($passwordAdmin),
            'telepon_enc' => $aes->encrypt('081200000001'),
        ]);
        $admin->role = 'admin';
        $admin->save();

        // Dua akun anggota memakai password mentah sama untuk uji salt bcrypt (syarat 2).
        $anggotaA = User::create([
            'name' => 'Putri Satu',
            'username' => 'putri1@perpus.test',
            'password' => Hash::make($passwordAnggota),
            'telepon_enc' => $aes->encrypt('081200000002'),
        ]);
        $anggotaA->role = 'anggota';
        $anggotaA->save();

        $anggotaB = User::create([
            'name' => 'Putri Dua',
            'username' => 'putri2@perpus.test',
            'password' => Hash::make($passwordAnggota),
            'telepon_enc' => $aes->encrypt('081200000003'),
        ]);
        $anggotaB->role = 'anggota';
        $anggotaB->save();

        $daftarBuku = Buku::factory()->count(15)->create();

        Peminjaman::factory()->create([
            'user_id' => $anggotaA->id,
            'buku_id' => $daftarBuku[0]->id,
            'status' => 'dipinjam',
            'tanggal_kembali' => null,
            'catatan' => 'Peminjaman aktif anggota A untuk referensi kuliah.',
        ]);

        Peminjaman::factory()->dikembalikan()->create([
            'user_id' => $anggotaA->id,
            'buku_id' => $daftarBuku[1]->id,
            'catatan' => 'Buku sudah dikembalikan tepat waktu oleh anggota A.',
        ]);

        Peminjaman::factory()->create([
            'user_id' => $anggotaB->id,
            'buku_id' => $daftarBuku[2]->id,
            'status' => 'dipinjam',
            'tanggal_kembali' => null,
            'catatan' => 'Peminjaman aktif anggota B untuk praktikum.',
        ]);

        Peminjaman::factory()->dikembalikan()->create([
            'user_id' => $anggotaB->id,
            'buku_id' => $daftarBuku[3]->id,
            'catatan' => 'Riwayat peminjaman selesai milik anggota B.',
        ]);
    }
}
