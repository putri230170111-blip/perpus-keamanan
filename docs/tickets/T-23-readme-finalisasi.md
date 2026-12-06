# T-23 — README, pemeriksaan akhir, dan paket pengumpulan

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 6 — Dokumentasi dan Penyelesaian |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-21, T-22 |
| Syarat terkait | - |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Memastikan project siap dikumpulkan dan dapat dijalankan orang lain dari nol.

## Detail Tugas

1. Tulis `README.md`: cara menjalankan (`composer install`, `.env`, `php artisan key:generate`, kunci data, `migrate --seed`, `npm run build`, `php artisan serve`), daftar akun uji (tanpa password), serta penjelasan beda versi rentan dan versi aman.
2. Periksa repositori dari rahasia: pastikan `.env`, kunci, dan berkas basis data asli tidak ter-commit (`git ls-files`, serta penelusuran riwayat commit).
3. Pastikan jumlah commit minimal 10 dan pesannya bermakna (`git log --oneline`).
4. Ekspor paket kode: versi aman dari `main` dan versi rentan dari branch `versi-rentan` ke folder terpisah, lalu kompres menjadi `230170111_Putri Sakinah Nasution_Kode.zip`.
5. Lakukan uji bersih: clone atau salin ke folder baru, ikuti README, dan pastikan aplikasi berjalan.
6. Jalankan `php artisan test` terakhir kali.

## Checklist Penyelesaian

- [ ] README lengkap dan teruji pada folder bersih.
- [ ] Tidak ada rahasia di repositori maupun di ZIP.
- [ ] Seluruh test lulus.
- [ ] ZIP kode terbentuk dengan nama sesuai ketentuan.
- [ ] PROGRESS.md menunjukkan seluruh ticket selesai atau berstatus dilewati beserta alasan.
