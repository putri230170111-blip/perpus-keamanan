# T-11 — Manajemen anggota (khusus admin)

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 3 — Fitur Aplikasi |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-07, T-08 |
| Syarat terkait | 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Admin dapat melihat dan mengelola seluruh anggota.

## Detail Tugas

1. Buat `AnggotaController` di dalam middleware `admin`: daftar anggota, detail (telepon terdekripsi lewat policy), ubah nama atau telepon, dan hapus.
2. Admin tidak boleh menghapus akunnya sendiri.
3. Penghapusan anggota ikut menghapus peminjamannya (`cascadeOnDelete`); tampilkan konfirmasi sebelum menghapus.
4. Tulis feature test untuk akses admin dan penolakan akses anggota.

## Checklist Penyelesaian

- [ ] Admin dapat melihat dan mengelola anggota.
- [ ] Anggota biasa menerima 403 pada seluruh route ini.
- [ ] Test lulus, commit dibuat, PROGRESS.md diperbarui.
