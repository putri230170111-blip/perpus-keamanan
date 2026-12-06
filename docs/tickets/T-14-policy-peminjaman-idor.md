# T-14 — Otorisasi peminjaman dengan Policy (anti-IDOR)

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 4 — Pengamanan Sesi dan Akses |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-13 |
| Syarat terkait | 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Menutup celah IDOR: setiap permintaan data peminjaman diperiksa kepemilikannya di server.

## Detail Tugas

1. Buat `PeminjamanPolicy` dengan metode `view`, `update`, `delete`: diizinkan bila `user_id` sama dengan pengguna yang login atau pengguna berperan admin.
2. Terapkan `$this->authorize()` pada seluruh metode yang menerima ID peminjaman, lalu hapus penanda TODO T-14.
3. Pastikan penolakan menghasilkan 403.
4. Tulis feature test IDOR: `anggota_a` mengakses, mengubah, dan menghapus peminjaman milik `anggota_b` (semuanya 403), sedangkan admin berhasil.
5. Periksa pula daftar buku dan tautan lain yang memuat ID, pastikan tidak ada jalur lain yang membuka data peminjaman orang lain.

## Checklist Penyelesaian

- [ ] Akses lintas pengguna ditolak dengan 403 pada show, edit, update, dan delete.
- [ ] Admin tetap dapat mengakses semua data.
- [ ] Test IDOR lulus.
- [ ] Commit dibuat, PROGRESS.md diperbarui.
