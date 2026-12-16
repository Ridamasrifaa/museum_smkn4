{{--
    TAB BAR MOBILE (navbar bawah) — dipakai layout siswa, admin, dan superadmin.

    Kontrak:
      $tabMenus[]        = ['label' => string, 'url' => string, 'active' => bool, 'tabIcon' => nama-icon]
      $moreMenus[]       = sama, atau ['label' => 'Logout', 'action' => 'logout', 'tabIcon' => 'logout']
      $barClass          = kelas navbar bawah (warna tema masing-masing layout)
      $sheetClass        = kelas panel "Lainnya" yang drop ke atas
      $activeClass       = kelas latar PILLED SLIDING (warna tema)
      $activeTextClass   = kelas teks/icon tab aktif (kontras dgn warna tema)
      $idleClass         = kelas tab tidak aktif (termasuk hover)
      $borderColor       = warna border neo-brutal (default #1e293b)

    Aturan: maksimal 5 slot. Jika total menu > 5, slot ke-5 menjadi tombol
    "Lainnya" yang membuka panel drop ke atas berisi sisa menu + logout.

    Perilaku tab (Ganti navbar mobile):
      - Setiap tab SELALU menampilkan ICON + TEXT di bawah icon (bukan icon-only).
      - Tab aktif ditandai PILLED SLIDING (#tabPill) yang menggeser (slide)
        dengan animasi ke tab yang dipilih, memakai warna tema layout.
      - Tab non-aktif: teks abu + warna hover bulat (rounded).

    Icon: heroicons v2 outline 24 (set icon yang sama sudah dipakai di project), plus icon
    gambar khusus untuk menu tertentu (mis. akun manajemen dari Flaticon).
--}}@php
    // Peta icon bawaan (heroicons v2 outline 24) => path SVG
    $tabIcons = [
        'home'    => 'm2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'user'    => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
        'users'   => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        'photo'   => 'm2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z',
        'tag'     => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z M6 6h.008v.008H6V6Z',
        'doc'     => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z',
        'key'     => 'M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z',
        'cog'     => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'back'    => 'M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18',
        'upload'  => 'M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5',
        'eye'     => 'M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'dots'    => 'M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z',
        'logout'  => 'M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9',
    ];

    // Icon khusus dari Flaticon (bukan heroicons) untuk tab tertentu.
    // Account management icons created by Dewi Sari - Flaticon:
    // https://www.flaticon.com/free-icons/account-management
    $tabIconImages = [
        'account-management' => asset('assets/img/icons/account-management.png'),
    ];

    // Render <svg> lengkap dari nama icon (baca 'tabIcon' — 'icon' di layout dipakai utk sidebar)
    $renderTabIcon = function (array $m, string $class = 'w-5 h-5 shrink-0') use ($tabIcons, $tabIconImages): string {
        $name = $m['tabIcon'] ?? 'dots';

        if (isset($tabIconImages[$name])) {
            // Icon gambar disimpan hitam putih: putih saat tab aktif supaya konsisten dengan icon SVG currentColor.
            $imageClass = $class . ' object-contain' . (!empty($m['active']) ? ' invert' : '');

            return '<img src="' . e($tabIconImages[$name]) . '" alt="" class="' . $imageClass . '" aria-hidden="true">';
        }

        $path = $tabIcons[$name] ?? $tabIcons['dots'];

        return '<svg class="' . $class . '" fill="none" stroke="currentColor" stroke-width="1.5" '
            . 'stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">'
            . '<path d="' . $path . '"/></svg>';
    };

    // ---- Susun slot: maksimal 5 ----
    $primary  = array_values($tabMenus);
    $overflow = array_values($moreMenus ?? []);

    // Jika total muat (<= 5), tampilkan semua sebagai tab langsung.
    if (count($overflow) > 0 && count($primary) + count($overflow) <= 5) {
        $primary  = array_merge($primary, $overflow);
        $overflow = [];
    }

    // Kalau masih kelebihan: 4 tab utama + slot ke-5 = "Lainnya".
    if (count($overflow) > 0) {
        $primary = array_slice($primary, 0, 4);
    }

    $moreIsActive    = in_array(true, array_column($overflow, 'active'), true);
    $activeClass     = $activeClass ?? 'bg-[#818CF8]';
    $activeTextClass = $activeTextClass ?? 'text-white';
    $idleClass       = $idleClass ?? 'text-slate-600 hover:bg-[#F1F5F9]';
    $barClass        = $barClass ?? 'bg-white border-t-[3px] border-[#1e293b]';
    $sheetClass      = $sheetClass ?? 'bg-[#FFFDF9] border-[3px] border-[#1e293b] shadow-[5px_5px_0_0_#1e293b]';
    $borderColor     = $borderColor ?? '#1e293b';

    // Kelas bersama utk tiap tab: icon di atas, text di bawah
    $tabBase = 'relative z-10 flex-1 min-w-0 flex flex-col items-center justify-center gap-1 px-1 py-1.5 rounded-full transition cursor-pointer select-none';
    $tabLabel = 'w-full truncate text-center text-[10px] leading-tight';
@endphp

<nav id="bottomTabbar" aria-label="Navigasi utama" class="lg:hidden fixed inset-x-0 bottom-0 z-40 {{ $barClass }}">
    <div class="relative">
        {{-- ===== Panel "Lainnya": drop ke atas dari tab bar ===== --}}
        @if (count($overflow))
            <div id="tabMoreSheet" role="menu" aria-label="Menu lainnya"
                class="hidden absolute bottom-full right-2 mb-2 w-64 max-h-[60vh] overflow-y-auto {{ $sheetClass }} rounded-2xl p-2 space-y-1">
                @foreach ($overflow as $m)
                    @if (($m['action'] ?? '') === 'logout')
                        <button type="button" role="menuitem" data-tab-more-item onclick="openLogoutModal()"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-extrabold text-left
                                   text-[#BE123C] hover:bg-[#FFE4E6] transition cursor-pointer">
                            {!! $renderTabIcon($m, 'w-5 h-5 shrink-0') !!}
                            <span>{{ $m['label'] }}</span>
                        </button>
                    @else
                        <a href="{{ $m['url'] }}" role="menuitem" data-tab-more-item
                            @if ($m['active']) aria-current="page" @endif
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition
                                   {{ $m['active'] ? $activeClass . ' ' . $activeTextClass . ' font-extrabold' : 'font-bold text-slate-800 hover:bg-white/70' }}">
                            {!! $renderTabIcon($m, 'w-5 h-5 shrink-0') !!}
                            <span>{{ $m['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        {{-- ===== Deretan tab (maksimal 5 slot) + sliding pill ===== --}}
        <div id="tabbarTrack" class="relative flex items-stretch gap-1 px-2 py-2">
            {{-- Sliding pill: indikator tab aktif, digeser pakai JS --}}
            <span id="tabPill" aria-hidden="true"
                class="absolute top-2 bottom-2 left-0 z-0 w-0 rounded-full border-[3px] border-[{{ $borderColor }}]
                       shadow-[3px_3px_0_0_{{ $borderColor }}] pointer-events-none transition-all duration-300 ease-out {{ $activeClass }}"
                style="width:0;"></span>

            @foreach ($primary as $m)
                <a href="{{ $m['url'] }}" data-tab-item
                    @if ($m['active']) data-active aria-current="page" @endif
                    title="{{ $m['label'] }}"
                    class="{{ $tabBase }} {{ $m['active'] ? $activeTextClass . ' font-extrabold' : $idleClass }}">
                    {!! $renderTabIcon($m) !!}
                    <span class="{{ $tabLabel }}">{{ $m['label'] }}</span>
                </a>
            @endforeach

            @if (count($overflow))
                <button type="button" id="tabMoreBtn" data-tab-item data-action="more"
                    @if ($moreIsActive) data-active @endif
                    aria-expanded="false" aria-controls="tabMoreSheet" title="Lainnya"
                    class="{{ $tabBase }} {{ $moreIsActive ? $activeTextClass . ' font-extrabold' : $idleClass }}">
                    {!! $renderTabIcon(['tabIcon' => 'dots']) !!}
                    <span class="{{ $tabLabel }}">Lainnya</span>
                </button>
            @endif
        </div>
    </div>
</nav>

<script>
    (function () {
        const pill = document.getElementById('tabPill');
        const track = document.getElementById('tabbarTrack');
        const btn = document.getElementById('tabMoreBtn');
        const sheet = document.getElementById('tabMoreSheet');

        // ===== Sliding pill: posisikan di bawah tab aktif =====
        const activeTab = track ? track.querySelector('[data-tab-item][data-active]') : null;

        function placePill(el, animate) {
            if (!pill || !track || !el) return;
            const tr = track.getBoundingClientRect();
            const r = el.getBoundingClientRect();
            if (!animate) {
                pill.style.transition = 'none';
                pill.style.visibility = 'visible';
            }
            pill.style.left = (r.left - tr.left) + 'px';
            pill.style.width = r.width + 'px';
            if (!animate) {
                void pill.offsetWidth; // paksa reflow supaya posisi awal tidak ikut dianimasikan
                pill.style.transition = '';
            }
        }

        if (pill && track) {
            placePill(activeTab, false);
            window.addEventListener('load', function () { placePill(activeTab, false); });
            window.addEventListener('resize', function () { placePill(activeTab, false); });

            // Klik tab lain: geser pill dulu, baru pindah halaman (efek sliding)
            track.querySelectorAll('[data-tab-item][href]').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    if (el === activeTab) return;         // tab aktif: tidak perlu slide
                    const href = el.getAttribute('href');
                    if (!href || href === '#') return;
                    e.preventDefault();
                    placePill(el, true);
                    setTimeout(function () { window.location.href = href; }, 220);
                });
            });
        }

        // ===== Panel "Lainnya" (drop ke atas) =====
        if (btn && sheet) {
            function setSheet(open) {
                sheet.classList.toggle('hidden', !open);
                btn.setAttribute('aria-expanded', String(open));
            }

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                setSheet(sheet.classList.contains('hidden'));
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('#tabMoreSheet') && !e.target.closest('#tabMoreBtn')) setSheet(false);
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setSheet(false);
            });

            window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) {
                if (e.matches) setSheet(false);
            });
        }
    })();
</script>
