# T-04 — Layanan enkripsi AES-GCM dan kunci data

| Atribut | Nilai |
| --- | --- |
| Fase | Fase 2 — Kriptografi Data Sensitif |
| Ukuran | M (S kecil, M sedang, L besar) |
| Dependensi | T-01 |
| Syarat terkait | 3 |
| Status | Lihat `docs/PROGRESS.md` |

> Sebelum mulai: baca `AGENTS.md` dan `docs/PRD.md`, lalu pastikan seluruh dependensi berstatus Selesai.

## Tujuan

Menyediakan layanan enkripsi AES-256-GCM yang dipakai untuk kolom nomor telepon, lengkap dengan pengujian.

## Detail Tugas

1. Buat kunci 256 bit: `php -r "echo bin2hex(random_bytes(32));"`. Simpan pada `.env` sebagai `APP_DATA_KEY` (berbeda dari `APP_KEY` milik Laravel). Pada `.env.example` isi dengan teks kosong.
2. Buat `config/crypto.php` yang membaca `APP_DATA_KEY` dan memvalidasi panjangnya (64 karakter heksadesimal).
3. Buat kelas `App\Services\AesGcmService` dengan metode `encrypt(string $plain): string` dan `decrypt(string $stored): string`.
4. Pada `encrypt`: nonce 12 byte acak baru (`random_bytes(12)`) untuk setiap pemanggilan, `openssl_encrypt('aes-256-gcm', ...)` dengan tag 16 byte, lalu simpan `base64(nonce + tag + ciphertext)`.
5. Pada `decrypt`: pisahkan nonce, tag, dan ciphertext; lempar pengecualian bila tag tidak cocok (data diubah atau kunci salah).
6. Tulis unit test: hasil dekripsi sama dengan teks asli, dua enkripsi dari teks yang sama menghasilkan keluaran berbeda, ciphertext yang diubah satu byte ditolak, dan kunci yang salah ditolak.

## Checklist Penyelesaian

- [ ] `APP_DATA_KEY` hanya ada di `.env`, tidak ada di kode maupun `.env.example`.
- [ ] Nonce dibuat acak pada setiap enkripsi.
- [ ] Seluruh unit test layanan lulus.
- [ ] Tidak ada algoritma buatan sendiri; hanya fungsi OpenSSL bawaan PHP.
- [ ] Commit dibuat dan PROGRESS.md diperbarui.

## Catatan

Untuk bahan tanya jawab: nonce wajib unik untuk setiap enkripsi dengan kunci yang sama, dan tag GCM memberi jaminan integritas selain kerahasiaan.
