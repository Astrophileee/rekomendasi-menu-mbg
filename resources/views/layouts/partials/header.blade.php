@php
    $user = Auth::user();
    $roleName = $user?->getRoleNames()->first() ?? null;
@endphp

<header class="bg-[#0f4c81] border-b border-[#0b3961] shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center justify-between gap-4">

            <!-- Kiri: Tombol Menu Mobile & Logo -->
            <div class="flex items-center gap-4">
                <button type="button" onclick="toggleSidebar()"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 border border-white/20 text-white hover:bg-white/20 transition-all shadow-sm backdrop-blur-sm"
                        aria-label="Toggle sidebar">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
            </div>

            <!-- Kanan: Profil Dropdown -->
            <div class="flex items-center gap-3">
                <div class="relative" id="profileDropdown">
                    <button onclick="toggleDropdown()"
                            class="focus:outline-none flex items-center gap-3 p-1.5 pr-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 hover:border-white/30 transition-all shadow-sm backdrop-blur-sm">

                        <!-- Avatar Inisial (Putih) -->
                        <div class="h-9 w-9 rounded-full bg-white text-[#0f4c81] flex items-center justify-center font-extrabold text-xs shadow-sm">
                            {{ strtoupper(substr($user?->name ?? 'A', 0, 2)) }}
                        </div>

                        <!-- Nama & Role -->
                        <div class="hidden sm:flex flex-col text-left">
                            <span class="text-sm font-bold text-white leading-none">{{ $user?->name }}</span>
                            <span class="text-[11px] text-blue-200 font-medium mt-1">{{ ucfirst($roleName ?? 'Staff') }}</span>
                        </div>

                        <i class="fas fa-chevron-down text-[10px] text-blue-200 ml-1"></i>
                    </button>

                    <!-- Menu Dropdown (Tetap Putih agar mudah dibaca) -->
                    <div id="dropdownMenu"
                         class="absolute right-0 mt-3 w-72 bg-white rounded-2xl shadow-xl hidden z-50 overflow-hidden border border-slate-100 origin-top-right transition-all">

                        <!-- Header Dropdown -->
                        <div class="px-5 py-4 bg-slate-50 border-b border-slate-100">
                            <div class="font-extrabold text-base text-slate-800">{{ $user?->name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $user?->email }}</div>
                            @if ($roleName)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 mt-3 text-[11px] font-bold rounded-md bg-blue-50 text-[#0f4c81] border border-blue-100 shadow-sm">
                                    <i class="fa-solid fa-shield-halved opacity-70"></i>
                                    {{ ucfirst($roleName) }}
                                </span>
                            @endif
                        </div>

                        <!-- Body Dropdown -->
                        <div class="p-2">
                            <button onclick="openProfileModal(); toggleDropdown()"
                               class="w-full flex items-center gap-3 px-3 py-2.5 text-sm font-semibold text-slate-600 rounded-xl hover:bg-blue-50 hover:text-[#0f4c81] transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500">
                                    <i class="fas fa-user-cog"></i>
                                </div>
                                Edit Profil
                            </button>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-3 px-3 py-2.5 text-sm font-semibold text-red-600 rounded-xl hover:bg-red-50 hover:text-red-700 transition-colors">
                                    <div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center text-red-500">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </div>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

<script>
    function toggleDropdown() {
        const menu = document.getElementById('dropdownMenu');
        menu?.classList.toggle('hidden');
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (!sidebar || !overlay) return;
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    window.addEventListener('click', function (e) {
        const wrapper = document.getElementById('profileDropdown');
        const menu = document.getElementById('dropdownMenu');
        if (!wrapper?.contains(e.target)) {
            menu?.classList.add('hidden');
        }
    });
</script>
