# T-18 — Versi rentan: SQL injection pada pencarian

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 5 — Demonstrasi Versi Rentan dan Versi Aman |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-17 |
| Syarat terkait | 8 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Membuktikan serangan SQL injection berhasil pada versi rentan, lalu menunjukkan perbaikannya pada versi aman.

## Detail Tugas

1. Buat branch `versi-rentan` dari tag `versi-aman-v1`. Branch ini tidak boleh di-push ke remote publik dan hanya dijalankan di `127.0.0.1`.
2. Pada branch itu, ubah pencarian buku menjadi kueri hasil penggabungan string, misalnya `DB::select("SELECT * FROM buku WHERE judul LIKE '%$q%'")`. Beri komentar `// RENTAN, JANGAN DIPAKAI` pada baris tersebut.
3. Jalankan dengan `php artisan serve --host=127.0.0.1 --port=8001`.
4. Lakukan serangan dengan data fiktif: masukan `' OR 1=1 --` untuk mengabaikan filter, dan (opsional) `UNION SELECT` untuk menampilkan kolom lain. Sesuaikan jumlah kolom dengan tabel `buku`.
5. Simpan tangkapan layar hasil serangan dan potongan kode sebelum dan sesudah (rentan dari branch ini, aman dari `main`).
6. Kembali ke branch `main` dan ulangi masukan yang sama; simpan tangkapan layar yang menunjukkan serangan gagal.

## Checklist Penyelesaian

- [ ] Serangan berhasil pada versi rentan (bukti tersimpan).
- [ ] Masukan yang sama gagal pada versi aman (bukti tersimpan).
- [ ] Branch `versi-rentan` tidak pernah di-push ke remote publik.
- [ ] PROGRESS.md diperbarui pada branch `main`.

## Catatan

Pembaruan PROGRESS.md dan dokumen selalu di-commit pada branch `main`, bukan pada `versi-rentan`.
