<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>@yield('title', 'Super Admin') - Museum Karya PPLG</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/admin/style.css') }}">
    @stack('styles')
</head>
<body class="bg-[#F5F1E8]">
    @php
        $navActive   = 'flex items-center gap-3 px-4 py-3 rounded-2xl border-[3px] border-black bg-amber-300 text-black font-black shadow-[4px_4px_0px_0px_#000] transition-all hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[6px_6px_0px_0px_#000]';
        $navInactive = 'flex items-center gap-3 px-4 py-3 rounded-2xl border-[3px] border-black bg-white text-black font-bold shadow-[2px_2px_0px_0px_#000] hover:bg-gray-50 hover:translate-x-[-2px] hover:translate-y-[-2px] hover:shadow-[4px_4px_0px_0px_#000] transition-all';
        $navItem = fn($active) => $active ? $navActive : $navInactive;

        // ===== Data menu superadmin (satu sumber untuk sidebar & tab bar mobile) =====
        // 'tabIcon' = nama icon heroicons untuk bottom tab bar (partials/bottom-tabbar)
        $saNav = [
            ['label' => 'Dashboard',         'url' => url('/superadmin/dashboard'),        'active' => Request::is('superadmin/dashboard*'),        'tabIcon' => 'home'],
            ['label' => 'Manajemen Admin',   'url' => url('/superadmin/manajemen-admin'),  'active' => Request::is('superadmin/manajemen-admin*'),  'tabIcon' => 'account-management'],
            ['label' => 'Karya',             'url' => url('/admin/karya'),                 'active' => Request::is('admin/karya*'),                 'tabIcon' => 'photo'],
            ['label' => 'Siswa',             'url' => url('/admin/siswa'),                 'active' => Request::is('admin/siswa*'),                 'tabIcon' => 'users'],
            ['label' => 'Kategori',          'url' => url('/admin/kategori'),              'active' => Request::is('admin/kategori*'),              'tabIcon' => 'tag'],
            ['label' => 'Artikel',           'url' => url('/admin/artikel'),               'active' => Request::is('admin/artikel*'),               'tabIcon' => 'doc'],
            ['label' => 'Kode Unik',         'url' => route('admin.kode-undangan.index'),  'active' => request()->routeIs('admin.kode-undangan.*'), 'tabIcon' => 'key'],
        ];

        // ===== Data tab bar mobile (navbar bawah, maks 5 slot) =====
        $tabMenus  = array_slice($saNav, 0, 4);
        $moreMenus = array_slice($saNav, 4);
        $moreMenus[] = [
            'label'   => 'Logout',
            'url'     => '#',
            'active'  => false,
            'tabIcon' => 'logout',
            'action'  => 'logout',
        ];
    @endphp

    <div class="lg:flex lg:h-screen lg:overflow-hidden">

        {{-- ================= DESKTOP SIDEBAR (lg+) ================= --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-72 lg:h-screen lg:shrink-0 p-5 gap-4">
            <div class="flex items-center gap-3 bg-white border-[3px] border-black rounded-2xl shadow-[4px_4px_0px_0px_#000] p-4 shrink-0">
                <div class="w-11 h-11 rounded-xl border-[3px] border-black bg-violet-400 flex items-center justify-center font-black text-black">SA</div>
                <div>
                    <p class="font-black text-sm leading-tight">Museum Karya SMKN 4</p>
                    <p class="text-xs text-gray-500 font-bold uppercase">Super Admin</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto space-y-3">
                @foreach ($saNav as $m)
                    <a href="{{ $m['url'] }}" @if ($m['active']) aria-current="page" @endif class="{{ $navItem($m['active']) }}"><span>{{ $m['label'] }}</span></a>
                @endforeach
            </nav>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
            <button type="button" onclick="openLogoutModal()"
                class="shrink-0 w-full px-4 py-3 bg-red-400 text-white border-[3px] border-black rounded-2xl shadow-[4px_4px_0px_0px_#000] font-black uppercase text-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition cursor-pointer">
                Logout
            </button>
        </aside>

        {{-- ================= MOBILE TOPBAR (<lg). Navigasi memakai tab bar di bawah. ================= --}}
        <div class="lg:hidden sticky top-0 z-30 bg-[#F5F1E8] p-4">
            <div class="flex items-center justify-between gap-3 bg-white border-[3px] border-black rounded-2xl shadow-[4px_4px_0px_0px_#000] px-4 py-3">
                <h1 class="font-black uppercase text-sm text-center flex-1 truncate">@yield('page_title', 'Dashboard')</h1>
                <div class="text-right leading-tight shrink-0">
                    <p class="font-black text-xs">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                    <p class="text-[10px] text-violet-600 font-bold uppercase">Super Admin</p>
                </div>
            </div>
        </div>

        {{-- ================= MAIN CONTENT ================= --}}
        <div class="flex-1 flex flex-col lg:overflow-hidden">
            <header class="hidden lg:flex items-center justify-between px-8 pt-8 pb-2 shrink-0">
                <h1 class="text-2xl font-black text-black uppercase">@yield('page_title', 'Dashboard')</h1>
                <div class="flex items-center gap-4">
                    @yield('header_action')
                    <div class="text-right border-[3px] border-black rounded-xl px-3 py-1.5 bg-violet-200">
                        <p class="font-black text-gray-900 text-sm">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-xs text-violet-700 font-bold uppercase">Super Admin</p>
                    </div>
                </div>
            </header>

            {{-- pb-24 = ruang tab bar mobile --}}
            <div class="flex-1 lg:overflow-y-auto p-4 pb-24 lg:p-8 lg:pt-4 lg:pb-8 relative">
                @yield('content')
            </div>
        </div>
    </div>

    {{-- MODAL LOGOUT --}}
    <div id="logoutModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white border-[3px] border-black rounded-2xl shadow-[8px_8px_0px_0px_#000] max-w-md w-full overflow-hidden">
            <div class="bg-red-300 border-b-[3px] border-black p-5 text-black flex items-center gap-3">
                <div class="p-2 bg-white border-[3px] border-black rounded-xl">
                    <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-black uppercase">Konfirmasi Keluar</h3>
            </div>

            <div class="p-6 text-center">
                <p class="text-gray-800 font-bold leading-relaxed text-base">Yakin mau logout?</p>
            </div>

            <div class="bg-gray-100 border-t-[3px] border-black px-6 py-4 flex gap-3 justify-end">
                <button type="button" onclick="closeLogoutModal()" class="px-5 py-2.5 bg-white text-black font-black uppercase border-[3px] border-black rounded-xl hover:bg-gray-200 transition text-sm cursor-pointer">Batal</button>
                <button type="button" onclick="confirmLogout()" class="px-5 py-2.5 bg-red-400 text-white font-black uppercase border-[3px] border-black rounded-xl hover:bg-red-500 transition text-sm cursor-pointer">Ya, Logout</button>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal() {
            document.getElementById('logoutModal').classList.remove('hidden');
        }
        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
        }
        function confirmLogout() {
            document.getElementById('logout-form').submit();
        }
    </script>

    {{-- Tab bar mobile (navbar bawah) --}}
    @include('partials.bottom-tabbar', [
        'tabMenus'    => $tabMenus,
        'moreMenus'   => $moreMenus,
        'barClass'    => 'bg-[#F5F1E8] border-t-[3px] border-black shadow-[0_-4px_0_0_#000]',
        'sheetClass'  => 'bg-white border-[3px] border-black shadow-[5px_5px_0_0_#000]',
        'activeClass'     => 'bg-amber-300',
        'activeTextClass' => 'text-black',
        'idleClass'       => 'text-gray-700 hover:bg-white/70',
        'borderColor'     => '#000000',
    ])

    @stack('scripts')
</body>
</html>