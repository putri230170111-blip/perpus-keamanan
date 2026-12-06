# T-15 — Konfigurasi cookie sesi dan logout

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 4 — Pengamanan Sesi dan Akses |
| Ukuran | S (S kecil, M sedang, L besar) |
| Dependensi | T-06 |
| Syarat terkait | 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Memastikan cookie sesi memiliki flag keamanan dan logout benar-benar mengakhiri sesi.

## Detail Tugas

1. Pada `config/session.php` dan `.env`: `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`, `SESSION_SECURE_COOKIE=true`, serta `SESSION_LIFETIME` yang wajar.
2. Periksa flag pada Developer Tools (tab Application, bagian Cookies). Peramban berbasis Chromium umumnya tetap menerima cookie `Secure` pada `http://localhost`; bila tidak berhasil, aktifkan SSL bawaan Laragon untuk pengujian.
3. Pastikan logout memanggil `invalidate()` dan `regenerateToken()` pada sesi (perilaku bawaan Breeze) dan logout memakai method POST.
4. Tulis feature test: setelah logout, permintaan ke halaman terlindungi dialihkan ke login.

## Checklist Penyelesaian

- [ ] Cookie sesi menampilkan HttpOnly, Secure, dan SameSite=Lax pada Developer Tools (simpan tangkapan layar).
- [ ] Cookie lama tidak dapat dipakai setelah logout.
- [ ] Test lulus, commit dibuat, PROGRESS.md diperbarui.

## Catatan

Konfigurasi HTTPS pada server Linux tidak termasuk ruang lingkup ticket ini.
