@extends('layouts.siswa')

@section('title', 'Hak Cipta & Hukum Karya')
@section('page_title', 'Hak Cipta & Hukum Karya')

@section('content')
    @php
        // Ringkasan pasal/ayat dari teks resmi UU Republik Indonesia.
        // Sumber utama: UU RI No. 28 Tahun 2014 tentang Hak Cipta.
        $sections = [
            [
                'no' => '01',
                'title' => 'Karya Kamu Dilindungi Sejak Hari Pertama',
                'note' => 'Kamu tidak perlu menunggu karya selesai atau dipublikasikan untuk memilikinya.',
                'tone' => 'bg-[#E0E7FF]',
                'items' => [
                    ['ref' => 'UU 28/2014 · Pasal 1 angka 1', 'text' => 'Hak Cipta adalah hak eksklusif pencipta yang timbul secara otomatis berdasarkan prinsip deklaratif setelah ciptaan diwujudkan dalam bentuk nyata. Jadi, begitu kode atau desain kamu nyata, hak itu sudah melekat.'],
                    ['ref' => 'UU 28/2014 · Pasal 1 angka 9', 'text' => 'Program Komputer adalah seperangkat instruksi yang diekspresikan dalam bahasa, kode, skema, atau bentuk apa pun agar komputer melakukan fungsi tertentu. Artinya, source code project kamu termasuk karya yang dilindungi.'],
                    ['ref' => 'UU 28/2014 · Pasal 40 ayat (1) huruf s', 'text' => 'Program komputer masuk dalam daftar ciptaan yang dilindungi di bidang ilmu pengetahuan, seni, dan sastra.'],
                    ['ref' => 'UU 28/2014 · Pasal 40 ayat (3)', 'text' => 'Pelindungan juga berlaku untuk ciptaan yang belum atau tidak diumumkan, asalkan sudah diwujudkan dalam bentuk nyata yang memungkinkan digandakan.'],
                    ['ref' => 'UU 28/2014 · Pasal 1 angka 2', 'text' => 'Pencipta adalah orang atau beberapa orang yang menghasilkan ciptaan yang bersifat khas dan pribadi. Di museum ini, penciptanya adalah kamu atau tim kamu.'],
                    ['ref' => 'UU 28/2014 · Pasal 1 angka 3', 'text' => 'Ciptaan adalah hasil karya di bidang ilmu pengetahuan, seni, dan sastra yang diekspresikan dalam bentuk nyata. Kode, desain, dan dokumentasi project kamu adalah wujud ciptaan itu.'],
                ],
            ],
            [
                'no' => '02',
                'title' => 'Yang TIDAK Bisa Dihaki Ciptakan',
                'note' => 'Yang dilindungi adalah ekspresi karya, bukan sekadar ide, data, atau fungsinya.',
                'tone' => 'bg-[#FDE68A]',
                'items' => [
                    ['ref' => 'UU 28/2014 · Pasal 41 huruf a', 'text' => 'Hasil karya yang belum diwujudkan dalam bentuk nyata tidak dilindungi Hak Cipta. Rencana project di kepala kamu belum berhak cipta sampai ditulis atau dibuat.'],
                    ['ref' => 'UU 28/2014 · Pasal 41 huruf b', 'text' => 'Setiap ide, prosedur, sistem, metode, konsep, prinsip, temuan, atau data tidak dilindungi Hak Cipta, walaupun sudah diungkapkan, digambarkan, atau dijelaskan dalam sebuah ciptaan.'],
                    ['ref' => 'UU 28/2014 · Pasal 41 huruf c', 'text' => 'Alat, benda, atau produk yang dibuat hanya untuk menyelesaikan masalah teknis atau bentuknya hanya ditujukan untuk kebutuhan fungsional tidak mendapat Hak Cipta.'],
                    ['ref' => 'UU 28/2014 · Pasal 42 huruf a dan b', 'text' => 'Tidak ada Hak Cipta atas hasil rapat terbuka lembaga negara dan peraturan perundang-undangan.'],
                    ['ref' => 'UU 28/2014 · Pasal 42 huruf c dan d', 'text' => 'Tidak ada Hak Cipta atas pidato kenegaraan atau pidato pejabat pemerintah, serta putusan pengadilan atau penetapan hakim.'],
                    ['ref' => 'UU 28/2014 · Pasal 42 huruf e', 'text' => 'Tidak ada Hak Cipta atas kitab suci atau simbol keagamaan.'],
                ],
            ],
            [
                'no' => '03',
                'title' => 'Batas Memakai Karya Orang Lain',
                'note' => 'Boleh belajar dari karya orang lain, tapi tetap cantumkan sumber dan jangan klaim sebagai karyamu.',
                'tone' => 'bg-[#BAE6FD]',
                'items' => [
                    ['ref' => 'UU 28/2014 · Pasal 5 ayat (1)', 'text' => 'Hak moral melekat abadi pada pencipta: mencantumkan atau tidak mencantumkan nama, memakai alias, mengubah ciptaan, mengubah judul, dan mempertahankan hak jika karyanya distorti, dimutilasi, atau dimodifikasi secara merugikan.'],
                    ['ref' => 'UU 28/2014 · Pasal 7 ayat (3)', 'text' => 'Informasi manajemen Hak Cipta dan informasi elektronik Hak Cipta dilarang dihilangkan, diubah, atau dirusak. Jadi, jangan menghapus nama pencipta asli dari karya yang kamu pakai.'],
                    ['ref' => 'UU 28/2014 · Pasal 44 ayat (1) huruf a', 'text' => 'Penggunaan, pengambilan, penggandaan, dan/atau pengubahan ciptaan secara substansial tidak dianggap pelanggaran jika sumbernya disebutkan secara lengkap untuk keperluan pendidikan, penelitian, penulisan karya ilmiah, penyusunan laporan, penulisan kritik, atau tinjauan suatu masalah, dengan tidak merugikan kepentingan yang wajar dari Pencipta atau Pemegang Hak Cipta.'],
                ],
            ],
            [
                'no' => '04',
                'title' => 'Berapa Lama Karya Dilindungi?',
                'note' => 'Masa berlaku berbeda untuk karya tulis dan karya digital seperti program komputer.',
                'tone' => 'bg-[#BBF7D0]',
                'items' => [
                    ['ref' => 'UU 28/2014 · Pasal 58 ayat (1)', 'text' => 'Buku, karya tulis, ceramah, alat peraga, lagu/musik, drama, seni rupa, arsitektur, peta, dan batik dilindungi selama hidup pencipta dan 70 tahun setelahnya, terhitung 1 Januari tahun berikutnya.'],
                    ['ref' => 'UU 28/2014 · Pasal 58 ayat (3)', 'text' => 'Jika ciptaan tersebut dimiliki atau dipegang badan hukum, pelindungannya berlaku 50 tahun sejak pertama kali diumumkan.'],
                    ['ref' => 'UU 28/2014 · Pasal 59 ayat (1) huruf e', 'text' => 'Karya fotografi, potret, sinematografi, permainan video, dan Program Komputer dilindungi selama 50 tahun sejak pertama kali dilakukan pengumuman.'],
                    ['ref' => 'UU 28/2014 · Pasal 59 ayat (2)', 'text' => 'Karya seni terapan dilindungi selama 25 tahun sejak pertama kali diumumkan.'],
                ],
            ],
            [
                'no' => '05',
                'title' => 'Etika Karya & Konsekuensinya',
                'note' => 'Fokusnya adalah karya kamu: jangan plagiat, jangan hapus atribusi, dan jangan memakai karya orang lain sembarangan.',
                'tone' => 'bg-[#FDA4AF]',
                'items' => [
                    ['ref' => 'UU 28/2014 · Pasal 7 ayat (3)', 'text' => 'Informasi pencipta dan informasi Hak Cipta pada karya tidak boleh dihilangkan, diubah, atau dirusak.'],
                    ['ref' => 'UU 28/2014 · Pasal 41 huruf b', 'text' => 'Ide, metode, dan data memang tidak dilindungi Hak Cipta, tetapi ekspresi karya hasil tulisan atau kode kamu dilindungi. Karena itu, jangan menyalin ekspresi karya orang lain dan mengakunya sebagai karyamu.'],
                    ['ref' => 'UU ITE · Pasal 27 ayat (3)', 'text' => 'UU RI No. 11 Tahun 2008 sebagaimana telah diubah dengan UU RI No. 19 Tahun 2016: konten karya yang memuat penghinaan atau pencemaran nama baik dilarang disebarkan.'],
                    ['ref' => 'UU ITE · Pasal 28 ayat (2)', 'text' => 'Karya yang menyebarkan informasi kebencian atau permusuhan berdasarkan suku, agama, ras, dan antargolongan (SARA) dilarang.'],
                    ['ref' => 'UU ITE · Pasal 30 ayat (1)', 'text' => 'Mengakses komputer atau sistem elektronik milik orang lain tanpa hak tidak diperbolehkan, termasuk saat mengerjakan project.'],
                    ['ref' => 'UU ITE · Pasal 32 ayat (1)', 'text' => 'Mengubah, menambah, mengurangi, merusak, menghilangkan, memindahkan, atau menyembunyikan karya/informasi elektronik milik orang lain tanpa hak dilarang.'],
                    ['ref' => 'Konsekuensi di Museum Karya', 'text' => 'Karya yang terindikasi plagiat, tanpa atribusi, atau mengandung konten negatif tidak akan dipasang dan dapat dihapus dari galeri.'],
                ],
            ],
        ];

        $laws = [
            ['name' => 'UU RI No. 28 Tahun 2014', 'topic' => 'Hak Cipta', 'articles' => 'Pasal 1 angka 1, 2, 3 & 9; Pasal 5 ayat (1); Pasal 7 ayat (3); Pasal 40 ayat (1) huruf s & ayat (3); Pasal 41 huruf a-c; Pasal 42 huruf a-e; Pasal 44 ayat (1) huruf a; Pasal 58; Pasal 59', 'url' => 'https://peraturan.bpk.go.id/Details/38690/uu-no-28-tahun-2014'],
            ['name' => 'UU RI No. 11 Tahun 2008', 'topic' => 'Informasi & Transaksi Elektronik (diubah UU RI No. 19 Tahun 2016)', 'articles' => 'Pasal 27 ayat (3); Pasal 28 ayat (2); Pasal 30 ayat (1); Pasal 32 ayat (1)', 'url' => 'https://peraturan.bpk.go.id/Details/37589/uu-no-11-tahun-2008'],
        ];
    @endphp

    <div class="p-4 sm:p-6 md:p-8 w-full flex justify-center items-start">
        <div class="max-w-5xl w-full space-y-6">

            {{-- HEADER --}}
            <section class="bg-white neo-border neo-shadow-lg rounded-2xl p-5 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <span class="inline-block text-xs font-black uppercase tracking-wide px-3 py-1.5 rounded-full text-slate-900 bg-[#FDE68A] neo-border neo-shadow-sm">
                            Panduan Sebelum Kirim Project
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-4 leading-tight">
                            Hak Cipta &amp; Karya: Apa yang Boleh dan Tidak Boleh
                        </h2>
                        <p class="text-sm sm:text-base font-semibold text-slate-700 mt-3 leading-relaxed max-w-3xl">
                            Sebelum mengirim karya ke Museum Karya SMKN 4 Tasikmalaya, pahami bahwa project wajib berupa karya sendiri, apa yang dilindungi, apa yang tidak boleh diklaim sebagai hak cipta, serta batas penggunaan karya orang lain. Ringkasan ini merujuk langsung pada pasal dan ayat dalam Undang-Undang Republik Indonesia.
                        </p>
                    </div>
                    <a href="{{ url('/siswa/upload') }}"
                        class="shrink-0 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#818CF8] text-white text-sm font-extrabold neo-border neo-shadow-sm neo-btn cursor-pointer">
                        Kembali ke Kirim Project
                    </a>
                </div>

                <div class="mt-6 rounded-xl bg-[#F1F5F9] neo-border p-4 sm:p-5">
                    <p class="text-xs sm:text-sm font-bold text-slate-700 leading-relaxed">
                        <span class="font-black text-slate-900">Catatan penting:</span> halaman ini adalah ringkasan edukatif untuk siswa, bukan nasihat hukum. Untuk kepentingan resmi, bacalah teks lengkap peraturan pada tautan resmi di bagian bawah halaman.
                    </p>
                </div>
            </section>

            {{-- WAJIB KARYA SENDIRI --}}
            <section class="bg-[#FDE68A] neo-border neo-shadow-lg rounded-2xl p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="shrink-0 w-11 h-11 flex items-center justify-center rounded-xl bg-white neo-border text-lg font-black text-slate-900">!</span>
                    <div class="space-y-2">
                        <h3 class="text-lg sm:text-xl font-black text-slate-900">Wajib Karya Sendiri</h3>
                        <p class="text-xs sm:text-sm font-bold text-slate-800 leading-relaxed">
                            Museum Karya SMKN 4 Tasikmalaya hanya menampilkan project hasil karya sendiri atau kelompok siswa dari lima jurusan: <span class="font-black">PPLG, TKJ, DKV, TOI, dan TSM</span>. Kode, desain, skema, atau konten yang disalin dari pihak lain tanpa atribusi bukan karya sendiri dan tidak akan dipasang di galeri.
                        </p>
                        <p class="text-xs sm:text-sm font-semibold text-slate-800 leading-relaxed">
                            Dasar hukumnya: <span class="font-black">UU 28/2014 Pasal 1 angka 2</span> — Pencipta adalah orang atau beberapa orang yang secara sendiri-sendiri atau bersama-sama menghasilkan ciptaan yang bersifat khas dan pribadi; dan <span class="font-black">Pasal 5 ayat (1) huruf a dan e</span> — pencipta berhak menentukan pencantuman namanya dan mempertahankan hak atas karyanya.
                        </p>
                    </div>
                </div>
            </section>

            {{-- CHECKLIST CEPAT --}}
            <section class="bg-[#FFFDF9] neo-border neo-shadow rounded-2xl p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="text-lg sm:text-xl font-black text-slate-900">Checklist Cepat Sebelum Upload</h3>
                    <button type="button" id="copyChecklist"
                        class="px-4 py-2.5 rounded-xl bg-[#FDE68A] text-slate-900 text-xs sm:text-sm font-extrabold neo-border neo-shadow-sm neo-btn cursor-pointer">
                        Salin Checklist
                    </button>
                </div>
                <p id="copyStatus" class="text-xs font-bold text-emerald-700 mt-2 h-4" aria-live="polite"></p>

                <ul id="quickChecklist" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3 text-sm font-bold text-slate-700">
                    <li class="flex items-start gap-3 rounded-xl bg-white neo-border p-3"><span class="text-[#4338CA] font-black">01</span> Project dibuat sendiri atau tim kami, bukan hasil copy-paste atau plagiat.</li>
                    <li class="flex items-start gap-3 rounded-xl bg-white neo-border p-3"><span class="text-[#4338CA] font-black">02</span> Aset pihak ketiga (gambar, font, library) punya izin/lisensi jelas.</li>
                    <li class="flex items-start gap-3 rounded-xl bg-white neo-border p-3"><span class="text-[#4338CA] font-black">03</span> Nama pencipta asli dan sumber dicantumkan bila memakai karya orang lain.</li>
                    <li class="flex items-start gap-3 rounded-xl bg-white neo-border p-3"><span class="text-[#4338CA] font-black">04</span> Tidak memakai logo, nama, atau data pribadi orang lain tanpa izin.</li>
                    <li class="flex items-start gap-3 rounded-xl bg-white neo-border p-3"><span class="text-[#4338CA] font-black">05</span> Tidak memuat konten SARA, penghinaan, atau konten negatif lainnya.</li>
                    <li class="flex items-start gap-3 rounded-xl bg-white neo-border p-3"><span class="text-[#4338CA] font-black">06</span> Link project bersifat publik agar bisa diperiksa admin.</li>
                    <li class="flex items-start gap-3 rounded-xl bg-white neo-border p-3"><span class="text-[#4338CA] font-black">07</span> Nama pencipta asli tidak diubah atau dihapus dari karya yang dipakai.</li>
                </ul>
            </section>

            {{-- PENCARIAN & KONTROL --}}
            <section class="bg-white neo-border neo-shadow rounded-2xl p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row gap-3">
                    <label class="flex-1">
                        <span class="block text-xs font-black text-slate-800 mb-2 uppercase tracking-wide">Cari pasal atau kata kunci</span>
                        <input type="search" id="lawSearch" placeholder="Contoh: Pasal 41, program komputer, atribusi..."
                            class="w-full px-4 py-2.5 neo-input rounded-lg outline-none font-semibold bg-white text-sm" />
                    </label>
                    <div class="flex items-end gap-2 sm:gap-3">
                        <button type="button" id="expandAll"
                            class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl bg-[#E0E7FF] text-slate-900 text-xs sm:text-sm font-extrabold neo-border neo-shadow-sm neo-btn cursor-pointer">Buka Semua</button>
                        <button type="button" id="collapseAll"
                            class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl bg-[#F1F5F9] text-slate-900 text-xs sm:text-sm font-extrabold neo-border neo-shadow-sm neo-btn cursor-pointer">Tutup Semua</button>
                    </div>
                </div>
                <p id="searchInfo" class="text-xs font-bold text-slate-500 mt-3" aria-live="polite"></p>
            </section>

            {{-- PASAL-PASAL --}}
            @foreach ($sections as $section)
                <section class="law-card bg-white neo-border neo-shadow-lg rounded-2xl overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b-[3px] border-slate-900 {{ $section['tone'] }}">
                        <div class="flex items-center gap-3">
                            <span class="shrink-0 w-10 h-10 flex items-center justify-center rounded-lg bg-white neo-border text-sm font-black text-slate-900">{{ $section['no'] }}</span>
                            <div>
                                <h3 class="text-base sm:text-lg font-black text-slate-900 leading-tight">{{ $section['title'] }}</h3>
                                <p class="text-xs font-bold text-slate-700 mt-1">{{ $section['note'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 space-y-3">
                        @foreach ($section['items'] as $item)
                            <details class="law-item group rounded-xl border-[3px] border-slate-900 bg-[#FFFDF9] overflow-hidden">
                                <summary class="cursor-pointer list-none flex items-start justify-between gap-3 px-4 py-3 select-none">
                                    <span class="text-xs sm:text-sm font-black text-[#3730A3] leading-relaxed">{{ $item['ref'] }}</span>
                                    <span class="shrink-0 w-7 h-7 flex items-center justify-center rounded-lg bg-[#E0E7FF] neo-border text-sm font-black text-slate-900 group-open:rotate-45 transition-transform">+</span>
                                </summary>
                                <div class="px-4 pb-4 text-xs sm:text-sm font-semibold text-slate-700 leading-relaxed">
                                    {{ $item['text'] }}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endforeach

            {{-- DAFTAR UNDANG-UNDANG --}}
            <section class="bg-white neo-border neo-shadow-lg rounded-2xl overflow-hidden">
                <div class="px-5 sm:px-6 py-4 bg-[#818CF8] border-b-[3px] border-slate-900">
                    <h3 class="text-base sm:text-lg font-black text-white">Daftar Undang-Undang Republik Indonesia Terkait</h3>
                    <p class="text-xs font-bold text-white/90 mt-1">Hanya dasar hukum yang relevan dengan project siswa dari lima jurusan beserta pasal/ayatnya.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-[#F1F5F9] text-slate-900 font-black">
                            <tr>
                                <th class="px-4 py-3 border-b-[3px] border-slate-900 w-1/4">Undang-Undang</th>
                                <th class="px-4 py-3 border-b-[3px] border-slate-900 w-1/4">Materi</th>
                                <th class="px-4 py-3 border-b-[3px] border-slate-900">Pasal / Ayat</th>
                            </tr>
                        </thead>
                        <tbody class="font-semibold text-slate-700 divide-y-2 divide-slate-200">
                            @foreach ($laws as $law)
                                <tr class="align-top hover:bg-[#FFFDF9]">
                                    <td class="px-4 py-3 font-black text-slate-900">
                                        <a href="{{ $law['url'] }}" target="_blank" rel="noopener noreferrer"
                                            class="underline decoration-2 underline-offset-2 hover:text-[#4338CA]">
                                            {{ $law['name'] }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3">{{ $law['topic'] }}</td>
                                    <td class="px-4 py-3">{{ $law['articles'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 sm:px-6 py-4 bg-[#F1F5F9] border-t-[3px] border-slate-900">
                    <p class="text-xs font-bold text-slate-700 leading-relaxed">
                        <span class="font-black text-slate-900">Ingat:</span> Hak Cipta melindungi ekspresi karya. Ide, metode, data, dan fungsi teknis tidak dilindungi Hak Cipta (Pasal 41). Museum Karya hanya menampilkan project siswa PPLG, TKJ, DKV, TOI, dan TSM, jadi panduan ini hanya memakai dua undang-undang yang relevan: UU Hak Cipta dan UU ITE.
                    </p>
                </div>
            </section>

            <div class="pb-4 text-center">
                <a href="{{ url('/siswa/upload') }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#818CF8] text-white text-sm font-extrabold neo-border neo-shadow neo-btn cursor-pointer">
                    Sudah Paham? Kembali Kirim Project
                </a>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .law-card[hidden] { display: none !important; }
        .law-item summary::-webkit-details-marker { display: none; }
        .law-item summary { list-style: none; }
    </style>
@endpush

@push('scripts')
    <script>
        (function () {
            const search = document.getElementById('lawSearch');
            const info = document.getElementById('searchInfo');
            const cards = Array.from(document.querySelectorAll('.law-card'));
            const items = Array.from(document.querySelectorAll('.law-item'));

            function updateInfo(shownCards, shownItems) {
                info.textContent = 'Menampilkan ' + shownCards + ' dari ' + cards.length +
                    ' bagian dan ' + shownItems + ' dari ' + items.length + ' pasal.';
            }

            function applyFilter() {
                const keyword = (search.value || '').trim().toLowerCase();
                let shownCards = 0;
                let shownItems = 0;

                cards.forEach(function (card) {
                    let cardMatches = false;

                    Array.from(card.querySelectorAll('.law-item')).forEach(function (item) {
                        const match = !keyword || item.textContent.toLowerCase().indexOf(keyword) !== -1;
                        item.hidden = !match;
                        if (match) shownItems += 1;
                        if (match) cardMatches = true;
                    });

                    card.hidden = !cardMatches;
                    if (cardMatches) shownCards += 1;
                });

                updateInfo(shownCards, shownItems);
            }

            function setAll(open) {
                items.forEach(function (item) {
                    if (!item.hidden) item.open = open;
                });
            }

            search.addEventListener('input', applyFilter);
            document.getElementById('expandAll').addEventListener('click', function () { setAll(true); });
            document.getElementById('collapseAll').addEventListener('click', function () { setAll(false); });

            document.getElementById('copyChecklist').addEventListener('click', async function () {
                const text = Array.from(document.querySelectorAll('#quickChecklist li'))
                    .map(function (li) { return '- ' + li.textContent.trim(); })
                    .join('\n');
                const status = document.getElementById('copyStatus');

                try {
                    await navigator.clipboard.writeText(text);
                    status.textContent = 'Checklist berhasil disalin.';
                } catch (error) {
                    status.textContent = 'Tidak bisa menyalin otomatis. Silakan pilih teks checklist secara manual.';
                }
            });

            updateInfo(cards.length, items.length);
        })();
    </script>
@endpush
