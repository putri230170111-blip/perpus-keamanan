<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Peminjaman>
 */
class PeminjamanFactory extends Factory
{
    /**
     * Definisi nilai bawaan model Peminjaman (data fiktif berbahasa Indonesia).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $catatanContoh = [
            'Untuk referensi tugas kuliah.',
            'Dipinjam selama dua minggu.',
            'Kondisi buku baik saat diterima.',
            'Perlu dibawa untuk praktikum laboratorium.',
            null,
        ];

        return [
            'user_id' => User::factory(),
            'buku_id' => Buku::factory(),
            'tanggal_pinjam' => now()->subDays(fake()->numberBetween(1, 14))->toDateString(),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
            'catatan' => fake()->randomElement($catatanContoh),
        ];
    }

    /**
     * Menandai peminjaman sudah dikembalikan.
     */
    public function dikembalikan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()->toDateString(),
        ]);
    }
}
