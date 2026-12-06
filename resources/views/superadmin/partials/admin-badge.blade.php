{{--
    Badge role / jurusan satu admin (dipakai tabel desktop & kartu mobile).
    Variabel:
      $admin  (User)  - wajib
      $shrink (bool)  - opsional, default false (pakai true di kartu mobile)
--}}
@php
    // Badge warna semantik ala Bootstrap, berdasarkan kolom jurusan asli admin
    $badgeMap = [
        'PPLG' => ['label' => 'PPLG', 'class' => 'bg-[#198754] text-white'], // success
        'TKJ'  => ['label' => 'TKJ',  'class' => 'bg-[#0d6efd] text-white'], // primary
        'TJKT' => ['label' => 'TKJ',  'class' => 'bg-[#0d6efd] text-white'], // primary (alias)
        'DKV'  => ['label' => 'DKV',  'class' => 'bg-[#ffc107] text-black'], // warning
        'TOI'  => ['label' => 'TOI',  'class' => 'bg-[#6c757d] text-white'], // secondary
        'TSM'  => ['label' => 'TSM',  'class' => 'bg-[#dc3545] text-white'], // danger
    ];

    $isSuper = (int) ($admin->role ?? 1) === 0;
    $jb      = $isSuper ? null : ($badgeMap[strtoupper(trim($admin->jurusan ?? ''))] ?? null);

    $badgeClass = $isSuper ? 'bg-black text-white' : ($jb['class'] ?? 'bg-gray-300 text-black');
    $badgeLabel = $isSuper ? 'Super Admin'        : ($jb['label'] ?? 'Admin');
@endphp

<span class="sa-badge {{ $badgeClass }} {{ ($shrink ?? false) ? 'shrink-0' : '' }}">{{ $badgeLabel }}</span>
