# Daftar Ticket

Ticket disusun berurutan dari persiapan sampai aplikasi selesai. Kerjakan sesuai urutan nomor selama dependensi terpenuhi. Status terkini ada di `docs/PROGRESS.md`.

## Fase 0 — Persiapan

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-01](T-01-inisialisasi-project.md) | Inisialisasi project Laravel, SQLite, dan Git | S | - | - |
| [T-02](T-02-pasang-breeze.md) | Pasang Laravel Breeze (stack Blade) | S | T-01 | 2 |

## Fase 1 — Basis Data dan Autentikasi

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-03](T-03-migrasi-basis-data.md) | Migrasi basis data: users, buku, peminjaman | M | T-02 | - |

## Fase 2 — Kriptografi Data Sensitif

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-04](T-04-layanan-aes-gcm.md) | Layanan enkripsi AES-GCM dan kunci data | M | T-01 | 3 |

## Fase 1 — Basis Data dan Autentikasi

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-05](T-05-model-factory-seeder.md) | Model, relasi, factory, dan seeder akun uji | M | T-03, T-04 | 2, 3 |
| [T-06](T-06-login-registrasi.md) | Login berbasis username dan registrasi anggota | L | T-05 | 2, 3 |
| [T-07](T-07-peran-admin.md) | Peran admin: middleware dan helper akses | S | T-06 | 10 |

## Fase 2 — Kriptografi Data Sensitif

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-08](T-08-profil-anggota.md) | Profil anggota dan kebijakan akses nomor telepon | M | T-06, T-07 | 3, 10 |

## Fase 3 — Fitur Aplikasi

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-09](T-09-crud-buku.md) | CRUD buku (khusus admin) | M | T-07 | - |
| [T-10](T-10-pencarian-buku.md) | Pencarian buku dengan query berparameter | S | T-09 | 8 |
| [T-11](T-11-manajemen-anggota.md) | Manajemen anggota (khusus admin) | M | T-07, T-08 | 10 |
| [T-12](T-12-peminjaman-daftar-tambah.md) | Peminjaman: daftar dan tambah | M | T-07, T-09 | 9, 10 |
| [T-13](T-13-peminjaman-detail-ubah-hapus.md) | Peminjaman: detail, ubah, kembalikan, hapus | M | T-12 | 9, 10 |

## Fase 4 — Pengamanan Sesi dan Akses

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-14](T-14-policy-peminjaman-idor.md) | Otorisasi peminjaman dengan Policy (anti-IDOR) | M | T-13 | 10 |
| [T-15](T-15-konfigurasi-sesi.md) | Konfigurasi cookie sesi dan logout | S | T-06 | 10 |
| [T-16](T-16-header-keamanan.md) | Header keamanan dan Content-Security-Policy dasar (opsional) | S | T-13 | 9 |
| [T-17](T-17-test-suite-keamanan.md) | Rangkuman test keamanan pada versi aman | M | T-08, T-10, T-14, T-15 | 2, 3, 8, 9, 10 |

## Fase 5 — Demonstrasi Versi Rentan dan Versi Aman

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-18](T-18-rentan-sqli.md) | Versi rentan: SQL injection pada pencarian | M | T-17 | 8 |
| [T-19](T-19-rentan-xss.md) | Versi rentan: XSS pada catatan peminjaman | S | T-17 | 9 |
| [T-20](T-20-rentan-idor.md) | Versi rentan: IDOR pada detail peminjaman | S | T-17 | 10 |

## Fase 6 — Dokumentasi dan Penyelesaian

| Ticket | Judul | Ukuran | Dependensi | Syarat |
| --- | --- | --- | --- | --- |
| [T-21](T-21-dokumentasi-bukti.md) | Susun dokumentasi bukti dan perbandingan sebelum-sesudah | M | T-18, T-19, T-20 | 2, 3, 8, 9, 10 |
| [T-22](T-22-tabel-risiko.md) | Tabel risiko (syarat 1) | S | T-17 | 1 |
| [T-23](T-23-readme-finalisasi.md) | README, pemeriksaan akhir, dan paket pengumpulan | M | T-21, T-22 | - |

## Format Ticket

Setiap ticket memuat: atribut (fase, ukuran, dependensi, syarat terkait), tujuan, detail tugas berurutan, checklist penyelesaian, dan catatan bila perlu.

## Aturan Singkat

1. Kerjakan satu ticket pada satu waktu dan tunggu konfirmasi pengguna sebelum lanjut.
2. Setiap ticket diakhiri dengan commit dan pembaruan `docs/PROGRESS.md`.
3. Ticket T-16 bersifat opsional.
4. Pekerjaan server Linux tidak termasuk dalam ticket mana pun.
