# T-16 — Header keamanan dan Content-Security-Policy dasar (opsional)

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 4 — Pengamanan Sesi dan Akses |
| Ukuran | S (S kecil, M sedang, L besar) |
| Dependensi | T-13 |
| Syarat terkait | 9 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Menambah lapisan pertahanan terhadap XSS di luar escaping bawaan Blade.

## Detail Tugas

1. Buat middleware global yang menambahkan `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy: same-origin`, dan `Content-Security-Policy` dasar (`default-src 'self'`; sesuaikan untuk aset Vite).
2. Pastikan halaman tetap tampil normal setelah CSP aktif; tangani aset yang diblokir.
3. Tulis feature test sederhana yang memeriksa keberadaan header pada respons.

## Checklist Penyelesaian

- [x] Header terlihat pada respons dan diverifikasi melalui test HTTP.
- [x] Halaman aplikasi tetap berfungsi penuh.
- [x] Test lulus, commit dibuat, PROGRESS.md diperbarui.

## Catatan

Ticket ini berprioritas rendah. Boleh dilewati bila waktu terbatas; catat keputusan itu pada PROGRESS.md.
