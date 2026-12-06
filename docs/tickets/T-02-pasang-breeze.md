# T-02 — Pasang Laravel Breeze (stack Blade)

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 0 — Persiapan |
| Ukuran | S (S kecil, M sedang, L besar) |
| Dependensi | T-01 |
| Syarat terkait | 2 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Menyediakan kerangka autentikasi (login, logout, sesi, proteksi CSRF) yang akan disesuaikan pada ticket berikutnya.

## Detail Tugas

1. Jalankan `composer require laravel/breeze --dev`, kemudian `php artisan breeze:install blade`.
2. Jalankan `npm install` dan `npm run build`, lalu `php artisan migrate`.
3. Pastikan `BCRYPT_ROUNDS=12` ada pada `.env` dan `.env.example`, serta `config/hashing.php` memakai driver `bcrypt`.
4. Jalankan `php artisan test` dan pastikan seluruh test bawaan lulus.
5. Catat daftar route bawaan (`php artisan route:list`) untuk dasar penyesuaian pada T-06.

## Checklist Penyelesaian

- [ ] Halaman `/login` dan `/register` bawaan Breeze dapat dibuka.
- [ ] `php artisan test` lulus.
- [ ] Driver hash terkonfirmasi `bcrypt` dengan 12 putaran.
- [ ] Commit dibuat dengan pesan yang jelas.
- [ ] PROGRESS.md diperbarui.
