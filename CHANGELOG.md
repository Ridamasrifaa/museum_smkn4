# CHANGELOG

## 1.2.1 16 Desember 2026:

- fix: memperbaiki pilihan jurusan pada form kode undangan agar tidak bisa salah pilih jurusan.
- update: mengganti input jurusan menjadi pilihan yang jelas dengan opsi yang sama seperti form kirim karya.
- update: memastikan jurusan kode undangan tetap sesuai untuk admin jurusan.
- update: semua admin dapat melihat daftar kode undangan seluruh jurusan, tetapi hanya jurusan yang bersangkutan yang bisa mengubahnya.
- update: placeholder kode unik menyesuaikan jurusan admin, dan jurusan admin jurusan diisi otomatis sebagai input biasa.
- update: mengganti icon tab mobile Manajemen Admin di superadmin dengan icon account management dari Flaticon.
- fix: memperbaiki changelog urutan.
- fix: menyesuaikan icon Manajemen Admin menjadi hitam putih agar konsisten dengan icon tab lainnya.

## 1.2.0 15 Desember 2026:

- feat: menambahkan fitur hapus kepada siswa yang komen tidak sopan.
- update: admin dan superadmin bisa menghapus komentar siswa yang tidak sopan.
- fix: menyesuaikan changelog.

## 1.1 15 Desember 2026:

- feat: menambahkan media sosial Instagram di profil siswa.
- update: memperbarui tampilan modal riwayat pembaruan agar menampilkan semua versi.
- update: merapikan urutan versi changelog dari terbaru ke terlama.
- fix: memperbaiki urutan data changelog yang tidak sesuai di modal Tentang.

## 1.0 14 Desember 2026:

- feat: merilis platform awal Museum Karya SMKN 4 Tasikmalaya.
- feat: menambahkan menu Beranda, Karya, Artikel, dan Tentang.
- update: menambahkan integrasi mode tema Terang/Gelap (Dark/Light mode).

# 0.6.8 (15 Desember 2026)

- fix: memperbaiki urutan data changelog di `public/assets/js/app.js` agar versi terbaru (v1.1) tampil di atas v1.0.
- update: menampilkan semua riwayat pembaruan sekaligus pada modal Tentang, bukan hanya satu versi.
- update: menyembunyikan bagian perbaikan bug pada modal changelog dan hanya menampilkan fitur & pembaruan.

# 0.6.7 (15 Desember 2026)

- fix: mengubah angkatan otomatis saat meluluskan siswa kelas XII menjadi tahun berjalan dikurangi 3.
- update: menyesuaikan teks modal admin agar menampilkan angkatan otomatis tahun berjalan dikurangi 3.
- update: menyesuaikan test Update 7 dan Update 9 dengan perhitungan angkatan baru.

# 0.6.6 (14 Desember 2026)

- feat: menambahkan mode deploy tanpa domain memakai port forward Cloudra yang sudah ada.
- update: mencatat akses HTTP publik lewat `ip` dengan Caddy listener `:80`.
- update: menyesuaikan `APP_URL`, `SESSION_SECURE_COOKIE`, dan `GOOGLE_REDIRECT_URI` untuk mode port forward.
- update: menambahkan opsi HTTPS self-signed lewat port `ip` beserta konsekuensi peringatan browser.

# 0.6.5 (14 Desember 2026)

- fix: memperbaiki error TLS internal error yang disebabkan port forward Cloudra NAT tidak memakai port 80/443 standar.
- update: mencatat IP publik yang benar `ip` dan pemetaan port `allow`, `allow`.
- update: mengarahkan solusi ke domain + HTTPS otomatis Cloudra dan mengubah Caddy menjadi listener `:80`.
- update: menjelaskan kenapa `sslip.io` tidak bisa dipakai pada skema NAT dengan edge HTTPS Cloudra.

# 0.6.4 (14 Desember 2026)

- fix: memperbaiki error `curl (35) ... tlsv1 alert internal error` saat membuka HTTPS `sslip.io`.
- update: menjelaskan bahwa error terjadi pada handshake TLS, bukan pada Laravel/database/Google OAuth.
- update: menambahkan diagnosa service Caddy, port 80/443, DNS, log ACME, dan port-forward Cloudraya.
- update: menambahkan langkah hapus sertifikat lama, alternatif `nip.io`, dan verifikasi akhir dengan `openssl s_client`.

# 0.6.3 (14 Desember 2026)

- feat: menambahkan runbook install ulang server dari nol: hapus folder project, clone ulang, restore `.env`, migrate, dan perapian permission.
- update: mencatat backup `.env`, upload, dan dump database sebelum menghapus folder.
- update: mencatat konfigurasi ulang Caddy + HTTPS gratis `sslip.io` setelah clone.
- update: menegaskan database `museum-karya` dan user `museum_user` tidak ikut dihapus.

# 0.6.2 (14 Desember 2026)

- fix: memperbaiki error `SQLSTATE[HY000] [1698] Access denied for user 'root'@'localhost'` saat menjalankan `php artisan optimize:clear` di server.
- update: menambahkan panduan membuat user MariaDB khusus dan mengubah kredensial DB di `.env` agar Laravel tidak memakai akun `root`.
- update: mencatat bahwa `cache FAIL` terjadi karena `CACHE_STORE=database` dan akan hilang setelah koneksi database benar.

# 0.6.1 (14 Desember 2026)

- feat: menambahkan `DevOps.md` sebagai dokumentasi deploy server Museum Karya.
- update: mencatat solusi error `TERM=xterm-ghostty`, konfigurasi Caddy tanpa domain, HTTPS sementara via `sslip.io`, dan setup Google OAuth.
- update: menambahkan runbook finalisasi dari `.env` hingga verifikasi HTTPS, login, dan checklist sebelum tidur.
- fix: merapikan langkah deploy agar bisa dijalankan tanpa membeli domain tambahan.

# 0.6.0 (13 Desember 2026)

- update: mengganti label **"Tahun"** menjadi **"Dikirim"** pada modal beranda, modal halaman karya, halaman detail karya, dan modal profil siswa.
- update: menampilkan tanggal lengkap dengan format **tanggal, nama bulan, dan tahun** (contoh: **13 Desember 2026**) memakai `translatedFormat('d F Y')` agar nama bulan mengikuti Bahasa Indonesia.
- update: mengganti atribut `data-tahun` menjadi `data-dikirim` serta elemen `modalTahun`/`profilModalTahun` menjadi `modalDikirim`/`profilModalDikirim`.
- fix: menyamakan label dan isi tanggal supaya modal tidak lagi menampilkan kolom "Tahun" yang hanya berisi angka tahun.
- update: mempertahankan soft delete akun alumni, foto profil, karya, komentar, dan like agar data kelulusan tetap utuh.
- update: menambahkan `tests/Feature/Update10SiswaTest.php` (5 tes) untuk label "Dikirim", format tanggal lengkap, konsistensi seluruh modal, dan soft delete alumni.
- update: `php artisan test` lulus **65/65 tes (410 assertions)** dan `php artisan view:cache` berhasil.

# 0.5.0 (13 Desember 2026)

- feat: menambahkan fitur kelulusan siswa kelas XII memakai **soft delete** (`users.deleted_at`), sehingga akun tidak bisa login tetapi karya, komentar, like, dan profil alumni tetap tersimpan.
- feat: melepas email dan `google_id` siswa yang diluluskan agar bisa dipakai untuk pendaftaran akun baru.
- feat: menambahkan kolom `angkatan` pada tabel `users` melalui migrasi `2026_08_21_034850_add_fields_to_users_table.php` dan mengisinya otomatis dengan tahun berjalan saat siswa diluluskan.
- feat: menampilkan satu badge gabungan di profil `/u/{id}`, misalnya **"Alumni Kelas XII PPLG 2 Angkatan 2026"**, serta banner **"Siswa ini sudah lulus"**.
- feat: mempertahankan foto profil alumni dan menampilkan **"Luluskan"** / **"Ya, Luluskan"** pada modal admin.
- fix: hanya siswa kelas XII yang boleh diluluskan; kelas X/XI ditolak dengan pesan error dan tombol aksinya disembunyikan.
- fix: relasi `Project::user()` dan `Comment::user()` memakai `withTrashed()` agar nama alumni tetap tampil pada karya dan komentar.
- fix: penghapusan akun admin tetap permanen (`forceDelete`), bukan soft delete.
- update: memberi warna badge jurusan yang konsisten di beranda, halaman karya, detail karya, dan profil.
- update: membuat label kelas alumni otomatis dan menyamakan data kelas pada kartu karya serta modal.
- update: mengganti `confirm()` bawaan browser dengan modal konfirmasi neubrutalism pada halaman admin siswa.
- update: menambahkan `tests/Feature/Update7SiswaTest.php`, `Update8SiswaTest.php`, dan `Update9SiswaTest.php`, serta menyesuaikan test lama.
- update: `php artisan test` lulus **60/60 tes (380 assertions)** dan `php artisan view:cache` berhasil.

# 0.4.15 (12 Desember 2026)

- fix: menghilangkan garis bawah navbar yang menyambung di mode gelap dengan menambahkan `md:dark:shadow-none` pada `resources/views/partials/navbar.blade.php`.
- update: menyamakan gaya item sidebar **Admin** dan **Super Admin** dengan sidebar **Siswa** memakai kotak rounded, border hitam, shadow, dan animasi hover `translate(-2px, -2px)`.
- update: merapatkan jarak menu sidebar Admin dan Super Admin, lalu mengembalikannya ke ukuran semula setelah evaluasi.
- update: mempertahankan warna khas Admin (kuning) dan Super Admin (amber), tanpa mengubah sidebar Siswa.
- update: `php artisan test` lulus **47/47 tes (309 assertions)** dan `php artisan view:cache` berhasil.

# 0.4.14 (10 Desember 2026)

- update: membuat `report.md` berisi audit keamanan statis dengan **21 temuan** (2 Critical, 6 High, 5 Medium, 8 Low).
- fix: membungkus seluruh route `/admin/*` dengan middleware `admin` agar siswa dan tamu tidak bisa melakukan aksi admin.
- fix: menutup account takeover lewat email ganda dengan validasi email unik dan pencocokan `google_id` pada login Google.
- fix: menghilangkan stored DOM XSS pada modal karya dengan `textContent`, `createElement`, dan helper `safeUrl`.
- fix: menambahkan rate limiting pada login, register, kode undangan, OAuth, komentar, dan like.
- fix: mengaktifkan parameter `state` OAuth, menolak email Google yang belum terverifikasi, dan menolak pengaturan password untuk akun Google.
- fix: mengubah `APP_DEBUG=false` pada `.env.example` tanpa mengubah `.env` lokal.
- fix: membatasi Admin Jurusan hanya pada data jurusannya sendiri melalui trait `ScopesByJurusan`.
- update: menambahkan `tests/Feature/SecurityHardeningTest.php` (19 tes) untuk seluruh perbaikan keamanan.
- update: `php artisan test` lulus **47/47 tes (309 assertions)** dan `php artisan view:cache` berhasil.

# 0.4.13 (10 Desember 2026)

- feat: menambahkan **bottom tab bar** maksimal 5 slot pada halaman siswa, admin, dan superadmin.
- fix: memperbaiki icon tab bar yang tidak muncul dengan membungkus path SVG memakai `<path d="..."/>` dan menyamakan key `tabIcon`.
- update: mengubah tab bar menjadi model **sliding pill** dengan icon + label, pill aktif beranimasi, serta panel "Lainnya" untuk menu tambahan dan logout.
- update: merapikan badge "Dikirim oleh" pada detail karya siswa dan membuat teks detail karya lebih responsif di mobile.
- update: menambahkan `tests/Feature/BottomTabbarTest.php` dan `tests/Feature/Update6DetailKaryaTest.php`.
- update: `php artisan test` lulus **28/28 tes (244 assertions)** dan `php artisan view:cache` berhasil.

# 0.4.12 (8 Desember 2026)

- fix: memperbaiki upload foto profil dan foto karya yang gagal karena ekstensi PHP GD belum terpasang; kode kompresi gambar tetap dipertahankan.
- fix: menghapus banner nomor WhatsApp pada halaman upload project jurusan TKJ dan TSM.
- update: menambahkan `tests/Feature/Bug10UploadTest.php` (3 tes) untuk kompresi avatar, kompresi foto karya, dan banner WhatsApp.
- update: `php artisan test` lulus **17/17 tes (98 assertions)** di environment MySQL.

# 0.4.11 (6 Desember 2026)

- fix: memperbaiki halaman detail karya yang sempat menghasilkan HTTP 500 karena `{{ oldText }}` dievaluasi sebagai konstanta PHP.
- fix: memperbaiki seluruh script komentar yang gagal di-parse karena `await` dipakai tanpa `async`, serta variabel di luar scope pada modal edit/hapus komentar.
- fix: memastikan modal komentar, edit, dan hapus memakai `z-index`, transisi, guard null, dan penanganan baris yang benar.
- update: merapikan layout halaman **Manajemen Admin** dengan komponen `sa-card`, `sa-btn`, `sa-input`, `sa-badge`, dan partial markup yang dipakai ulang.
- update: menambahkan `tests/Feature/KaryaDetailTest.php` (3 tes) dan `tests/Feature/SuperadminManajemenAdminTest.php` (4 tes).
- update: `php artisan test` lulus **14/14 tes (73 assertions)**.

# 0.4.10 (27 November 2026)

- feat: menambahkan role **QA Tester** untuk Rida Masrifa dan menyesuaikan modal foto lima pengembang.
- feat: memberi warna badge jurusan yang konsisten: TKJ biru, PPLG hijau, DKV oranye, TOI abu-abu, dan TSM merah.
- update: mengganti `prompt()` dan `confirm()` pada komentar dengan modal kustom neubrutalism untuk edit dan hapus komentar.
- fix: memperbaiki error JavaScript pada tombol "Lihat & balas" komentar di halaman detail karya dan profil siswa.
- update: memverifikasi seluruh fitur Update 1-5, badge jurusan, modal komentar, dan data pengembang melalui pengujian fungsional.
- update: `php artisan test` lulus **7/7 tes (37 assertions)** di environment MySQL.

# 0.4.9 (27 November 2026)

- feat: menambahkan penegasan **"Wajib Karya Sendiri"** pada halaman Hak Cipta & Karya dengan dasar UU 28/2014 Pasal 1 angka 2 dan Pasal 5 ayat (1) huruf a/e.
- update: memangkas daftar undang-undang menjadi UU Hak Cipta (28/2014) dan UU ITE (11/2008) karena museum hanya menampilkan karya lima jurusan.
- update: melengkapi teks Pasal 44 ayat (1) huruf a dan memperjelas checklist karya sendiri.
- fix: memeriksa ulang seluruh pasal/ayat UU 28/2014 dan UU ITE agar sesuai teks resmi.
- update: menambahkan pengujian pada `tests/Feature/HakCiptaSiswaTest.php` untuk memastikan materi "karya sendiri" tampil dan UU dagang tidak muncul.
