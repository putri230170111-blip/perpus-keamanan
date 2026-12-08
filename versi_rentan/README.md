# Versi Rentan — Perpustakaan Aman (Demonstrasi)

Folder ini berisi salinan aplikasi **Perpustakaan Aman** dengan tampilan dan fitur yang sama persis dengan versi aman, namun sengaja disisipkan tiga kerentanan berikut untuk keperluan demonstrasi dan perbandingan (sesuai tiket T-18, T-19, T-20):

1. **SQL Injection (T-18)** pada pencarian buku di `app/Http/Controllers/BukuController.php` (`DB::select` dengan penggabungan string langsung).
2. **Stored XSS (T-19)** pada kolom `catatan` peminjaman di `resources/views/peminjaman/index.blade.php` dan `resources/views/peminjaman/show.blade.php` (menggunakan `{!! ... !!}` tanpa escape).
3. **IDOR (T-20)** pada detail/aksi peminjaman di `app/Http/Controllers/PeminjamanController.php` (tanpa `$this->authorize()`).

> [!CAUTION]
> **Jangan menjalankan versi rentan pada jaringan publik.** Jalankan hanya di `127.0.0.1`.

## Cara Menjalankan

```powershell
cd versi_rentan
php artisan serve --host=127.0.0.1 --port=8001
```

Buka di browser: `http://127.0.0.1:8001`
