# AGENTS.md — Panduan AI Agent

Dokumen ini menjelaskan konteks, teknologi, aturan, dan cara kerja yang harus diikuti AI Agent pada project ini. Baca seluruhnya sebelum menyentuh kode.

## 1. Ringkasan Project

Aplikasi web **Perpustakaan Aman** untuk Project Perorangan Pengganti UTS mata kuliah Keamanan Sistem Komputer (Putri Sakinah Nasution, NIM 230170111). Nilai utama project adalah keamanan, bukan tampilan. Aplikasi dibangun dengan **Laravel dan SQLite**, memuat dua peran (admin dan anggota), CRUD buku dan peminjaman, pencarian, serta enam kontrol keamanan tingkat aplikasi (syarat 1, 2, 3, 8, 9, 10).

Pekerjaan server Linux (HTTPS Nginx, hardening, firewall, backup) **bukan** bagian dari repositori ini. Jangan mengerjakan atau menyarankannya di dalam ticket.

## 2. Wajib Dibaca Sebelum Mengerjakan Ticket

Baca berurutan, setiap kali memulai sesi kerja:

1. `AGENTS.md` (dokumen ini).
2. `docs/PRD.md` — sumber kebenaran untuk fitur, skema, route, dan kontrol keamanan.
3. `docs/PROGRESS.md` — untuk mengetahui ticket mana yang selesai dan berikutnya.
4. Berkas ticket yang akan dikerjakan di `docs/tickets/`.

Bila isi ticket bertentangan dengan PRD, hentikan pekerjaan dan tanyakan kepada pengguna. Jangan memilih sendiri.

## 3. Teknologi

| Komponen | Ketentuan |
| --- | --- |
| Bahasa | PHP 8.4 |
| Framework | Laravel (stabil terbaru yang kompatibel), Blade, Eloquent |
| Autentikasi | Laravel Breeze (Blade), login memakai `username` |
| Basis data | **SQLite** saja (`database/database.sqlite`). Jangan mengganti ke MySQL atau lainnya. |
| Front-end | Tailwind CSS dan Vite bawaan Breeze |
| Pengujian | PHPUnit (`php artisan test`) |
| Gaya kode | Laravel Pint (`vendor/bin/pint`) |
| Lingkungan | Windows dengan Laragon dan VS Code; gunakan perintah yang berjalan di PowerShell atau CMD |

## 4. Struktur Aplikasi

```
app/Http/Controllers/    BukuController, AnggotaController, PeminjamanController, ProfilController
app/Http/Middleware/     EnsureAdmin, SecurityHeaders
app/Http/Requests/       Form Request untuk validasi
app/Models/              User, Buku, Peminjaman
app/Policies/            UserPolicy, PeminjamanPolicy
app/Services/            AesGcmService
config/crypto.php        Konfigurasi kunci data
database/                migrations, factories, seeders
resources/views/         Blade (buku, anggota, peminjaman, profil, layouts)
routes/web.php
tests/Unit, tests/Feature, tests/Feature/Keamanan
docs/                    PRD, PROGRESS, tickets, RISIKO, bukti
```

Skema basis data, daftar route, dan nama peran ada di `docs/PRD.md`. Ikuti persis; jangan menambah kolom atau route di luar PRD tanpa persetujuan pengguna.

## 5. Aturan Pengembangan

### 5.1 Keamanan (tidak dapat ditawar pada branch `main`)

- Dilarang menyusun SQL dengan penggabungan string atau interpolasi. Dilarang memakai `DB::raw`, `DB::select`, `whereRaw`, atau sejenisnya dengan data dari pengguna. Gunakan Eloquent atau query builder berparameter.
- Dilarang memakai `{!! !!}` pada data yang berasal dari pengguna. Gunakan `{{ }}`.
- Setiap route yang menerima ID milik pengguna wajib memeriksa kepemilikan di server memakai Policy (`$this->authorize()`), dan daftar data dibatasi lewat query (`where('user_id', ...)`). Menyembunyikan tautan di view tidak dihitung sebagai pengamanan.
- Kolom `role` tidak boleh ada di `$fillable` dan tidak boleh diisi dari input pengguna.
- Password disimpan hanya dengan `Hash::make` (bcrypt). Dilarang membuat algoritma hash atau enkripsi sendiri, dan dilarang MD5, SHA-1, atau SHA-256 polos.
- Nomor telepon dienkripsi hanya lewat `App\Services\AesGcmService` (AES-256-GCM, nonce 12 byte acak per enkripsi). Dekripsi hanya dilakukan untuk pemilik data atau admin, melalui `UserPolicy`.
- Dilarang menuliskan password, nomor telepon asli, `APP_KEY`, atau `APP_DATA_KEY` ke log, ke kode, ke dokumen, atau ke keluaran perintah.
- Semua formulir yang mengubah data memakai `@csrf` dan method POST, PUT, PATCH, atau DELETE.

### 5.2 Kode dan basis data

- Nama tabel `buku` dan `peminjaman` ditetapkan eksplisit pada migrasi dan `$table` model.
- Gunakan Form Request untuk validasi, route model binding, dan `DB::transaction` untuk operasi yang mengubah lebih dari satu tabel (misalnya stok dan peminjaman).
- Kunci asing SQLite harus aktif; jangan menonaktifkannya.
- Nama domain memakai bahasa Indonesia (`Buku`, `Peminjaman`, `catatan`); istilah framework tetap bahasa Inggris. Teks antarmuka dan komentar memakai bahasa Indonesia yang baku.
- Pertahankan kode sederhana dan mudah dijelaskan. Pemilik project harus mampu menerangkan setiap baris saat tanya jawab, jadi hindari abstraksi yang tidak perlu.
- Tampilan tidak dinilai. Cukup fungsional dan bersih; jangan menghabiskan waktu pada desain.

### 5.3 Git

- Satu ticket menghasilkan satu atau beberapa commit kecil. Target minimal 10 commit pada seluruh project.
- Format pesan commit: `T-XX: ringkasan perubahan` (bahasa Indonesia, kalimat singkat).
- Jangan meng-commit `.env`, `*.sqlite`, `*.pem`, `*.enc`, `password.txt`, `vendor/`, dan `node_modules/`.
- Branch `main` berisi versi aman. Branch `versi-rentan` hanya untuk demonstrasi dan **tidak boleh di-push ke remote publik**. Perubahan dokumen dan `PROGRESS.md` selalu di-commit pada `main`.

## 6. Cara Mengerjakan Ticket

1. Baca dokumen pada bagian 2.
2. Pilih ticket berstatus "Belum dikerjakan" dengan nomor terkecil yang seluruh dependensinya sudah "Selesai" pada `PROGRESS.md`. Jangan melompati urutan.
3. Pindahkan ticket ke bagian "Sedang Dikerjakan" pada `docs/PROGRESS.md` sebelum mulai.
4. Kerjakan hanya cakupan ticket tersebut. Jangan merangkap ticket lain dan jangan menambah fitur di luar PRD.
5. Jalankan `php artisan test` dan `vendor/bin/pint`. Perbaiki kegagalan yang disebabkan perubahan Anda.
6. Centang seluruh item "Checklist Penyelesaian" pada berkas ticket. Bila ada item yang tidak dapat dipenuhi, jangan dicentang dan jelaskan alasannya.
7. Buat commit sesuai aturan bagian 5.3.
8. **Perbarui `docs/PROGRESS.md`**: pindahkan ticket ke "Selesai", isi tanggal dan catatan singkat, lalu tambahkan satu baris pada "Riwayat". Langkah ini wajib; ticket yang belum tercatat di PROGRESS.md dianggap belum selesai.
9. Laporkan kepada pengguna secara ringkas: apa yang dibuat, bagaimana memverifikasinya, dan ticket berikutnya.
10. **Berhenti dan tunggu konfirmasi pengguna** sebelum memulai ticket berikutnya. Pengguna lebih nyaman bekerja bertahap dengan konfirmasi pada setiap tahap.

## 7. Definisi Selesai

Sebuah ticket dianggap selesai bila seluruhnya benar:

- Semua item pada checklist ticket tercentang.
- `php artisan test` lulus.
- Tidak ada pelanggaran aturan keamanan bagian 5.1.
- Perubahan sudah di-commit.
- `docs/PROGRESS.md` sudah diperbarui.

## 8. Larangan

- Mengerjakan seluruh aplikasi sekaligus atau beberapa ticket tanpa konfirmasi.
- Mengerjakan atau menulis dokumentasi untuk pekerjaan Linux (Nginx, ufw, SSH, cron, hardening, backup server).
- Mengganti SQLite, Laravel, atau skema tanpa persetujuan pengguna.
- Menjalankan versi rentan di alamat selain `127.0.0.1`, atau menaruh kode rentan pada `main`.
- Memakai data pribadi nyata. Seluruh data harus fiktif.
- Menyalin password atau kunci ke dalam berkas yang di-commit, termasuk dokumen dan tangkapan layar.
- Menyatakan sebuah ticket selesai tanpa menjalankan test.

## 9. Perintah Umum

```
php artisan serve                      # server lokal (versi aman)
php artisan serve --host=127.0.0.1 --port=8001   # versi rentan, hanya di branch versi-rentan
php artisan migrate:fresh --seed       # reset basis data dan isi data uji
php artisan test                       # jalankan seluruh test
php artisan route:list                 # daftar route
php artisan tinker                     # shell interaktif
vendor/bin/pint                        # rapikan gaya kode
npm run dev                            # Vite (pengembangan)
npm run build                          # build aset
```

Membuat kunci data 256 bit: `php -r "echo bin2hex(random_bytes(32));"`.

## 10. Bila Ragu

Tanyakan satu pertanyaan yang spesifik kepada pengguna daripada menebak. Hal yang selalu perlu ditanyakan terlebih dahulu: perubahan skema, penambahan fitur, dan keputusan yang menyentuh aturan keamanan.
