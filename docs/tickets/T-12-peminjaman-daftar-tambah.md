# T-12 — Peminjaman: daftar dan tambah

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 3 — Fitur Aplikasi |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-07, T-09 |
| Syarat terkait | 9, 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Anggota dapat mencatat peminjaman dan melihat riwayat miliknya; admin melihat seluruh peminjaman.

## Detail Tugas

1. Buat `PeminjamanController@index`: anggota hanya melihat baris dengan `user_id` miliknya (pembatasan di query, bukan di view); admin melihat semua.
2. Buat `PeminjamanController@create` dan `@store`: pilih buku, isi `catatan` (teks bebas). `user_id` diambil dari pengguna yang login, bukan dari input form.
3. Gunakan `DB::transaction` agar pengurangan stok dan pembuatan peminjaman konsisten; tolak bila stok 0.
4. Tampilkan `catatan` pada daftar dan detail dengan `{{ }}` (escape otomatis). Dilarang memakai `{!! !!}` untuk data pengguna.

## Checklist Penyelesaian

- [ ] Anggota hanya melihat peminjaman miliknya pada daftar.
- [ ] Stok berkurang saat peminjaman dibuat dan tidak bisa negatif.
- [ ] `user_id` tidak dapat dipalsukan lewat input form.
- [ ] Test lulus, commit dibuat, PROGRESS.md diperbarui.
