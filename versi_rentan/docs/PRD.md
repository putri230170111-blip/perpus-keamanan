# Product Requirements Document (PRD)

**Aplikasi Web Perpustakaan Aman (Laravel + SQLite)**
Project Perorangan Pengganti UTS — Keamanan Sistem Komputer, S1 Teknik Informatika

| Item | Keterangan |
| --- | --- |
| Nama | Putri Sakinah Nasution |
| NIM | 230170111 |
| Universitas | Universitas Malikussaleh |
| Tema | Perpustakaan (digit terakhir NIM = 1) |
| Tabel data utama | `buku`, `users` (anggota), `peminjaman` |
| Data sensitif terenkripsi | Nomor telepon anggota (AES-256-GCM) |
| Data yang dijaga dari IDOR | Riwayat peminjaman anggota lain |
| Basis data | SQLite 3 |
| Framework | Laravel (versi stabil terbaru yang kompatibel dengan PHP 8.4) dengan Blade |
| Autentikasi | Laravel Breeze (stack Blade), disesuaikan memakai username |
| Lingkungan pengembangan | Windows, Laragon, VS Code |
| Versi dokumen | 2.0 (menggantikan PRD v1.0 yang berbasis Flask) |

---

## 1. Latar Belakang dan Tujuan

Soal project meminta satu aplikasi web sederhana yang diamankan hingga memenuhi 10 syarat keamanan, dengan bukti sebelum dan sesudah diamankan. Tampilan aplikasi tidak dinilai; yang dinilai adalah keamanannya.

Dokumen ini adalah PRD hasil perombakan. Teknologi diganti dari Flask ke Laravel, sedangkan SQLite dipertahankan. Cakupan dipersempit pada pengembangan aplikasi web. Pekerjaan server Linux dicatat sebagai pekerjaan terpisah dan tidak dibahas di sini.

**Tujuan produk**

1. Membangun aplikasi perpustakaan dengan fitur registrasi, login, CRUD, dan pencarian di atas SQLite.
2. Menerapkan dan membuktikan kontrol keamanan tingkat aplikasi: hash password, enkripsi data sensitif, pencegahan SQL injection, XSS, dan IDOR, serta pengamanan sesi.
3. Menyediakan dua versi kode, yaitu versi aman (`main`) dan versi rentan (branch `versi-rentan`, hanya untuk localhost), agar serangan dapat didemonstrasikan sebelum diperbaiki.
4. Menghasilkan bukti dan dokumentasi yang dapat dipakai langsung untuk laporan dan video demo.

**Indikator keberhasilan**

| Indikator | Target |
| --- | --- |
| Syarat keamanan tingkat aplikasi (1, 2, 3, 8, 9, 10) terpenuhi dan terbukti | 6 dari 6 |
| Serangan SQLi, XSS, dan IDOR berhasil pada versi rentan lalu gagal pada versi aman | 3 dari 3 |
| Seluruh test otomatis | Lulus |
| Jumlah commit Git bertahap | Minimal 10 |

## 2. Ruang Lingkup

**Termasuk dalam lingkup dokumen ini**

- Aplikasi Laravel dengan dua peran: admin dan anggota.
- CRUD buku, anggota, dan peminjaman.
- Satu fitur pencarian buku dari SQLite.
- Satu kolom teks bebas (`peminjaman.catatan`) yang ditampilkan kembali, dipakai untuk uji XSS.
- Syarat 1 (tabel risiko), 2 (hash + salt), 3 (AES-GCM), 8 (SQL injection), 9 (XSS), dan 10 (IDOR dan sesi).
- Dokumentasi bukti, README, dan paket kode.

**Di luar lingkup dokumen ini**

Pekerjaan server Linux berikut tetap menjadi kewajiban pada soal asli, tetapi tidak diuraikan di PRD dan ticket ini: syarat 4 (HTTPS dengan Nginx), syarat 5 (hardening server), syarat 6 (firewall), dan syarat 7 (backup otomatis dan uji restore). Aplikasi hanya menyiapkan hal yang menjadi tanggung jawabnya, yaitu konfigurasi cookie sesi yang kompatibel dengan HTTPS.

**Aturan wajib dari soal**

1. Semua pengujian hanya di perangkat milik sendiri. Dilarang memindai atau menyerang jaringan lain.
2. Data fiktif saja. Password, kunci, dan `.env` tidak boleh masuk repositori.
3. Versi rentan hanya berjalan di `127.0.0.1` dan tidak diunggah ke internet.

## 3. Perubahan dari PRD Versi 1.0

| Aspek | PRD v1.0 | PRD v2.0 |
| --- | --- | --- |
| Framework | Flask (Python) | Laravel (PHP) |
| Basis data | SQLite | SQLite (tidak berubah) |
| Hash password | `bcrypt` (Python) | `Hash::make` Laravel dengan driver bcrypt, 12 putaran |
| Enkripsi telepon | `cryptography` AESGCM | `AesGcmService` berbasis OpenSSL (`aes-256-gcm`) |
| Penyimpanan telepon | Kolom BLOB `nonce + ciphertext` | Kolom teks `base64(nonce + tag + ciphertext)` |
| Tabel anggota | `anggota` | `users` (mengikuti konvensi autentikasi Laravel) |
| Versi rentan | Folder `versi_rentan/` | Branch Git `versi-rentan` |
| Syarat 4–7 | Dikerjakan | Dikecualikan dari dokumen ini |
| Template | Jinja2 | Blade |
| Fitur dipertahankan | Registrasi, login, dua peran, CRUD, pencarian, kolom teks bebas, tiga akun uji, 10 syarat keamanan | Sama, kecuali syarat 4–7 |

## 4. Peran Pengguna dan Akun Uji

| Peran | Hak akses |
| --- | --- |
| Admin | Mengelola buku, anggota, dan seluruh peminjaman. Dapat melihat nomor telepon anggota dalam bentuk terdekripsi. |
| Anggota | Melihat katalog dan mencari buku, mencatat peminjaman, serta melihat dan mengubah data miliknya sendiri. Tidak dapat melihat data anggota lain. |

| Username | Peran | Fungsi pengujian |
| --- | --- | --- |
| `admin_perpus` | Admin | Uji hak akses penuh |
| `anggota_a` | Anggota | Pengguna A pada uji IDOR |
| `anggota_b` | Anggota | Pengguna B pada uji IDOR; password sengaja sama dengan `anggota_a` untuk uji syarat 2 |

Password akun uji dibaca dari `.env` (`SEED_PASSWORD_ADMIN`, `SEED_PASSWORD_ANGGOTA`) dan tidak ditulis di repositori maupun dokumen.

## 5. Teknologi

| Komponen | Pilihan |
| --- | --- |
| Bahasa | PHP 8.4 |
| Framework | Laravel, Blade, Eloquent |
| Autentikasi | Laravel Breeze (Blade), login memakai username |
| Basis data | SQLite (`database/database.sqlite`) |
| Front-end | Tailwind CSS bawaan Breeze, Vite |
| Hash password | bcrypt (`BCRYPT_ROUNDS=12`) |
| Enkripsi data | AES-256-GCM lewat OpenSSL, kunci `APP_DATA_KEY` |
| Pengujian | PHPUnit lewat `php artisan test` |
| Gaya kode | Laravel Pint |
| Kendali versi | Git |

## 6. Kebutuhan Fungsional

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-01 | Pengguna dapat mendaftar sebagai anggota dengan nama, username, nomor telepon, dan password minimal 8 karakter. Role selalu `anggota`. | Wajib |
| FR-02 | Pengguna dapat login memakai username dan logout. Logout mengakhiri sesi di sisi server. | Wajib |
| FR-03 | Admin dapat menambah, melihat, mengubah, dan menghapus buku. Anggota dapat melihat katalog. | Wajib |
| FR-04 | Admin dapat melihat dan mengelola anggota. Anggota dapat melihat dan mengubah profil sendiri. | Wajib |
| FR-05 | Anggota dapat membuat, melihat, mengubah, dan menghapus peminjaman miliknya. Admin dapat mengelola semua peminjaman. | Wajib |
| FR-06 | Pencarian buku berdasarkan judul atau pengarang. | Wajib |
| FR-07 | Halaman peminjaman menampilkan kembali kolom `catatan` (teks bebas). | Wajib |
| FR-08 | Detail peminjaman diakses lewat ID di URL, misalnya `/peminjaman/5`. | Wajib |
| FR-09 | Nomor telepon disimpan terenkripsi dan hanya didekripsi saat ditampilkan kepada pemilik data atau admin. | Wajib |
| FR-10 | Pengembalian buku menambah stok; peminjaman mengurangi stok dan ditolak bila stok 0. | Wajib |

## 7. Kebutuhan Keamanan

| Syarat | Kontrol di aplikasi Laravel | Bukti yang disiapkan | Ticket |
| --- | --- | --- | --- |
| 1. Tabel risiko | Lima aset dan lima risiko, mencakup Confidentiality, Integrity, dan Availability (lihat bagian 13). | Berkas `docs/RISIKO.md`. | T-22 |
| 2. Hash + salt | `Hash::make` (bcrypt, salt otomatis per hash) dan verifikasi bawaan `Auth::attempt`. Password minimal 8 karakter. | Kode registrasi dan login, isi tabel `users` dengan dua hash berbeda untuk password sama. | T-03, T-05, T-06 |
| 3. Enkripsi AES-GCM | `AesGcmService`: kunci 256 bit dari `.env`, nonce 12 byte acak per enkripsi, tag 16 byte, disimpan sebagai base64. Dekripsi hanya lewat `UserPolicy`. | Tangkapan layar kolom `telepon_enc` di SQLite dan tampilan di aplikasi, isi `.gitignore`, kode enkripsi dan dekripsi. | T-04, T-08 |
| 8. SQL Injection | Eloquent dan query builder berparameter; tanpa `DB::raw` atau penggabungan string yang memuat input. | Kode versi rentan dan aman, hasil serangan berhasil dan gagal. | T-10, T-18 |
| 9. XSS | Escape otomatis Blade (`{{ }}`); `{!! !!}` tidak dipakai untuk data pengguna. Opsional CSP dasar. | Tangkapan layar `alert` muncul dan teks biasa, potongan template. | T-12, T-16, T-19 |
| 10. IDOR dan sesi | `PeminjamanPolicy` (pemilik atau admin, selain itu 403); cookie sesi `HttpOnly`, `Secure`, `SameSite=Lax`; logout mengakhiri sesi. | Tangkapan layar data orang lain terlihat lalu ditolak, flag cookie di Developer Tools, kode policy. | T-07, T-14, T-15, T-20 |

Pertahanan bawaan Laravel yang dimanfaatkan: proteksi CSRF pada semua formulir, pembatasan percobaan login (throttle), regenerasi sesi saat login, dan `$fillable` untuk mencegah mass assignment. Kolom `role` tidak boleh masuk `$fillable`.

## 8. Desain Basis Data (SQLite)

Berkas: `database/database.sqlite`. Kunci asing aktif melalui `foreign_key_constraints` pada `config/database.php`. Nama tabel `buku` dan `peminjaman` ditetapkan eksplisit karena Laravel secara bawaan membuat nama jamak berbahasa Inggris.

```
users (1) ────< peminjaman >──── (1) buku
```

### 8.1 Tabel `users` (anggota dan admin)

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | integer PK | |
| `name` | string | Nama lengkap |
| `username` | string, unik | Dipakai untuk login |
| `password` | string | Hash bcrypt |
| `telepon_enc` | text | `base64(nonce 12 B + tag 16 B + ciphertext)` |
| `role` | string, bawaan `anggota` | `admin` atau `anggota`; tidak masuk `$fillable` |
| `remember_token`, `created_at`, `updated_at` | | Bawaan Laravel |

Kolom `email` dan `email_verified_at` dihapus karena tidak dibutuhkan. Tabel `sessions` bawaan Laravel dipertahankan (driver sesi `database`).

### 8.2 Tabel `buku`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | integer PK | |
| `judul` | string, berindeks | |
| `pengarang` | string | |
| `penerbit` | string, nullable | |
| `tahun` | unsigned small integer, nullable | Validasi 1500–2100 |
| `stok` | unsigned integer, bawaan 1 | Tidak boleh negatif |
| `created_at`, `updated_at` | | |

### 8.3 Tabel `peminjaman`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | integer PK | |
| `user_id` | FK ke `users`, `cascadeOnDelete`, berindeks | Dasar pemeriksaan IDOR |
| `buku_id` | FK ke `buku`, `restrictOnDelete` | |
| `tanggal_pinjam` | date | |
| `tanggal_kembali` | date, nullable | |
| `status` | string, bawaan `dipinjam` | `dipinjam` atau `dikembalikan` |
| `catatan` | text, nullable | Teks bebas, target uji XSS |
| `created_at`, `updated_at` | | |

Pembatasan nilai `role` dan `status` dilakukan lewat validasi aplikasi.

## 9. Daftar Route

| Method | Path | Akses | Keterangan |
| --- | --- | --- | --- |
| GET, POST | `/register` | Tamu | Registrasi anggota |
| GET, POST | `/login` | Tamu | Login memakai username |
| POST | `/logout` | Login | Mengakhiri sesi |
| GET | `/buku` | Login | Daftar dan pencarian (`?q=`) |
| GET | `/buku/{buku}` | Login | Detail buku |
| GET, POST | `/buku/create`, `/buku` | Admin | Tambah buku |
| GET, PUT | `/buku/{buku}/edit`, `/buku/{buku}` | Admin | Ubah buku |
| DELETE | `/buku/{buku}` | Admin | Hapus buku |
| GET | `/anggota`, `/anggota/{user}` | Admin | Daftar dan detail anggota |
| PUT, DELETE | `/anggota/{user}` | Admin | Ubah dan hapus anggota |
| GET, PATCH | `/profil` | Login | Lihat dan ubah profil sendiri |
| GET | `/peminjaman` | Login | Riwayat milik sendiri (admin: semua) |
| GET, POST | `/peminjaman/create`, `/peminjaman` | Login | Catat peminjaman |
| GET | `/peminjaman/{peminjaman}` | Pemilik atau admin | Detail, titik uji IDOR |
| GET, PUT | `/peminjaman/{peminjaman}/edit`, `/peminjaman/{peminjaman}` | Pemilik atau admin | Ubah peminjaman |
| POST | `/peminjaman/{peminjaman}/kembalikan` | Pemilik atau admin | Kembalikan buku |
| DELETE | `/peminjaman/{peminjaman}` | Pemilik atau admin | Hapus peminjaman |

## 10. Struktur Aplikasi

```
perpustakaan-aman/
├── AGENTS.md
├── docs/
│   ├── PRD.md
│   ├── PROGRESS.md
│   ├── RISIKO.md                  (dibuat pada T-22)
│   ├── bukti/                     (dibuat pada T-21)
│   └── tickets/
├── app/
│   ├── Http/
│   │   ├── Controllers/           BukuController, AnggotaController, PeminjamanController, ProfilController
│   │   ├── Middleware/            EnsureAdmin, SecurityHeaders
│   │   └── Requests/              Store/Update Buku, Peminjaman, dan seterusnya
│   ├── Models/                    User, Buku, Peminjaman
│   ├── Policies/                  UserPolicy, PeminjamanPolicy
│   └── Services/                  AesGcmService
├── config/crypto.php
├── database/                      migrations, factories, seeders, database.sqlite (tidak di-commit)
├── resources/views/               buku, anggota, peminjaman, profil, layouts
├── routes/web.php
└── tests/                         Unit/AesGcmServiceTest, Feature/Keamanan/*
```

## 11. Strategi Versi Rentan dan Versi Aman

Laravel aman secara bawaan, sehingga versi aman dibangun lebih dahulu pada branch `main` dan diberi tag `versi-aman-v1` (T-17). Versi rentan dibuat sebagai branch `versi-rentan` dengan sengaja melemahkan tiga titik saja:

| Kerentanan | Perubahan pada branch `versi-rentan` | Perbaikan (ada di `main`) |
| --- | --- | --- |
| SQL injection | Pencarian memakai kueri hasil penggabungan string | Query builder berparameter |
| XSS | `{!! $peminjaman->catatan !!}` | `{{ $peminjaman->catatan }}` |
| IDOR | Tanpa `authorize()` dan tanpa pembatasan `user_id` | `PeminjamanPolicy` dan `authorize()` |

Ketentuan: branch `versi-rentan` tidak di-push ke remote publik, hanya dijalankan di `127.0.0.1` (misalnya port 8001), dan hanya memakai data fiktif. Dokumen dan `PROGRESS.md` selalu diperbarui pada `main`.

## 12. Rencana Pengujian

| Syarat | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 2 | Dua anggota dengan password sama, lalu lihat tabel `users`. | Dua nilai hash berbeda. |
| 3 | Buka `database.sqlite` dengan alat SQLite, lalu buka profil di aplikasi. | Kolom `telepon_enc` tidak terbaca; di aplikasi terbaca oleh pemilik dan admin. |
| 8 | Masukan `' OR 1=1 --` pada pencarian. | Menembus pada versi rentan, tidak berpengaruh pada versi aman. |
| 9 | Simpan `<script>alert('XSS')</script>` pada `catatan` di akun sendiri. | Kotak peringatan pada versi rentan, teks biasa pada versi aman. |
| 10 | Login sebagai `anggota_a`, ubah ID di `/peminjaman/{id}` ke milik `anggota_b`. Periksa flag cookie. | Data terlihat pada versi rentan, 403 pada versi aman. Cookie `HttpOnly`, `Secure`, `SameSite=Lax`. |
| 10 | Logout, lalu pakai kembali cookie lama. | Dialihkan ke halaman login. |

## 13. Draf Tabel Risiko (Syarat 1)

| Aset | Ancaman | Kelemahan | Dampak | Prinsip CIA | Kontrol | Syarat terkait |
| --- | --- | --- | --- | --- | --- | --- |
| Tabel `users` | Pencuri basis data | Password tersimpan teks asli | Tinggi | Confidentiality | Hash bcrypt dengan salt | 2 |
| Kolom `telepon_enc` dan `APP_DATA_KEY` | Pembaca basis data atau repositori | Telepon dan kunci tersimpan polos atau ter-commit | Tinggi | Confidentiality | AES-256-GCM, kunci di `.env`, policy akses | 3 |
| Tabel `buku` dan `peminjaman` | Penyerang web | Kueri hasil penggabungan string | Tinggi | Integrity | Query berparameter | 8 |
| Sesi dan data peminjaman anggota | Anggota lain atau penyerang XSS | Tanpa pemeriksaan pemilik, keluaran tidak di-escape, cookie tanpa flag | Sedang | Confidentiality | Policy, escaping Blade, cookie aman | 9, 10 |
| Berkas `database.sqlite` | Ransomware atau kerusakan data | Satu salinan di server yang sama | Tinggi | Availability | Backup terenkripsi dan uji restore (korektif) | 7 |

Baris terakhir merujuk kontrol yang dikerjakan pada pekerjaan server (di luar dokumen ini), tetapi tetap dicantumkan agar tabel memenuhi ketentuan syarat 1. Paragraf risiko tertinggi ditulis pada T-22.

## 14. Risiko Proyek dan Asumsi

| Risiko atau asumsi | Penanganan |
| --- | --- |
| `APP_DATA_KEY` hilang | Data telepon tidak dapat didekripsi. Kunci dicadangkan terpisah dari berkas basis data. |
| `APP_DATA_KEY` bocor | Pihak yang memegang basis data dapat mendekripsi telepon; kunci perlu diganti dan data dienkripsi ulang. |
| Versi rentan terpapar jaringan | Hanya dijalankan di `127.0.0.1`, branch tidak di-push. |
| Cookie `Secure` pada HTTP lokal | Chromium umumnya menerimanya pada `localhost`; bila tidak, pakai SSL Laragon untuk pengujian. |
| Waktu pengerjaan 3 minggu | Ticket dibuat kecil dan berurutan; T-16 boleh dilewati. |
| Asumsi | Hanya data fiktif; pekerjaan server Linux dikerjakan terpisah. |

**Risiko tersisa yang dibahas di laporan:** sertifikat HTTPS self-signed belum dapat diverifikasi pihak lain (bagian server), belum ada pemantauan atau peringatan percobaan login mencurigakan, dan pengelolaan rotasi `APP_DATA_KEY` masih manual.

## 15. Deliverables Terkait Aplikasi

| Deliverable | Nama berkas | Sumber |
| --- | --- | --- |
| Kode dan konfigurasi | `230170111_Putri Sakinah Nasution_Kode.zip` | T-23 |
| Bahan laporan | `docs/bukti/`, `docs/RISIKO.md` | T-21, T-22 |
| Dokumentasi | `README.md` | T-23 |

Laporan PDF dan video demo disusun dari bahan di atas dan tidak dikerjakan sebagai ticket.
