# T-05 — Model, relasi, factory, dan seeder akun uji

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 1 — Basis Data dan Autentikasi |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-03, T-04 |
| Syarat terkait | 2, 3 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Menyiapkan model Eloquent beserta data uji fiktif, termasuk tiga akun untuk pengujian.

## Detail Tugas

1. Model `User`: `$fillable` hanya `name`, `username`, `password`, `telepon_enc`. Kolom `role` tidak boleh masuk `$fillable`. Tambahkan metode `isAdmin()`.
2. Model `Buku` dan `Peminjaman`: tetapkan `$table` secara eksplisit (`buku`, `peminjaman`), definisikan relasi (`User hasMany Peminjaman`, `Buku hasMany Peminjaman`, `Peminjaman belongsTo User dan Buku`), serta cast tanggal.
3. Buat factory untuk `Buku` dan `Peminjaman` dengan data fiktif berbahasa Indonesia.
4. Buat `DatabaseSeeder`: akun `admin_perpus` (admin), `anggota_a` dan `anggota_b` (anggota). Password dibaca dari `.env` (`SEED_PASSWORD_ADMIN`, `SEED_PASSWORD_ANGGOTA`); `anggota_a` dan `anggota_b` sengaja memakai password yang sama untuk pengujian syarat 2. Nomor telepon fiktif dienkripsi lewat `AesGcmService`.
5. Tambahkan sekitar 15 buku fiktif dan beberapa peminjaman milik masing-masing anggota.
6. Tambahkan variabel `SEED_PASSWORD_*` ke `.env.example` tanpa nilai.

## Checklist Penyelesaian

- [ ] `php artisan migrate:fresh --seed` berhasil.
- [ ] Tiga akun uji terbentuk dan role-nya benar.
- [ ] Hash `anggota_a` dan `anggota_b` berbeda walaupun password sama.
- [ ] Tidak ada password tertulis di kode atau di repositori.
- [ ] Commit dibuat dan PROGRESS.md diperbarui.
