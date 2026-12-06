<?php

namespace Database\Factories;

use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Definisi nilai bawaan model Buku (data fiktif berbahasa Indonesia).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $awalanJudul = [
            'Pengantar',
            'Dasar-Dasar',
            'Panduan Praktis',
            'Algoritma dan Struktur',
            'Keamanan',
            'Jaringan',
            'Sistem Operasi',
            'Rekayasa Perangkat Lunak',
            'Basis Data',
            'Pemrograman Web',
        ];

        $topikJudul = [
            'Informatika Modern',
            'Kriptografi Terapan',
            'Komputer Lanjut',
            'Aplikasi Aman',
            'Arsitektur Sistem',
            'SQLite dan Laravel',
            'Pertahanan Siber',
            'Audit Keamanan',
        ];

        $penerbitList = [
            'Pustaka Nusantara',
            'Gramedia Edukasi',
            'Informatika Press',
            'Andi Publisher',
            'Deepublish Karya',
        ];

        return [
            'judul' => fake()->randomElement($awalanJudul).' '.fake()->randomElement($topikJudul),
            'pengarang' => fake()->name(),
            'penerbit' => fake()->randomElement($penerbitList),
            'tahun' => fake()->numberBetween(2005, 2025),
            'stok' => fake()->numberBetween(1, 8),
        ];
    }
}
