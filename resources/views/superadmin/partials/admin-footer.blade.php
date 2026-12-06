{{--
    Footer daftar admin: jumlah total + pagination (dipakai tabel desktop & kartu mobile).
    Variabel:
      $admins (LengthAwarePaginator) - wajib
      $variant (string) - 'tabel' (default, menempel di kartu tabel) | 'kartu' (kartu terpisah)
--}}
@php
    $variant = $variant ?? 'tabel';
    $isKartu = $variant === 'kartu';
@endphp

<div class="flex flex-col items-center justify-between gap-2 text-sm font-bold text-black
            {{ $isKartu ? 'sa-card p-4' : 'border-t-[3px] border-black bg-gray-50 px-6 py-4' }}
            sm:flex-row">
    <span>Total: <span class="font-black">{{ $admins->total() }}</span> Admin</span>
    <div>{{ $admins->links() }}</div>
</div>
