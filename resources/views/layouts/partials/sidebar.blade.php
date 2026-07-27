@php
    $isActive = fn ($pattern) => request()->routeIs($pattern);
    $linkBase = 'group flex items-center gap-3 px-4 py-2.5 text-sm font-medium rounded-lg transition-colors';
    $linkActive = 'bg-slate-100 text-primary-800 font-semibold ring-1 ring-slate-200 shadow-sm';
    $linkInactive = 'text-slate-600 hover:bg-slate-50 hover:text-slate-900';
    $iconBase = 'h-8 w-8 flex items-center justify-center transition-colors';
    $iconActive = 'text-primary-700';
    $iconInactive = 'text-slate-400 group-hover:text-primary-600';
@endphp

<aside id="sidebar"
    class="fixed z-40 top-0 left-0 w-64 min-h-screen
           bg-white border-r border-slate-200 shadow-sm
           transform -translate-x-full transition-transform duration-300
           lg:translate-x-0 lg:static lg:z-auto">

    <div class="p-5 bg-[#0f4c81] border-b border-slate-200">
        <div class="hidden lg:flex items-center gap-3">
            <!-- Bingkai Putih untuk Logo agar kontras dengan background biru -->
            <div class="flex items-center justify-center w-10 h-10 bg-white rounded-full shadow-sm p-1">
                <img src="{{ asset('logo_mbg2.png') }}" alt="Logo MBG" class="h-full w-full object-contain" />
            </div>
            <div class="flex flex-col">
                <span class="text-white text-base font-extrabold tracking-tight leading-none">SPPG SUKASIRNA</span>
                <span class="text-blue-200 text-[11px] font-medium tracking-wide uppercase mt-0.5">Program Nasional</span>
            </div>
        </div>
    </div>

    {{-- MENU --}}
    <div class="mt-6 px-4 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Menu Utama</div>
    <nav class="mt-2 space-y-1 text-sm text-slate-700 px-3 pb-6">

        {{-- Dashboard (semua role) --}}
        @php($active = $isActive('dashboard'))
        <a href="{{ route('dashboard') }}"
           class="{{ $linkBase }} {{ $active ? $linkActive : $linkInactive }}">
            <span class="{{ $iconBase }} {{ $active ? $iconActive : $iconInactive }}">
                <i class="fas fa-home text-sm"></i>
            </span>
            <span>Dashboard</span>
        </a>

        {{-- ========================= --}}
        {{-- ROLE ADMIN --}}
        {{-- ========================= --}}
        @role('admin')
        <div class="pt-3 pb-1 px-1 text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Manajemen</div>

        @php($active = $isActive('admin.users.*'))
        <a href="{{ route('admin.users.index') }}"
           class="{{ $linkBase }} {{ $active ? $linkActive : $linkInactive }}">
            <span class="{{ $iconBase }} {{ $active ? $iconActive : $iconInactive }}">
                <i class="fa-solid fa-users-gear text-sm"></i>
            </span>
            <span>Kelola User</span>
        </a>
        @endrole

        {{-- ========================= --}}
        {{-- ROLE PENGELOLA BAHAN --}}
        {{-- ========================= --}}
        @role('Pengelola Bahan')
        <div class="pt-3 pb-1 px-1 text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Pengelolaan</div>

        @php($active = $isActive('pengelola-bahan.bahans.*'))
        <a href="{{ route('pengelola-bahan.bahans.index') }}"
           class="{{ $linkBase }} {{ $active ? $linkActive : $linkInactive }}">
            <span class="{{ $iconBase }} {{ $active ? $iconActive : $iconInactive }}">
                <i class="fa-solid fa-boxes-stacked text-sm"></i>
            </span>
            <span>Kelola Bahan</span>
        </a>
        @endrole

        {{-- ========================= --}}
        {{-- ROLE AHLI GIZI --}}
        {{-- ========================= --}}
        @role('ahli gizi')
        <div class="pt-3 pb-1 px-1 text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Rekomendasi</div>

        @php($active = $isActive('ahli-gizi.rekomendasi.*'))
        <a href="{{ route('ahli-gizi.rekomendasi.index') }}"
           class="{{ $linkBase }} {{ $active ? $linkActive : $linkInactive }}">
            <span class="{{ $iconBase }} {{ $active ? $iconActive : $iconInactive }}">
                <i class="fa-solid fa-clipboard-list text-sm"></i>
            </span>
            <span>Rekomendasi Menu</span>
        </a>
        @endrole

        {{-- ========================= --}}
        {{-- ROLE CDP --}}
        {{-- ========================= --}}
        @role('CDP')
        <div class="pt-3 pb-1 px-1 text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Verifikasi</div>

        @php($active = $isActive('cdp.rekomendasi.*'))
        <a href="{{ route('cdp.rekomendasi.index') }}"
           class="{{ $linkBase }} {{ $active ? $linkActive : $linkInactive }}">
            <span class="{{ $iconBase }} {{ $active ? $iconActive : $iconInactive }}">
                <i class="fa-solid fa-clipboard-check text-sm"></i>
            </span>
            <span>Verifikasi Rekomendasi</span>
        </a>

        @php($active = $isActive('cdp.riwayat.*'))
        <a href="{{ route('cdp.riwayat.index') }}"
           class="{{ $linkBase }} {{ $active ? $linkActive : $linkInactive }}">
            <span class="{{ $iconBase }} {{ $active ? $iconActive : $iconInactive }}">
                <i class="fa-solid fa-clock-rotate-left text-sm"></i>
            </span>
            <span>Riwayat Verifikasi</span>
        </a>
        @endrole

        {{-- ========================= --}}
        {{-- ROLE KEPALA SPPG --}}
        {{-- ========================= --}}
        @role('Kepala SPPG')
        <div class="pt-3 pb-1 px-1 text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Approval</div>

        @php($active = $isActive('kepala-sppg.rekomendasi.*'))
        <a href="{{ route('kepala-sppg.rekomendasi.index') }}"
           class="{{ $linkBase }} {{ $active ? $linkActive : $linkInactive }}">
            <span class="{{ $iconBase }} {{ $active ? $iconActive : $iconInactive }}">
                <i class="fa-solid fa-stamp text-sm"></i>
            </span>
            <span>Verifikasi Lanjutan</span>
        </a>
        @endrole

    </nav>
</aside>

