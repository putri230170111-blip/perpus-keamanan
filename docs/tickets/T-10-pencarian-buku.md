# T-10 — Pencarian buku dengan query berparameter

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 3 — Fitur Aplikasi |
| Ukuran | S (S kecil, M sedang, L besar) |
| Dependensi | T-09 |
| Syarat terkait | 8 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Menyediakan pencarian berdasarkan judul atau pengarang yang aman dari SQL injection.

## Detail Tugas

1. Tambahkan input `q` pada halaman daftar buku.
2. Implementasikan pencarian dengan query builder atau Eloquent berparameter: `where('judul', 'like', ...)` dan `orWhere('pengarang', 'like', ...)`. Dilarang menyusun SQL dengan penggabungan string atau `DB::raw` yang memuat input.
3. Kelompokkan kondisi `orWhere` dalam closure agar tidak mengacaukan filter lain.
4. Tulis feature test: pencarian normal menemukan buku yang sesuai, sedangkan masukan `' OR 1=1 --` dan `%' UNION SELECT ...` diperlakukan sebagai teks biasa dan tidak membocorkan data.

## Checklist Penyelesaian

- [ ] Pencarian mengembalikan hasil yang benar.
- [ ] Tidak ada penggabungan string pada kueri mana pun di aplikasi (`grep` pada `DB::raw`, `DB::select`, `whereRaw`).
- [ ] Test masukan berbahaya lulus.
- [ ] Commit dibuat dan PROGRESS.md diperbarui.
