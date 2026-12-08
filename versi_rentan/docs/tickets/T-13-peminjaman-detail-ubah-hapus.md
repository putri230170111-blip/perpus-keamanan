# T-13 — Peminjaman: detail, ubah, kembalikan, hapus

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 3 — Fitur Aplikasi |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-12 |
| Syarat terkait | 9, 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Melengkapi siklus CRUD peminjaman dengan halaman berbasis ID di URL.

## Detail Tugas

1. Tambahkan `show` (`/peminjaman/{peminjaman}`), `edit`, `update`, dan `destroy` dengan route model binding.
2. Aksi `kembalikan`: ubah status menjadi `dikembalikan`, isi `tanggal_kembali`, dan tambahkan stok kembali dalam transaksi.
3. Pada `update`, hanya `catatan` yang dapat diubah anggota; admin dapat mengubah status.
4. Sementara pemeriksaan kepemilikan belum dipasang, tandai dengan komentar `// TODO T-14` pada setiap metode yang akan diberi otorisasi.

## Checklist Penyelesaian

- [x] Detail, ubah, kembalikan, dan hapus berfungsi untuk pemilik data.
- [x] Stok konsisten setelah pengembalian dan penghapusan.
- [x] Seluruh titik yang perlu otorisasi sudah ditandai TODO T-14.
- [x] Commit dibuat, PROGRESS.md diperbarui.
