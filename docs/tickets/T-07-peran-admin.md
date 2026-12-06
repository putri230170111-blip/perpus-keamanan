# T-07 — Peran admin: middleware dan helper akses

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 1 — Basis Data dan Autentikasi |
| Ukuran | S (S kecil, M sedang, L besar) |
| Dependensi | T-06 |
| Syarat terkait | 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Memisahkan hak akses admin dan anggota di sisi server.

## Detail Tugas

1. Buat middleware `EnsureAdmin` (alias `admin`) yang mengembalikan 403 bagi non-admin.
2. Daftarkan alias middleware pada `bootstrap/app.php`.
3. Tambahkan tautan navigasi yang menyesuaikan peran (admin melihat menu Buku dan Anggota; anggota hanya menu miliknya). Penyembunyian menu hanya kemudahan tampilan, bukan pengamanan.
4. Tulis feature test: anggota yang membuka route admin menerima 403, admin menerima 200.

## Checklist Penyelesaian

- [x] Route admin tidak bisa diakses anggota walaupun URL diketik langsung.
- [x] Test akses admin dan anggota lulus.
- [x] Commit dibuat dan PROGRESS.md diperbarui.
