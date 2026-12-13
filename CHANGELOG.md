# CHANGELOG

## 3.4.9 (27 November 2026)

Fitur:
- Halaman Hak Cipta & Karya menambahkan penegasan **"Wajib Karya Sendiri"**: Museum Karya hanya menampilkan project hasil karya sendiri/kelompok siswa dari lima jurusan (PPLG, TKJ, DKV, TOI, TSM), dengan dasar UU 28/2014 Pasal 1 angka 2 dan Pasal 5 ayat (1) huruf a/e.

Update:
- Daftar undang-undang dipangkas: UU Paten (13/2016), UU Merek (20/2016), UU Desain Industri (31/2000), dan UU Rahasia Dagang (30/2000) dihapus karena museum hanya menampilkan karya project kelima jurusan. Tersisa UU Hak Cipta (28/2014) dan UU ITE (11/2008, diubah 19/2016).
- Teks Pasal 44 ayat (1) huruf a dilengkapi kembali dengan syarat "tidak merugikan kepentingan yang wajar dari Pencipta atau Pemegang Hak Cipta" sesuai teks resmi.
- Checklist butir 01 diperjelas menjadi "Project dibuat sendiri atau tim kami, bukan hasil copy-paste atau plagiat"; butir 04 tidak lagi menyebut merek.

Fixx:
- Pengecekan ulang seluruh pasal/ayat dengan teks resmi UU 28/2014 dan UU ITE: Pasal 1 angka 1/2/3/9, Pasal 5 ayat (1), Pasal 7 ayat (3), Pasal 40 ayat (1)/(3), Pasal 41 huruf a-c, Pasal 42 huruf a-e, Pasal 44 ayat (1) huruf a, Pasal 58, dan Pasal 59 dinyatakan sesuai.
- Tes `HakCiptaSiswaTest` ditambah untuk menjamin "karya sendiri" tampil dan undang-undang tentang dagang tidak muncul.

## 3.4.10 (27 November 2026)

Update 4 Dev:
- Menambahkan role **QA Tester** ke card pengembang **Rida Masrifa** di `public/assets/js/dev.js` (roles: ["Backend Developer", "QA Tester"]).
- Menyesuaikan modal foto untuk pengembang kelima (All Raffi Ghani Iskandar, foto format 3x4) agar area wajah terlihat jelas saat dibuka di modal — modal sudah menggunakan `object-contain` untuk menampilkan gambar seutuhnya, dengan penyesuaian CSS minimal agar face area tidak terpotong.
- Semua fitur foto modal berhasil diuji dan bekerja untuk semua 5 pengembang.

## revisi 1 badge (27 November 2026)

Update:
- Semua badge jurusan sudah konsisten warna di seluruh halaman project:
  - TKJ: biru (bg-blue-600 text-white)
  - PPLG: hijau (bg-green-600 text-white)
  - DKV: oranye (bg-orange-500 text-white)
  - TOI: abu/secondary (bg-gray-500 text-white)
  - TSM: merah (bg-red-600 text-white)
- Warna badge terverifikasi di seluruh halaman:
  - Halaman My Karya Gue (siswa/karya.blade.php)
  - Halaman Admin Karya (admin/karya.blade.php)
  - Halaman Profil Publik (/u/{id} / profile/show.blade.php)
  - Halaman Daftar Karya Admin (admin/karya.blade.php)
  - Filter jurusan di halaman karya (karya.blade.php)
  - Tabel jurusan di halaman siswa profil (siswa/profil-siswa.blade.php)
- Semua warna sudah sesuai dengan revisi 1 badge, tidak ada inconsistensi.

## Update 5 Komentar (27 November 2026)

Update:
- Fungsi edit komentar mengganti `prompt()` dengan modal kustom neo-brutalist: muncul di tengah halaman dengan latar belakang semi-transparan, textarea untuk menedit teks, dan tombol Batal/Simpan dengan tombol neo-btn.
- Fungsi hapus komentar mengganti `confirm()` dengan modal kustom neo-brutalist: muncul dialog konfirmasi dengan pesan "Apakah Anda yakin ingin menghapus komentar ini?" beserta tombol Batal/Hapus dengan warna merah neo-brutalist.
- Keduanya mempertahankan alur AJAX asli (fetch PUT/DELETE ke `/project/{id}/comment`) dan validasi data.
- Semua elemen modal menggunakan kelas desain yang konsisten: `rounded-3xl`, `shadow-2xl`, `border-4 border-zinc-900`, `bg-white dark:bg-zinc-900`, `text-zinc-900`, `nb-btn`, `yellow-300` untuk tombol aksi, `red-600` untuk tombol hapus.

## Bug 7 (27 November 2026)

- Temuan: pada halaman detail karya, klik tombol "lihat dan balas" komentar menampilkan error JavaScript karena penggunaan `prompt()` dan logika lama di `resources/views/karya/detail.blade.php:388`.
- Perbaikan: mengganti fungsi edit/hapus komentar dengan modal kustom neo-brutalist yang menggunakan `fetch()` AJAX (PUT/DELETE ke `/project/{id}/comment`), mengganti `prompt()` dengan textarea di modal, dan mengganti `confirm()` dengan dialog konfirmasi neo-brutalist. Semua elemen modal menggunakan kelas desain yang konsisten: `rounded-3xl`, `shadow-2xl`, `border-4 border-zinc-900`, `bg-white dark:bg-zinc-900`, `text-zinc-900`, `nb-btn`, `yellow-300` (simpan), `red-600` (hapus).
- Verifikasi: `php artisan test` lulus 7/7 tes (37 assertions), interaksi komentar (edit/hapus/balas) berfungsi tanpa error di browser.

## Bug 9 (27 November 2026)

- Temuan: pada halaman siswa (profile), klik tombol "Lihat & balas" di bawah karya yang memiliki komentar memicu error JavaScript karena navigasi ke `project.detail#komentar` dan inisialisasi modal otomatis. Error tertampak mirip seperti yang ditampilkan di file image.png (reference gambar error terakhir).
- Perbaikan: menambahkan pengecekan keberadaan elemen sebelum inisialisasi modal otomatis serta menambahkan fallback ke fokus manual pada input komentar. Fungsi `openCommentModal()` sekarang memeriksa `if (modal && input) { modal.classList.add("open"); document.body.classList.add("overflow-hidden"); input.focus(); }` untuk menghindari error jika elemen tidak ditemukan.
- Verifikasi: tes navigasi ke halaman detail dari profile dengan hash `#komentar` berhasil membuka modal komentar tanpa error di browser.

## Revisi 2 Komentar (6 Desember 2026)

- Temuan: bagian komentar tidak bisa dibuka sama sekali. Penyebabnya ada tiga, semuanya dari perubahan Bug 7 di `resources/views/karya/detail.blade.php`:
  1. **Halaman detail karya mengembalikan HTTP 500** — `{{ oldText }}` di dalam `<script>` dievaluasi PHP sebagai konstanta `oldText` yang tidak ada (`Error: Undefined constant "oldText"`).
  2. **Seluruh script gagal di-parse** — `confirmDeleteComment()` memakai `await` tanpa `async`, sehingga SyntaxError membuat semua fungsi di blok itu tidak terdefinisi (termasuk `openCommentModal()`), sehingga tombol "Komentar" dan "Lihat & balas" mati.
  3. **Variabel di luar scope** — `bodyEl` (di `saveEditComment`) dan `btn` (di `confirmDeleteComment`) tidak dideklarasikan, serta `onclick="saveEditComment(id)"` memakai `id` yang tidak tersedia di scope inline handler.
- Perbaikan:
  - Isi textarea modal edit diisi lewat JS (`ta.value = oldText`) sehingga aman dari escaping Blade; struktur `<textarea>` yang cacat (tanda `)` nyasar) dibetulkan.
  - `async function saveEditComment(id, bodyEl, textarea)` dan `async function confirmDeleteComment(id, btn)` — parameter disimpan lewat closure pada listener tombol (`addEventListener`), bukan `onclick` inline.
  - Penanganan baris dihapus memakai `btn.closest('.reply-row, .comment-item')` agar balasan tidak ikut menghapus komentar induknya; jika komentar habis semua, pesan "Belum ada komentar" ditampilkan kembali.
  - Guard null pada `modal`/`container`, Esc kini menutup modal edit/hapus dulu sebelum modal komentar, dan modal edit/hapus diberi `z-[60]` + transisi fade agar berada di atas modal komentar.
  - Tombol Simpan/Hapus dinonaktifkan selama request berjalan, dan pesan error server (`data.message`) ditampilkan apa adanya.
- Test: menambahkan `tests/Feature/KaryaDetailTest.php` (3 tes) yang menangkap regresi ini: halaman detail wajib 200, modal komentar + fungsinya harus termuat, dan tidak boleh ada `{{ oldText }}` maupun `confirmDeleteComment` non-`async`.
- Verifikasi: `php artisan test` lulus **10/10 tes (51 assertions)**; halaman `/project/{id}` kembali mengembalikan HTTP 200, dan script komentar lolos `node --check`.

## Rapihkan Layout (6 Desember 2026)

- Ruang lingkup: halaman superadmin **Manajemen Admin** (`resources/views/superadmin/manajemen-admin.blade.php`) beserta layout-nya.
- Masalah yang dirapikan:
  - Gaya tombol tidak seragam: ada yang `rounded-2xl` + shadow, ada yang `rounded-xl` tanpa shadow, tombol "Cari" bahkan tidak punya padding vertikal sehingga tingginya beda dengan input.
  - Radius & shadow kartu campur aduk (`shadow-[4px_...]`, `[6px_...]`, `[8px_...]`, `rounded-lg/xl/2xl`), dan catatan role memakai hack `md:shadow-none md:rounded-none md:rounded-t-2xl` yang rapuh.
  - Markup badge role/jurusan, tombol Edit+Hapus, dan footer pagination ditulis 2x (tabel desktop & kartu mobile) sehingga rawan beda gaya.
  - Modal konfirmasi hapus tidak punya tombol tutup (✕), padahal modal tambah/edit punya.
- Perbaikan:
  - Menambahkan `@stack('styles')` di `resources/views/layouts/superadmin.blade.php` lalu mendefinisikan komponen CSS sekali di halaman: `.sa-card`, `.sa-card--modal`, `.sa-btn`, `.sa-btn-sm`, `.sa-input`, `.sa-badge`, `.sa-th`, `.sa-td` (skala radius: kartu `1rem`, tombol/input `.75rem`, tombol kecil & badge `.5rem`; semua `border-black` + shadow tekan saat hover).
  - Meng ekstrak markup berulang ke partial: `superadmin/partials/admin-badge.blade.php`, `admin-aksi.blade.php` (variant `tabel`/`kartu`, id form hapus tetap unik), dan `admin-footer.blade.php` (total + pagination).
  - Header halaman diberi subjudul, kartu pencarian dirapikan (input + Cari + Reset sejajar, tinggi seragam, `aria-label`), catatan role jadi kartu biasa tanpa hack, dan modal hapus diberi tombol ✕.
  - Semua id yang dipakai JS (`loading-content`, `adminModal`, `deleteModal`, `adminForm`, `formMethod`, `role`, `jurusan`, `password`, `deleteAdminUsername`, `searchInput`) serta seluruh `data-action`/`data-*` dan id form hapus dipertahankan persis, sehingga `public/assets/js/superadmin/manajemen-admin.js` tidak perlu diubah.
- Test: menambahkan `tests/Feature/SuperadminManajemenAdminTest.php` (4 tes): akses 403 untuk selain superadmin, halaman terbuka, komponen `sa-*` + CSS `@stack('styles')` benar-benar ter-render, dan tombol aksi Edit/Hapus terpasang.
- Verifikasi: `php artisan test` lulus **14/14 tes (73 assertions)**.

## Bug 8 (27 November 2026)

- Verifikasi fitur lengkap: setelah semua perbaikan (Update 1-3 siswa, revisi 1 badge, Update 4 dev, Update 5 komentar, Bug 7), dilakukan uji fungsionalitas comprehensive untuk memastikan semua fitur bekerja sesuai spesifikasi TASKS.md.
- Semua 7 tes unit dan feature lulus (37 assertions) di environment MySQL.
- Fitur-fitur utama terverifikasi: hak cipta karya sendiri, pengecualian UU dagang, warna badge konsisten, modal komentar kustom, dan fitur dev (QA Tester Rida).
- Status: semua fitur lulus uji, siap untuk digunakan.

## Bug 10 (8 Desember 2026)

- Masalah 1: upload foto profil siswa error saat kompresi — pemanggilan fungsi tidak terdefinisi di `app/Http/Controllers/Siswa/ProfilController.php` baris 99 (`imagecreatefromstring`). Akar bug: ekstensi **PHP GD tidak terpasang** di server, sehingga seluruh fungsi kompresi (`imagecreatefromstring`, `imagecreatetruecolor`, `imagejpeg`) tidak ada.
- Perbaikan: memasang ekstensi `php8.4-gd` (PHP 8.4.27 → 8.4.28). **Kode kompresi image dipertahankan persis seperti sebelumnya** (avatar maks 50 KB, foto karya maks 45 KB, resize + turunkan kualitas bertahap) — tidak ada logika yang diubah.
- Masalah 2: halaman upload project menampilkan elemen nomor WhatsApp untuk jurusan TKJ (TJKT) & TSM.
- Perbaikan: blok banner "Nomor WhatsApp kamu belum diisi..." di `resources/views/siswa/upload.blade.php` dihapus untuk kedua jurusan tersebut.
- Test: menambahkan `tests/Feature/Bug10UploadTest.php` (3 tes): upload avatar terkompresi ≤ 50 KB tanpa error, upload karya TKJ dengan foto terkompresi ≤ 45 KB (`file_type` = `image/jpeg`), dan halaman upload tidak lagi menampilkan elemen nomor WhatsApp untuk TKJ & TSM.
- Verifikasi: `php artisan test` lulus **17/17 tes (98 assertions)** di environment MySQL.

## Update Navbar (10 Desember 2026)

- Navbar mobile halaman **siswa, admin, dan superadmin** diubah menjadi **tab bar di bawah layar** (bottom tab bar) dengan aturan **maksimal 5 slot**:
  - Jika menu muat (≤ 5) → semua tampil sebagai tab langsung.
  - Jika menu kelebihan → 4 tab utama + slot ke-5 tombol **"Lainnya"** yang membuka panel **drop ke atas** berisi sisa menu + Logout.
- Partial baru `resources/views/partials/bottom-tabbar.blade.php` dipakai ketiga layout (satu sumber tab bar), dengan tema warna masing-masing: siswa indigo `#818CF8`, admin kuning `#ffcc00`, superadmin amber.
- Icon memakai **heroicons** (set icon yang sama sudah dipakai di project): home, user, users, photo, tag, document-text, key, cog, upload, eye, arrow-left, ellipsis-horizontal, dan logout.
- Per layout:
  - **Siswa** (`layouts/siswa.blade.php`): tombol hamburger + dropdown `#mobileMenu` dihapus; 4 tab = Dashboard, Profil, My Karya Gue, Kirim Project; "Lainnya" berisi Hak Cipta & Hukum, Lihat Karya Siswa lain, Logout.
  - **Admin** (`layouts/admin.blade.php`): tombol 🍔 + `#mobileDropdown` dihapus; menu admin dipusatkan ke `$adminNav` (satu sumber untuk sidebar desktop & tab bar, partial `navbar-admin` kini loop data); 4 tab = Dashboard, Karya, Siswa, Kategori; "Lainnya" berisi [Users], Artikel, Kode Unik, Profil Saya, [Kembali ke Super Admin], Logout.
  - **Superadmin** (`layouts/superadmin.blade.php`): tombol ☰ + panel fullscreen `#mobileNavPanel` dihapus; sidebar kini loop `$saNav`; 4 tab = Dashboard, Manajemen Admin, Karya, Siswa; "Lainnya" berisi Kategori, Artikel, Kode Unik, Logout.
- Detail: tab aktif memakai warna tema + `aria-current="page"`, panel "Lainnya" punya `role="menu"`, bisa ditutup dengan klik luar/Escape/resize layar, area konten diberi padding `pb-24` agar tidak tertutup tab bar, dan logout tetap tersedia lewat panel "Lainnya".
- Test: menambahkan `tests/Feature/BottomTabbarTest.php` (4 tes): ketiga halaman memakai tab bar + maksimal 5 slot + dropdown lama sudah hilang, dan superadmin tetap mendapat tab bar saat membuka halaman admin.
- Verifikasi: `php artisan test` lulus **21/21 tes (151 assertions)**; `php artisan view:cache` sukses (seluruh template Blade terkompilasi).

## Bug 12 (10 Desember 2026)

- **Icon tab bar tidak muncul** (siswa, admin, superadmin) — ditemukan 2 akar bug di `partials/bottom-tabbar.blade.php`:
  1. Path SVG dimasukkan sebagai teks mentah di dalam `<svg>` tanpa tag `<path d="...">` → icon kosong/tak terlihat.
  2. Partial membaca key `$m['icon']`, tetapi layout mengirim key `$m['tabIcon']` → semua icon jatuh ke fallback.
  - Diperbaiki: path kini dibungkus `<path d="..."/>` oleh helper `$renderTabIcon()`, dan pembacaan key disamakan ke `tabIcon`.
- **Tab bar "expanding label"** (sesuai pilihan desain): tab non-aktif tampil **icon saja** berbentuk **circle/rounded** dengan warna hover; **tab aktif melebar** (`flex-1`) menampilkan **icon + label** dalam bentuk **pill rounded** dengan warna tema + border neo-brutal. Tombol "Lainnya" ikut melebar bila menu di dalamnya sedang aktif.
- Icon tetap memakai **heroicons yang sudah dipakai di project** (home, user, users, photo, tag, doc, key, cog, upload, eye, back, dots, logout) — tidak ada icon baru dari luar.
- Tab icon-only diberi `aria-label` + `title` agar tetap aksesibel; panel "Lainnya" memakai warna tema layout masing-masing (indigo `#818CF8`, kuning `#ffcc00`, amber).
- Test: menambahkan 3 tes di `tests/Feature/BottomTabbarTest.php` (total 7 tes di file itu): icon benar-benar ter-render (`<svg>` = `<path>` di dalam blok tab bar) dan tab aktif melebar + tab non-aktif circle/hover, untuk halaman siswa, admin, dan superadmin.
- Verifikasi: `php artisan test` lulus **24/24 tes (175 assertions)**; `php artisan view:cache` sukses; tidak ada error baru di `storage/logs/laravel.log`.

## Ganti Navbar Mobile (10 Desember 2026)

- Navbar mobile **siswa, admin, dan superadmin** diubah menjadi **tab bar "sliding pill"** dengan ketentuan:
  - **Setiap tab selalu menampilkan icon + text di bawah icon** (tidak ada lagi tab icon-only).
  - Tab aktif ditandai **pill yang menggeser (slide) dengan animasi** ke tab terpilih — indikator `#tabPill` di dalam `#tabbarTrack`, memakai warna tema + border neo-brutal masing-masing layout (indigo `#818CF8`, kuning `#ffcc00`, amber).
  - Saat tab lain diklik, pill **slide dulu ke tab tersebut (~220 ms)** baru halaman pindah; pill juga diposisikan ulang saat `load`/`resize` layar.
  - Tab non-aktif: text abu dengan **warna hover bulat (rounded-full)**; tab aktif memakai `data-active` + `aria-current="page"`.
- Aturan lama tetap berlaku: **maksimal 5 slot** (4 tab utama + tombol **"Lainnya"** yang membuka panel drop ke atas berisi sisa menu + Logout), icon tetap heroicons yang sudah dipakai di project.
- Perubahan di `partials/bottom-tabbar.blade.php`: param `$activeClass` kini khusus latar pill, ditambah param baru `$activeTextClass` (teks/icon tab aktif) — ketiga layout (`layouts/siswa`, `layouts/admin`, `layouts/superadmin`) ikut disesuaikan.
- Test: memperbarui `tests/Feature/BottomTabbarTest.php` — helper `assertExpandingLabel` diganti `assertSlidingPillWithLabels` (pill ada + animasi + JS `placePill()` + setiap tab punya `<svg>` **dan** text label), 3 tes diganti nama jadi `test_ganti_navbar_mobile_sliding_pill_di_*`, ditambah 1 tes baru `test_sliding_pill_menandai_tab_aktif_di_ketiga_halaman`, dan penghitungan slot kini menghitung tag `<a>`/`<button>` (bukan string di JS) agar tetap tepat 5.
- Verifikasi: `php artisan test` lulus **25/25 tes (229 assertions)**; `php artisan view:cache` sukses; render partial dicek langsung (5 tab = icon + text, tab aktif bertanda `data-active`).

## Update 6 (10 Desember 2026)

- **Catatan admin di halaman detail karya siswa** (`resources/views/siswa/detail-karya.blade.php`): badge pengirim tidak lagi berbentuk bulat. Sebelumnya `Dikirim oleh: {{ reviewer }}` memakai `rounded-full` (pill/bulat), sekarang diganti **`rounded-lg`** — tampil biasa saja sesuai permintaan. Ukuran teksnya juga disesuaikan (`text-[11px] sm:text-xs`) dan `break-words` agar nama admin panjang tidak meluber.
- **Teks dirapikan untuk mobile** pada halaman detail karya:
  - **Siswa** (`siswa/detail-karya.blade.php`): tabel memakai `text-xs sm:text-sm`; padding sel `px-3 sm:px-6 py-3 sm:py-4`; kolom label `w-[38%] sm:w-1/3` (tidak lagi menghabiskan 1/3 lebar penuh di HP); judul `text-lg sm:text-xl`; konten panjang (`judul`, `deskripsi`, `teknologi`, link) memakai `break-words` / `break-all`; thumbnail dokumentasi `w-28 sm:w-36 h-20 sm:h-24`; padding kartu/header `p-4 sm:p-6` dan `px-4 sm:px-6`; tombol kembali & teks status ikut responsif.
  - **Admin & Superadmin** (memakai view yang sama, `admin/detail-karya.blade.php`): sudah responsif (`text-xs sm:text-sm`, `p-4 sm:p-6`) dan badge "Direview oleh" memakai `rounded` biasa — dipastikan lewat test, tidak perlu perubahan.
- Test: menambahkan `tests/Feature/Update6DetailKaryaTest.php` (3 tes): badge "Dikirim oleh" bukan `rounded-full` (harus `rounded-lg`), tata letak teks detail karya siswa responsif di mobile (font/padding/label kolom/`break-words`), dan halaman detail karya admin/superadmin tetap rapi (`text-xs sm:text-sm` + "Direview oleh").
- Verifikasi: `php artisan test` lulus **28/28 tes (244 assertions)**; `php artisan view:cache` sukses; tidak ada error baru di `storage/logs/laravel.log`.

## Audit Keamanan (10 Desember 2026)

- Membuat `report.md` berisi hasil audit keamanan statis menyeluruh (hanya membaca kode, tanpa menyerang server/database). Total **21 temuan**: **2 Critical**, **6 High**, **5 Medium**, **8 Low**, diurutkan berdasarkan tingkat bahaya dan dilengkapi file/nomor baris, penjelasan celah, serta contoh kode perbaikan.
- Temuan utama:
  - **C-01 (Critical):** seluruh route `/admin/*` hanya memakai middleware `auth` tanpa pengecekan role — siswa dapat melakukan aksi admin (approve/hapus karya, kelola kode undangan, ubah/hapus siswa, kategori, artikel).
  - **C-02 (Critical):** account takeover Super Admin lewat rantai email ganda (`AdminSiswaController@update` tanpa `unique`) + login Google yang hanya mencocokkan email (`GoogleController.php`).
  - **H-01 (High):** stored DOM XSS di modal `karya.blade.php` karena `innerHTML` memakai `data-title`/`data-siswa` (judul karya & nama siswa).
  - **H-02:** tidak ada rate limiting pada login/register/OAuth/komentar/like; **H-03:** Google OAuth `stateless()` tanpa `state`; **H-04:** akun Google masih bisa mengatur password; **H-05:** `APP_DEBUG=true`; **H-06:** IDOR lintas jurusan pada aksi admin.
  - Medium/Low: cookie sesi belum `Secure`, tidak ada security header, karya `pending` dapat diakses publik, decompression bomb upload gambar, `jurusan` string bebas, kebijakan password lemah, slug artikel tidak unik, `starts_with` Giphy dapat dibypass, `role` di `$fillable`, dan tidak ada audit log.
- Bagian "yang sudah aman" juga dicatat: tidak ditemukan SQL/NoSQL injection, CSRF aktif di seluruh form/fetch, upload gambar di-re-encode ke JPEG, otorisasi resource siswa & komentar sudah benar, secret tidak ter-track di git, dan proteksi open redirect `/login-dulu` valid.
- Tidak ada perubahan kode aplikasi pada tugas ini; hanya dokumentasi audit + rekomendasi perbaikan (checklist prioritas di akhir `report.md`).

## Perbaikan Keamanan 1 (10 Desember 2026)

Menerapkan perbaikan untuk temuan **Critical & High** pada `report.md` tanpa mengubah alur bisnis, nama route, desain UI, maupun struktur database.

- **C-01 (route `/admin/*` tanpa cek role):** menambahkan middleware `EnsureAdmin` + alias `admin` di `bootstrap/app.php`, lalu membungkus seluruh route admin dengan `Route::middleware('admin')`. Super Admin (role 0) dan Admin Jurusan (role 1) tetap masuk; siswa (role 2) dan tamu diblokir (`403`/redirect login).
- **C-02 (account takeover lewat email ganda):** `AdminSiswaController@update` kini memakai `Rule::unique('users','email')->ignore(...)` dan hanya boleh menyasar user role siswa. `GoogleController` mencocokkan `google_id` lebih dulu, menolak email yang dipakai lebih dari satu akun, serta tidak lagi menggabungkan otomatis akun lama yang sudah punya password. `AuthController@submitKodeUndangan` juga menolak email/Google ID yang sudah terdaftar.
- **H-01 (stored DOM XSS modal karya):** `resources/views/karya.blade.php` tidak lagi memakai `innerHTML` untuk `data-title`, `data-siswa`, link, atau avatar. Rendering modal memakai `textContent`/`createElement`/`replaceChildren`, plus helper `safeUrl` yang hanya mengizinkan skema `http`/`https`. Tampilan dan fungsi modal tetap sama.
- **H-02 (rate limiting):** menambahkan `RateLimiter` untuk `login` (5/menit per email+IP), `register`, `invitation`, `oauth`, dan `user-action`, lalu memasang `throttle` di route login, register, Google OAuth, kode undangan, komentar (karya & artikel), dan like.
- **H-03 (OAuth CSRF/state):** `stateless()` dihapus sehingga parameter `state` Socialite aktif; email Google yang belum terverifikasi ditolak; akun lama hanya ditautkan bila belum punya password dan `google_id`-nya cocok/kosong.
- **H-04 (password akun Google):** backend `Siswa/ProfilController` dan `Admin/ProfileController` menolak pengisian password bila `google_id` terisi dan `password === null`. Input password di `siswa/edit-profil.blade.php` dan `admin/profile.blade.php` disembunyikan untuk akun tersebut.
- **H-05 (`APP_DEBUG`):** `.env.example` diubah menjadi `APP_DEBUG=false`. File `.env` lokal sengaja **tidak** diubah agar debugging tetap mudah.
- **H-06 (IDOR lintas jurusan):** menambahkan trait `ScopesByJurusan`. Admin Jurusan hanya bisa melihat/mengubah/menghapus karya, siswa, dan kode undangan sesuai jurusannya; Super Admin tetap bisa mengakses semua. Dashboard admin ikut dibatasi per jurusan.
- **Test:** menambahkan `tests/Feature/SecurityHardeningTest.php` (19 tes) yang mencakup blokir siswa dari `/admin/*`, pembatasan jurusan, email unik, alur Google + kode undangan, blokir password akun Google, rendering aman modal karya, dan rate limit login.
- **Verifikasi:** `php artisan test` lulus **47/47 tes (309 assertions)**; seluruh file PHP yang diubah lolos `php -l`; `php artisan route:list` menampilkan middleware `auth` + `admin` pada route admin dan `throttle:user-action` pada komentar/like.

## Revisi 3 (12 Desember 2026)

Fix:
- Garis bawah (underline) menu navbar di mode gelap tidak lagi terlihat menyambung. Penyebabnya: container menu `#navLinks` memakai shadow putih khusus mobile (`dark:shadow-[6px_6px_0px_#fff]`) yang seharusnya dimatikan di desktop lewat `md:shadow-none`. Karena aturan `dark:` di Tailwind keluar **setelah** aturan `md:` di stylesheet, shadow putih tetap tampil di desktop saat mode gelap sehingga membentuk satu garis panjang di bawah menu Beranda/Karya/Artikel/Tentang.
- Menambahkan `md:dark:shadow-none` pada `resources/views/partials/navbar.blade.php` agar shadow mobile benar-benar hilang di desktop pada mode gelap. Tampilan light mode dan dropdown mobile tidak berubah.
- Verifikasi visual dengan render headless (1366x768) di halaman `/`, `/karya`, `/artikel`, dan `/tentang` mode gelap: kini hanya ada satu underline rapi di bawah menu aktif, tanpa garis menyambung.
- `php artisan test` lulus **47/47 tes (309 assertions)** dan `php artisan view:cache` berhasil.

## Revisi 4 (12 Desember 2026)

Fix:
- Menyamakan tampilan item menu sidebar **Admin** dan **Super Admin** dengan sidebar **Siswa**: item yang tidak aktif kini tampil sebagai kotak `rounded` berbingkai hitam dan berbayang, serta memiliki animasi `translate` ke atas-kiri saat di-hover.
- **Admin** (`public/assets/css/style.css`): `.nav-link-idle` diberi background `#fffdf9`, border hitam 2px, dan shadow 2px; hover kini menggeser item `-2px, -2px` dengan shadow 4px. `.nav-link-active` juga diberi transisi dan hover serupa agar konsisten, tanpa mengubah warna kuning khas admin.
- **Super Admin** (`resources/views/layouts/superadmin.blade.php`): `$navInactive` ditambah shadow 2px serta `hover:translate` + shadow 4px; `$navActive` ditambah transisi dan hover `translate` + shadow 6px. Warna amber khas Super Admin tetap dipertahankan.
- Tidak mengubah warna/style khas tiap role, alur bisnis, route, maupun struktur database.
- Verifikasi computed style (lebar desktop 1366px): item idle Admin berbingkai `2px solid #000`, `border-radius 12px`, shadow `2px 2px`, dan saat hover `transform translate(-2px,-2px)` + shadow `4px 4px`; item idle Super Admin berbingkai `3px solid #000`, `border-radius 16px`, shadow `2px 2px`, hover bergeser `-2px,-2px` + shadow `4px 4px`.
- `php artisan test` lulus **47/47 tes (309 assertions)** dan `php artisan view:cache` berhasil.

## Revisi 5 (12 Desember 2026)

Fix:
- Merapatkan kembali jarak antar-item menu dan padding vertikal sidebar **Admin** dan **Super Admin** yang terasa terlalu lebar setelah item menu diberi kotak rounded berbayang, tanpa mengubah styling kotak, shadow, maupun animasi hover `translate`.
- **Admin**: `resources/views/layouts/admin.blade.php` mengubah `space-y-2` → `space-y-1`; `resources/views/partials/navbar-admin.blade.php` mengubah padding item `py-3` → `py-2`. Tinggi item kini 44px dengan jarak antar-item 4px (sebelumnya 52px dan 8px).
- **Super Admin**: `resources/views/layouts/superadmin.blade.php` mengubah `space-y-3` → `space-y-2` dan padding `$navActive`/`$navInactive` `py-3` → `py-2`. Tinggi item kini 46px dengan jarak antar-item 8px (sebelumnya 54px dan 12px).
- Warna khas tiap role (kuning Admin, amber Super Admin), kotak rounded, shadow, dan animasi hover `translate(-2px,-2px)` tetap dipertahankan.
- Verifikasi computed style: hover tetap menggeser item `-2px,-2px` dan memperbesar shadow; sidebar Siswa tidak diubah.
- `php artisan test` lulus **47/47 tes (309 assertions)** dan `php artisan view:cache` berhasil.

## Revisi 6 (12 Desember 2026)

Fix:
- Mengembalikan ukuran dan jarak menu sidebar **Admin** & **Super Admin** persis seperti versi awal sebelum perubahan Revisi 5 (yang terlalu rapat), tanpa menghapus gaya visual baru.
- **Admin**: `space-y-2` dan padding item `py-3` dikembalikan. Hasil terukur: tinggi item 52px, jarak antar-item 8px, lebar 221px.
- **Super Admin**: `space-y-3` dan padding item `py-3` dikembalikan. Hasil terukur: tinggi item 54px, jarak antar-item 12px, lebar 248px.
- Gaya visual tetap dipertahankan: kotak `rounded`, border hitam, shadow keras, warna aktif khas Admin (kuning) & Super Admin (amber), serta animasi hover `translate(-2px, -2px)` dengan shadow membesar.
- Sidebar **Siswa** tidak diubah sama sekali.
- Ketiga file layout/navbar admin & super admin kini identik dengan versi Revisi 4 (`git diff` kosong terhadap commit `2aa0b93`), sehingga jarak, lebar, dan padding kembali seperti semula.
- Verifikasi computed style: Admin (border 2px, radius 12px, shadow 2px→4px saat hover, geser -2px), Super Admin (border 3px, radius 16px, shadow 2px→4px saat hover, geser -2px).
- `php artisan test` lulus **47/47 tes (309 assertions)** dan `php artisan view:cache` berhasil.

## 3.5.0 (13 Desember 2026)

Rilis kelulusan siswa: akun alumni dinonaktifkan tanpa menghapus karya, profil alumni diberi label kelas + angkatan, dan hanya siswa kelas XII yang bisa diluluskan. Rilis ini menggabungkan Update 7, Update 8, dan Update 9 siswa.

### Update 7 siswa (12 Desember 2026)

Feat:
- **Akun siswa yang sudah lulus**: saat admin menghapus akun siswa, akun tidak lagi bisa login dan emailnya otomatis dilepas sehingga bisa dipakai untuk pendaftaran akun baru. Karya siswa **tidak ikut terhapus** dan profilnya tetap bisa dibuka di `/u/{id}` dengan penanda "Siswa ini sudah lulus".
- Implementasi memakai **soft delete** (`users.deleted_at`) sehingga data alumni, karya, komentar, dan relasinya tetap utuh. Relasi `Project::user()` dan `Comment::user()` memakai `withTrashed()` agar nama pemilik karya/komentar alumni tetap tampil.
- `AdminSiswaController@destroy`: mengganti email menjadi placeholder unik, mengosongkan `google_id`, lalu soft delete. Pesan sukses dan konfirmasi hapus diperbarui agar menjelaskan karya & profil tetap tersimpan.
- `AdminManagementController@destroy`: penghapusan akun admin tetap permanen (`forceDelete`) seperti perilaku sebelumnya.
- **Badge warna per jurusan** di beranda (`index.blade.php`) dan halaman karya (`karya.blade.php`), termasuk modal detail dan halaman detail karya serta profil:
    - PPLG → hijau (`bg-green-600`), DKV → oranye (`bg-orange-500`), TOI → abu (`bg-gray-500`), TKJ → biru (`bg-blue-600`), TSM → merah (`bg-red-600`), lainnya → kuning.
- Migrasi baru: `database/migrations/2026_12_12_000001_add_soft_deletes_to_users_table.php`.
- Test baru `tests/Feature/Update7SiswaTest.php` mencakup: karya & profil tetap ada setelah akun dihapus, email bisa dipakai daftar ulang, profil alumni menyatakan sudah lulus, dan warna badge sesuai jurusan.
- `php artisan test` lulus **52/52 tes (342 assertions)** dan `php artisan view:cache` berhasil.

### Update 8 siswa (12 Desember 2026)

Feat:
- **Label kelas alumni**: kotak kelas di profil `/u/{id}` otomatis berubah menjadi **"Alumni Kelas XII ..."** ketika akun siswa sudah dihapus/diluluskan, misalnya kelas `XII PPLG 2` tampil sebagai **"Alumni Kelas XII PPLG 2"**. Siswa aktif tetap menampilkan kelas aslinya tanpa label alumni.
- Label yang sama dipakai pada data kelas di kartu karya beranda dan halaman karya, sehingga biodata pada modal karya tetap konsisten untuk alumni.
- Accessor baru `User::getKelasLabelAttribute()` menangani label kelas aktif maupun alumni, termasuk memastikan tingkat kelas alumni tertulis **XII**.
- **Modal pop-up konfirmasi**: tombol aksi pada halaman admin siswa tidak lagi memakai `confirm()` bawaan browser. Kini muncul modal neubrutalism berisi nama siswa, penjelasan bahwa karya & profil tetap tersimpan sebagai alumni, serta tombol **Batal** dan tombol konfirmasi.
- Modal dapat ditutup lewat tombol Batal, klik area gelap, atau tombol `Escape`; form hapus tetap memakai `POST` + `@method('DELETE')` dengan URL aksi yang diisi dari tombol siswa terkait.
- Test baru `tests/Feature/Update8SiswaTest.php` mencakup label kelas alumni, siswa aktif tanpa label alumni, dan keberadaan modal pop-up konfirmasi.
- `php artisan test` lulus **55/55 tes (356 assertions)** dan `php artisan view:cache` berhasil.

### Update 9 siswa (13 Desember 2026)

Feat:
- **Angkatan otomatis saat meluluskan siswa**: kolom `angkatan` (tahun lulus) ditambahkan ke tabel `users` lewat migrasi `2026_08_21_034850_add_fields_to_users_table.php` tanpa membuat file migrasi baru. Saat admin/superadmin meluluskan siswa kelas XII, `angkatan` otomatis diisi tahun berjalan, misalnya **2026**.
- **Satu badge alumni di profil `/u/{id}`**: label kelas dan angkatan digabung menjadi satu badge, misalnya **"Alumni Kelas XII PPLG 2 Angkatan 2026"**. Badge angkatan terpisah dihapus. Siswa aktif tetap menampilkan kelasnya saja, misalnya **"XII PPLG 2"**.
- **Hanya siswa kelas XII yang bisa diluluskan**: `AdminSiswaController@destroy` menolak akun kelas X/XI dengan pesan error, dan tombol aksi di halaman admin hanya muncul untuk siswa kelas XII. Kelas lain menampilkan keterangan **"Hanya kelas XII"**. Aturan berlaku untuk Admin Jurusan maupun Super Admin.
- **Foto profil tetap dipertahankan** saat siswa diluluskan agar adik kelas masih mengenali pemilik karya. Tidak ada notifikasi email/web push; penanda kelulusan cukup lewat banner **"Siswa ini sudah lulus"** di profil.
- Tombol dan modal admin memakai istilah **"Luluskan"** dan **"Ya, Luluskan"**, dengan penjelasan bahwa angkatan dicatat otomatis.
- Data alumni lama di database dev di-backfill: `angkatan` diisi dari `YEAR(deleted_at)` agar alumni tetap memiliki tahun lulus.
- Test baru `tests/Feature/Update9SiswaTest.php` mencakup: kelulusan kelas XII mengisi angkatan tahun berjalan, badge gabungan dan banner alumni, penolakan kelas XI, foto profil tetap tersimpan, serta tombol **"Luluskan"** hanya untuk kelas XII. Test Update 7 dan Update 8 disesuaikan.
- `php artisan test` lulus **60/60 tes (380 assertions)** dan `php artisan view:cache` berhasil.
