# T-06 — Login berbasis username dan registrasi anggota

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 1 — Basis Data dan Autentikasi |
| Ukuran | L (S kecil, M sedang, L besar) |
| Dependensi | T-05 |
| Syarat terkait | 2, 3 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Mengubah autentikasi Breeze agar memakai username dan menyimpan data anggota sesuai ketentuan keamanan.

## Detail Tugas

1. Ubah form dan `LoginRequest` agar autentikasi memakai `username`. Pertahankan pembatasan percobaan login (throttle) bawaan Breeze.
2. Ubah form registrasi: `name`, `username` (unik, `alpha_dash`), `telepon` (format angka, panjang wajar), `password` (minimal 8 karakter, `Rules\Password::min(8)`), dan konfirmasi password.
3. Pada registrasi, simpan `telepon` ke kolom `telepon_enc` lewat `AesGcmService`, dan simpan password dengan `Hash::make` (bcrypt). Role selalu `anggota`, tidak diambil dari input.
4. Hapus fitur Breeze yang tidak dipakai: verifikasi email dan reset password (route, controller, view).
5. Pastikan tidak ada password atau nomor telepon asli yang masuk ke log aplikasi.
6. Tulis feature test: registrasi berhasil, password kurang dari 8 karakter ditolak, field `role` pada input diabaikan, dan login dengan password salah gagal.

## Checklist Penyelesaian

- [ ] Registrasi dan login berfungsi memakai username.
- [ ] Kolom `password` berisi hash bcrypt dan `telepon_enc` tidak terbaca pada SQLite.
- [ ] Dua pengguna dengan password sama memiliki hash berbeda (terbukti pada tabel).
- [ ] Input `role=admin` pada form registrasi tidak berpengaruh.
- [ ] Feature test lulus, commit dibuat, PROGRESS.md diperbarui.
