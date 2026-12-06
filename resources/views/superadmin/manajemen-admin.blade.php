@extends('layouts.superadmin')

@section('title', 'Manajemen Admin')
@section('page_title', 'Manajemen Akun Admin')

@push('styles')
<style>
    /* ===== Komponen halaman Manajemen Admin (neo-brutalist) =====
       Satu sumber gaya untuk kartu, tombol, input, badge, dan sel tabel
       supaya tidak ada lagi beda border / radius / shadow antar elemen. */

    .sa-card {
        background: #fff;
        border: 3px solid #000;
        border-radius: 1rem;              /* rounded-2xl */
        box-shadow: 6px 6px 0 #000;
    }
    .sa-card--modal { box-shadow: 8px 8px 0 #000; }

    .sa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .625rem 1.25rem;         /* py-2.5 px-5 */
        border: 3px solid #000;
        border-radius: .75rem;            /* rounded-xl */
        font-size: .875rem;               /* text-sm */
        font-weight: 900;
        line-height: 1.2;
        text-transform: uppercase;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 4px 4px 0 #000;
        cursor: pointer;
        transition: transform .1s ease, box-shadow .1s ease;
    }
    .sa-btn:hover  { transform: translate(2px, 2px); box-shadow: 0 0 0 #000; }
    .sa-btn:active { transform: translate(4px, 4px); box-shadow: 0 0 0 #000; }
    .sa-btn:focus-visible { outline: 3px solid #000; outline-offset: 2px; }
    .sa-btn[disabled] { opacity: .6; cursor: not-allowed; transform: none; box-shadow: 4px 4px 0 #000; }

    /* Tombol kecil: aksi Edit / Hapus di tabel & kartu */
    .sa-btn-sm {
        padding: .375rem .75rem;          /* py-1.5 px-3 */
        border-width: 2px;
        border-radius: .5rem;             /* rounded-lg */
        font-size: .75rem;                /* text-xs */
        box-shadow: 2px 2px 0 #000;
    }
    .sa-btn-sm:hover  { transform: translate(1px, 1px); box-shadow: 0 0 0 #000; }
    .sa-btn-sm:active { transform: translate(2px, 2px); box-shadow: 0 0 0 #000; }

    .sa-input {
        width: 100%;
        padding: .625rem 1rem;            /* py-2.5 px-4 */
        border: 2px solid #000;
        border-radius: .75rem;            /* rounded-xl */
        background: #fff;
        font-size: .875rem;
        font-weight: 600;
    }
    .sa-input::placeholder { color: #6b7280; font-weight: 600; }
    .sa-input:focus { outline: none; box-shadow: 0 0 0 3px #000; }

    .sa-badge {
        display: inline-block;
        padding: .25rem .5rem;            /* py-1 px-2 */
        border: 2px solid #000;
        border-radius: .5rem;             /* rounded-lg */
        font-size: .75rem;
        font-weight: 900;
        line-height: 1.25;
    }

    .sa-th {
        padding: .75rem 1.5rem;           /* py-3 px-6 */
        font-size: .75rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .05em;
    }
    .sa-td {
        padding: 1rem 1.5rem;             /* py-4 px-6 */
        font-size: .875rem;               /* text-sm */
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
    {{-- ================= LOADING ================= --}}
    <div id="loading-content" class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-[#F5F1E8] transition-opacity duration-300 ease-out">
        <div class="flex items-center gap-3 rounded-2xl border-[3px] border-black bg-white px-6 py-3 shadow-[4px_4px_0px_0px_#000]">
            <div class="h-5 w-5 animate-spin rounded-full border-4 border-black border-t-transparent"></div>
            <p class="text-sm font-black uppercase tracking-wide text-black">Memuat data...</p>
        </div>
    </div>

    {{-- ================= HEADER ================= --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-black uppercase text-black">Daftar Akun Admin</h2>
            <p class="text-xs font-bold text-gray-500">Kelola akun Super Admin &amp; Admin beserta jurusannya.</p>
        </div>
        <button type="button" onclick="openCreateModal()" class="sa-btn bg-green-300 text-black">
            <span class="text-base leading-none">+</span> Tambah Admin
        </button>
    </div>

    {{-- ================= PENCARIAN ================= --}}
    <div class="sa-card mb-6 p-4">
        <h2 class="mb-3 text-sm font-black uppercase text-black">Cari Admin</h2>
        <form method="GET" class="flex flex-col gap-3 sm:flex-row">
            <input id="searchInput" name="search" value="{{ request('search') }}"
                   placeholder="Cari username atau email..." aria-label="Cari admin"
                   class="sa-input sm:min-w-0 sm:flex-1">
            <div class="flex gap-3">
                <button type="submit" class="sa-btn flex-1 bg-amber-300 text-black sm:flex-none">Cari</button>
                <a href="{{ url('/superadmin/manajemen-admin') }}" class="sa-btn flex-1 bg-gray-200 text-black sm:flex-none">Reset</a>
            </div>
        </form>
    </div>

    {{-- ================= CATATAN ROLE ================= --}}
    <div class="mb-6 rounded-2xl border-[3px] border-black bg-amber-100 px-6 py-4 text-sm font-bold text-black shadow-[6px_6px_0px_0px_#000]">
        <p class="mb-1 text-xs font-black uppercase tracking-wide">Catatan Untuk Role</p>
        <p>Role 0 = Super Admin &nbsp;|&nbsp; Role 1 = Admin Biasa</p>
    </div>

    {{-- ================= DESKTOP TABLE (md+) ================= --}}
    <div class="sa-card mb-6 hidden overflow-hidden md:block">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-black text-white">
                    <tr>
                        <th class="sa-th w-16 text-left">No</th>
                        <th class="sa-th text-left">Username</th>
                        <th class="sa-th text-left">Email</th>
                        <th class="sa-th text-left">Role / Jurusan</th>
                        <th class="sa-th w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                        <tr class="border-t-2 border-black hover:bg-gray-50">
                            <td class="sa-td font-bold text-black">
                                {{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}
                            </td>
                            <td class="sa-td font-black text-black">{{ $admin->name }}</td>
                            <td class="sa-td text-gray-700">{{ $admin->email }}</td>
                            <td class="sa-td">
                                @include('superadmin.partials.admin-badge', ['admin' => $admin])
                            </td>
                            <td class="sa-td text-center">
                                @include('superadmin.partials.admin-aksi', ['admin' => $admin, 'variant' => 'tabel'])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="sa-td text-center font-bold text-gray-500">Belum ada admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('superadmin.partials.admin-footer', ['admins' => $admins, 'variant' => 'tabel'])
    </div>

    {{-- ================= MOBILE CARDS (<md) — 1 admin per card ================= --}}
    <div class="space-y-3 md:hidden">
        @forelse($admins as $admin)
            <div class="sa-card p-4">
                <div class="mb-3 flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase text-gray-500">
                            No {{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}
                        </p>
                        <p class="truncate text-base font-black text-black">{{ $admin->name }}</p>
                    </div>
                    @include('superadmin.partials.admin-badge', ['admin' => $admin, 'shrink' => true])
                </div>

                <p class="text-[10px] font-bold uppercase text-gray-500">Email</p>
                <p class="mb-4 break-all text-sm font-medium text-gray-800">{{ $admin->email }}</p>

                @include('superadmin.partials.admin-aksi', ['admin' => $admin, 'variant' => 'kartu'])
            </div>
        @empty
            <div class="sa-card p-6 text-center text-sm font-bold text-gray-500">
                Belum ada admin.
            </div>
        @endforelse

        @include('superadmin.partials.admin-footer', ['admins' => $admins, 'variant' => 'kartu'])
    </div>

    {{-- ================= MODAL ADMIN (CREATE / EDIT) ================= --}}
    <div id="adminModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="sa-card sa-card--modal w-full max-w-md overflow-hidden">
            <div class="flex items-center justify-between border-b-[3px] border-black bg-violet-300 px-6 py-4">
                <h3 id="modalTitle" class="text-lg font-black uppercase text-black">Tambah Admin Baru</h3>
                <button type="button" onclick="closeModal()" aria-label="Tutup"
                        class="sa-btn sa-btn-sm bg-white text-black">✕</button>
            </div>

            <form id="adminForm" method="POST" action="{{ url('/superadmin/manajemen-admin') }}">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" id="adminId">

                <div class="space-y-4 p-6">
                    <div>
                        <label for="username" class="mb-1 block text-sm font-black uppercase text-black">Username</label>
                        <input type="text" name="name" id="username" placeholder="Masukkan username"
                               class="sa-input" required>
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-sm font-black uppercase text-black">Email</label>
                        <input type="email" name="email" id="email" placeholder="Masukkan email"
                               class="sa-input" required>
                    </div>

                    <div>
                        <label for="role" class="mb-1 block text-sm font-black uppercase text-black">Role</label>
                        <select name="role" id="role" class="sa-input" required>
                            <option value="1">Admin Biasa</option>
                            <option value="0">Super Admin</option>
                        </select>
                    </div>

                    <div id="jurusanGroup">
                        <label for="jurusan" class="mb-1 block text-sm font-black uppercase text-black">Jurusan</label>
                        <select name="jurusan" id="jurusan" class="sa-input">
                            <option value="">Pilih jurusan</option>
                            <option value="PPLG">PPLG</option>
                            <option value="TKJ">TKJ</option>
                            <option value="DKV">DKV</option>
                            <option value="TOI">TOI</option>
                            <option value="TSM">TSM</option>
                        </select>
                    </div>

                    <div id="passwordGroup">
                        <label for="password" class="mb-1 block text-sm font-black uppercase text-black">Password</label>
                        <input type="password" name="password" id="password" placeholder="Masukkan password" class="sa-input">
                        <p id="passwordHelp" class="mt-1 hidden text-xs font-bold text-gray-500">*Kosongkan password jika tidak ingin mengubahnya.</p>
                    </div>
                </div>

                <div class="flex gap-3 border-t-[3px] border-black bg-gray-50 px-6 py-4">
                    <button type="button" onclick="closeModal()" class="sa-btn flex-1 bg-white text-black">Batal</button>
                    <button type="submit" class="sa-btn flex-1 bg-violet-400 text-black">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= MODAL KONFIRMASI HAPUS ================= --}}
    <div id="deleteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="sa-card sa-card--modal w-full max-w-sm overflow-hidden">
            <div class="flex items-center justify-between border-b-[3px] border-black bg-red-300 px-6 py-4">
                <h3 class="text-lg font-black uppercase text-black">Hapus Admin?</h3>
                <button type="button" onclick="closeDeleteModal()" aria-label="Tutup"
                        class="sa-btn sa-btn-sm bg-white text-black">✕</button>
            </div>

            <div class="p-6 text-center">
                <p class="text-sm font-bold text-gray-800">
                    Yakin ingin menghapus admin
                    <span id="deleteAdminUsername" class="font-black text-black"></span>?
                    Tindakan ini tidak bisa dibatalkan.
                </p>
            </div>

            <div class="flex gap-3 border-t-[3px] border-black bg-gray-50 px-6 py-4">
                <button type="button" onclick="closeDeleteModal()" class="sa-btn flex-1 bg-white text-black">Batal</button>
                <button type="button" onclick="confirmDelete()" class="sa-btn flex-1 bg-red-400 text-white">Hapus</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/superadmin/manajemen-admin.js') }}"></script>
@endpush
