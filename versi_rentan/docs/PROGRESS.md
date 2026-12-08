# PROGRESS

Catatan status pengerjaan ticket. Diperbarui oleh AI Agent setiap kali sebuah ticket dimulai atau selesai, dan selalu di-commit pada branch `main`.

**Ringkasan:** 16 selesai, 0 sedang dikerjakan, 7 belum dikerjakan (dari 23 ticket).

**Ticket berikutnya:** [T-16](tickets/T-16-header-keamanan.md)

## Cara Memperbarui

1. Saat mulai: pindahkan baris ticket ke "Sedang Dikerjakan".
2. Saat selesai: pindahkan ke "Selesai", isi tanggal (format `YYYY-MM-DD`) dan catatan singkat.
3. Tambahkan satu baris pada "Riwayat".
4. Perbarui angka pada baris Ringkasan dan tautan Ticket berikutnya.
5. Ticket yang sengaja dilewati ditulis pada "Selesai" dengan catatan `DILEWATI: alasan`.

## Sedang Dikerjakan

| Ticket | Judul | Mulai | Catatan |
| --- | --- | --- | --- |
| - | Tidak ada ticket sedang dikerjakan | - | Menunggu konfirmasi pengguna sebelum memulai ticket berikutnya |

## Selesai

| Ticket | Judul | Tanggal selesai | Catatan |
| --- | --- | --- | --- |
| [T-01](tickets/T-01-inisialisasi-project.md) | Inisialisasi project Laravel, SQLite, dan Git | 2026-12-06 | Project Laravel 13.11.0 dengan SQLite, `.env`, `.env.example`, `.gitignore`, dan commit awal Git selesai. |
| [T-02](tickets/T-02-pasang-breeze.md) | Pasang Laravel Breeze (stack Blade) | 2026-12-06 | Laravel Breeze v2.4.2 (stack Blade), build aset Vite, `config/hashing.php` (bcrypt 12 putaran), dan 25 test lulus. |
| [T-03](tickets/T-03-migrasi-basis-data.md) | Migrasi basis data: users, buku, peminjaman | 2026-12-06 | Migrasi `users`, `buku`, dan `peminjaman` selesai, `PRAGMA foreign_keys = 1` terverifikasi (test Breeze `email` menunggu T-05/T-06). |
| [T-04](tickets/T-04-layanan-aes-gcm.md) | Layanan enkripsi AES-GCM dan kunci data | 2026-12-06 | `config/crypto.php`, `AesGcmService` (AES-256-GCM OpenSSL), `APP_DATA_KEY` di `.env`, dan 6 unit test layanan lulus. |
| [T-05](tickets/T-05-model-factory-seeder.md) | Model, relasi, factory, dan seeder akun uji | 2026-12-06 | Model `User`, `Buku`, `Peminjaman`, factory, dan `DatabaseSeeder` (3 akun uji, 15 buku, 4 peminjaman) selesai. |
| [T-06](tickets/T-06-login-registrasi.md) | Login berbasis username dan registrasi anggota | 2026-12-06 | Login & registrasi memakai `username`, `telepon` terenkripsi AES-GCM, fitur email/reset dihapus, 26 test lulus. |
| [T-07](tickets/T-07-peran-admin.md) | Peran admin: middleware dan helper akses | 2026-12-06 | Middleware `EnsureAdmin` (alias `admin`), navigasi sesuai peran, dan 3 test `PeranAdminTest` lulus (total 29 test). |
| [T-08](tickets/T-08-profil-anggota.md) | Profil anggota dan kebijakan akses nomor telepon | 2026-12-06 | `UserPolicy`, dekripsi eksplisit, halaman `/profil`, enkripsi ulang, dan test akses telepon selesai (total 34 test). |
| [T-09](tickets/T-09-crud-buku.md) | CRUD buku (khusus admin) | 2026-12-06 | Controller, request validasi, route admin, view katalog/CRUD, penanganan hapus restrict, dan 5 test CRUD selesai (total 39 test). |
| [T-10](tickets/T-10-pencarian-buku.md) | Pencarian buku dengan query berparameter | 2026-12-06 | Input pencarian judul/pengarang, query Eloquent berparameter, filter wildcard literal, dan 2 test keamanan pencarian selesai (total 41 test). |
| [T-11](tickets/T-11-manajemen-anggota.md) | Manajemen anggota (khusus admin) | 2026-12-06 | Controller, route admin, detail telepon via policy, ubah/hapus anggota, larangan hapus diri sendiri, dan 4 test selesai (total 45 test). |
| [T-12](tickets/T-12-peminjaman-daftar-tambah.md) | Peminjaman: daftar dan tambah | 2026-12-06 | Daftar berbasis peran, pencatatan transaksi dengan penguncian stok, `user_id` dari sesi, escape catatan Blade, dan 4 test selesai (total 49 test). |
| [T-13](tickets/T-13-peminjaman-detail-ubah-hapus.md) | Peminjaman: detail, ubah, kembalikan, hapus | 2026-12-06 | Halaman detail/edit, pengembalian dan penghapusan berbasis transaksi, sinkronisasi stok, TODO T-14, dan 4 test selesai (total 53 test). |
| [T-14](tickets/T-14-policy-peminjaman-idor.md) | Otorisasi peminjaman dengan Policy (anti-IDOR) | 2026-12-06 | `PeminjamanPolicy` untuk pemilik/admin, pengecekan pada show/edit/update/kembalikan/delete, 403 lintas anggota, dan 2 test selesai (total 55 test). |
| [T-15](tickets/T-15-konfigurasi-sesi.md) | Konfigurasi cookie sesi dan logout | 2026-12-06 | Cookie Secure/HttpOnly/SameSite=Lax, lifetime 120 menit, logout invalidate/regenerateToken, test invalidasi sesi, dan 56 test lulus. |
| [T-16](tickets/T-16-header-keamanan.md) | Header keamanan dan Content-Security-Policy dasar (opsional) | 2026-12-06 | Middleware global menambah nosniff, frame deny, referrer same-origin, dan CSP kompatibel Vite; 56 test lulus. |

## Belum Dikerjakan

| Ticket | Judul | Fase | Dependensi |
| --- | --- | --- | --- |
| [T-13](tickets/T-13-peminjaman-detail-ubah-hapus.md) | Peminjaman: detail, ubah, kembalikan, hapus | Fase 3 | T-12 |
| [T-14](tickets/T-14-policy-peminjaman-idor.md) | Otorisasi peminjaman dengan Policy (anti-IDOR) | Fase 4 | T-13 |
| [T-15](tickets/T-15-konfigurasi-sesi.md) | Konfigurasi cookie sesi dan logout | Fase 4 | T-06 |
| [T-16](tickets/T-16-header-keamanan.md) | Header keamanan dan Content-Security-Policy dasar (opsional) | Fase 4 | T-13 |
| [T-17](tickets/T-17-test-suite-keamanan.md) | Rangkuman test keamanan pada versi aman | Fase 4 | T-08, T-10, T-14, T-15 |
| [T-18](tickets/T-18-rentan-sqli.md) | Versi rentan: SQL injection pada pencarian | Fase 5 | T-17 |
| [T-19](tickets/T-19-rentan-xss.md) | Versi rentan: XSS pada catatan peminjaman | Fase 5 | T-17 |
| [T-20](tickets/T-20-rentan-idor.md) | Versi rentan: IDOR pada detail peminjaman | Fase 5 | T-17 |
| [T-21](tickets/T-21-dokumentasi-bukti.md) | Susun dokumentasi bukti dan perbandingan sebelum-sesudah | Fase 6 | T-18, T-19, T-20 |
| [T-22](tickets/T-22-tabel-risiko.md) | Tabel risiko (syarat 1) | Fase 6 | T-17 |
| [T-23](tickets/T-23-readme-finalisasi.md) | README, pemeriksaan akhir, dan paket pengumpulan | Fase 6 | T-21, T-22 |

## Riwayat

| Tanggal | Ticket | Kejadian |
| --- | --- | --- |
| 2026-12-06 | - | Dokumentasi disusun ulang untuk Laravel dan SQLite (PRD v2.0, ticket, AGENTS.md). |
| 2026-12-06 | T-01 | Inisialisasi project Laravel, konfigurasi SQLite, `.env.example`, `.gitignore`, dan commit awal Git. |
| 2026-12-06 | T-02 | Pasang Laravel Breeze v2.4.2 (Blade), build Vite, publikasi `config/hashing.php` (bcrypt 12 putaran). |
| 2026-12-06 | T-03 | Ubah migrasi `users` dan buat migrasi `buku` serta `peminjaman` dengan FK SQLite aktif. |
| 2026-12-06 | T-04 | Tambah `config/crypto.php`, `AesGcmService` (AES-256-GCM OpenSSL), `APP_DATA_KEY` di `.env`, dan `AesGcmServiceTest`. |
| 2026-12-06 | T-05 | Perbarui `User`, buat model `Buku` & `Peminjaman`, factory data fiktif, dan `DatabaseSeeder` (akun uji via `.env`). |
| 2026-12-06 | T-06 | Sesuaikan login & registrasi ke `username`, enkripsi telepon pada registrasi, hapus verifikasi email/reset password, dan feature test lulus. |
| 2026-12-06 | T-07 | Buat middleware `EnsureAdmin` (alias `admin`), navigasi sesuai peran, dan feature test akses admin/anggota. |
| 2026-12-06 | T-08 | Tambah `UserPolicy` untuk akses telepon, metode dekripsi eksplisit, halaman profil, enkripsi ulang dengan nonce baru, dan test keamanan. |
| 2026-12-06 | T-09 | Tambah CRUD buku berbasis Blade, route admin, validasi, penanganan restrict delete, dan test fitur. |
| 2026-12-06 | T-10 | Tambah pencarian judul/pengarang berparameter, perlindungan wildcard, dan test input SQL injection. |
| 2026-12-06 | T-11 | Tambah manajemen anggota khusus admin, pembaruan telepon terenkripsi, cascade delete, dan test otorisasi. |
| 2026-12-06 | T-12 | Tambah daftar dan pencatatan peminjaman, pembatasan anggota, transaksi stok, validasi stok tersedia, escape XSS, dan test fitur. |
| 2026-12-06 | T-13 | Tambah detail/edit peminjaman, pengembalian dan penghapusan transaksi, sinkronisasi stok, serta penandaan TODO T-14. |
| 2026-12-06 | T-14 | Tambah `PeminjamanPolicy`, daftar aktifkan di `AppServiceProvider`, terapkan otorisasi show/edit/update/kembalikan/delete, dan uji IDOR lintas anggota. |
| 2026-12-06 | T-15 | Tambah flag cookie sesi pada env/example, verifikasi konfigurasi cookie, dan pastikan halaman terlindungi dialihkan ke login setelah logout. |
| 2026-12-06 | T-16 | Tambah middleware header keamanan global, CSP dasar dengan dukungan aset Vite, dan test keberadaan header. |
