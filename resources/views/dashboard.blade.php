@extends('layouts.app')

@section('content')
<div class="p-2 md:p-4">

{{-- ========================= ROLE ADMIN ========================= --}}
    @hasrole('admin')
    <div class="space-y-6">
        {{-- Banner Premium --}}
        <div class="relative overflow-hidden rounded-2xl bg-[#0f4c81] p-8 shadow-lg text-white">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-1.5 text-xs font-semibold text-white ring-1 ring-white/30 backdrop-blur-md">
                    <i class="fa-solid fa-shield-halved"></i> Administrator
                </div>
                <h1 class="mt-5 text-3xl md:text-4xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="mt-2 text-sm text-blue-100 font-medium opacity-90"><i class="fa-regular fa-calendar mr-1"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <!-- Dekorasi Ikon Background -->
            <i class="fa-solid fa-server absolute -right-6 -bottom-6 text-9xl text-white opacity-10 rotate-12"></i>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-5">
            @foreach ([
                ['label' => 'Total User', 'val' => $stats['total_users'], 'icon' => 'fa-users', 'color' => 'text-[#0f4c81]', 'bg' => 'bg-blue-50'],
                ['label' => 'Pengelola Bahan', 'val' => $stats['total_pengelola'], 'icon' => 'fa-boxes-stacked', 'color' => 'text-orange-600', 'bg' => 'bg-orange-50'],
                ['label' => 'Ahli Gizi', 'val' => $stats['total_ahli_gizi'], 'icon' => 'fa-apple-whole', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50'],
                ['label' => 'CDP', 'val' => $stats['total_cdp'], 'icon' => 'fa-fire-burner', 'color' => 'text-rose-600', 'bg' => 'bg-rose-50'],
                ['label' => 'Kepala SPPG', 'val' => $stats['total_sppg'], 'icon' => 'fa-stamp', 'color' => 'text-purple-600', 'bg' => 'bg-purple-50'],
            ] as $s)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col gap-4 hover:-translate-y-1 hover:shadow-md transition-all duration-300">
                <!-- Memanggil variabel warna di sini -->
                <div class="h-12 w-12 rounded-xl {{ $s['bg'] }} {{ $s['color'] }} flex items-center justify-center text-xl">
                    <i class="fa-solid {{ $s['icon'] }}"></i>
                </div>
                <div>
                    <div class="text-3xl font-black text-slate-800">{{ $s['val'] }}</div>
                    <div class="text-xs text-slate-500 font-semibold mt-1 uppercase tracking-wide">{{ $s['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Quick access --}}
        <a href="{{ route('admin.users.index') }}"
           class="group flex items-start gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:-translate-y-1 hover:border-[#0f4c81] hover:shadow-md transition-all duration-300">
            <div class="h-14 w-14 shrink-0 rounded-xl bg-blue-50 text-[#0f4c81] flex items-center justify-center text-2xl transition-colors group-hover:bg-[#0f4c81] group-hover:text-white">
                <i class="fa-solid fa-users-gear"></i>
            </div>
            <div>
                <div class="text-lg font-extrabold text-slate-800 group-hover:text-[#0f4c81] transition-colors">Kelola Pengguna Sistem</div>
                <div class="text-sm text-slate-500 mt-1.5 leading-relaxed">Tambah, edit, hapus pengguna dan tetapkan role/jabatan mereka di dalam sistem MBG.</div>
                <div class="mt-4 text-sm font-bold text-[#0f4c81] flex items-center gap-2 group-hover:translate-x-2 transition-transform">
                    Buka Modul <i class="fa-solid fa-arrow-right-long"></i>
                </div>
            </div>
        </a>
    </div>
    @endhasrole

    {{-- ========================= ROLE PENGELOLA BAHAN ========================= --}}
    @hasrole('Pengelola Bahan')
    <div class="space-y-6">
        <div class="relative overflow-hidden rounded-2xl bg-[#0f4c81] p-8 shadow-lg text-white">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-1.5 text-xs font-semibold text-white ring-1 ring-white/30 backdrop-blur-md">
                    <i class="fa-solid fa-boxes-stacked"></i> Pengelola Bahan
                </div>
                <h1 class="mt-5 text-3xl md:text-4xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="mt-2 text-sm text-blue-100 font-medium opacity-90"><i class="fa-regular fa-calendar mr-1"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <i class="fa-solid fa-wheat-awn absolute -right-6 -bottom-6 text-9xl text-white opacity-10 rotate-12"></i>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex items-center gap-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300">
                <div class="h-16 w-16 rounded-2xl bg-blue-50 text-[#0f4c81] flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <div class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Total Bahan Terdaftar</div>
                    <div class="text-4xl font-black text-slate-800 mt-1">{{ $stats['total_bahan'] }}</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-6 flex items-center gap-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full"></div>
                <div class="h-16 w-16 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <div class="text-xs text-red-500 font-semibold uppercase tracking-wide">Bahan Stok Habis</div>
                    <div class="text-4xl font-black text-red-600 mt-1">{{ $stats['stok_habis'] }}</div>
                </div>
            </div>
        </div>

        <a href="{{ route('pengelola-bahan.bahans.index') }}"
           class="group flex items-start gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:-translate-y-1 hover:border-[#0f4c81] hover:shadow-md transition-all duration-300">
            <div class="h-14 w-14 shrink-0 rounded-xl bg-blue-50 text-[#0f4c81] flex items-center justify-center text-2xl transition-colors group-hover:bg-[#0f4c81] group-hover:text-white">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <div class="text-lg font-extrabold text-slate-800 group-hover:text-[#0f4c81] transition-colors">Kelola Data Bahan Baku</div>
                <div class="text-sm text-slate-500 mt-1.5 leading-relaxed">Tambah, edit, dan perbarui ketersediaan stok bahan baku beserta rincian nilai gizinya.</div>
                <div class="mt-4 text-sm font-bold text-[#0f4c81] flex items-center gap-2 group-hover:translate-x-2 transition-transform">
                    Buka Modul <i class="fa-solid fa-arrow-right-long"></i>
                </div>
            </div>
        </a>
    </div>
    @endhasrole

    {{-- ========================= ROLE AHLI GIZI ========================= --}}
    @hasrole('ahli gizi')
    <div class="space-y-6">
        <div class="relative overflow-hidden rounded-2xl bg-[#0f4c81] p-8 shadow-lg text-white">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-1.5 text-xs font-semibold text-white ring-1 ring-white/30 backdrop-blur-md">
                    <i class="fa-solid fa-apple-whole"></i> Ahli Gizi Klinis
                </div>
                <h1 class="mt-5 text-3xl md:text-4xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="mt-2 text-sm text-blue-100 font-medium opacity-90"><i class="fa-regular fa-calendar mr-1"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <i class="fa-solid fa-seedling absolute -right-6 -bottom-6 text-9xl text-white opacity-10 rotate-12"></i>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ([
                ['label'=>'Total Rekomendasi','val'=>$stats['total_rekomendasi'],'icon'=>'fa-clipboard-list', 'color'=>'text-[#0f4c81]', 'bg'=>'bg-blue-50'],
                ['label'=>'Menunggu Verifikasi','val'=>$stats['pending'],'icon'=>'fa-clock', 'color'=>'text-amber-600', 'bg'=>'bg-amber-50'],
                ['label'=>'Disetujui Final','val'=>$stats['disetujui'],'icon'=>'fa-circle-check', 'color'=>'text-emerald-600', 'bg'=>'bg-emerald-50'],
                ['label'=>'Ditolak','val'=>$stats['ditolak'],'icon'=>'fa-circle-xmark', 'color'=>'text-red-600', 'bg'=>'bg-red-50'],
            ] as $s)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col gap-4 hover:-translate-y-1 hover:shadow-md transition-all duration-300">
                <div class="h-12 w-12 rounded-xl {{ $s['bg'] }} {{ $s['color'] }} flex items-center justify-center text-xl">
                    <i class="fa-solid {{ $s['icon'] }}"></i>
                </div>
                <div>
                    <div class="text-3xl font-black text-slate-800">{{ $s['val'] }}</div>
                    <div class="text-xs text-slate-500 font-semibold mt-1 uppercase tracking-wide">{{ $s['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <a href="{{ route('ahli-gizi.rekomendasi.index') }}"
           class="group flex items-start gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:-translate-y-1 hover:border-[#0f4c81] hover:shadow-md transition-all duration-300">
            <div class="h-14 w-14 shrink-0 rounded-xl bg-blue-50 text-[#0f4c81] flex items-center justify-center text-2xl transition-colors group-hover:bg-[#0f4c81] group-hover:text-white">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <div>
                <div class="text-lg font-extrabold text-slate-800 group-hover:text-[#0f4c81] transition-colors">Susun Rekomendasi Menu</div>
                <div class="text-sm text-slate-500 mt-1.5 leading-relaxed">Buat kombinasi bahan baku makanan sesuai target Angka Kecukupan Gizi (AKG) dan anggaran MBG.</div>
                <div class="mt-4 text-sm font-bold text-[#0f4c81] flex items-center gap-2 group-hover:translate-x-2 transition-transform">
                    Buka Modul <i class="fa-solid fa-arrow-right-long"></i>
                </div>
            </div>
        </a>

        {{-- Daftar Menu Rekomendasi (Ahli Gizi) --}}
        <div class="mt-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-extrabold text-gray-800">Daftar Menu Rekomendasi (Terbaru)</h2>
                <a href="{{ route('ahli-gizi.rekomendasi.index') }}" class="text-sm font-bold text-primary-600 hover:text-primary-700 transition">
                    Lihat Lainnya <i class="fa-solid fa-arrow-right-long ml-1"></i>
                </a>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="overflow-x-auto p-4">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-primary-50 text-primary-700 ring-1 ring-primary-200 text-sm">
                                <th class="px-4 py-3 text-left font-bold">No</th>
                                <th class="px-4 py-3 text-left font-bold">Nama Rekomendasi</th>
                                <th class="px-4 py-3 text-left font-bold">Tanggal</th>
                                <th class="px-4 py-3 text-center font-bold">Status</th>
                                <th class="px-4 py-3 text-right font-bold">Biaya</th>
                                <th class="px-4 py-3 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @foreach ($stats['rekomendasis_list'] as $i => $r)
                            <tr class="bg-white hover:bg-primary-50/40 transition">
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-800">
                                    <div class="flex items-center gap-3">
                                        <div>{{ $r->nama_rekomendasi }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $r->tanggal_rekomendasi->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold ring-1 {{ $r->statusBadgeClass() }}">
                                        {{ $r->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-right text-gray-600">Rp {{ number_format($r->target_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('ahli-gizi.rekomendasi.show', $r->id) }}" title="Lihat Detail"
                                           class="h-8 w-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent transition-all shadow-sm">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endhasrole

    {{-- ========================= ROLE CDP ========================= --}}
    @hasrole('CDP')
    <div class="space-y-6">
        <div class="relative overflow-hidden rounded-2xl bg-[#0f4c81] p-8 shadow-lg text-white">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-1.5 text-xs font-semibold text-white ring-1 ring-white/30 backdrop-blur-md">
                    <i class="fa-solid fa-fire-burner"></i> Chef de Partie (CDP)
                </div>
                <h1 class="mt-5 text-3xl md:text-4xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="mt-2 text-sm text-blue-100 font-medium opacity-90"><i class="fa-regular fa-calendar mr-1"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <i class="fa-solid fa-bowl-food absolute -right-6 -bottom-6 text-9xl text-white opacity-10 rotate-12"></i>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ([
                ['label'=>'Menunggu Verifikasi','val'=>$stats['pending'],'icon'=>'fa-hourglass-half', 'color'=>'text-amber-600', 'bg'=>'bg-amber-50'],
                ['label'=>'Disetujui','val'=>$stats['disetujui_cdp'],'icon'=>'fa-thumbs-up', 'color'=>'text-emerald-600', 'bg'=>'bg-emerald-50'],
                ['label'=>'Ditolak','val'=>$stats['ditolak_cdp'],'icon'=>'fa-thumbs-down', 'color'=>'text-red-600', 'bg'=>'bg-red-50'],
            ] as $s)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col gap-4 hover:-translate-y-1 hover:shadow-md transition-all duration-300">
                <div class="h-12 w-12 rounded-xl {{ $s['bg'] }} {{ $s['color'] }} flex items-center justify-center text-xl">
                    <i class="fa-solid {{ $s['icon'] }}"></i>
                </div>
                <div>
                    <div class="text-3xl font-black text-slate-800">{{ $s['val'] }}</div>
                    <div class="text-xs text-slate-500 font-semibold mt-1 uppercase tracking-wide">{{ $s['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
            <a href="{{ route('cdp.rekomendasi.index') }}"
               class="group flex items-start gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:-translate-y-1 hover:border-[#0f4c81] hover:shadow-md transition-all duration-300">
                <div class="h-14 w-14 shrink-0 rounded-xl bg-blue-50 text-[#0f4c81] flex items-center justify-center text-2xl transition-colors group-hover:bg-[#0f4c81] group-hover:text-white">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <div class="text-lg font-extrabold text-slate-800 group-hover:text-[#0f4c81] transition-colors">Verifikasi Rekomendasi</div>
                    <div class="text-sm text-slate-500 mt-1.5 leading-relaxed">Tinjau kelayakan teknis dapur dan setujui/tolak rekomendasi menu.</div>
                    <div class="mt-4 text-sm font-bold text-[#0f4c81] flex items-center gap-2 group-hover:translate-x-2 transition-transform">Buka Modul <i class="fa-solid fa-arrow-right-long"></i></div>
                </div>
            </a>
            <a href="{{ route('cdp.riwayat.index') }}"
               class="group flex items-start gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:-translate-y-1 hover:border-[#0f4c81] hover:shadow-md transition-all duration-300">
                <div class="h-14 w-14 shrink-0 rounded-xl bg-blue-50 text-[#0f4c81] flex items-center justify-center text-2xl transition-colors group-hover:bg-[#0f4c81] group-hover:text-white">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <div class="text-lg font-extrabold text-slate-800 group-hover:text-[#0f4c81] transition-colors">Riwayat Verifikasi</div>
                    <div class="text-sm text-slate-500 mt-1.5 leading-relaxed">Lihat kembali arsip rekomendasi menu yang sudah diproses sebelumnya.</div>
                    <div class="mt-4 text-sm font-bold text-[#0f4c81] flex items-center gap-2 group-hover:translate-x-2 transition-transform">Buka Modul <i class="fa-solid fa-arrow-right-long"></i></div>
                </div>
            </a>
        </div>

        {{-- Daftar Menu Rekomendasi (CDP) --}}
        <div class="mt-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-extrabold text-gray-800">Daftar Menu Rekomendasi Disetujui Final</h2>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="overflow-x-auto p-4">
                    <table class="w-full datatable">
                        <thead>
                            <tr class="bg-primary-50 text-primary-700 ring-1 ring-primary-200 text-sm">
                                <th class="px-4 py-3 text-left font-bold">No</th>
                                <th class="px-4 py-3 text-left font-bold">Nama Rekomendasi</th>
                                <th class="px-4 py-3 text-left font-bold">Tanggal</th>
                                <th class="px-4 py-3 text-center font-bold">Status</th>
                                <th class="px-4 py-3 text-right font-bold">Biaya</th>
                                <th class="px-4 py-3 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @foreach ($stats['rekomendasis_list'] as $i => $r)
                            <tr class="bg-white hover:bg-primary-50/40 transition">
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-800">
                                    <div class="flex items-center gap-3">
                                        <div>{{ $r->nama_rekomendasi }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $r->tanggal_rekomendasi->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold ring-1 {{ $r->statusBadgeClass() }}">
                                        {{ $r->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-right text-gray-600">Rp {{ number_format($r->target_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('cdp.rekomendasi.show', $r->id) }}" title="Lihat Detail"
                                           class="h-8 w-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent transition-all shadow-sm">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endhasrole

    {{-- ========================= ROLE KEPALA SPPG ========================= --}}
    @hasrole('Kepala SPPG')
    <div class="space-y-6">
        <div class="relative overflow-hidden rounded-2xl bg-[#0f4c81] p-8 shadow-lg text-white">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-1.5 text-xs font-semibold text-white ring-1 ring-white/30 backdrop-blur-md">
                    <i class="fa-solid fa-stamp"></i> Kepala SPPG
                </div>
                <h1 class="mt-5 text-3xl md:text-4xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="mt-2 text-sm text-blue-100 font-medium opacity-90"><i class="fa-regular fa-calendar mr-1"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <i class="fa-solid fa-file-signature absolute -right-6 -bottom-6 text-9xl text-white opacity-10 rotate-12"></i>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ([
                ['label'=>'Menunggu Approval','val'=>$stats['menunggu_approval'],'icon'=>'fa-hourglass-half', 'color'=>'text-amber-600', 'bg'=>'bg-amber-50'],
                ['label'=>'Disetujui Final','val'=>$stats['disetujui_akhir'],'icon'=>'fa-circle-check', 'color'=>'text-emerald-600', 'bg'=>'bg-emerald-50'],
                ['label'=>'Ditolak','val'=>$stats['ditolak_sppg'],'icon'=>'fa-circle-xmark', 'color'=>'text-red-600', 'bg'=>'bg-red-50'],
            ] as $s)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col gap-4 hover:-translate-y-1 hover:shadow-md transition-all duration-300">
                <div class="h-12 w-12 rounded-xl {{ $s['bg'] }} {{ $s['color'] }} flex items-center justify-center text-xl">
                    <i class="fa-solid {{ $s['icon'] }}"></i>
                </div>
                <div>
                    <div class="text-3xl font-black text-slate-800">{{ $s['val'] }}</div>
                    <div class="text-xs text-slate-500 font-semibold mt-1 uppercase tracking-wide">{{ $s['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <a href="{{ route('kepala-sppg.rekomendasi.index') }}"
           class="group flex items-start gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:-translate-y-1 hover:border-[#0f4c81] hover:shadow-md transition-all duration-300">
            <div class="h-14 w-14 shrink-0 rounded-xl bg-blue-50 text-[#0f4c81] flex items-center justify-center text-2xl transition-colors group-hover:bg-[#0f4c81] group-hover:text-white">
                <i class="fa-solid fa-file-circle-check"></i>
            </div>
            <div>
                <div class="text-lg font-extrabold text-slate-800 group-hover:text-[#0f4c81] transition-colors">Verifikasi Lanjutan (Approval)</div>
                <div class="text-sm text-slate-500 mt-1.5 leading-relaxed">Tinjau rekomendasi yang sudah disetujui CDP untuk diberikan persetujuan (approval) tingkat akhir.</div>
                <div class="mt-4 text-sm font-bold text-[#0f4c81] flex items-center gap-2 group-hover:translate-x-2 transition-transform">Buka Modul <i class="fa-solid fa-arrow-right-long"></i></div>
            </div>
        </a>

        {{-- Daftar Menu Rekomendasi (Kepala SPPG) --}}
        <div class="mt-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-extrabold text-gray-800">Daftar Semua Menu Rekomendasi</h2>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="overflow-x-auto p-4">
                    <table class="w-full datatable">
                        <thead>
                            <tr class="bg-primary-50 text-primary-700 ring-1 ring-primary-200 text-sm">
                                <th class="px-4 py-3 text-left font-bold">No</th>
                                <th class="px-4 py-3 text-left font-bold">Nama Rekomendasi</th>
                                <th class="px-4 py-3 text-left font-bold">Tanggal</th>
                                <th class="px-4 py-3 text-center font-bold">Status</th>
                                <th class="px-4 py-3 text-right font-bold">Biaya</th>
                                <th class="px-4 py-3 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @foreach ($stats['rekomendasis_list'] as $i => $r)
                            <tr class="bg-white hover:bg-primary-50/40 transition">
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-800">
                                    <div class="flex items-center gap-3">
                                        <div>{{ $r->nama_rekomendasi }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $r->tanggal_rekomendasi->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold ring-1 {{ $r->statusBadgeClass() }}">
                                        {{ $r->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-right text-gray-600">Rp {{ number_format($r->target_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('kepala-sppg.rekomendasi.show', $r->id) }}" title="Lihat Detail"
                                           class="h-8 w-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent transition-all shadow-sm">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endhasrole

</div>

@push('scripts')
<script>
    @if(session('success'))
        window.laravelSuccessMessage = "{{ session('success') }}";
    @endif
    @if(session('error'))
        window.laravelErrorMessage = "{{ session('error') }}";
    @endif
</script>
@endpush
@endsection
