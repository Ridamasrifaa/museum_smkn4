# DevOps - Museum SMKN 4

Dokumentasi deploy dan troubleshooting server untuk project Museum Karya SMKN 4.

## Spesifikasi Server

- OS: Ubuntu 26.04
- Web server: Caddy
- PHP: 8.4 + PHP-FPM
- Database: MariaDB
- Tools: Git, Composer
- Lokasi project: `/var/www/museum_smkn4` (disarankan)
- Akses saat ini: via IP server (tanpa domain)

## Error: `ncurses: cannot initialize terminal type ($TERM="xterm-ghostty")`

### Penyebab

Terminal **Ghostty** mengirim `TERM=xterm-ghostty`, tetapi server Ubuntu belum punya definisi terminfo untuk `xterm-ghostty`. Akibatnya aplikasi berbasis ncurses seperti `nano`, `clear`, `htop`, atau `less` gagal dijalankan.

### Solusi Cepat (langsung bisa dipakai)

Pakai salah satu cara ini di sesi SSH yang sedang aktif:

```bash
export TERM=xterm-256color
sudo nano /etc/caddy/Caddyfile
```

Jika `sudo` tidak membawa variabel `TERM`, pakai:

```bash
sudo env TERM=xterm-256color nano /etc/caddy/Caddyfile

sudo env TERM=xterm-256color nano .env
```

Atau masuk shell root dulu:

```bash
sudo -s
export TERM=xterm-256color
nano /etc/caddy/Caddyfile
```

Alternatif tanpa `nano`:

```bash
sudo vim /etc/caddy/Caddyfile
# atau
sudo vi /etc/caddy/Caddyfile
```

> Catatan: `vim`/`vi` biasanya masih bisa berjalan, tetapi jika muncul error TERM yang sama, gunakan `TERM=xterm-256color` juga.

### Solusi Permanen

#### Opsi A - Set TERM saat SSH dari Ghostty (paling mudah)

Di komputer lokal (Ghostty), atur agar SSH memakai TERM yang umum dikenali server.

Tambahkan di config Ghostty (`~/.config/ghostty/config`):

```ini
term = xterm-256color
```

Lalu buka terminal baru dan SSH ulang.

#### Opsi B - Set TERM di SSH config lokal

Di komputer lokal (`~/.ssh/config`):

```sshconfig
Host museum
    HostName IP_SERVER
    User root
    SetEnv TERM=xterm-256color
```

`SetEnv` butuh OpenSSH client baru (8.7+).

#### Opsi C - Pasang terminfo `xterm-ghostty` di server

Dari komputer lokal yang memakai Ghostty:

```bash
infocmp -x xterm-ghostty | ssh root@IP_SERVER -- tic -x -
```

Perintah ini menyalin definisi terminfo Ghostty ke server. Setelah itu `TERM=xterm-ghostty` akan dikenali.

#### Opsi D - Set default TERM di server (untuk user tertentu)

Di server, tambahkan ke `~/.bashrc` user yang dipakai SSH:

```bash
if [ "$TERM" = "xterm-ghostty" ]; then
    export TERM=xterm-256color
fi
```

Lalu aktifkan:

```bash
source ~/.bashrc
```

## Konfigurasi Caddy Tanpa Domain (pakai IP)

### 1. Pastikan PHP-FPM 8.4 aktif

```bash
sudo apt update
sudo apt install -y php8.4-fpm php8.4-mysql php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-gd php8.4-bcmath
sudo systemctl enable --now php8.4-fpm
sudo systemctl status php8.4-fpm --no-pager
ls -la /run/php/php8.4-fpm.sock
```

### 2. Pindahkan project ke lokasi web yang aman (disarankan)

Folder `/root` biasanya tidak bisa dibaca oleh user service `caddy`/`www-data`, sehingga Laravel bisa error 403/500 walau Caddyfile benar.

```bash
sudo mkdir -p /var/www
sudo cp -r /root/museum_smkn4 /var/www/museum_smkn4
sudo chown -R www-data:www-data /var/www/museum_smkn4
sudo find /var/www/museum_smkn4 -type d -exec chmod 755 {} \;
sudo find /var/www/museum_smkn4 -type f -exec chmod 644 {} \;
sudo chmod -R 775 /var/www/museum_smkn4/storage /var/www/museum_smkn4/bootstrap/cache
```

Jika tetap memakai `/root/museum_smkn4`, permission service harus diubah manual dan ini tidak direkomendasikan untuk production.

### 3. Isi Caddyfile

Edit file:

```bash
sudo env TERM=xterm-256color nano /etc/caddy/Caddyfile
```

Isi dengan:

```caddyfile
:80 {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Penjelasan:
- `:80` menerima akses lewat `http://IP_SERVER` (tanpa domain).
- `root` harus mengarah ke folder `public` Laravel.
- `php_fastcgi` meneruskan request PHP ke PHP-FPM 8.4.
- `file_server` melayani asset statis.

### 4. Validasi dan reload Caddy

```bash
sudo caddy fmt --overwrite /etc/caddy/Caddyfile
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl reload caddy
sudo systemctl status caddy --no-pager
```

## Setup Laravel di Server

Jalankan di folder project:

```bash
cd /var/www/museum_smkn4
cp .env.example .env
composer install --no-dev --optimize-autoloader
php artisan key:generate
```

Atur `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=http://IP_SERVER_KAMU

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_db
DB_USERNAME=user_db
DB_PASSWORD=password_db
```

Lanjutkan:

```bash
php artisan storage:link
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo chown -R www-data:www-data /var/www/museum_smkn4/storage /var/www/museum_smkn4/bootstrap/cache
```

## Checklist Troubleshooting

Jika web error setelah deploy, cek:

```bash
sudo systemctl status caddy --no-pager
sudo systemctl status php8.4-fpm --no-pager
sudo journalctl -u caddy -n 100 --no-pager
sudo journalctl -u php8.4-fpm -n 100 --no-pager
tail -n 100 /var/www/museum_smkn4/storage/logs/laravel.log
```

Masalah umum:
- Socket PHP-FPM salah. Pastikan `/run/php/php8.4-fpm.sock` ada.
- Permission `storage/` dan `bootstrap/cache` belum writable oleh `www-data`.
- Project masih di `/root` sehingga Caddy/PHP-FPM tidak bisa membaca file.
- `.env` database belum benar atau database/user MariaDB belum dibuat.
- `APP_URL` masih default.
- Lupa menjalankan `php artisan migrate --force` atau `php artisan storage:link`.

## Google OAuth (`GOOGLE_REDIRECT_URI`) Saat Deploy

Jika project memakai login Google, nilai di `.env` server harus sesuai dengan alamat server yang dipakai user.

Contoh saat lokal:

```env
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

Contoh saat deploy di server (akses pakai IP):

```env
APP_URL=http://IP_SERVER_KAMU
GOOGLE_REDIRECT_URI=http://IP_SERVER_KAMU/auth/google/callback
```

### Wajib disesuaikan di Google Cloud Console

Mengubah `.env` saja **tidak cukup**. Kamu juga harus mendaftarkan URI yang sama di Google Cloud Console:

1. Buka Google Cloud Console project yang dipakai.
2. Masuk ke **APIs & Services** > **Credentials**.
3. Buka OAuth 2.0 Client ID yang dipakai aplikasi.
4. Tambahkan ke **Authorized redirect URIs**:
   - `http://IP_SERVER_KAMU/auth/google/callback`
5. Simpan.

Nilai `GOOGLE_REDIRECT_URI` di `.env` harus **sama persis** dengan yang didaftarkan di Google Cloud Console (termasuk `http/https`, IP/domain, port, dan path).

### Catatan Penting: Batasan Google untuk IP Publik

Google OAuth untuk aplikasi web **tidak mengizinkan redirect URI `http://` ke IP publik**. Yang diizinkan tanpa HTTPS hanya `localhost` / `127.0.0.1`.

Artinya:
- `http://127.0.0.1:8000/auth/google/callback` = boleh untuk lokal.
- `http://IP_PUBLIK/auth/google/callback` = biasanya **ditolak** oleh Google Console.

### Pilihan Jika Belum Punya Domain

1. **Pakai domain** (paling benar), lalu aktifkan HTTPS. Dengan Caddy ini mudah setelah domain mengarah ke IP server.
2. **Pakai hostname sementara seperti `sslip.io`/`nip.io`** (tanpa beli domain), contoh:
   - `APP_URL=https://203.0.113.10.sslip.io`
   - `GOOGLE_REDIRECT_URI=https://203.0.113.10.sslip.io/auth/google/callback`

   Caddy bisa otomatis membuat sertifikat HTTPS untuk hostname publik seperti ini jika port 80/443 terbuka dan DNS resolvenya mengarah ke IP server. Caddyfile-nya:

   ```caddyfile
   203.0.113.10.sslip.io {
       root * /var/www/museum_smkn4/public
       encode zstd gzip
       php_fastcgi unix//run/php/php8.4-fpm.sock
       file_server
   }
   ```

   Ganti `203.0.113.10` dengan IP server kamu.

3. **Sementara nonaktifkan login Google** di server sampai domain/HTTPS siap, dan gunakan login email/password biasa.

### Setelah Mengubah `.env`

```bash
cd /var/www/museum_smkn4
php artisan config:clear
php artisan cache:clear
```

Jika config sudah di-cache:

```bash
php artisan config:cache
```

## HTTPS (Production)

### Apakah HTTPS otomatis?

Tergantung provider/layanan:

- **VPS biasa (umumnya Cloudraya VPS/VM)**: HTTPS **tidak otomatis**. Kamu harus memasang sertifikat sendiri.
- **Kalau ada domain yang mengarah ke IP server**: Caddy bisa membuat dan memperpanjang sertifikat HTTPS otomatis (Let's Encrypt/ZeroSSL) selama port **80** dan **443** terbuka.
- **Kalau hanya pakai IP publik (tanpa domain)**: sertifikat publik tepercaya biasanya tidak bisa diterbitkan untuk IP saja. Gunakan domain, atau hostname sementara seperti `sslip.io`.

### Opsi A - Punya Domain (paling disarankan)

1. Arahkan DNS domain/subdomain ke IP server (record A).
2. Pastikan port 80 dan 443 terbuka di firewall/security group.
3. Ubah Caddyfile:

```caddyfile
domainkamu.com {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

4. Reload Caddy:

```bash
sudo caddy fmt --overwrite /etc/caddy/Caddyfile
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl reload caddy
```

5. Ubah `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainkamu.com
GOOGLE_REDIRECT_URI=https://domainkamu.com/auth/google/callback
SESSION_SECURE_COOKIE=true
```

### Opsi B - Belum Punya Domain (pakai `sslip.io`)

Jika IP publik server kamu `203.0.113.10`, hostname `203.0.113.10.sslip.io` akan resolve ke IP tersebut.

Caddyfile:

```caddyfile
203.0.113.10.sslip.io {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

`.env`:

```env
APP_URL=https://203.0.113.10.sslip.io
GOOGLE_REDIRECT_URI=https://203.0.113.10.sslip.io/auth/google/callback
SESSION_SECURE_COOKIE=true
```

Lalu daftarkan redirect URI HTTPS yang sama di Google Cloud Console.

### Cek Firewall/Port

```bash
sudo ufw status
sudo ss -tulpn | grep -E ':80|:443'
```

Jika pakai UFW:

```bash
sudo ufw allow 80
sudo ufw allow 443
sudo ufw reload
```

Kalau server ada security group (Cloudraya/AWS/dll), buka juga port 80 dan 443 dari panel provider.

### Setelah Mengaktifkan HTTPS

```bash
cd /var/www/museum_smkn4
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Review `.env` Production (contoh yang aman)

Contoh pola yang benar (ganti nilai sesuai server):

```env
APP_NAME="Museum SMKN 4"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://domain-atau-ip-sslip

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
APP_TIMEZONE=Asia/Jakarta

LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=password_kuat

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true

GOOGLE_CLIENT_ID=...
GOOGLE_CLIENT_SECRET=...
GOOGLE_REDIRECT_URI=https://domain-atau-ip-sslip/auth/google/callback
```

Hal yang harus dihindari di production:
- `APP_DEBUG=true` (membocorkan detail error/konfigurasi).
- `APP_URL=http://...` saat situs sudah HTTPS.
- `GOOGLE_REDIRECT_URI` salah ketik (contoh: `http:ippublic/...` tanpa `//`).
- Memakai user DB `root` untuk aplikasi (lebih aman pakai user khusus dengan hak terbatas).
- Menaruh secret (`APP_KEY`, password DB, Google secret) di file yang di-commit ke git.

## Jika Provider Sudah Menyediakan Domain + HTTPS Otomatis (Cloudraya/dll)

Beberapa paket VPS menyediakan fitur seperti "3 domain + HTTPS otomatis". Artinya HTTPS bisa sudah ditangani oleh platform/provider untuk domain yang didaftarkan di panel.

### Yang tetap harus kamu lakukan manual

- Menentukan **domain mana** yang dipakai (domain bawaan provider atau domain sendiri).
- Mengatur DNS/domain di panel provider sampai aktif.
- Mengatur `.env` Laravel (`APP_URL`, `GOOGLE_REDIRECT_URI`) agar memakai URL HTTPS final.
- Mengatur **Google Cloud Console** secara manual. Google OAuth **tidak otomatis** mengikuti setting server/provider.

### Yang tidak otomatis

- Redirect URI Google OAuth tidak akan bertambah sendiri. Kamu harus menambahkan URI baru di Google Cloud Console.
- `.env` Laravel tidak otomatis berubah.

### Jika HTTPS ditangani provider/proxy

Jika HTTPS di-terminate di sisi provider (load balancer/reverse proxy), server aplikasi biasanya cukup menerima HTTP di port 80.

Contoh Caddyfile di server:

```caddyfile
:80 {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Tetapi `.env` tetap memakai HTTPS publik:

```env
APP_URL=https://domain-dari-provider.example
GOOGLE_REDIRECT_URI=https://domain-dari-provider.example/auth/google/callback
SESSION_SECURE_COOKIE=true
```

Pastikan panel/provider meneruskan header `X-Forwarded-Proto: https` agar Laravel mendeteksi request HTTPS dengan benar. Jika URL yang dihasilkan Laravel masih `http://`, pertimbangkan konfigurasi trusted proxies Laravel.

### Jika kamu punya domain sendiri dan Caddy yang menangani HTTPS

Gunakan nama domain di Caddyfile:

```caddyfile
domainkamu.com {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Ini hanya bekerja jika DNS domain mengarah ke IP server dan port 80/443 terbuka.

### Kesimpulan singkat

- "HTTPS otomatis" dari provider = sertifikat/domain bisa dibantu provider.
- Google OAuth redirect URI = tetap setup manual di Google Cloud Console.
- Gunakan URL final (domain HTTPS) di `APP_URL` dan `GOOGLE_REDIRECT_URI`, bukan campur IP/HTTP.

## Runbook Cepat: Tanpa Domain, HTTPS Sementara (sslip.io)

Gunakan ini jika belum punya domain tapi ingin web publik + HTTPS.

Asumsi:
- IP publik server: `IP_SERVER` (contoh: `103.123.223.224`)
- Project: `/var/www/museum_smkn4`
- PHP-FPM socket: `/run/php/php8.4-fpm.sock`

### 1. Caddyfile

```bash
sudo env TERM=xterm-256color nano /etc/caddy/Caddyfile
```

Isi:

```caddyfile
IP_SERVER.sslip.io {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Apply:

```bash
sudo caddy fmt --overwrite /etc/caddy/Caddyfile
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl reload caddy
```

### 2. Buka port 80/443

```bash
sudo ufw allow 80
sudo ufw allow 443
sudo ufw reload
```

Pastikan port 80/443 juga terbuka di panel/firewall provider.

### 3. .env

```env
APP_NAME="Museum SMKN 4"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://IP_SERVER.sslip.io

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
APP_TIMEZONE=Asia/Jakarta

LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=warning

SESSION_SECURE_COOKIE=true

GOOGLE_REDIRECT_URI=https://IP_SERVER.sslip.io/auth/google/callback
```

Jangan ubah `APP_KEY`, `DB_*`, `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` kecuali memang perlu.

### 4. Clear/cache Laravel

```bash
cd /var/www/museum_smkn4
composer install --no-dev --optimize-autoloader
php artisan storage:link
php artisan migrate --force
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### 5. Google Cloud Console (manual)

Tambahkan Authorized redirect URI:

```text
https://IP_SERVER.sslip.io/auth/google/callback
```

URI harus sama persis dengan `GOOGLE_REDIRECT_URI`.

### 6. Tes

- Buka `https://IP_SERVER.sslip.io`
- Coba login biasa
- Coba login Google

Jika gagal, cek:

```bash
sudo journalctl -u caddy -n 100 --no-pager
tail -n 100 /var/www/museum_smkn4/storage/logs/laravel.log
```

## Google Client Baru (Project di Akun Teman)

Jika OAuth Google dibuat ulang di akun Google teman (project baru), maka kredensial lama harus diganti di `.env` server.

Ganti **ketiganya**, jangan cuma salah satu:

```env
GOOGLE_CLIENT_ID=client_id_baru_dari_google_console
GOOGLE_CLIENT_SECRET=client_secret_baru_dari_google_console
GOOGLE_REDIRECT_URI=https://IP_SERVER.sslip.io/auth/google/callback
```

Ketiga nilai harus berasal dari **OAuth 2.0 Client ID yang sama** di Google Cloud Console project baru. Jangan mencampur `CLIENT_ID` project baru dengan `CLIENT_SECRET` project lama (atau sebaliknya), karena login akan gagal.

Nilai `http://127.0.0.1:8000/auth/google/callback` hanya dipakai untuk lokal. Untuk server produksi/publik, ganti dengan URL HTTPS yang dipakai aplikasi.

### Langkah di Google Cloud Console (project baru)

1. Pilih project baru yang dibuat di akun teman.
2. Aktifkan Google Identity / OAuth consent screen.
3. Jika statusnya *Testing*, tambahkan email yang boleh login di **Test users**.
4. **APIs & Services** → **Credentials**.
5. Buat/lihat **OAuth 2.0 Client ID**.
6. Tambahkan Authorized redirect URIs:
   - `https://IP_SERVER.sslip.io/auth/google/callback`
   - (opsional untuk lokal) `http://127.0.0.1:8000/auth/google/callback`
7. Salin `Client ID` dan `Client secret` ke `.env` server.

### Setelah ganti `.env`

```bash
cd /var/www/museum_smkn4
php artisan config:clear
php artisan cache:clear
php artisan config:cache
```

### Error umum

- `invalid_client` → Client ID/Secret tidak satu project atau salah salin.
- `redirect_uri_mismatch` → `GOOGLE_REDIRECT_URI` tidak persis sama dengan Authorized redirect URI di Console.
- `access_denied` / belum bisa login → OAuth consent screen masih Testing dan email belum masuk Test users.

## Finalisasi: Dari `.env` Sampai Bisa Tidur Nyenyak

Runbook ini dipakai setelah Google Cloud Console sudah diset dan kamu sedang berada di file `.env` server.

Asumsi alamat publik:

```text
https://103.123.223.224.sslip.io
```

Jika IP server berbeda, ganti `103.123.223.224` di seluruh perintah di bawah.

### 1. Simpan `.env`

```bash
cd /var/www/museum_smkn4
sudo env TERM=xterm-256color nano .env
```

Pastikan nilai pentingnya:

```env
APP_NAME="Museum SMKN 4"
APP_ENV=production
APP_KEY=base64:...biarkan_nilai_yang_sudah_ada...
APP_DEBUG=false
APP_URL=https://103.123.223.224.sslip.io

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
APP_TIMEZONE=Asia/Jakarta

LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=database1
DB_USERNAME=root
DB_PASSWORD=...biarkan_nilai_yang_sudah_ada...

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true

GOOGLE_CLIENT_ID=client_id_dari_google_console
GOOGLE_CLIENT_SECRET=client_secret_dari_google_console
GOOGLE_REDIRECT_URI=https://103.123.223.224.sslip.io/auth/google/callback
```

Jangan mengubah `APP_KEY` dan password DB bila sudah benar. `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` harus berasal dari OAuth Client ID yang sama di Google Console.

### 2. Bersihkan dan bangun ulang cache Laravel

```bash
cd /var/www/museum_smkn4
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Pastikan Caddy dan PHP-FPM aktif

```bash
sudo systemctl enable --now caddy php8.4-fpm
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl reload caddy
sudo systemctl status caddy php8.4-fpm --no-pager
```

Caddyfile yang dipakai:

```caddyfile
103.123.223.224.sslip.io {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

### 4. Pastikan storage dan database siap

```bash
cd /var/www/museum_smkn4
php artisan storage:link
php artisan migrate --force
sudo chown -R www-data:www-data /var/www/museum_smkn4/storage /var/www/museum_smkn4/bootstrap/cache
sudo chmod -R 775 /var/www/museum_smkn4/storage /var/www/museum_smkn4/bootstrap/cache
```

### 5. Uji cepat dari server

```bash
curl -I https://103.123.223.224.sslip.io
```

Respons yang diharapkan: `200`, `301`, atau `302`. Jika `000`/timeout, cek port 80/443 dan firewall provider.

### 6. Uji dari browser

1. Buka `https://103.123.223.224.sslip.io` di browser/HP.
2. Pastikan ikon gembok HTTPS muncul.
3. Coba login email/password.
4. Coba login Google memakai **Incognito/Private window**.

### 7. Cek terakhir Google OAuth

- `GOOGLE_REDIRECT_URI` di `.env` **persis sama** dengan Authorized redirect URI di Google Console:
  ```text
  https://103.123.223.224.sslip.io/auth/google/callback
  ```
- Jika Consent Screen masih **Testing**, email yang dipakai login harus masuk **Test users**.
- Jika `redirect_uri_mismatch`, berarti ada selisih `http`/`https`, IP/hostname, port, atau tanda `/`.

### 8. Kalau masih error

```bash
sudo journalctl -u caddy -n 100 --no-pager
sudo journalctl -u php8.4-fpm -n 100 --no-pager
tail -n 100 /var/www/museum_smkn4/storage/logs/laravel.log
```

### Checklist sebelum tidur

- [ ] `.env`: `APP_DEBUG=false`
- [ ] `.env`: `APP_URL=https://103.123.223.224.sslip.io`
- [ ] `.env`: `GOOGLE_REDIRECT_URI=https://103.123.223.224.sslip.io/auth/google/callback`
- [ ] `SESSION_SECURE_COOKIE=true`
- [ ] `php artisan optimize:clear` + `config:cache` + `route:cache` + `view:cache` sukses
- [ ] `caddy validate` sukses dan service `caddy`/`php8.4-fpm` aktif
- [ ] Port 80 dan 443 terbuka di UFW **dan** panel Cloudraya
- [ ] `curl -I https://103.123.223.224.sslip.io` tidak `000`
- [ ] Web terbuka dengan HTTPS di HP/browser
- [ ] Login biasa dan login Google berhasil

## Bug: `SQLSTATE[HY000] [1698] Access denied for user 'root'@'localhost'`

### Gejala

Saat menjalankan:

```bash
php artisan optimize:clear
```

muncul error:

```text
Illuminate\Database\QueryException
SQLSTATE[HY000] [1698] Access denied for user 'root'@'localhost'
(Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: museum-karya, SQL: delete from "cache")
```

### Penyebab

Di Ubuntu/MariaDB, akun `root` biasanya memakai plugin `unix_socket`/`auth_socket`. Artinya `root` hanya bisa login lewat socket lokal (`sudo mariadb`), **bukan** lewat koneksi TCP `127.0.0.1` yang dipakai Laravel.

Jadi bukan sekadar salah password. Walau password root benar, koneksi TCP tetap ditolak dengan kode `1698`.

Error `cache FAIL` muncul karena `CACHE_STORE=database`, sehingga Laravel mencoba menghapus tabel `cache` saat `optimize:clear`. Begitu koneksi DB benar, ini hilang.

Typo `sudo nanon .env` di screenshot juga tidak berpengaruh; itu hanya salah ketik dan sudah diganti dengan `sudo nano .env`.

### Perbaikan (disarankan): buat user DB khusus

Masuk MariaDB sebagai root lewat socket:

```bash
sudo mariadb
```

Jalankan SQL berikut (ganti `password_kuat_anda` dengan password sendiri). Nama database di screenshot adalah `museum-karya`, jadi wajib pakai backtick karena ada tanda `-`:

```sql
CREATE DATABASE IF NOT EXISTS `museum-karya` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'museum_user'@'localhost' IDENTIFIED BY 'password_kuat_anda';
CREATE USER IF NOT EXISTS 'museum_user'@'127.0.0.1' IDENTIFIED BY 'password_kuat_anda';

GRANT ALL PRIVILEGES ON `museum-karya`.* TO 'museum_user'@'localhost';
GRANT ALL PRIVILEGES ON `museum-karya`.* TO 'museum_user'@'127.0.0.1';
FLUSH PRIVILEGES;
EXIT;
```

### Update `.env`

```bash
cd /var/www/museum_smkn4
sudo env TERM=xterm-256color nano .env
```

Ubah bagian DB:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=museum-karya
DB_USERNAME=museum_user
DB_PASSWORD=password_kuat_anda
```

### Lanjutkan perintah yang gagal tadi

```bash
cd /var/www/museum_smkn4
php artisan optimize:clear
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Verifikasi

```bash
php artisan migrate:status
php artisan tinker --execute='echo \DB::connection()->getPdo()->getAttribute(PDO::ATTR_CONNECTION_STATUS) . PHP_EOL;'
```

Kalau keluar status koneksi tanpa error, bug sudah selesai.

### Tidak disarankan

Mengubah root ke password login TCP:

```sql
ALTER USER 'root'@'localhost' IDENTIFIED VIA mysql_native_password USING PASSWORD('...');
```

Ini bisa berhasil, tapi melemahkan keamanan dan menyimpan kredensial root di `.env`. Lebih baik pakai user khusus seperti di atas.

## Install Ulang dari Nol (Hapus Folder, Clone, Setup)

Gunakan ini kalau konfigurasi sudah terlalu berantakan dan ingin mulai bersih. Yang dihapus **hanya folder project**, bukan database MariaDB.

### 0. Backup dulu (wajib kalau ada data penting)

```bash
sudo cp /var/www/museum_smkn4/.env /root/museum_env_backup.env
sudo cp -r /var/www/museum_smkn4/storage/app/public /root/museum_uploads_backup
sudo mariadb-dump museum-karya > /root/museum-karya_backup.sql
```

### 1. Hapus folder project lama

```bash
sudo systemctl stop caddy
sudo rm -rf /var/www/museum_smkn4
sudo ls -la /var/www
```

Pastikan path persis `/var/www/museum_smkn4` (tanpa wildcard).

### 2. Clone ulang repo

```bash
cd /var/www
sudo git clone https://github.com/Ridamasrifaa/museum_smkn4.git
sudo chown -R www-data:www-data /var/www/museum_smkn4
cd /var/www/museum_smkn4
git branch --show-current
```

Branch harus `main`.

### 3. Siapkan `.env`

Kalau punya backup:

```bash
sudo cp /root/museum_env_backup.env /var/www/museum_smkn4/.env
```

Kalau tidak ada backup:

```bash
sudo cp .env.example .env
```

Lalu edit dan pastikan:

```env
APP_NAME="Museum SMKN 4"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://103.123.223.224.sslip.io

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=museum-karya
DB_USERNAME=museum_user
DB_PASSWORD=password_kuat_anda

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true

GOOGLE_REDIRECT_URI=https://103.123.223.224.sslip.io/auth/google/callback
```

`GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` diisi dari OAuth Client ID yang sama di Google Console. Jangan jalankan `php artisan key:generate` kalau `APP_KEY` sudah ada dari backup.

### 4. Install dependency dan setup Laravel

Dependency PHP/Composer/Caddy sudah terpasang, jadi langsung:

```bash
cd /var/www/museum_smkn4
composer install --no-dev --optimize-autoloader
php artisan storage:link
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Kalau memakai backup upload:

```bash
sudo cp -r /root/museum_uploads_backup/* /var/www/museum_smkn4/storage/app/public/
```

### 5. Rapikan permission

```bash
sudo chown -R www-data:www-data /var/www/museum_smkn4
sudo find /var/www/museum_smkn4/storage /var/www/museum_smkn4/bootstrap/cache -type d -exec chmod 775 {} \;
sudo find /var/www/museum_smkn4/storage /var/www/museum_smkn4/bootstrap/cache -type f -exec chmod 664 {} \;
sudo -u www-data test -w /var/www/museum_smkn4/storage && echo "storage OK"
sudo -u www-data test -w /var/www/museum_smkn4/bootstrap/cache && echo "bootstrap/cache OK"
```

### 6. Caddy + HTTPS gratis via sslip.io

```bash
sudo env TERM=xterm-256color nano /etc/caddy/Caddyfile
```

Isi:

```caddyfile
103.123.223.224.sslip.io {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Terapkan:

```bash
sudo caddy fmt --overwrite /etc/caddy/Caddyfile
sudo caddy validate --config /etc/caddy/Caddyfile
sudo ufw allow 80
sudo ufw allow 443
sudo ufw reload
sudo systemctl enable --now php8.4-fpm
sudo systemctl restart caddy
sudo systemctl status caddy php8.4-fpm --no-pager
```

Port 80 dan 443 juga harus dibuka di panel Cloudraya.

### 7. Tes akhir

```bash
curl -I https://103.123.223.224.sslip.io
php artisan migrate:status
```

Lalu buka browser:
- `https://103.123.223.224.sslip.io`
- login biasa
- login Google (Incognito)

### Catatan

- Database `museum-karya` dan user `museum_user` **tidak dihapus**, jadi tidak perlu buat ulang.
- Dua commit terakhir di lokal (`f91adc5`, `9caa161`) berisi dokumentasi saja dan belum di-push, jadi `DevOps.md` tidak ikut ter-clone dari GitHub. Gunakan panduan ini langsung dari chat.

## Bug: `curl: (35) TLS connect error: ... tlsv1 alert internal error`

### Arti error

Error ini terjadi saat **handshake TLS**, sebelum Laravel dipanggil. Jadi bukan error database, bukan error kode aplikasi, dan bukan error Google OAuth.

```text
curl: (35) TLS connect error: error:0A000438:SSL routines::tlsv1 alert internal error
```

- `curl (35)` = gagal saat negosiasi SSL/TLS.
- `tlsv1 alert internal error` = pihak server yang menerima koneksi mengirim fatal alert `internal_error` dan memutus handshake.

Artinya: belum ada pihak yang siap menyajikan sertifikat TLS untuk hostname `103.123.223.224.sslip.io`. Paling sering disebabkan oleh:

1. Service Caddy tidak jalan/config error.
2. Port 80/443 tertutup atau salah port-forward di panel provider.
3. Caddy gagal mengambil sertifikat otomatis (ACME HTTP-01) karena port 80 tidak bisa diakses publik.
4. Ada proxy/edge HTTPS provider yang menjawab lebih dulu dan belum mengenal hostname `sslip.io`.
5. DNS `sslip.io` tidak resolve ke IP server.

### Diagnosa cepat

Jalankan di server:

```bash
sudo systemctl status caddy php8.4-fpm --no-pager
sudo ss -tulpn | grep -E ':80|:443'
sudo caddy validate --config /etc/caddy/Caddyfile
sudo journalctl -u caddy -n 200 --no-pager
dig +short 103.123.223.224.sslip.io
curl -vI --http1.1 https://103.123.223.224.sslip.io
```

Cek juga dari HP/jaringan lain, karena kadang error hanya terjadi karena hairpin NAT saat `curl` dijalankan dari server sendiri.

### Interpretasi

- `caddy` tidak `active (running)` → nyalakan/perbaiki config dulu.
- `ss` tidak menampilkan `:80`/`:443` → port belum didengar Caddy/proxy.
- `dig` tidak mengembalikan `103.123.223.224` → DNS/`sslip.io` bermasalah.
- Log Caddy berisi `acme`, `challenge`, `403`, `timeout`, `connection refused` → port 80/443 atau port-forward bermasalah.
- `curl --http1.1` berhasil tapi HTTP/2 gagal → kemungkinan ada proxy depan yang bermasalah.

### Perbaikan utama: nyalakan Caddy dan pastikan port publik

```bash
sudo systemctl enable --now caddy php8.4-fpm
sudo caddy fmt --overwrite /etc/caddy/Caddyfile
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl restart caddy
sudo ufw allow 80
sudo ufw allow 443
sudo ufw reload
sudo systemctl status caddy php8.4-fpm --no-pager
```

Di panel **Cloudraya**, pastikan:

- inbound firewall terbuka untuk port **80** dan **443**;
- port forward publik **80 → VM port 80**;
- port forward publik **443 → VM port 443**.

Kalau port 443 di-forward ke port lain (misal 80), TLS handshake akan gagal dengan error seperti ini.

### Pastikan Caddyfile memakai hostname, bukan IP

```caddyfile
103.123.223.224.sslip.io {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Caddy hanya bisa minta sertifikat otomatis untuk **nama host**, bukan untuk IP polos.

### Kalau sertifikat lama gagal/corrupt

Hapus sertifikat lama untuk hostname tersebut agar Caddy mengambil ulang:

```bash
sudo systemctl stop caddy
sudo rm -rf /var/lib/caddy/.local/share/caddy/certificates/acme-v02.api.letsencrypt.org-directory/103.123.223.224.sslip.io
sudo systemctl start caddy
sudo journalctl -u caddy -f
```

Tunggu sampai muncul log bahwa sertifikat berhasil diperbarui, lalu tekan `Ctrl+C`.

### Kalau provider menyediakan HTTPS/edge proxy

Jika Cloudraya sudah meng-terminasi HTTPS di depan (fitur "domain + HTTPS otomatis"), ada dua pilihan:

1. Daftarkan hostname `103.123.223.224.sslip.io` di panel provider agar edge mengenalnya, atau
2. Matikan mode proxy/edge untuk IP ini supaya traffic 80/443 masuk langsung ke Caddy.

Kalau edge tetap dipakai dan Caddy di server hanya menerima HTTP, Caddyfile cukup:

```caddyfile
:80 {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Tetapi `.env` tetap:

```env
APP_URL=https://103.123.223.224.sslip.io
SESSION_SECURE_COOKIE=true
GOOGLE_REDIRECT_URI=https://103.123.223.224.sslip.io/auth/google/callback
```

### Alternatif kalau `sslip.io` diblokir provider

Ganti ke `nip.io`:

- `103.123.223.224.nip.io`
- Caddyfile, `APP_URL`, dan `GOOGLE_REDIRECT_URI` ikut diganti.
- Daftarkan ulang redirect URI di Google Console.

### Verifikasi akhir

```bash
curl -vI https://103.123.223.224.sslip.io
echo | openssl s_client -connect 103.123.223.224:443 -servername 103.123.223.224.sslip.io 2>/dev/null | openssl x509 -noout -subject -issuer -dates
```

Yang diharapkan:

- `HTTP/1.1 200` / `301` / `302`
- certificate subject/issuer sesuai hostname (misalnya Let's Encrypt)
- tidak ada `tlsv1 alert internal error`

Terakhir, buka `https://103.123.223.224.sslip.io` di browser/HP dan coba login biasa + login Google.

## Bug: TLS internal error pada VPS NAT Cloudra (port forward bukan 80/443)

### Fakta dari panel Cloudra

IP publik VPS bukan `103.123.223.224`, melainkan:

```text
103.155.224.225
```

Port forward yang aktif:

| Public address | VPS port |
|---|---:|
| `103.155.224.225:29735` | `22` (SSH) |
| `103.155.224.225:36120` | `443` |
| `103.155.224.225:37422` | `80` |

Artinya:
- port **443 publik tidak diteruskan ke VPS 443**; yang diteruskan adalah `36120 → 443`;
- port **80 publik tidak diteruskan ke VPS 80**; yang diteruskan adalah `37422 → 80`;
- panel menunjukkan **Domains: 0 / 3** dan fitur "Serve a website from your VPS over HTTPS without opening a public port".

Jadi saat `curl https://103.155.224.225.sslip.io` mengetuk port 443 standar, yang menjawab adalah **edge HTTPS Cloudra**, bukan Caddy di VPS. Karena belum ada domain yang didaftarkan di panel, edge mengirim `tlsv1 alert internal error`.

Status `php8.4-fpm` menunjukkan `Requests: 0`, yang mengonfirmasi request tidak pernah sampai ke aplikasi.

### Kesimpulan

Ini bukan bug Laravel, bukan bug Caddy, dan bukan bug DB. Ini karena:
1. IP/hostname yang dipakai di konfigurasi sebelumnya salah (`103.123.223.224` vs `103.155.224.225`).
2. VPS Cloudra memakai NAT dengan port publik acak, bukan 80/443.
3. Belum ada domain yang diaktifkan di panel Cloudra.

### Solusi paling benar: pakai domain + HTTPS otomatis dari Cloudra

Karena Cloudra menyediakan hingga 3 domain dengan HTTPS otomatis, gunakan itu, bukan `sslip.io`.

#### 1. Di panel Cloudra

- Buka **VPS NAT → Domains (0 / 3)**.
- Tambahkan domain/subdomain yang disediakan panel.
- Arahkan ke **VPS port 80** (web server internal).
- Tunggu status HTTPS aktif.

Misalnya domain yang didapat: `museum-smkn4.xyz.cloudra.id` (ikuti nama yang benar-benar muncul di panel).

#### 2. Di server, ubah Caddyfile

Karena HTTPS di-terminasi di edge Cloudra, Caddy di VPS cukup melayani HTTP:

```bash
sudo env TERM=xterm-256color nano /etc/caddy/Caddyfile
```

Isi:

```caddyfile
:80 {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Terapkan:

```bash
sudo caddy fmt --overwrite /etc/caddy/Caddyfile
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl enable --now caddy php8.4-fpm
sudo systemctl restart caddy
sudo systemctl status caddy php8.4-fpm --no-pager
```

#### 3. Ubah `.env`

```bash
cd /var/www/museum_smkn4
sudo env TERM=xterm-256color nano .env
```

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://NAMA_DOMAIN_DARI_CLOUDRA

SESSION_SECURE_COOKIE=true
GOOGLE_REDIRECT_URI=https://NAMA_DOMAIN_DARI_CLOUDRA/auth/google/callback
```

Lalu:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 4. Google Cloud Console

Tambahkan Authorized redirect URI yang persis sama:

```text
https://NAMA_DOMAIN_DARI_CLOUDRA/auth/google/callback
```

#### 5. Tes

```bash
curl -I https://NAMA_DOMAIN_DARI_CLOUDRA
```

Lalu buka di browser HP.

### Kenapa `sslip.io` tidak bisa dipakai di sini

`sslip.io` butuh ACME challenge:
- HTTP-01 → publik harus mengakses `http://host/.well-known/...` di port **80**;
- TLS-ALPN-01 → publik harus mengakses port **443**.

Di Cloudra NAT, port 80 publik tidak diteruskan ke VPS 80 (malah `37422 → 80`) dan port 443 dipakai edge. Jadi Caddy tidak bisa mendapat sertifikat untuk `103.155.224.225.sslip.io`.

Kalau tetap memaksa, hasilnya:
- sertifikat tidak pernah terbit, atau
- harus pakai `https://103.155.224.225.sslip.io:36120` dengan self-signed → browser tetap memperingatkan tidak aman.

Maka gunakan domain bawaan Cloudra yang HTTPS-nya sudah otomatis.

### Catatan port forward

Form `VPS port 8080 / Web server` di screenshot tidak perlu ditambahkan. Caddy listener di VPS adalah port 80, bukan 8080. Yang dibutuhkan adalah domain di panel Cloudra yang mengarah ke VPS port 80.

## Mode Tanpa Domain: Jalankan Langsung Lewat Port Forward Cloudra

Gunakan ini kalau tidak mau daftar domain/pointing DNS. Web tetap bisa dibuka publik memakai port forward yang sudah ada, dan Caddy tetap menjadi web server.

### Fakta port forward yang aktif

| Public address | VPS port | Fungsi |
|---|---:|---|
| `103.155.224.225:29735` | `22` | SSH |
| `103.155.224.225:36120` | `443` | HTTPS (self-signed jika dipakai) |
| `103.155.224.225:37422` | `80` | HTTP (disarankan) |

### Opsi 1 - HTTP publik (paling sederhana, disarankan)

#### Caddyfile

```bash
sudo env TERM=xterm-256color nano /etc/caddy/Caddyfile
```

Isi:

```caddyfile
:80 {
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

Terapkan:

```bash
sudo caddy fmt --overwrite /etc/caddy/Caddyfile
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl enable --now caddy php8.4-fpm
sudo systemctl restart caddy
sudo ss -tulpn | grep ':80'
curl -I http://127.0.0.1
curl -I http://103.155.224.225:37422
```

#### `.env`

```bash
cd /var/www/museum_smkn4
sudo env TERM=xterm-256color nano .env
```

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=http://103.155.224.225:37422

SESSION_SECURE_COOKIE=false
GOOGLE_REDIRECT_URI=http://103.155.224.225:37422/auth/google/callback
```

Lalu:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### Buka web

```text
http://103.155.224.225:37422
```

Sekarang request akan sampai ke Caddy → PHP-FPM → Laravel (status `Requests` di `php8.4-fpm` tidak lagi 0).

#### Catatan Google OAuth

Google **tidak mengizinkan** redirect URI `http://` ke IP publik. Jadi login Google belum bisa dipakai di mode ini. Untuk sementara:
- pakai login email/password, atau
- sembunyikan tombol Google di `resources/views/auth/login.blade.php` bila ingin menghindari error `redirect_uri_mismatch`.

Jangan hapus kredensial Google dari `.env` kecuali memang tidak dipakai sama sekali.

### Opsi 2 - HTTPS self-signed lewat port 36120

Kalau tetap ingin HTTPS tanpa domain, Caddy bisa memakai sertifikat internal:

```caddyfile
:443 {
    tls internal
    root * /var/www/museum_smkn4/public
    encode zstd gzip
    php_fastcgi unix//run/php/php8.4-fpm.sock
    file_server
}
```

`.env`:

```env
APP_URL=https://103.155.224.225:36120
SESSION_SECURE_COOKIE=true
GOOGLE_REDIRECT_URI=https://103.155.224.225:36120/auth/google/callback
```

Akses:

```text
https://103.155.224.225:36120
```

Browser akan menyatakan sertifikat tidak tepercaya karena self-signed. Ini normal tanpa domain. Klik **Advanced → Proceed** untuk mengabaikan. Google login tetap tidak bisa dipakai karena IP publik bukan hostname yang diizinkan Google.

### Rekomendasi

Pakai **Opsi 1** dulu supaya web jalan dan stabil. Setelah nanti punya domain, baru beralih ke domain + HTTPS otomatis Cloudra/Caddy dan mengaktifkan kembali Google login.
