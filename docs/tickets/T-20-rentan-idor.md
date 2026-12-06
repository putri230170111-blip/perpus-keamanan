# T-20 — Versi rentan: IDOR pada detail peminjaman

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 5 — Demonstrasi Versi Rentan dan Versi Aman |
| Ukuran | S (S kecil, M sedang, L besar) |
| Dependensi | T-17 |
| Syarat terkait | 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Membuktikan data peminjaman milik pengguna lain dapat dibuka tanpa pemeriksaan kepemilikan, lalu menunjukkan perbaikannya.

## Detail Tugas

1. Pada branch `versi-rentan`, hilangkan `$this->authorize()` dan pembatasan `user_id` pada `PeminjamanController@show` (dan metode lain yang relevan).
2. Login sebagai `anggota_a`, buka `/peminjaman/{id}` milik `anggota_a`, lalu ubah ID pada URL ke peminjaman milik `anggota_b`; simpan tangkapan layar data yang terlihat.
3. Kembali ke `main`, ulangi langkah yang sama; simpan tangkapan layar respons 403.
4. Simpan potongan kode pemeriksaan kepemilikan (`PeminjamanPolicy` dan pemanggilan `authorize`).
5. Simpan tangkapan layar flag cookie sesi dari T-15 sebagai pelengkap bukti syarat 10.

## Checklist Penyelesaian

- [ ] Data pengguna lain terlihat pada versi rentan (bukti tersimpan).
- [ ] Akses yang sama ditolak 403 pada versi aman (bukti tersimpan).
- [ ] PROGRESS.md diperbarui pada branch `main`.
