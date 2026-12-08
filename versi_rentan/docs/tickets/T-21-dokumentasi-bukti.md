# T-21 — Susun dokumentasi bukti dan perbandingan sebelum-sesudah

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 6 — Dokumentasi dan Penyelesaian |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-18, T-19, T-20 |
| Syarat terkait | 2, 3, 8, 9, 10 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Merapikan seluruh bukti menjadi bahan laporan yang siap disalin.

## Detail Tugas

1. Buat folder `docs/bukti/` berisi satu berkas Markdown per syarat (2, 3, 8, 9, 10) yang memuat: apa yang dilakukan, nama berkas bukti, penjelasan mengapa aman (gunakan istilah CIA, salt, nonce, escaping, otorisasi), dan untuk syarat 8–10 perbandingan sebelum dan sesudah.
2. Simpan tangkapan layar pada `docs/bukti/gambar/` dengan nama berurutan dan keterangan.
3. Pastikan tidak ada password asli, isi `APP_KEY`, maupun `APP_DATA_KEY` yang terlihat pada gambar; sensor bagian rahasia.
4. Pastikan jam sistem terlihat pada tangkapan layar.

## Checklist Penyelesaian

- [ ] Lima berkas bukti selesai dan merujuk gambar yang benar.
- [ ] Tidak ada data rahasia pada gambar.
- [ ] Commit dibuat, PROGRESS.md diperbarui.
