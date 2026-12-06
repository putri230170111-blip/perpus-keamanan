# T-03 — Migrasi basis data: users, buku, peminjaman

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 1 — Basis Data dan Autentikasi |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-02 |
| Syarat terkait | - |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Membentuk skema SQLite sesuai PRD, lengkap dengan kunci asing dan indeks.

## Detail Tugas

1. Ubah migrasi bawaan `users` (project masih baru, boleh diedit langsung): hapus kolom `email` dan `email_verified_at`; tambahkan `username` (string, unik), `telepon_enc` (text), dan `role` (string, bawaan `anggota`). Hapus pembuatan tabel `password_reset_tokens` karena fitur reset password tidak dipakai.
2. Buat migrasi `buku`: `judul`, `pengarang`, `penerbit` (nullable), `tahun` (nullable), `stok` (unsigned integer, bawaan 1), `timestamps`, serta indeks pada `judul`.
3. Buat migrasi `peminjaman`: `user_id` (kunci asing, `cascadeOnDelete`), `buku_id` (kunci asing, `restrictOnDelete`), `tanggal_pinjam`, `tanggal_kembali` (nullable), `status` (bawaan `dipinjam`), `catatan` (text, nullable), `timestamps`, serta indeks pada `user_id`.
4. Gunakan nama tabel tunggal `buku` dan `peminjaman` secara eksplisit di `Schema::create()`.
5. Pastikan kunci asing SQLite aktif (`foreign_key_constraints` bernilai true pada `config/database.php`).

## Checklist Penyelesaian

- [ ] `php artisan migrate:fresh` berhasil tanpa galat.
- [ ] Skema pada SQLite sesuai PRD (periksa dengan `php artisan db:table users`, `buku`, dan `peminjaman`).
- [ ] Kunci asing aktif: `DB::select('PRAGMA foreign_keys')` pada `php artisan tinker` mengembalikan nilai 1.
- [ ] Commit dibuat.
- [ ] PROGRESS.md diperbarui.

## Catatan

Pembatasan nilai `role` dan `status` dilakukan lewat validasi aplikasi karena query builder Laravel tidak menyediakan constraint CHECK untuk SQLite.
