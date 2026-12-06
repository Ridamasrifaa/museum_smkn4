{{--
    Tombol aksi Edit & Hapus untuk satu admin (dipakai tabel desktop & kartu mobile).
    Variabel:
      $admin   (User)  - wajib
      $variant (string) - 'tabel' (default) | 'kartu'
--}}
@php
    $variant = $variant ?? 'tabel';
    $isKartu = $variant === 'kartu';

    // id form hapus harus unik: tabel desktop & kartu mobile dirender bersamaan
    $formId = $isKartu ? 'deleteForm-mobile-' . $admin->id : 'deleteForm-' . $admin->id;
    $grow   = $isKartu ? 'flex-1' : '';
@endphp

<div class="flex gap-2 {{ $isKartu ? '' : 'justify-center' }}">
    <button type="button"
            data-action="edit"
            data-id="{{ $admin->id }}"
            data-username="{{ $admin->name }}"
            data-email="{{ $admin->email }}"
            data-role="{{ $admin->role }}"
            data-jurusan="{{ $admin->jurusan }}"
            class="sa-btn sa-btn-sm {{ $grow }} bg-violet-200 text-black hover:bg-violet-300">
        Edit
    </button>

    <form id="{{ $formId }}" action="{{ url('/superadmin/manajemen-admin/' . $admin->id) }}" method="POST" class="{{ $grow }}">
        @csrf
        @method('DELETE')
        <button type="button"
                data-action="delete"
                data-id="{{ $admin->id }}"
                data-username="{{ $admin->name }}"
                class="sa-btn sa-btn-sm {{ $isKartu ? 'w-full' : '' }} bg-red-200 text-black hover:bg-red-300">
            Hapus
        </button>
    </form>
</div>
