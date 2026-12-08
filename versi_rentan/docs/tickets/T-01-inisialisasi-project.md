# T-01 — Inisialisasi project Laravel, SQLite, dan Git

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 0 — Persiapan |
| Ukuran | S (S kecil, M sedang, L besar) |
| Dependensi | - |
| Syarat terkait | - |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Memiliki project Laravel kosong yang berjalan dengan SQLite dan sudah berada di bawah kendali versi Git.

## Detail Tugas

1. Pastikan PHP 8.4, Composer, Node.js, dan Git tersedia (Laragon).
2. Buat project di folder sementara dengan `composer create-project laravel/laravel perpustakaan-aman`. Pindahkan seluruh isinya ke direktori utama project yang sudah memuat `docs/` dan `AGENTS.md`, jangan sampai kedua item itu tertimpa.
3. Atur `.env`: `DB_CONNECTION=sqlite`, `APP_NAME="Perpustakaan Aman"`, `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta`. Pastikan berkas `database/database.sqlite` ada.
4. Jalankan `php artisan migrate`, lalu `php artisan serve` dan buka halaman awal di peramban.
5. Periksa `.gitignore`: `.env`, `database/*.sqlite*`, `*.pem`, `*.enc`, `password.txt`, dan folder `vendor/` serta `node_modules/` tidak boleh ikut ter-commit.
6. Buat `.env.example` yang tidak memuat nilai rahasia apa pun.
7. Jalankan `git init`, lalu buat commit awal yang memuat project dan folder `docs/`.

## Checklist Penyelesaian

- [x] `php artisan serve` menampilkan halaman awal Laravel tanpa galat.
- [x] `php artisan migrate` berhasil dan `database/database.sqlite` terbentuk.
- [x] `.env` tidak tercantum pada `git status` (sudah di-ignore).
- [x] Commit awal sudah dibuat.
- [x] PROGRESS.md diperbarui.
