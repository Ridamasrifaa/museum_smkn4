@extends('layouts.app')

@section('title', 'Semua Karya - Museum Karya SMKN 4 Tasikmalaya')
@section('body_class', 'bg-[#fffdf9] dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 transition-colors duration-300 antialiased flex flex-col min-h-screen')

@push('styles')
    <style>
        .bg-grid-pattern {
            background-image: 
                linear-gradient(to right, rgba(0, 0, 0, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 0, 0, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .dark .bg-grid-pattern {
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .card-hover:hover {
            transform: translate(-3px, -3px);
            box-shadow: 8px 8px 0px 0px #18181b;
        }
        .dark .card-hover:hover {
            box-shadow: 8px 8px 0px 0px #f4f4f5;
        }
        .badge-custom {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 900;
            text-transform: uppercase;
            border-radius: 0.5rem;
            border: 2px solid #18181b;
            box-shadow: 2px 2px 0px 0px #18181b;
        }

        .dark .badge-custom {
            box-shadow: 2px 2px 0px 0px #f4f4f5;
        }

        .iframe-container {
            position: relative;
            width: 100%;
            height: 180px;
            overflow: hidden;
            background: #f4f4f5;
        }

        .card-filtered-out { display: none !important; }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/karya.css') }}">
@endpush

@section('content')
    <section class="w-full pt-8 pb-6 px-4 lg:px-8">
        <div class="mx-auto max-w-7xl border-2 border-zinc-900 dark:border-zinc-100 rounded-3xl bg-sky-400 dark:bg-sky-900 relative overflow-hidden shadow-[4px_4px_0px_0px_#18181b] dark:shadow-[4px_4px_0px_0px_#f4f4f5]">
            <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1600&q=80" 
                 alt="Exhibition Banner" 
                 class="w-full h-44 sm:h-56 lg:h-64 object-cover opacity-20 absolute inset-0">

            <div class="relative z-10 px-6 py-8 sm:p-10 lg:p-12 flex flex-col md:flex-row items-center justify-between gap-6 text-zinc-900 dark:text-white">
                <div class="space-y-2 text-center md:text-left">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black uppercase tracking-tight">SEMUA KARYA SHOWCASE</h1>
                    <p class="text-xs sm:text-sm font-bold text-sky-950 dark:text-sky-100 max-w-xl">
                        Jelajahi kumpulan project digital, aplikasi, web, dan sistem IoT terbaik hasil karya siswa-siswi SMKN 4 Tasikmalaya.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="bg-white dark:bg-zinc-900 border-2 border-zinc-900 dark:border-zinc-100 px-4 py-3 rounded-2xl shadow-[3px_3px_0px_0px_#18181b] dark:shadow-[3px_3px_0px_0px_#f4f4f5] text-center">
                        <span class="block text-xl font-black text-yellow-500 dark:text-yellow-300">{{ count($karyas) }}+</span>
                        <span class="text-[10px] uppercase font-bold tracking-wider">Total Karya</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="karya" class="py-12 flex-grow bg-grid-pattern">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">

            <div class="mb-8">
                <h2 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-zinc-900 dark:text-white">Pilih Template &amp; Karya Siswa</h2>
                <p class="text-xs sm:text-sm font-bold text-zinc-600 dark:text-zinc-400">Jelajahi karya inovatif para kreator — pilih, lihat detail, dan berikan apresiasi.</p>
            </div>

            <div class="bg-white dark:bg-zinc-900 border-2 border-zinc-900 dark:border-zinc-100 rounded-2xl p-4 mb-6 shadow-[4px_4px_0px_0px_#18181b] dark:shadow-[4px_4px_0px_0px_#f4f4f5]">
                <div class="flex flex-col lg:flex-row items-center gap-4">
                    
                    <div class="flex flex-wrap gap-2 w-full lg:w-auto">
                        <button data-filter="all" data-color="bg-yellow-300 text-zinc-900 border-yellow-300" class="filter-pill active px-4 py-2 bg-yellow-300 text-zinc-900 font-black text-xs rounded-xl border-2 border-yellow-300 shadow-[2px_2px_0px_#000] cursor-pointer transition">Semua</button>
                        <button data-filter="pplg" data-color="bg-green-600 text-white border-green-600" class="filter-pill px-4 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white font-black text-xs rounded-xl border-2 border-zinc-900 dark:border-zinc-100 cursor-pointer transition">PPLG</button>
                        <button data-filter="dkv" data-color="bg-orange-500 text-white border-orange-500" class="filter-pill px-4 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white font-black text-xs rounded-xl border-2 border-zinc-900 dark:border-zinc-100 cursor-pointer transition">DKV</button>
                        <button data-filter="toi" data-color="bg-gray-500 text-white border-gray-500" class="filter-pill px-4 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white font-black text-xs rounded-xl border-2 border-zinc-900 dark:border-zinc-100 cursor-pointer transition">TOI</button>
                        <button data-filter="tkj" data-color="bg-blue-600 text-white border-blue-600" class="filter-pill px-4 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white font-black text-xs rounded-xl border-2 border-zinc-900 dark:border-zinc-100 cursor-pointer transition">TKJ</button>
                        <button data-filter="tsm" data-color="bg-red-600 text-white border-red-600" class="filter-pill px-4 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white font-black text-xs rounded-xl border-2 border-zinc-900 dark:border-zinc-100 cursor-pointer transition">TSM</button>
                    </div>

                    <div class="relative flex-grow w-full">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input id="searchInput" type="text" placeholder="Cari judul karya atau nama siswa..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border-2 border-zinc-900 dark:border-zinc-100 bg-zinc-50 dark:bg-zinc-800 text-zinc-900 dark:text-white placeholder-zinc-500 font-bold text-xs focus:outline-none shadow-[2px_2px_0px_#18181b] dark:shadow-[2px_2px_0px_#f4f4f5]" />
                    </div>

                </div>
            </div>

            <p id="resultCounter" class="text-xs font-bold text-zinc-600 dark:text-zinc-400 mb-6"></p>

            <div id="allKaryaGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($karyas as $karya)
                    <div class="karya-card bg-white dark:bg-zinc-900 rounded-3xl overflow-hidden border-2 border-zinc-900 dark:border-zinc-100 shadow-[6px_6px_0px_0px_#18181b] dark:shadow-[6px_6px_0px_0px_#f4f4f5] card-hover transition-all flex flex-col"
                        data-title="{{ $karya->title }}"
                        data-desc="{{ $karya->description }}"
                        data-category="{{ $karya->jurusan ?? '-' }}"
                        data-badge="{{ $karya->jurusan_badge_class }}"
                        data-siswa="{{ $karya->user->name ?? '-' }}"
                        data-id="{{ $karya->user->id ?? '' }}"
                        data-guru="{{ $karya->guru_pengampu ?? '-' }}"
                        data-avatar="{{ isset($karya->user->avatar) && $karya->user->avatar ? (str_starts_with($karya->user->avatar, 'http') ? $karya->user->avatar : (str_starts_with($karya->user->avatar, '/storage') ? asset($karya->user->avatar) : asset('storage/' . $karya->user->avatar))) : '' }}"
                        data-avatar-letter="{{ strtoupper(substr($karya->user->name ?? '-', 0, 1)) }}"
                        data-kelas="{{ $karya->user->kelas_label ?? '-' }}"
                        data-jurusan-siswa="{{ $karya->user->jurusan ?? '-' }}"
                        data-angkatan="{{ $karya->user->angkatan ?? '-' }}"
                        data-dikirim="{{ $karya->created_at ? $karya->created_at->translatedFormat('d F Y') : '-' }}"
                        data-tech="{{ $karya->technology_stack ?? '-' }}"
                        data-live="{{ $karya->live_link ?? '' }}"
                        data-github="{{ $karya->github_link ?? '' }}"
                        data-file-path="{{ $karya->file_path ? asset('storage/' . $karya->file_path) : '' }}">
                        
                        <div class="iframe-container border-b-2 border-zinc-900 dark:border-zinc-100 cursor-pointer" onclick="openModal(this.closest('.karya-card'))">
                            @if ($karya->file_path)
                                <img src="{{ asset('storage/' . $karya->file_path) }}" alt="{{ $karya->title }}" class="w-full h-full object-cover" />
                            @elseif ($karya->live_link)
                                <iframe src="{{ $karya->live_link }}" loading="lazy" class="w-full h-full pointer-events-none border-0"></iframe>
                            @else
                                <div class="flex items-center justify-center h-full text-zinc-400 text-xs font-bold">Tidak ada Preview</div>
                            @endif
                        </div>

                        <div class="p-4 flex flex-col flex-grow">
                            <span class="badge-custom w-fit mb-2 {{ $karya->jurusan_badge_class }}">{{ $karya->jurusan ?? 'Umum' }}</span>
                            <p class="text-[11px] text-zinc-500 font-bold mb-1">Oleh {{ $karya->user->name ?? 'Anonim' }}</p>
                            <h3 class="font-black text-zinc-900 dark:text-white mb-4 text-sm line-clamp-1">{{ $karya->title }}</h3>
                            <div class="mt-auto">
                                <button onclick="openModal(this.closest('.karya-card'))" class="w-full py-2 bg-yellow-300 hover:bg-yellow-400 text-zinc-900 font-black text-xs rounded-xl border-2 border-zinc-900 shadow-[2px_2px_0px_#000] transition-all cursor-pointer">Lihat Detail</button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20">
                        <h3 class="text-xl font-black text-zinc-900 dark:text-white mb-2">Belum ada karya.</h3>
                    </div>
                @endforelse
            </div>

            <div id="emptyState" class="hidden text-center py-20">
                <div class="text-5xl mb-4">📭</div>
                <h3 class="text-xl font-black text-zinc-900 dark:text-white mb-2">Tidak ada karya ditemukan</h3>
            </div>

            <div id="paginationContainer" class="mt-10 flex justify-center items-center w-full"></div>
        </div>
    </section>

    <div id="detailModal" class="hidden fixed inset-0 bg-zinc-950/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-[8px_8px_0px_0px_#18181b] dark:shadow-[8px_8px_0px_0px_#f4f4f5] max-w-xl w-full p-6 border-2 border-zinc-900 dark:border-zinc-100 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center pb-4 border-b-2 border-zinc-200 dark:border-zinc-700">
                <h3 id="modalTitle" class="text-lg font-black text-zinc-900 dark:text-white"></h3>
                <button onclick="closeModal()" class="px-3 py-1 bg-yellow-300 hover:bg-yellow-400 text-zinc-900 rounded-xl border-2 border-zinc-900 font-black cursor-pointer shadow-[2px_2px_0px_#000]">✕</button>
            </div>
            
            <div class="py-4 space-y-4">
                <div id="modalMediaPreview" class="w-full h-56 rounded-2xl overflow-hidden border-2 border-zinc-900 dark:border-zinc-100 bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center"></div>

                <div class="flex gap-2 flex-wrap">
                    <span id="modalCategory" class="badge-custom"></span>
                </div>

                <div>
                    <h4 class="font-black text-xs uppercase text-zinc-500 dark:text-zinc-400 mb-1">Deskripsi</h4>
                    <p id="modalDescription" class="text-xs font-bold text-zinc-800 dark:text-zinc-200 leading-relaxed"></p>
                </div>

                <div class="bg-zinc-100 dark:bg-zinc-800 p-4 rounded-2xl border-2 border-zinc-900 dark:border-zinc-100 shadow-[3px_3px_0px_0px_#18181b] dark:shadow-[3px_3px_0px_0px_#f4f4f5]">
                    <div class="flex items-center gap-3">
                        <div id="modalAvatar" class="w-10 h-10 bg-yellow-300 text-zinc-900 border-2 border-zinc-900 rounded-xl flex items-center justify-center font-black text-sm shrink-0 shadow-[2px_2px_0px_#000] overflow-hidden"></div>
                        <div>
                            <div id="modalSiswaContainer"></div>
                            <p id="modalBiodata" class="text-[10px] font-bold text-zinc-600 dark:text-zinc-400"></p>
                            <p id="modalGuru" class="text-[10px] font-bold text-zinc-500 dark:text-zinc-400"></p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-zinc-100 dark:bg-zinc-800 p-3 rounded-xl border-2 border-zinc-900 dark:border-zinc-100">
                        <p class="text-[10px] text-zinc-500 font-black uppercase">Dikirim</p>
                        <p id="modalDikirim" class="font-black text-xs text-zinc-900 dark:text-white"></p>
                    </div>
                    <div class="bg-zinc-100 dark:bg-zinc-800 p-3 rounded-xl border-2 border-zinc-900 dark:border-zinc-100">
                        <p class="text-[10px] text-zinc-500 font-black uppercase">Teknologi</p>
                        <p id="modalTech" class="font-black text-xs text-zinc-900 dark:text-white truncate"></p>
                    </div>
                </div>

                <div id="actionButtonsContainer" class="pt-2 flex flex-wrap gap-2"></div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-900 dark:bg-black text-white text-center py-12 mt-16 border-t-4 border-black dark:border-white">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="pt-4">
                <p class="text-gray-300 font-bold text-sm">&copy; {{ date('Y') }} Museum Karya SMKN 4 Tasikmalaya</p>
                <p class="text-gray-400 text-xs mt-1">
                    Design &amp; Development By 
                    <a href="{{ route('developer') }}" class="text-blue-500 dark:text-blue-400 font-bold underline decoration-2 underline-offset-4 hover:text-blue-600 transition-colors">
                        Team Developer PPLG
                    </a>
                </p>
            </div>
        </div>
    </footer>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const GITHUB_ICON_SVG = '<svg class="w-4 h-4 inline-block -mt-0.5 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .5C5.73.5.5 5.73.5 12.03c0 5.09 3.29 9.4 7.86 10.93.58.11.79-.25.79-.56 0-.28-.01-1.02-.02-2-3.2.7-3.88-1.54-3.88-1.54-.52-1.34-1.28-1.7-1.28-1.7-1.04-.72.08-.7.08-.7 1.15.08 1.76 1.19 1.76 1.19 1.03 1.76 2.7 1.25 3.36.96.1-.75.4-1.25.73-1.54-2.55-.29-5.23-1.28-5.23-5.68 0-1.25.44-2.28 1.18-3.08-.12-.29-.51-1.46.11-3.04 0 0 .97-.31 3.18 1.18a10.9 10.9 0 015.79 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.58.24 2.75.12 3.04.74.8 1.18 1.83 1.18 3.08 0 4.41-2.69 5.38-5.25 5.67.41.36.78 1.06.78 2.14 0 1.55-.01 2.79-.01 3.17 0 .31.21.68.8.56A10.53 10.53 0 0023.5 12.03C23.5 5.73 18.27.5 12 .5z"/></svg>';

        window.openModal = function (card) {
            if (!card) return;
            const d = card.dataset;

            const modalTitle = document.getElementById("modalTitle");
            const modalCategory = document.getElementById("modalCategory");
            const modalDescription = document.getElementById("modalDescription");
            const modalDikirim = document.getElementById("modalDikirim");
            const modalTech = document.getElementById("modalTech");

            if (modalTitle) modalTitle.textContent = d.title || "";
            if (modalCategory) {
                modalCategory.textContent = d.category || "";
                modalCategory.className = "badge-custom " + (d.badge || "bg-yellow-300 text-zinc-900");
            }
            if (modalDescription) modalDescription.textContent = d.desc || "";
            if (modalDikirim) modalDikirim.textContent = d.dikirim || "";
            if (modalTech) modalTech.textContent = d.tech || "";

            // Hanya izinkan URL http/https agar data pengguna tidak bisa
            // disisipkan sebagai "javascript:" atau skema berbahaya lain.
            const safeUrl = function (value) {
                if (!value) return "";
                try {
                    const url = new URL(value, window.location.origin);
                    return (url.protocol === "http:" || url.protocol === "https:") ? url.href : "";
                } catch (e) {
                    return "";
                }
            };

            // Action Buttons
            const actionContainer = document.getElementById("actionButtonsContainer");
            if (actionContainer) {
                actionContainer.replaceChildren();
                let hasButton = false;

                const liveUrl = safeUrl((d.live || "").trim());
                if (liveUrl) {
                    hasButton = true;
                    const liveLink = document.createElement("a");
                    liveLink.href = liveUrl;
                    liveLink.target = "_blank";
                    liveLink.rel = "noopener noreferrer";
                    liveLink.className = "flex-1 py-2.5 bg-yellow-300 hover:bg-yellow-400 text-zinc-900 font-black text-xs rounded-xl border-2 border-zinc-900 shadow-[2px_2px_0px_#000] text-center transition";
                    liveLink.textContent = "Live Demo";
                    actionContainer.append(liveLink);
                }

                const githubUrl = safeUrl((d.github || "").trim());
                if (githubUrl) {
                    hasButton = true;
                    const isPplg = (d.category || "").trim().toUpperCase() === "PPLG";
                    const label = isPplg ? "GitHub" : "Link Lainnya";
                    const repoLink = document.createElement("a");
                    repoLink.href = githubUrl;
                    repoLink.target = "_blank";
                    repoLink.rel = "noopener noreferrer";
                    repoLink.className = "flex-1 py-2.5 bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 font-black text-xs rounded-xl border-2 border-zinc-900 dark:border-zinc-100 shadow-[2px_2px_0px_#000] text-center transition inline-flex items-center justify-center";
                    if (isPplg) {
                        // GITHUB_ICON_SVG adalah konstanta internal, bukan input pengguna.
                        repoLink.insertAdjacentHTML("afterbegin", GITHUB_ICON_SVG);
                    }
                    repoLink.append(document.createTextNode(label));
                    actionContainer.append(repoLink);
                }
                actionContainer.classList.toggle("hidden", !hasButton);
            }

            const mediaPreview = document.getElementById("modalMediaPreview");
            if (mediaPreview) {
                mediaPreview.replaceChildren();
                if (d.filePath) {
                    const img = document.createElement("img");
                    img.src = d.filePath;
                    img.alt = d.title || "";
                    img.className = "w-full h-full object-cover";
                    mediaPreview.append(img);
                } else if (safeUrl((d.live || "").trim())) {
                    const iframe = document.createElement("iframe");
                    iframe.src = safeUrl(d.live.trim());
                    iframe.className = "w-full h-full border-0";
                    iframe.loading = "lazy";
                    mediaPreview.append(iframe);
                } else {
                    const emptyState = document.createElement("span");
                    emptyState.className = "text-xs font-bold text-zinc-400";
                    emptyState.textContent = "Tidak ada preview media";
                    mediaPreview.append(emptyState);
                }
            }

            const modalAvatar = document.getElementById("modalAvatar");
            if (modalAvatar) {
                if (d.avatar && d.avatar.trim() !== "") {
                    modalAvatar.replaceChildren();
                    const img = document.createElement("img");
                    img.src = d.avatar;
                    img.alt = d.siswa || "";
                    img.className = "w-full h-full object-cover";
                    modalAvatar.append(img);
                } else {
                    modalAvatar.textContent = d.avatarLetter || (d.siswa ? d.siswa.charAt(0).toUpperCase() : "U");
                }
            }

            const siswaContainer = document.getElementById("modalSiswaContainer");
            if (siswaContainer) {
                siswaContainer.replaceChildren();
                const hasProfile = d.id && d.id.trim() !== "";
                const siswaEl = document.createElement(hasProfile ? "a" : "p");

                if (hasProfile) {
                    siswaEl.href = "/u/" + encodeURIComponent(d.id.trim());
                    siswaEl.className = "font-black text-xs text-sky-600 dark:text-sky-400 hover:underline";
                } else {
                    siswaEl.className = "font-black text-xs text-zinc-900 dark:text-white";
                }

                siswaEl.textContent = d.siswa || "-";
                siswaContainer.append(siswaEl);
            }

            const modalBiodata = document.getElementById("modalBiodata");
            if (modalBiodata) {
                const parts = [];
                if (d.kelas && d.kelas !== "-") parts.push(d.kelas);
                if (d.jurusanSiswa && d.jurusanSiswa !== "-") parts.push(d.jurusanSiswa);
                if (d.angkatan && d.angkatan !== "-") parts.push("Angkatan " + d.angkatan);
                modalBiodata.textContent = parts.length ? parts.join(" • ") : "-";
            }

            const modalGuru = document.getElementById("modalGuru");
            if (modalGuru) {
                modalGuru.textContent = d.guru && d.guru !== "-" ? "Guru: " + d.guru : "";
            }

            const modal = document.getElementById("detailModal");
            if (modal) modal.classList.remove("hidden");
        };

        window.closeModal = function () {
            const modal = document.getElementById("detailModal");
            if (modal) {
                modal.classList.add("hidden");
                const mediaPreview = document.getElementById("modalMediaPreview");
                if (mediaPreview) mediaPreview.innerHTML = "";
            }
        };

        const modal = document.getElementById("detailModal");
        if (modal) {
            modal.addEventListener("click", function (e) {
                if (e.target === modal) window.closeModal();
            });
        }

        const searchInput = document.getElementById("searchInput");
        const filterPills = document.querySelectorAll(".filter-pill");
        const allCards = Array.from(document.querySelectorAll(".karya-card"));
        const resultCounter = document.getElementById("resultCounter");
        const emptyState = document.getElementById("emptyState");
        const paginationContainer = document.getElementById("paginationContainer");

        let activeCategory = "all";
        let currentPage = 1;
        const itemsPerPage = 12;
        let filteredCards = [];

        function runFilter() {
            const query = (searchInput?.value || "").toLowerCase().trim();

            filteredCards = allCards.filter((card) => {
                const d = card.dataset;
                const haystack = `${d.title} ${d.siswa} ${d.tech} ${d.category} ${d.desc}`.toLowerCase();
                const matchesQuery = query === "" || haystack.includes(query);
                const matchesCategory = activeCategory === "all" || (d.category || "").toLowerCase() === activeCategory.toLowerCase();
                return matchesQuery && matchesCategory;
            });

            currentPage = 1;
            renderPage();
        }

        function renderPage() {
            const totalItems = filteredCards.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage) || 1;

            if (currentPage > totalPages) currentPage = totalPages;

            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;

            allCards.forEach(card => card.classList.add("card-filtered-out"));

            const currentSlice = filteredCards.slice(startIndex, endIndex);
            currentSlice.forEach(card => card.classList.remove("card-filtered-out"));

            if (resultCounter) {
                resultCounter.textContent = totalItems === allCards.length
                    ? `Menampilkan semua ${allCards.length} karya`
                    : `Menampilkan ${currentSlice.length} dari ${totalItems} karya`;
            }

            if (emptyState) {
                emptyState.classList.toggle("hidden", totalItems > 0);
            }

            renderPagination(totalPages);
        }

        function renderPagination(totalPages) {
            if (!paginationContainer) return;
            paginationContainer.innerHTML = "";

            if (totalPages <= 1) return;

            const wrapper = document.createElement("div");
            wrapper.className = "flex items-center justify-center gap-1.5 flex-wrap w-full py-2";

            if (currentPage > 1) {
                const prevBtn = document.createElement("button");
                prevBtn.textContent = "‹";
                prevBtn.className = "w-8 h-8 rounded-lg text-xs font-black border-2 border-zinc-900 dark:border-zinc-100 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white cursor-pointer hover:bg-yellow-300 transition flex items-center justify-center";
                prevBtn.onclick = () => { currentPage--; renderPage(); scrollToTop(); };
                wrapper.appendChild(prevBtn);
            }

            let startPage = Math.max(1, currentPage - 2);
            let endPage = Math.min(totalPages, startPage + 4);
            if (endPage - startPage < 4) {
                startPage = Math.max(1, endPage - 4);
            }

            for (let i = startPage; i <= endPage; i++) {
                const pageBtn = document.createElement("button");
                pageBtn.textContent = i;
                const isActive = i === currentPage;
                pageBtn.className = `w-8 h-8 rounded-lg text-xs font-black border-2 border-zinc-900 dark:border-zinc-100 transition cursor-pointer flex items-center justify-center ${
                    isActive 
                        ? 'bg-yellow-300 text-zinc-900 shadow-[2px_2px_0px_#18181b] dark:shadow-[2px_2px_0px_#f4f4f5]' 
                        : 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white hover:bg-zinc-100 dark:hover:bg-zinc-700'
                }`;
                pageBtn.onclick = () => { currentPage = i; renderPage(); scrollToTop(); };
                wrapper.appendChild(pageBtn);
            }

            if (currentPage < totalPages) {
                const nextBtn = document.createElement("button");
                nextBtn.textContent = "›";
                nextBtn.className = "w-8 h-8 rounded-lg text-xs font-black border-2 border-zinc-900 dark:border-zinc-100 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white cursor-pointer hover:bg-yellow-300 transition flex items-center justify-center";
                nextBtn.onclick = () => { currentPage++; renderPage(); scrollToTop(); };
                wrapper.appendChild(nextBtn);
            }

            paginationContainer.appendChild(wrapper);
        }

        function scrollToTop() {
            const karyaSection = document.getElementById("karya");
            if (karyaSection) {
                karyaSection.scrollIntoView({ behavior: 'smooth' });
            }
        }

        if (searchInput) {
            searchInput.addEventListener("input", runFilter);
        }

        const colorMap = {
            all:   { bg: "#facc15", text: "#18181b", border: "#18181b" },
            pplg:  { bg: "#16a34a", text: "#ffffff", border: "#16a34a" },
            dkv:   { bg: "#f97316", text: "#ffffff", border: "#f97316" },
            toi:   { bg: "#6b7280", text: "#ffffff", border: "#6b7280" },
            tkj:   { bg: "#2563eb", text: "#ffffff", border: "#2563eb" },
            tsm:   { bg: "#dc2626", text: "#ffffff", border: "#dc2626" },
        };

        function resetPill(p) {
            p.style.backgroundColor = "";
            p.style.color = "";
            p.style.borderColor = "";
            p.classList.remove("shadow-[2px_2px_0px_#000]");
            p.classList.add("bg-white", "dark:bg-zinc-800", "text-zinc-900", "dark:text-white", "border-zinc-900", "dark:border-zinc-100");
        }

        function activatePill(p) {
            const c = colorMap[p.dataset.filter] || colorMap.all;
            p.classList.remove("bg-white", "dark:bg-zinc-800", "text-zinc-900", "dark:text-white", "border-zinc-900", "dark:border-zinc-100");
            p.style.backgroundColor = c.bg;
            p.style.color = c.text;
            p.style.borderColor = c.border;
            p.classList.add("shadow-[2px_2px_0px_#000]");
        }

        filterPills.forEach((pill) => {
            pill.addEventListener("click", function () {
                filterPills.forEach(resetPill);
                activatePill(this);
                activeCategory = this.dataset.filter || "all";
                runFilter();
            });
        });

        // Aktifkan tombol pertama (Semua) saat load
        if (filterPills.length) activatePill(filterPills[0]);
        runFilter();
    });
</script>
@endpush