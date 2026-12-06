# Fix Report

## Ringkasan
Perbaikan dilakukan agar aplikasi Museum Karya SMKN 4 lolos pengujian fungsional, otorisasi, cache, dan migrasi (termasuk environment testing SQLite).

## Temuan & Perbaikan

### 1. Cache Publik (MuseumCache)
- Temuan: Class `MuseumCache` tidak ada, padahal digunakan untuk pembacaan data publik dan flush cache.
- Perbaikan: Membuat `App\Services\MuseumCache` (dan alias di `App\Cache`, `App\Helpers`, `App\Support`) dengan method `remember(...)` dan `flush(...)`. Alias global `MuseumCache` didaftarkan di `AppServiceProvider`. `config/cache.php` diubah `serializable_classes` menjadi `true` agar cache database bisa menyimpan koleksi Eloquent.
- Penggunaan cache ditambahkan di `PublicController` untuk beranda (karya, stat).
- Pemanggilan `MuseumCache::flush(...)` ditambahkan pada aksi moderasi/admin (karya, stat, artikel, komentar.{id}).

### 2. Migrasi & Testing
- Temuan: Migrasi `modify_projects_table_remove_category` gagal di SQLite karena index `projects_category_id_index`.
- Perbaikan: Migrasi dibuat robust (drop foreign/index jika ada, fallback kolom). `ExampleTest` diaktifkan `RefreshDatabase`.

### 3. Otorisasi Admin Jurusan
- Temuan: `AdminSiswaController` tidak memfilter siswa berdasarkan jurusan admin.
- Perbaikan: Filter jurusan ditambahkan (kecuali super admin).
- `SuperAdmin` middleware menggunakan `isSuperAdmin()`.

### 4. Form Upload Siswa
- Temuan: Peringatan nomor WhatsApp pada jurusan TKJ/TSM memeriksa `phone_number` yang tidak pernah diisi (profil memakai `instagram`).
- Perbaikan: Kondisi diubah ke `instagram`.

### 5. Route/Controller yang belum ada
- Temuan: Beberapa route resource memanggil method yang belum ada (`show`/`create`), berpotensi 500.
- Perbaikan: Menambahkan method redirect aman di `AdminCategoryController`, `AdminInvitationCodeController`, `ArticleController`, `ArticlePageController`.

### 6. User Model
- Temuan: Kolom `instagram` tidak ada di `$fillable`.
- Perbaikan: Menambahkan `instagram` ke `$fillable`.

### 7. Performa/Cache Flush
- Temuan: Aksi perubahan data (upload, hapus, like, komentar, admin, undangan) tidak memperbarui cache.
- Perbaikan: Menambahkan `MuseumCache::flush(...)` pada controller terkait.

## Feedback Login & Register
- Login: jika gagal, pesan `email atau password anda salah` hanya muncul di field email, bukan password; nilai email lama dipertahankan.
- Register: jika `kode_unik` kosong, muncul feedback `isi dulu kode undangannya`.
- Register: jika `kode_unik` diisi tetapi penuh/kadaluarsa/tidak valid, muncul feedback `kode unik sudah dipakai / sudah kadaluarsa`.
- Alur Google (kode undangan) juga menggunakan pesan feedback yang sama.

## Fitur Halaman Siswa
- Upload: form kini otomatis menyesuaikan jurusan akun siswa (hanya jurusan siswa yang tampil), tidak perlu dipilih manual.
- Link (live/github/iframe): user dapat mengetik tanpa `https://` (mis. `web.com`, `github.com/user`), controller menormalisasi otomatis.
- Detail karya (siswa & admin): menambahkan baris Teknologi/Alat agar menampilkan semua kolom yang diisi saat upload.
- Edit profil: kolom ganti password digabung ke panel/form yang sama (satu form).

## Bug 1 (PPLG github.com/username/project)
- Temuan: input link bertipe `url` di browser menolak nilai tanpa skema (mis. `github.com/username/project`), sehingga form PPLG tidak bisa dikirim.
- Perbaikan: tipe input link diubah menjadi `text`, dan controller menormalisasi nilai (menambahkan `https://` jika belum ada) sebelum validasi/penyimpanan.
- Kolom input semua jurusan tetap divalidasi dan ternormalisasi.

## Perbaikan 1
- Halaman index: footer disesuaikan dengan footer halaman publik lainnya.
- Halaman show artikel: navbar menampilkan DASHBOARD (sesuai role) jika user sudah login, bukan LOGIN.
- Halaman profil siswa: card karya di bawah "My Karya Gue" tetap menampilkan preview foto/video/link web dan modal detail; interaksi like/komentar/share tersedia.

## Perbaikan 2
- Profil siswa: badge jurusan pada modal detail karya disesuaikan warnanya dengan tombol form jurusan (PPLG hijau, TKJ biru, DKV oranye, TOI abu, TSM merah).
- Admin detail karya: badge jurusan juga disesuaikan warnanya dengan form jurusan.
- Card karya di profil siswa tetap menampilkan preview foto/video/link web dan membuka modal detail; link live tersedia pada tombol "Buka Live Demo".

## Perbaikan 3
- Halaman siswa (My Karya): badge jurusan pada tabel disesuaikan warnanya dengan tombol form jurusan.
- Halaman admin (Daftar Karya): badge jurusan pada tabel disesuaikan warnanya dengan tombol form jurusan.

## Perbaikan 4 (Navbar Public)
- Navbar partial sudah menggunakan underline aktif berwarna putih pada mode dark (`border-b-4 border-black dark:border-white`) sehingga sesuai dengan link aktif (mis. Beranda).

## Perbaikan 5 (Navbar Public)
- Menghapus garis putih panjang pada mode dark di navbar (border container diubah agar tidak terlihat).

## Perbaikan 6 (Navbar Public)
- Mengembalikan garis putih pada mode dark di navbar (sesuai permintaan: garis putih di bawah menu text).

## Perbaikan 7 (Navbar Public)
- Menghapus kembali garis putih panjang pada mode dark di container navbar, sementara underline aktif pada link tetap berwarna putih.

## Update Navbar
- Mengembalikan garis putih pada mode dark di navbar seperti semula (sesuai permintaan).

## Perbaikan 8 (Card Karya Public & Index)
- Modal card di halaman index: label "Kategori" diubah menjadi "Jurusan".
- Halaman karya: modal card menampilkan foto/avatar user (sudah tersedia via data-avatar).
- Tombol filter jurusan di halaman karya disesuaikan warnanya dengan form jurusan dan state aktif mengikuti warna masing-masing jurusan.

## Update Tombol (Karya Public)
- Tombol filter jurusan di halaman karya disesuaikan warnanya dengan form jurusan masing-masing (PPLG hijau, TKJ biru, DKV oranye, TOI abu, TSM merah), selain tombol "Semua".
- State aktif tombol menggunakan warna jurusan masing-masing.

## Ganti Warna Button (Filter Jurusan)
- Tombol filter jurusan di halaman karya sudah menggunakan warna form jurusan masing-masing (kecuali tombol "Semua"), termasuk state aktif.

## Ganti Warna Button (Filter Jurusan) - Lanjutan
- Tombol filter jurusan di halaman karya kini menggunakan warna border sesuai jurusan pada state aktif.

## Bug 2 (Tombol Filter Jurusan)
- Temuan: warna tombol filter jurusan tidak muncul karena kelas Tailwind dinamis tidak ter-generate (browser CDN).
- Perbaikan: menerapkan warna melalui inline style (background, text, border) berdasarkan jurusan, sehingga warna pasti muncul.

## Bug 3 (Foto Avatar Halaman Karya)
- Temuan: path avatar digabung ganda (`storage/` + `/storage/...`) sehingga foto tidak muncul.
- Perbaikan: normalisasi path avatar (handle URL, path `/storage`, dan path relatif).

## Isi Readme
- README.md diganti dengan dokumentasi project Museum Karya SMKN 4 Tasikmalaya (tujuan, teknologi, peran, alur, fitur, instalasi, pengujian).

## Update Readme
- README.md diperbarui dengan dokumentasi project (judul, deskripsi, tujuan, peran, alur, fitur, teknologi, catatan).
- CHANGELOG.md diformat ulang dengan struktur Fitur/Update/Fixx.

## Update Perbaikan
- Badge jurusan di halaman profil publik (/u/{id}) disesuaikan warnanya dengan jurusan.
- Modal feedback global ditambahkan di layout admin (menampilkan session success/error).
- Spinner "Tunggu bentar....." ditambahkan pada tombol login dan register.
- Profil siswa: card karya menampilkan preview iframe dari link project.

## Bug 4 (Card Project Profil Siswa)
- Temuan: card karya tidak menampilkan iframe dari link project (karena path/URL tidak dinormalisasi dan fallback tidak menampilkan iframe).
- Perbaikan: normalisasi URL live_link dan menampilkan iframe pada card jika tidak ada gambar/video.

## Update Komentar
- GIF pada komentar dihapus dari UI.
- Komentar dapat diedit/dihapus dalam 5 menit pertama (tombol Edit/Hapus untuk pemilik).
- Like pada komentar sudah memperbarui jumlah secara realtime via AJAX.
- Kolom "Guru pengampu" di detail karya dihapus; tersisa Tahun (tanggal lengkap) dan Teknologi.
- Tombol GitHub pada detail karya menggunakan ikon GitHub.

## Bug 5 (Komentar Mobile/Desktop)
- Temuan: pemanggilan `toggleGifPicker(false)` yang sudah dihapus menyebabkan error JS saat menutup modal, memengaruhi interaksi.
- Perbaikan: menghapus pemanggilan tersebut dan membersihkan referensi GIF. Like tetap memperbarui jumlah secara realtime.

## Bug 6 (Komentar Tidak Bisa Dibuka)
- Temuan: ada kurung kurawal ekstra pada script detail karya yang menyebabkan seluruh JavaScript error, sehingga modal komentar dan like tidak berfungsi.
- Perbaikan: menghapus kurung kurawal ekstra agar script berjalan normal.

## Update 3 Siswa — Wajib Karya Sendiri & Hapus UU Tentang Dagang
- Temuan: halaman `/siswa/hak-cipta` belum menegaskan kewajiban project hasil karya sendiri, dan masih memuat UU Paten, UU Merek, UU Desain Industri, serta UU Rahasia Dagang yang termasuk ranah dagang/industri. Museum hanya menampilkan karya project lima jurusan (PPLG, TKJ, DKV, TOI, TSM).
- Perbaikan 1: menambahkan blok "Wajib Karya Sendiri" dengan dasar UU 28/2014 Pasal 1 angka 2 dan Pasal 5 ayat (1) huruf a/e; intro halaman dan checklist butir 01 diperjelas, butir 04 mengganti "merek" menjadi "nama".
- Perbaikan 2: menghapus UU RI No. 13/2016 (Paten), UU RI No. 20/2016 (Merek), UU RI No. 31/2000 (Desain Industri), dan UU RI No. 30/2000 (Rahasia Dagang) dari tabel dasar hukum; catatan bawah tabel hanya menyebut UU Hak Cipta dan UU ITE.
- Perbaikan 3: melengkapi teks Pasal 44 ayat (1) huruf a dengan syarat "tidak merugikan kepentingan yang wajar dari Pencipta atau Pemegang Hak Cipta" sesuai teks resmi.
- Perbaikan 4: mengecek ulang seluruh pasal/ayat terhadap teks resmi UU 28/2014 dan UU ITE di `/tmp/opencode/uu28.txt` dan `/tmp/opencode/uu11.txt` — sesuai.
- Hasil pengujian: `HakCiptaSiswaTest` 5/5 lulus (35 assertions), seluruh tes 7/7 lulus (37 assertions).

## Update 2 Siswa — Hak Cipta Tentang Karya, Bukan Ekonomi
- Temuan: halaman `/siswa/hak-cipta` hasil Update 1 masih membahas hak ekonomi, komersial, denda, dan nominal uang (Pasal 4, Pasal 9 ayat (1)-(3), Pasal 43 huruf d, Pasal 112, Pasal 113). Pemilik project meminta halaman ini fokus ke **project/karya**, bukan ekonomi.
- Perbaikan 1: Pasal 4 diganti dengan Pasal 1 angka 2 (Pencipta) dan Pasal 1 angka 3 (Ciptaan) pada bagian "Karya Kamu Dilindungi Sejak Hari Pertama".
- Perbaikan 2: bagian 03 diubah menjadi "Batas Memakai Karya Orang Lain"; Pasal 9 ayat (1)-(3) dan Pasal 43 huruf d dihapus, Pasal 7 ayat (3) ditambahkan, Pasal 5 ayat (1) dan Pasal 44 ayat (1) huruf a dibersihkan dari kata komersial.
- Perbaikan 3: bagian 05 "Sanksi Pelanggaran Hak Cipta" diubah menjadi "Etika Karya & Konsekuensinya"; Pasal 112, Pasal 113 ayat (1)-(4), seluruh nominal `Rp...`, kata denda/pidana/keuntungan komersial dihapus. Diganti materi plagiat, atribusi, dan konten karya (UU ITE Pasal 27 ayat (3), 28 ayat (2), 30 ayat (1), 32 ayat (1)).
- Perbaikan 4: judul halaman menjadi "Hak Cipta & Karya: Apa yang Boleh dan Tidak Boleh"; placeholder pencarian `denda` diganti `atribusi`; checklist butir ke-07 tentang nama pencipta asli ditambahkan; tabel UU baris UU 28/2014 disesuaikan.
- Perbaikan 5: tes `HakCiptaSiswaTest` diperbarui dengan `assertDontSee` untuk `hak ekonomi`, `komersial`, `Rp`, `denda`, dan `Pasal 113`.
- Hasil pengujian: `HakCiptaSiswaTest` 4/4 lulus (19 assertions), seluruh tes 6/6 lulus (21 assertions).

## Update 1 Siswa — Halaman Hak Cipta & Hukum Project
- Temuan: halaman Kirim Project hanya memuat syarat & ketentuan singkat tanpa rujukan hukum yang jelas, sehingga siswa tidak punya panduan resmi tentang karya yang dilindungi, yang tidak boleh dihakciptakan, dan sanksi pelanggaran.
- Perbaikan 1: menambahkan route `siswa.hak-cipta` dan method `hakCipta()` di `ProjectController` untuk halaman panduan baru (`resources/views/siswa/hak-cipta.blade.php`).
- Perbaikan 2: memasukkan pasal/ayat resmi UU RI No. 28 Tahun 2014 (Pasal 1 angka 1 & 9, Pasal 4, Pasal 5 ayat (1), Pasal 9 ayat (1)-(3), Pasal 40 ayat (1) huruf s & ayat (3), Pasal 41 huruf a-c, Pasal 42 huruf a-e, Pasal 43 huruf d, Pasal 44 ayat (1) huruf a, Pasal 58, Pasal 59, Pasal 112, Pasal 113 ayat (1)-(4)), UU ITE (UU RI No. 11 Tahun 2008 yang diubah UU RI No. 19 Tahun 2016, Pasal 27 ayat (3), 28 ayat (2), 30 ayat (1), 32 ayat (1)), serta UU Paten, Merek, Desain Industri, dan Rahasia Dagang pada tabel dasar hukum.
- Perbaikan 3: menambahkan tautan panduan pada Syarat & Ketentuan halaman `/siswa/upload` dan menu "Hak Cipta & Hukum" di sidebar/dropdown layout siswa.
- Perbaikan 4: menambahkan interaksi pencarian pasal, buka/tutup semua, dan salin checklist; seluruhnya memakai JavaScript vanilla yang sudah dipakai project.
- Temuan saat pengujian: route `siswa.upload` belum memiliki nama, sehingga `route('siswa.upload')` memicu error; diperbaiki dengan memakai `url('/siswa/upload')`.
- Temuan lingkungan: ekstensi PHP `pdo_sqlite` tidak tersedia, sehingga `php artisan test` dengan SQLite gagal (`could not find driver`); pengujian dijalankan pada database MySQL sementara `museum_hakcipta_test`.
- Hasil pengujian: `HakCiptaSiswaTest` 3/3 lulus, seluruh tes 5/5 lulus (14 assertions).

## Catatan
- Tidak ada `git add`/commit/push dilakukan sesuai larangan.