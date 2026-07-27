@extends('layouts.app')

@section('content')
<div class="py-2 px-2">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-800">Riwayat Verifikasi</h1>
        <p class="text-sm text-gray-500 mt-1">Rekomendasi yang sudah Anda proses sebelumnya.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        {{--  <div class="h-1.5 w-full bg-primary-600"></div>  --}}
        <div class="overflow-x-auto p-4">
            <table class="w-full datatable" id="riwayatTable">
                <thead>
                    <tr class="bg-primary-50 text-primary-700 ring-1 ring-primary-200 text-sm">
                        <th class="px-4 py-3 text-left font-bold">No</th>
                        <th class="px-4 py-3 text-left font-bold">Nama Rekomendasi</th>
                        <th class="px-4 py-3 text-left font-bold">Ahli Gizi</th>
                        <th class="px-4 py-3 text-left font-bold">Tanggal</th>
                        <th class="px-4 py-3 text-center font-bold">Status</th>
                        <th class="px-4 py-3 text-left font-bold">Catatan CDP</th>
                        <th class="px-4 py-3 text-center font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse ($rekomendasis as $i => $r)
                    <tr class="bg-white hover:bg-primary-50/40 transition">
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-800">
                            <div class="flex items-center gap-3">
                                <div>{{ $r->nama_rekomendasi }}</div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-user-circle text-gray-400"></i>
                                {{ $r->ahliGizi->name }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $r->tanggal_rekomendasi->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold ring-1 {{ $r->statusBadgeClass() }}">
                                {{ $r->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $r->catatan_cdp ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('cdp.rekomendasi.show', $r->id) }}" title="Lihat Detail"
                                   class="h-8 w-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent transition-all shadow-sm">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                            <i class="fa-solid fa-inbox text-3xl mb-2 block"></i>
                            Belum ada riwayat verifikasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    @if(session('success')) window.laravelSuccessMessage = "{{ session('success') }}"; @endif
    @if(session('error'))   window.laravelErrorMessage = "{{ session('error') }}"; @endif
</script>
@endpush
@endsection
