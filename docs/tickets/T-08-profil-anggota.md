# T-08 — Profil anggota dan kebijakan akses nomor telepon

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 2 — Kriptografi Data Sensitif |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-06, T-07 |
| Syarat terkait | 3, 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Menampilkan nomor telepon terdekripsi hanya kepada pemilik data atau admin.

## Detail Tugas

1. Buat `UserPolicy` dengan metode `lihatTelepon(User $pengguna, User $target)`: diizinkan bila pengguna adalah pemilik data atau admin.
2. Tambahkan metode `teleponTerdekripsi()` pada model `User`. Jangan memakai cast otomatis agar dekripsi hanya terjadi saat dipanggil secara sengaja.
3. Buat halaman `/profil`: anggota dapat melihat dan mengubah nama serta nomor telepon sendiri. Telepon baru dienkripsi ulang dengan nonce baru.
4. Pada view, bungkus tampilan telepon dengan `@can('lihatTelepon', $user)`.
5. Tulis feature test: pemilik dan admin melihat telepon, anggota lain mendapat 403, dan nilai di basis data berubah setelah telepon diubah.

## Checklist Penyelesaian

- [ ] Telepon terbaca di aplikasi oleh pemilik dan admin, tidak terbaca di SQLite.
- [ ] Anggota lain tidak dapat memperoleh telepon anggota yang bukan miliknya.
- [ ] Test lulus, commit dibuat, PROGRESS.md diperbarui.
