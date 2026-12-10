# Laporan Check Server — Museum Karya SMKN 4

> Tanggal laporan: **8 Desember 2026**
> Sumber tugas: `TASKS.md` → bagian **check server**
> Status: **selesai diukur & dianalisis**

---

## 1. Ringkasan Eksekutif

Spesifikasi target yang ditanyakan: **1 vCPU · RAM 1 GB · Disk 60 GB · NIC 1 · 1 IP Address**, menjalankan **Laravel + package + MySQL**, dengan beban **500 / 1.500++ / jutaan user**.

| Skenario pengunjung | Kebutuhan perkiraan | Status di 1 vCPU / 1 GB |
|---|---|---|
| **500 pengunjung/hari** | puncak ≈ 1 req/detik | 🟢 **SANGAT AMAN** — margin ratusan kali |
| **1.500 pengunjung/hari** | puncak ≈ 3–5 req/detik | 🟢 **AMAN** — margin ± 8–15× |
| **1.500 pengunjung bersamaan (concurrent)** | ≈ 39 GB RAM hanya untuk worker | 🔴 **TIDAK SANGGUP** |
| **Jutaan user/bulan** | puncak sering menembus kapasitas 1 vCPU | 🟡 **MEPET & BERISIKO** — butuh CDN + cache agresif, tanpa itu jangan |
| **Jutaan user/hari atau jutaan bersamaan** | ratusan req/detik 24/7 | 🔴 **TIDAK MUNGKIN** — wajib multi-server |

**Kesimpulan:** server 1 vCPU / 1 GB / 60 GB **cukup dan hemat biaya** untuk museum karya sekolah dengan trafik **500–1.500 pengunjung/hari**, **asalkan** dikonfigurasi dengan benar (lihat §7). Kapasitas terukur aplikasi ini **40–56 req/detik** per core. Disk 60 GB **sangat berlebih** untuk kebutuhan saat ini.

---

## 2. Metodologi Pengukuran

- **Aplikasi yang diuji:** repo ini (Laravel 13, PHP 8.4, Blade + Tailwind CDN, MariaDB 10.11).
- **Peralatan:** `ab` (Apache Benchmark), `curl` timing, pengukuran RSS proses, `memory_get_peak_usage()`, `SHOW GLOBAL STATUS` (query MySQL), `du`.
- **Data beban:** 300 request per endpoint pada concurrency 10 dan 50, plus 100 request pada paralelisme 1/10/50.

⚠️ **Catatan jujur (keterbatasan):** pengukuran dijalankan di mesin pengujing **4 core / 7,6 GB RAM / 96 GB disk**, memakai `php artisan serve` (PHP *built-in server*, **single-thread**). Karena hanya **satu** thread yang melayani, hasil throughput-nya **mendekati kapasitas 1 core** — sehingga angkanya tetap representatif sebagai perkiraan kapasitas **1 vCPU**, namun **latensi di bawah concurrency tinggi** (yang menumpuk dalam antrian) akan lebih baik di production dengan **PHP-FPM multi-proses + nginx**. Tidak ada simulasi NIC/jaringan (semua loopback).

---

## 3. Profil Resource Aplikasi

### 3.1 Kebutuhan package (composer.json)

| Tipe | Package |
|---|---|
| Runtime | `laravel/framework ^13.0`, `intervention/image ^4.3`, `laravel/socialite ^5.28`, `laravel/tinker ^3.0` |
| Dev (tidak ikut deploy) | `phpunit ^12`, `faker`, `mockery`, `pint`, `pail`, `collision` |

Package runtime hanya **4 buah** → sangat ringan. Tidak ada Redis, Horizon, Elasticsearch, atau queue eksternal.

### 3.2 Kebutuhan Disk (target 60 GB)

| Komponen | Ukuran terukur |
|---|---|
| `vendor/` (10.067 file) | **83 MB** |
| `public/` (35 file aset) | **8,2 MB** |
| `storage/` (log + upload) | **1,5 MB** |
| `app/` + `config/` + `resources/` + `database/` | **≈ 1,1 MB** |
| Seluruh repo (tanpa `.git`) | **94 MB** |
| `.git` | **9 MB** |
| **Database saat ini** (7 user, 1 karya, 5 komentar) | **0,63 MB** |
| **Total realistis saat ini** | **≈ 110 MB** (0,2% dari 60 GB) |

**Proyeksi (asumsi wajar):**

| Item | Proyeksi |
|---|---|
| 5.000 karya × rata-rata 2 MB file | 10 GB |
| 50.000 komentar + 20.000 user | < 100 MB |
| Log 30 hari (dengan rotasi harian) | < 100 MB |
| Session file (lifetime 240 menit) | < 50 MB |
| **Total proyeksi 1–2 tahun** | **≈ 10–12 GB** |

✅ **Verdict Disk 60 GB: sangat cukup**, sisa ± 48 GB. Risiko terbesar bukan kapasitas, tapi **log/session yang tidak dirotasi** (lihat §6).

### 3.3 Kebutuhan RAM (target 1 GB)

| Komponen | Ukuran terukur / rekomendasi |
|---|---|
| **Peak memory 1 request Laravel** (bootstrap + render halaman publik) | **26 MB** (terukur) |
| RSS proses PHP | 56 MB |
| PHP-FPM: 4–5 worker × ±35 MB | **140–175 MB** + master 10 MB |
| OPcache | 64–128 MB |
| MariaDB saat ini (`innodb_buffer_pool_size` 128 MB + `key_buffer_size` 128 MB) | **256 MB** ⚠️ terlalu besar |
| MariaDB yang direkomendasikan (buffer pool 128 MB, key_buffer 16 MB, `max_connections` 40) | **± 250–300 MB** |
| OS + nginx + systemd + ssh | **100–150 MB** |
| **Total dengan tuning** | **≈ 700–950 MB → MUAT** |
| **Total tanpa tuning (default MySQL `max_connections=151`, FPM 50 anak)** | **> 1,5 GB → OOM** |

### 3.4 Konfigurasi yang sudah tepat untuk server kecil

| Aspek | Nilai | Penilaian |
|---|---|---|
| `SESSION_DRIVER` | `file` | ✅ tidak menambah beban DB/Redis |
| `performance_schema` | `OFF` | ✅ hemat ± 100–200 MB |
| Queue | `database`, **tanpa Job class** | ✅ tidak ada proses worker yang harus dijaga |
| Eager loading | `Project::with('user')`, `with(['user','replies.user'])` | ✅ tidak ada N+1 berat |
| Cache | dipakai di **70 titik** kode (`MuseumCache`) | ✅ arah sudah benar |

---

## 4. Hasil Benchmark (Data Terukur)

### 4.1 Latensi serial (n=30, rata-rata)

| Endpoint | Rata-rata | Maksimum |
|---|---|---|
| `/` (beranda) | **68 ms** | 195 ms |
| `/karya` (daftar karya) | **69 ms** | 143 ms |
| `/project/1` (detail karya + komentar) | **86 ms** | 290 ms |
| `/tentang` | **49 ms** | 136 ms |

- **Query per request: ± 13** (dari delta `Questions` MySQL: 1.562 query / 120 request).
- **HTTP:** `/`, `/karya`, `/project/1` → `200`; `/siswa/hak-cipta` → `302` (wajar, butuh login).

### 4.2 Throughput — sebelum vs sesudah optimasi

Kondisi awal: `bootstrap/cache/` **hanya berisi `packages.php` & `services.php`** → artinya `config:cache` / `route:cache` / `view:cache` **belum pernah dijalankan** di project ini.

| Skenario | Tanpa optimasi | Dengan `php artisan optimize` | Selisih |
|---|---|---|---|
| `/karya`, concurrency 10 | 40,21 req/s (248,7 ms) | **53,78 req/s (185,9 ms)** | **+34%** |
| `/karya`, concurrency 50 | 39,54 req/s (1.264 ms) | **56,25 req/s (889 ms)** | **+42%** |
| `/`, concurrency 10 | 35,91 req/s (278 ms) | **41,00 req/s (244 ms)** | **+14%** |
| Gagal request | 0 | **0** | stabil |

`php artisan optimize` sendiri butuh: config 42 ms, events 3 ms, routes 68 ms, views 349 ms (sekali jalan saat deploy).

> Setelah pengukuran, cache **dikembalikan** (`optimize:clear`) agar lingkungan test tetap memakai DB test, dan seluruh suite test tetap **lulus 14/14 (73 assertions)**.

### 4.3 Perilaku di bawah beban (100 request)

| Paralelisme | Throughput | Hasil |
|---|---|---|
| 1 | 18,7 req/s | 100/100 `200 OK` |
| 10 | 29,4 req/s | 100/100 `200 OK` |
| 50 | 33,0 req/s | 100/100 `200 OK` |

Tidak ada request gagal/error di semua level beban → **aplikasi stabil**, yang membatasi adalah **CPU 1 core**, bukan kode aplikasi.

---

## 5. Analisis Kapasitas per Skenario

Asumsi: 1 pengunjung menghasilkan **10–20 request** (halaman + aset + AJAX komentar/like). Kapasitas terukur **40–56 req/detik** per core.

### 5.1 500 pengunjung/hari → 🟢 SANGAT AMAN
- Total ≈ 5.000–10.000 request/hari → rata-rata **0,06–0,12 req/s**, puncak (jam sibuk) ≈ **1–2 req/s**.
- Kapasitas 40+ req/s → **margin ± 20–50×**.
- RAM yang terpakai paling banyak ± 500–700 MB dari 1 GB.
- **Bahkan tanpa optimasi pun aman.**

### 5.2 1.500 pengunjung/hari → 🟢 AMAN
- Total ≈ 15.000–30.000 request/hari → puncak ≈ **3–5 req/s**.
- Margin ± 8–15× terhadap kapasitas 40–56 req/s.
- **Wajib** menerapkan §7 (tanpa itu margin menyusut karena RAM/CPU terbuang untuk hal percuma).

### 5.3 1.500 pengunjung **bersamaan** → 🔴 TIDAK SANGGUP
- 1.500 koneksi simultan × **26 MB/request = ± 39 GB RAM** hanya untuk melayani worker (dan itu angka optimis).
- Di 1 GB hanya muat **± 4–5 worker** → 1.495 lainnya **mengantri** → latensi naik ke **detik-menit**, lalu PHP-FPM/OOM killer mematikan proses.
- MySQL `max_connections` default 151 pun sudah tidak sanggup melayani 1.500 koneksi.
- **Kesimpulan: mustahil di 1 vCPU/1 GB.** Butuh minimal **8–16 vCPU / 16 GB** + load balancer + cache di depan aplikasi.

### 5.4 Jutaan user → tergantung arti "jutaan"
- **Jutaan user/bulan** (≈ 33.000/hari): rata-rata masih kecil, tetapi **puncaknya akan melewati 40–56 req/s** → perlu **CDN + cache halaman + aset di luar server**. Tanpa itu: 🟡 **tidak disarankan**, risiko timeout & OOM.
- **Jutaan user/hari atau jutaan bersamaan**: 🔴 **tidak mungkin** di 1 vCPU/1 GB. Butuh: CDN global, klaster aplikasi (≥ 4 server), database terpisah/managed, Redis untuk cache & session, queue untuk pekerjaan berat.

---

## 6. Temuan & Risiko

| # | Temuan | Dampak | Prioritas |
|---|---|---|---|
| 1 | `php artisan optimize` **belum pernah dijalankan** (config/route/view cache kosong) | Buang **34–42% throughput** yang bisa gratis | 🔴 Tinggi |
| 2 | `CACHE_STORE=database` | Setiap request menambah query (kini ± 13 query/req) | 🟡 Sedang |
| 3 | `key_buffer_size = 128 MB` (untuk MyISAM, padahal tabel InnoDB) | Membuang ± 112 MB RAM di server 1 GB | 🔴 Tinggi |
| 4 | `max_connections = 151` | Terlalu besar untuk 1 GB; memancing OOM | 🔴 Tinggi |
| 5 | **Tidak ada swap** | Sekali RAM habis → OOM killer langsung mematikan MySQL/PHP | 🔴 Tinggi |
| 6 | Log `laravel.log` 403 KB sejak 16 Nov, channel `stack`, tanpa rotasi jelas | Lambat laun memenuhi disk & I/O | 🟡 Sedang |
| 7 | **NIC 1 / 1 IP** = single point of failure, tanpa failover | Server mati = situs mati; tidak ada redundancy | 🟡 Sedang (fisik) |
| 8 | OPcache aktif, tapi `validate_timestamps` belum dikunci untuk production | Kadang file di-recompile tiap request | 🟡 Sedang |
| 9 | Duplikasi helper cache: `app/Cache/MuseumCache.php` **dan** `app/Support/MuseumCache.php` | Perawatan membingungkan, risiko dua perilaku berbeda | 🟢 Rendah |
| 10 | Aset statis 8 MB dilayani langsung dari aplikasi (tanpa CDN) | Membakar bandwidth & CPU untuk file mati | 🟢 Rendah di trafik kecil |

---

## 7. Rekomendasi Konkret

### P1 — Wajib sebelum deploy ke server 1 vCPU / 1 GB

1. **Jalankan `php artisan optimize` setiap deploy** (terbukti **+34–42%** throughput, gratis).
2. **PHP-FPM** (`/etc/php/8.4/fpm/pool.d/www.conf`):
   ```ini
   pm = dynamic
   pm.max_children = 5        ; 5 × ±35 MB ≈ 175 MB
   pm.start_servers = 2
   pm.max_requests = 500
   ```
3. **OPcache** (`/etc/php/8.4/fpm/conf.d/10-opcache.ini`):
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.interned_strings_buffer=16
   opcache.validate_timestamps=0   ; di production: compile sekali
   ```
4. **MariaDB** (ramah RAM 1 GB):
   ```ini
   innodb_buffer_pool_size = 128M
   key_buffer_size          = 16M    ; turunkan dari 128M
   max_connections          = 40     ; turunkan dari 151
   performance_schema       = OFF    ; sudah OFF ✅
   tmp_table_size           = 16M
   ```
5. **Tambah swap 512 MB–1 GB** sebagai pengaman OOM.
6. **Rotasi log**: `LOG_CHANNEL=daily` + `php artisan log:delete --days=7` (cron harian).
7. **Backup DB harian** (karena NIC/IP tunggal = tanpa failover).
8. **nginx**: aktifkan `gzip on;` dan serve aset statis dengan `expires 30d;`.

### P2 — Untuk memperbesar margin (500 → 1.500+ pengunjung/hari)

1. Ganti `CACHE_STORE=database` → **`file`** (mengurangi query per request).
2. Cache halaman populer (beranda, `/karya`) dengan `Cache::remember(..., 300)` — sudah ada helper `MuseumCache`, tinggal dipakai konsisten.
3. **CDN** untuk aset 8 MB & gambar karya (Cloudflare gratis sudah cukup).
4. Proses gambar saat **upload** (resize/compress via `intervention/image`), bukan saat ditampilkan.
5. Rapikan duplikasi `MuseumCache` (`app/Cache` vs `app/Support`).

### P3 — Jika trafik benar-benar naik ke 1.500+/hari atau butuh lebih

1. **Naik spek ke 2 vCPU / 2–4 GB** — langkah paling murah & paling berdampak.
2. Pisahkan database ke server/managed, atau tambah Redis untuk cache & session.
3. Jalankan worker queue untuk upload & pekerjaan berat.
4. Untuk **jutaan user**: CDN + klaster aplikasi (≥ 4 node) di belakang load balancer.

---

## 8. Lampiran — Perintah Pengukuran yang Dipakai

```bash
# Latensi serial
curl -o /dev/null -s -w "%{time_total}\n" http://127.0.0.1:8899/<endpoint>

# Throughput + concurrency
ab -n 300 -c 10 -q http://127.0.0.1:8899/karya
ab -n 300 -c 50 -q http://127.0.0.1:8899/karya

# Query per request
mysql -e "SHOW GLOBAL STATUS LIKE 'Questions';"   # delta sebelum/sesudah N request

# Memori per request
memory_get_peak_usage(true)  # dalam probe PHP yang me-bootstrap Laravel

# Ukuran komponen
du -sh vendor public storage app config resources database
mysql -e "SELECT table_schema, ROUND(SUM(data_length+index_length)/1048576,2) mb
          FROM information_schema.tables GROUP BY table_schema;"

# Optimasi (terbukti +34–42% throughput)
php artisan optimize
php artisan optimize:clear   # kembalikan untuk lingkungan test
```

**Verifikasi akhir setelah pengukuran:** `php artisan test` → **14/14 lulus (73 assertions)**, database asli utuh, cache dikembalikan ke kondisi bersih.
