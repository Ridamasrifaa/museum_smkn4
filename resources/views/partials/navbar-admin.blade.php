{{--
    Partial menu sidebar admin.

    Data menu didefinisikan sekali di layouts/admin.blade.php ($adminNav) lalu
    dipakai untuk:
      1. Sidebar desktop (lg ke atas) — include ini
      2. Tab bar mobile navbar bawah  — partials/bottom-tabbar

    Supaya link & state "active" selalu sinkron di kedua tampilan.
--}}
@foreach ($adminNav as $m)
    <a href="{{ $m['url'] }}"
       @if ($m['active']) aria-current="page" @endif
       class="flex items-center gap-3 px-4 py-2 rounded-xl {{ $m['active'] ? 'nav-link-active' : 'nav-link-idle' }}">
        <span>{{ $m['label'] }}</span>
    </a>
@endforeach
