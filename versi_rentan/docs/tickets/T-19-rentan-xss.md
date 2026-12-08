# T-19 — Versi rentan: XSS pada catatan peminjaman

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 5 — Demonstrasi Versi Rentan dan Versi Aman |
| Ukuran | S (S kecil, M sedang, L besar) |
| Dependensi | T-17 |
| Syarat terkait | 9 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Membuktikan XSS berhasil saat keluaran tidak di-escape, lalu menunjukkan escaping otomatis Blade sebagai perbaikan.

## Detail Tugas

1. Pada branch `versi-rentan`, ubah tampilan `catatan` dari `{{ $peminjaman->catatan }}` menjadi `{!! $peminjaman->catatan !!}`. Beri komentar penanda rentan.
2. Login sebagai akun uji sendiri, simpan `<script>alert('XSS')</script>` pada kolom `catatan`, lalu buka halaman detail dan daftar; catat bahwa kotak peringatan muncul.
3. Kembali ke `main`, buka halaman yang sama dan tunjukkan skrip tampil sebagai teks biasa.
4. Simpan tangkapan layar kedua kondisi dan potongan template sebelum dan sesudah.

## Checklist Penyelesaian

- [ ] Kotak peringatan muncul pada versi rentan (bukti tersimpan).
- [ ] Skrip tampil sebagai teks pada versi aman (bukti tersimpan).
- [ ] Seluruh tempat yang menampilkan `catatan` sudah diperiksa, tidak hanya satu halaman.
- [ ] PROGRESS.md diperbarui pada branch `main`.
