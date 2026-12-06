# T-17 — Rangkuman test keamanan pada versi aman

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 4 — Pengamanan Sesi dan Akses |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-08, T-10, T-14, T-15 |
| Syarat terkait | 2, 3, 8, 9, 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Memiliki satu rangkaian test yang membuktikan setiap kontrol keamanan aplikasi bekerja sebelum membuat versi rentan.

## Detail Tugas

1. Buat `tests/Feature/Keamanan/` berisi test per syarat: hash berbeda untuk password sama (2), ciphertext berbeda dan tidak terbaca di basis data (3), masukan SQLi tidak berpengaruh (8), skrip pada `catatan` ditampilkan sebagai teks (9), IDOR dan flag sesi (10).
2. Jalankan seluruh test dan perbaiki kegagalan yang muncul.
3. Jalankan `vendor/bin/pint` untuk merapikan kode.
4. Beri tag Git `versi-aman-v1` pada commit ini sebagai titik acuan untuk perbandingan dengan versi rentan.

## Checklist Penyelesaian

- [ ] `php artisan test` lulus seluruhnya.
- [ ] Tag `versi-aman-v1` dibuat.
- [ ] Commit dibuat, PROGRESS.md diperbarui.
