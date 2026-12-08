# Setup Project di Linux (Langkah demi Langkah)

Panduan menjalankan project **dari nol di VM Ubuntu/Debian**, lengkap dengan perintah tiap langkah.

> **Catatan:** Dokumen ini adalah panduan setup Linux (referensi). Tidak ada langkah di sini yang dijalankan otomatis oleh AI Agent. Akun uji yang dipakai pada dokumen ini sama dengan versi sebelumnya.

Screenshot hanya diambil di **6 titik bukti** di bawah ini. Fase lain adalah setup/demo dan tidak perlu screenshot.

| # | Bukti | Dijalankan dari | Perintah | File |
| :-: | :-- | :-- | :-- | :-- |
| 1 | nmap **sebelum** UFW | Windows CMD | `scripts\bukti\nmap.bat <ip-vm>` | `bukti-nmap-sebelum.png` |
| 2 | nmap **sesudah** UFW | Windows CMD | `scripts\bukti\nmap.bat <ip-vm>` | `bukti-nmap-sesudah.png` |
| 3 | DB **sebelum** dihapus | Linux VM | `sudo bash scripts/bukti/db-sebelum.sh` | `bukti-db-sebelum.png` |
| 4 | DB **sesudah** dihapus | Linux VM | `sudo bash scripts/bukti/db-hapus.sh` | `bukti-db-sesudah-hapus.png` |
| 5 | DB **sesudah restore** | Linux VM | `sudo bash scripts/bukti/db-restore.sh` | `bukti-db-restore.png` |
| 6 | DB **ter-hash** (paling akhir) | Linux VM | `sudo bash scripts/bukti/db-lihat.sh` | `bukti-db-hash.png` |

> **Runner mode vulnerable:** `scripts/serve-vuln.sh` (Linux) dan `scripts/serve-vuln.bat` (Windows) berasal dari **TICKET-13**. Dipakai apa adanya.

---

## Aturan pakai dokumen

1. Jalankan blok perintah berurutan. Jangan lompat.
2. Saat menemukan **⏸ STOP — BUKTI**, jalankan perintahnya, screenshot **terminal beserta outputnya**, simpan dengan nama file di tabel, baru lanjut.
3. Script bukti sudah mencetak `user@host`, tanggal (`date`), dan tabel database SQLite rapi sendiri.
4. Jangan pernah menampilkan nilai `APP_KEY`/`DATA_ENCRYPTION_KEY`/`backup.pass` di screenshot.
5. Semua script bukti ada di `scripts/bukti/` — lihat `scripts/bukti/README.md`.

Konvensi: `PROJECT="$HOME/perpustakaan"` (ganti bila perlu). Untuk server produksi dipakai `/opt/perpustakaan`.

---

## FASE 1 — Prasyarat sistem

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y git unzip curl sqlite3 \
  php8.3-cli php8.3-sqlite3 php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip
```

Ubuntu 22.04 masih memakai PHP 8.1 (project butuh 8.2+). Bila `php -v` < 8.2:

```bash
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.2-cli php8.2-sqlite3 php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip
sudo update-alternatives --set php /usr/bin/php8.2
```

Composer:

```bash
curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php
sudo php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
composer --version
```

Cek:

```bash
php -v
php -m | grep -E 'openssl|pdo_sqlite|mbstring|xml|curl'
```

---

## FASE 2 — Ambil kode & dependensi

Pilih salah satu:

```bash
# Opsi A: clone dari repo lokal Anda (tanpa remote pihak lain)
git clone /path/ke/salinan/PRD_Perpustakaan_NIM61 "$PROJECT"

# Opsi B: salin dari mesin lain
# scp -r user@host-lama:/path/PRD_Perpustakaan_NIM61 "$PROJECT"

# Opsi C: dari arsip zip
# unzip PRD_Perpustakaan_NIM61.zip -d "$HOME" && mv "$HOME/PRD_Perpustakaan_NIM61" "$PROJECT"
```

```bash
cd "$PROJECT"
composer install --no-interaction --prefer-dist
```

---

## FASE 3 — Konfigurasi `.env`

```bash
cd "$PROJECT"
cp .env.example .env

# APP_KEY
php artisan key:generate

# DATA_ENCRYPTION_KEY: 64 hex. Tempel hasilnya ke .env (baris DATA_ENCRYPTION_KEY=)
php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
```

Edit `.env` (nano/vim), nilai lokal:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

ENABLE_VULN_ROUTES=true

DB_CONNECTION=sqlite

# WAJIB false saat lokal HTTP, jika tidak cookie sesi tidak terkirim dan login gagal.
SESSION_DRIVER=file
SESSION_HTTP_ONLY=true
SESSION_SECURE_COOKIE=false
SESSION_SAME_SITE=lax
```

Verifikasi tanpa membocorkan nilai:

```bash
grep -c '^APP_KEY=base64:' .env                       # 1
grep -Ec '^DATA_ENCRYPTION_KEY=[0-9a-f]{64}$' .env    # 1
php artisan config:clear
```

> `SESSION_SECURE_COOKIE` dikembalikan ke `true` saat HTTPS (FASE 8).

---

## FASE 4 — Database & data uji

```bash
cd "$PROJECT"
touch database/database.sqlite
php artisan migrate:fresh --seed
```

Cek isi:

```bash
sqlite3 database/database.sqlite "SELECT id, username, role FROM users;"
sqlite3 database/database.sqlite "SELECT id, user_id, buku_id, status FROM peminjaman;"
```

Harapan: 3 akun uji (id 1 `admin@perpus.test`, 2 `putri1@perpus.test`, 3 `putri2@perpus.test`).

### Akun uji (hasil seeder)

| Username | Password | Role | Dipakai untuk |
| :-- | :-- | :-- | :-- |
| `admin@perpus.test` | `putri12345678` | admin | CRUD semua data |
| `putri1@perpus.test` | `putri12345678` | anggota | penyerang (SQLi/XSS/IDOR) |
| `putri2@perpus.test` | `putri12345678` | anggota | pemilik data target IDOR |

Login memakai halaman login aplikasi. Password tersimpan sebagai hash bcrypt, bukan plaintext.

---

## FASE 5 — Uji otomatis

```bash
cd "$PROJECT"
php artisan test
```

Harapan: seluruh test lulus, tanpa `FAIL`.

---

## FASE 6 — Mode secure (port 8000)

Terminal 1:

```bash
cd "$PROJECT"
bash scripts/serve-secure.sh
```

Skrip memverifikasi `/secure/login` 200 dan `/vuln/test` 404, lalu menahan server. Karena mode vulnerable nonaktif, beranda `/` juga dialihkan ke `/secure/login`.

Terminal 2 (opsional, untuk demo):

```bash
S=http://127.0.0.1:8000; V=http://127.0.0.1:8001
token() { grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"$//'; }
login() { local t; t=$(curl -s -c "$4" "$1/login" | token)
  curl -s -b "$4" -c "$4" -o /dev/null -w '%{http_code} -> %{redirect_url}\n' \
    --data-urlencode "_token=$t" --data-urlencode "username=$2" --data-urlencode "password=$3" "$1/login"; }

login "$S/secure" admin@perpus.test 'putri12345678' /tmp/admin.jar
login "$S/secure" putri1@perpus.test 'putri12345678'  /tmp/putri1.jar
```

---

## FASE 7 — Mode vulnerable (port 8001)

Buktikan runner tidak mengubah `.env` dan hanya membuka loopback:

```bash
md5sum .env
bash scripts/serve-vuln.sh > /tmp/serve-vuln.log 2>&1 & PID=$!; sleep 6
curl -s -o /dev/null -w '/vuln/test => %{http_code}\n' "$V/vuln/test"
ss -ltnp | grep -E ':(8000|8001)'
kill "$PID"; wait "$PID" 2>/dev/null
md5sum .env
```

`/vuln/test => 200`, listener `127.0.0.1:8001`, dan `md5sum` `.env` sama.

Nyalakan server untuk demo:

```bash
cd "$PROJECT"
bash scripts/serve-vuln.sh
```

Demo cepat (opsional, untuk video — tanpa screenshot):

```bash
login "$V/vuln" putri1@perpus.test 'putri12345678' /tmp/putri1v.jar

# SQLi pencarian: 15 buku di vuln, 0 di secure
curl -s -b /tmp/putri1v.jar "$V/vuln/buku?q=%27%20OR%20%271%27%3D%271" | grep -c 'BK-00'
curl -s -b /tmp/admin.jar  "$S/secure/buku?q=%27%20OR%20%271%27%3D%271" | grep -c 'BK-00'

# IDOR: 200 (data Putri Dua) di vuln, 403 di secure
curl -s -o /dev/null -w '%{http_code}\n' -b /tmp/putri1v.jar "$V/vuln/peminjaman/2"
curl -s -o /dev/null -w '%{http_code}\n' -b /tmp/putri1.jar  "$S/secure/peminjaman/2"
```

**Hentikan server lokal** (`Ctrl+C` di terminal 8000 dan 8001) sebelum FASE 8.

---

## FASE 8 — VM: deploy ke `/opt/perpustakaan` + HTTPS Nginx

Mulai fase ini aplikasi dipasang di `/opt/perpustakaan` (lokasi yang dipakai `backup.sh`/`restore.sh`). `.env` dan `database.sqlite` ikut tersalin supaya `APP_KEY`/`DATA_ENCRYPTION_KEY` cocok dengan data yang sudah ada.

```bash
sudo mkdir -p /opt/perpustakaan
sudo rsync -a --exclude='.git' --exclude='node_modules' "$PROJECT"/ /opt/perpustakaan/
cd /opt/perpustakaan
sudo bash deploy/scripts/setup_ssl.sh "$(hostname -I | awk '{print $1}')"
sudo cp deploy/nginx/perpustakaan.conf /etc/nginx/sites-available/perpustakaan.conf
sudo ln -sf /etc/nginx/sites-available/perpustakaan.conf /etc/nginx/sites-enabled/perpustakaan.conf
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```

Set `.env` server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<ip-vm>`, `ENABLE_VULN_ROUTES=false`, `SESSION_SECURE_COOKIE=true`.

Dengan `ENABLE_VULN_ROUTES=false`, VM **hanya menjalankan mode aman**: `/vuln/*` selalu 404, beranda `/` dialihkan ke `/secure/login`, dan tautan Mode Vulnerable tidak dirender. Lalu:

```bash
sudo php artisan config:clear
IP=$(hostname -I | awk '{print $1}')
curl -k -o /dev/null -w 'beranda => %{http_code} -> %{redirect_url}\n' "https://$IP/"   # 302 -> /secure/login
curl -k -o /dev/null -w 'secure  => %{http_code}\n' "https://$IP/secure/login"          # 200
curl -k -o /dev/null -w 'vuln    => %{http_code}\n' "https://$IP/vuln/login"            # 404
curl -k -s "https://$IP/secure/login" | grep -c '/vuln/login'                           # 0
```

---

## FASE 9 — Hardening server

```bash
cd /opt/perpustakaan
sudo bash deploy/scripts/hardening_server.sh      # buat snapshot VM dulu
ssh admin_app@"<ip-vm>"                           # uji di terminal kedua
```

---

## FASE 10 — Firewall UFW + bukti nmap

Prasyarat: Nginx sudah jalan (FASE 8) dan server lokal sudah dihentikan.

### 10.1 Bukti nmap SEBELUM UFW (dari Windows)

> ### ⏸ STOP — BUKTI #1
> Buka **CMD di Windows**, dari folder project:
> ```bat
> scripts\bukti\nmap.bat <ip-vm>
> ```
> - Yang harus terlihat: port 22/80/443 `open`, port lain (`3306`, `5432`, `6379`, `8000`, `8080`, `9000`) **`closed`** — belum ada firewall.
> - Simpan: `bukti-nmap-sebelum.png`

### 10.2 Aktifkan UFW (di Linux VM)

```bash
cd "$PROJECT"
sudo bash deploy/scripts/setup_ufw.sh "<ip-klien>"
sudo ufw status verbose
```

### 10.3 Bukti nmap SESUDAH UFW (dari Windows)

> ### ⏸ STOP — BUKTI #2
> Jalankan perintah yang **sama** dari CMD Windows:
> ```bat
> scripts\bukti\nmap.bat <ip-vm>
> ```
> - Yang harus terlihat: 22/80/443 tetap `open`, port lain berubah menjadi **`filtered`**.
> - Simpan: `bukti-nmap-sesudah.png`

---

## FASE 11 — Backup + bukti database

```bash
cd /opt/perpustakaan
sudo sh -c 'openssl rand -base64 48 > /root/backup.pass && chmod 600 /root/backup.pass'
sudo deploy/scripts/backup.sh
sudo ls -l /backup
```

> ### ⏸ STOP — BUKTI #3 (sebelum dihapus)
> ```bash
> sudo bash scripts/bukti/db-sebelum.sh
> ```
> - Yang harus terlihat: header `User`/`Database`, tabel ringkasan (`users: 3`, `buku: 15`, `peminjaman: 4`), tabel isi `peminjaman` berisi 4 baris (`Putri Satu` & `Putri Dua`), dan `peminjaman sebelum dihapus: 4`.
> - Contoh output terminal Linux:
> ```text
> ==============================================================================
>  BUKTI #3 — DATABASE SEBELUM DIHAPUS
> ==============================================================================
> User     : root@ubuntu-vm  |  Mon Dec  7 22:05:10 WIB 2026
> Database : /opt/perpustakaan/database/database.sqlite (64K, appsvc:www-data, 640)
>
> sqlite> Ringkasan tabel (SQLite 3.45.1):
> +------------+--------------+
> | tabel      | jumlah_baris |
> +------------+--------------+
> | users      | 3            |
> | buku       | 15           |
> | peminjaman | 4            |
> +------------+--------------+
>
> sqlite> SELECT id, pengguna, kode, judul, tgl_pinjam, status FROM peminjaman;
> +----+------------+--------+--------------------------+------------+----------+
> | id | pengguna   | kode   | judul                    | tgl_pinjam | status   |
> +----+------------+--------+--------------------------+------------+----------+
> | 1  | Putri Satu | BK-001 | Keamanan Sistem Komputer | 2026-11-29 | dipinjam |
> | 2  | Putri Satu | BK-002 | Jaringan Komputer Dasar  | 2026-12-03 | kembali  |
> | 3  | Putri Dua  | BK-003 | Basis Data Terdistribusi | 2026-11-30 | dipinjam |
> | 4  | Putri Dua  | BK-004 | Algoritma dan Struktur   | 2026-12-04 | kembali  |
> +----+------------+--------+--------------------------+------------+----------+
> peminjaman sebelum dihapus: 4
> ```
> - Simpan: `bukti-db-sebelum.png`

> ### ⏸ STOP — BUKTI #4 (sesudah dihapus)
> ```bash
> sudo bash scripts/bukti/db-hapus.sh
> ```
> - Yang harus terlihat: perintah `DELETE FROM peminjaman WHERE id = 2;`, `[OK] 1 baris dihapus`, ringkasan `peminjaman: 3`, tabel isi `peminjaman` tinggal 3 baris, dan `peminjaman sesudah dihapus: 3`.
> - Contoh output terminal Linux:
> ```text
> ==============================================================================
>  BUKTI #4 — DATABASE SESUDAH DIHAPUS (SIMULASI KERUSAKAN)
> ==============================================================================
> User     : root@ubuntu-vm  |  Mon Dec  7 22:06:02 WIB 2026
> Database : /opt/perpustakaan/database/database.sqlite (64K, appsvc:www-data, 640)
>
> sqlite> DELETE FROM peminjaman WHERE id = 2;
> [OK] 1 baris dihapus dari tabel peminjaman (id=2).
>
> sqlite> Ringkasan tabel (SQLite 3.45.1):
> +------------+--------------+
> | tabel      | jumlah_baris |
> +------------+--------------+
> | users      | 3            |
> | buku       | 15           |
> | peminjaman | 3            |
> +------------+--------------+
>
> sqlite> SELECT id, pengguna, kode, judul, tgl_pinjam, status FROM peminjaman;
> +----+------------+--------+--------------------------+------------+----------+
> | id | pengguna   | kode   | judul                    | tgl_pinjam | status   |
> +----+------------+--------+--------------------------+------------+----------+
> | 1  | Putri Satu | BK-001 | Keamanan Sistem Komputer | 2026-11-29 | dipinjam |
> | 3  | Putri Dua  | BK-003 | Basis Data Terdistribusi | 2026-11-30 | dipinjam |
> | 4  | Putri Dua  | BK-004 | Algoritma dan Struktur   | 2026-12-04 | kembali  |
> +----+------------+--------+--------------------------+------------+----------+
> peminjaman sesudah dihapus: 3
> ```
> - Simpan: `bukti-db-sesudah-hapus.png`

> ### ⏸ STOP — BUKTI #5 (sesudah restore)
> ```bash
> sudo bash scripts/bukti/db-restore.sh
> ```
> - Yang harus terlihat: output `restore.sh` (hash SHA-256 cocok, dekripsi, `integrity_check`, durasi), lalu tabel isi `peminjaman` kembali berisi 4 baris (`Putri Satu` & `Putri Dua`) dan `peminjaman sesudah restore: 4`.
> - Contoh bagian akhir output terminal Linux (setelah log `restore.sh`):
> ```text
> Database : /opt/perpustakaan/database/database.sqlite (64K, appsvc:www-data, 640)
>
> sqlite> SELECT id, pengguna, kode, judul, tgl_pinjam, status FROM peminjaman;
> +----+------------+--------+--------------------------+------------+----------+
> | id | pengguna   | kode   | judul                    | tgl_pinjam | status   |
> +----+------------+--------+--------------------------+------------+----------+
> | 1  | Putri Satu | BK-001 | Keamanan Sistem Komputer | 2026-11-29 | dipinjam |
> | 2  | Putri Satu | BK-002 | Jaringan Komputer Dasar  | 2026-12-03 | kembali  |
> | 3  | Putri Dua  | BK-003 | Basis Data Terdistribusi | 2026-11-30 | dipinjam |
> | 4  | Putri Dua  | BK-004 | Algoritma dan Struktur   | 2026-12-04 | kembali  |
> +----+------------+--------+--------------------------+------------+----------+
> peminjaman sesudah restore: 4
> ```
> - Simpan: `bukti-db-restore.png`

---

## FASE 12 — Verifikasi akhir repo

Jalankan di **salinan repo** (`$PROJECT`), bukan di `/opt/perpustakaan` yang tanpa `.git`.

```bash
cd "$PROJECT"
git log --oneline | wc -l                     # >= 10
git ls-files | grep -E "\.env$|\.pem$|\.key$|\.sqlite$|\.enc$" || echo "AMAN"
php artisan test
```

---

## FASE 13 — Bukti paling akhir: database ter-hash

> ### ⏸ STOP — BUKTI #6 (paling akhir)
> ```bash
> cd /opt/perpustakaan
> sudo bash scripts/bukti/db-lihat.sh
> ```
> - Yang harus terlihat: tabel ringkasan (`users`/`buku`/`peminjaman`) serta tabel `users` dengan kolom `password` berawalan `$2y$...` yang berbeda tiap akun (bukan password asli) dan `telepon_enc` berupa base64 acak (bukan `08...`).
> - Contoh output terminal Linux:
> ```text
> ==============================================================================
>  BUKTI #6 — INSPEKSI DATABASE (BCRYPT & AES-256-GCM)
> ==============================================================================
> User     : root@ubuntu-vm  |  Mon Dec  7 22:10:00 WIB 2026
> Database : /opt/perpustakaan/database/database.sqlite (64K, appsvc:www-data, 640)
>
> sqlite> Ringkasan tabel (SQLite 3.45.1):
> +------------+--------------+
> | tabel      | jumlah_baris |
> +------------+--------------+
> | users      | 3            |
> | buku       | 15           |
> | peminjaman | 4            |
> +------------+--------------+
>
> sqlite> SELECT id, username, role, substr(password,1,29) AS password_hash,
>    ...>        substr(telepon_enc,1,28) AS telepon_enc FROM users;
> +----+-------------------+---------+-------------------------------+------------------------------+
> | id | username          | role    | password_hash                 | telepon_enc                  |
> +----+-------------------+---------+-------------------------------+------------------------------+
> | 1  | admin@perpus.test | admin   | $2y$12$<salt-bcrypt-acak-1>.. | <base64-aes256gcm-acak-1>... |
> | 2  | putri1@perpus.test| anggota | $2y$12$<salt-bcrypt-acak-2>.. | <base64-aes256gcm-acak-2>... |
> | 3  | putri2@perpus.test| anggota | $2y$12$<salt-bcrypt-acak-3>.. | <base64-aes256gcm-acak-3>... |
> +----+-------------------+---------+-------------------------------+------------------------------+
> Info: password diawali $2y$ (bcrypt + salt acak), telepon_enc berupa base64 AES-256-GCM.
> ```
> - Simpan: `bukti-db-hash.png`

---

## Catatan penting

| Topik | Catatan |
| :-- | :-- |
| Login gagal di localhost HTTP | `SESSION_SECURE_COOKIE` masih `true` → set `false`, `php artisan config:clear` |
| `/vuln/*` 404 | normal jika `ENABLE_VULN_ROUTES=false` atau akses bukan dari loopback |
| nmap sebelum vs sesudah | sebelum = `closed`, sesudah = `filtered`; 22/80/443 tetap `open` |
| `db-restore.sh` gagal | pastikan `/backup/perpustakaan_*.tar.gz.enc` dan `/root/backup.pass` (600) ada |
| Port bentrok | `ss -ltnp \| grep -E ':(8000\|8001)'`, hentikan pid lama |
| Seeder gagal karena kunci | `DATA_ENCRYPTION_KEY` belum diisi 64 hex |
| Deploy ulang | `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `config:cache` |
