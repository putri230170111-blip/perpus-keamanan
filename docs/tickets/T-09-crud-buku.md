# T-09 — CRUD buku (khusus admin)

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 3 — Fitur Aplikasi |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-07 |
| Syarat terkait | - |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Admin dapat mengelola data buku; anggota dapat melihat katalog.

## Detail Tugas

1. Buat `BukuController` resource, `StoreBukuRequest`, dan `UpdateBukuRequest` dengan aturan validasi (judul dan pengarang wajib, tahun 1500–2100, stok bilangan bulat tidak negatif).
2. Route tulis (`create`, `store`, `edit`, `update`, `destroy`) berada di dalam middleware `admin`; route `index` dan `show` terbuka bagi pengguna yang sudah login.
3. Buat view Blade untuk daftar (dengan paginasi), form, dan detail. Seluruh keluaran memakai `{{ }}`.
4. Tangani kegagalan hapus pada buku yang masih punya peminjaman (batasan `restrictOnDelete`) dengan pesan yang jelas, bukan galat 500.
5. Tulis feature test untuk operasi tambah, ubah, hapus, dan penolakan akses anggota.

## Checklist Penyelesaian

- [ ] Admin dapat menambah, melihat, mengubah, dan menghapus buku.
- [ ] Anggota hanya bisa melihat daftar dan detail.
- [ ] Validasi menolak data tidak wajar.
- [ ] Test lulus, commit dibuat, PROGRESS.md diperbarui.
