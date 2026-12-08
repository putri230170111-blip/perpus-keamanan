# perpus-keamanan

Aplikasi Perpustakaan berbasis **Laravel + SQLite** untuk Project Perorangan Pengganti UTS mata kuliah Keamanan Sistem Komputer.

## Struktur repositori

- **Root repositori** — versi aman aplikasi (kontrol keamanan diterapkan).
- **`versi_rentan/`** — versi rentan untuk keperluan demonstrasi (SQLi, XSS, IDOR).

## Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

> Berkas `.env`, database SQLite, `vendor/`, dan `node_modules/` tidak disertakan di repositori.
