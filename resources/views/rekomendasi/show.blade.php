@extends('layouts.app')

@section('content')
<div class="py-2 px-2">
    {{-- HEADER --}}
    <div class="mb-6 flex items-center gap-4">
        {{-- Back button dinamis berdasarkan role --}}
        @hasrole('ahli gizi')
        <a href="{{ route('ahli-gizi.rekomendasi.index') }}"
           class="h-9 w-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600 hover:bg-primary-100 hover:text-primary-700 transition">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        @endhasrole
        @hasrole('CDP')
        <a href="{{ route('cdp.rekomendasi.index') }}"
           class="h-9 w-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600 hover:bg-orange-100 hover:text-orange-700 transition">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        @endhasrole
        @hasrole('Kepala SPPG')
        <a href="{{ route('kepala-sppg.rekomendasi.index') }}"
           class="h-9 w-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600 hover:bg-violet-100 hover:text-violet-700 transition">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        @endhasrole

        <div class="flex-1 min-w-0">
            <h1 class="text-xl font-extrabold text-gray-800 truncate">{{ $rekomendasi->nama_rekomendasi }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">
                Oleh: <span class="font-medium">{{ $rekomendasi->ahliGizi->name }}</span>
                &bull; {{ $rekomendasi->tanggal_rekomendasi->isoFormat('dddd, D MMMM Y') }}
            </p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold ring-1 {{ $rekomendasi->statusBadgeClass() }} shrink-0">
            {{ $rekomendasi->statusLabel() }}
        </span>
    </div>

    {{-- ============ RIWAYAT VERIFIKASI ============ --}}
    @if ($rekomendasi->status !== 'pending')
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-6 mb-5">
        <h2 class="text-sm font-extrabold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Verifikasi
        </h2>
        <div class="space-y-4">
            
            {{-- Tahap 1: CDP --}}
            <div class="flex items-start gap-4">
                <div class="mt-1">
                    @if(in_array($rekomendasi->status, ['disetujui_cdp', 'disetujui_akhir', 'ditolak_sppg']))
                        <div class="h-6 w-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check text-xs"></i>
                        </div>
                    @elseif($rekomendasi->status === 'ditolak_cdp')
                        <div class="h-6 w-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800">
                        @if(in_array($rekomendasi->status, ['disetujui_cdp', 'disetujui_akhir', 'ditolak_sppg']))
                            Telah Disetujui oleh CDP
                        @elseif($rekomendasi->status === 'ditolak_cdp')
                            Ditolak oleh CDP
                        @endif
                    </p>
                    @if ($rekomendasi->catatan_cdp)
                        <p class="text-sm text-gray-600 mt-1"><span class="font-semibold text-red-600">Alasan Penolakan:</span> {{ $rekomendasi->catatan_cdp }}</p>
                    @endif
                </div>
            </div>

            {{-- Tahap 2: SPPG --}}
            @if(in_array($rekomendasi->status, ['disetujui_akhir', 'ditolak_sppg']))
            <div class="flex items-start gap-4 border-t border-gray-100 pt-4">
                <div class="mt-1">
                    @if($rekomendasi->status === 'disetujui_akhir')
                        <div class="h-6 w-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check-double text-xs"></i>
                        </div>
                    @elseif($rekomendasi->status === 'ditolak_sppg')
                        <div class="h-6 w-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800">
                        @if($rekomendasi->status === 'disetujui_akhir')
                            Telah Disetujui Final oleh Kepala SPPG
                        @elseif($rekomendasi->status === 'ditolak_sppg')
                            Ditolak oleh Kepala SPPG
                        @endif
                    </p>
                    @if ($rekomendasi->catatan_sppg)
                        <p class="text-sm text-gray-600 mt-1"><span class="font-semibold text-red-600">Alasan Penolakan:</span> {{ $rekomendasi->catatan_sppg }}</p>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>
    @endif

    {{-- ============ TARGET vs HASIL ============ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
        <div class="rounded-2xl border border-primary-100 bg-primary-50 p-5">
            <h2 class="text-sm font-extrabold text-primary-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-bullseye"></i> Target AKG & Biaya
            </h2>
            <div class="space-y-2">
                @foreach ([
                    ['Kalori', number_format($rekomendasi->target_kalori, 1) . ' kkal'],
                    ['Protein', number_format($rekomendasi->target_protein, 1) . ' gram'],
                    ['Karbohidrat', number_format($rekomendasi->target_karbohidrat, 1) . ' gram'],
                    ['Lemak', number_format($rekomendasi->target_lemak, 1) . ' gram'],
                    ['Biaya', 'Rp ' . number_format($rekomendasi->target_biaya, 0, ',', '.')],
                ] as [$label, $val])
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600 font-medium">{{ $label }}</span>
                    <span class="font-bold text-primary-800">{{ $val }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
            <h2 class="text-sm font-extrabold text-blue-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-chart-bar"></i> Hasil Aktual Kombinasi Bahan
            </h2>
            <div class="space-y-2.5">
                @foreach ([
                    ['Kalori', number_format($rekomendasi->total_kalori_hasil, 1) . ' kkal', $rekomendasi->target_kalori > 0 ? ($rekomendasi->total_kalori_hasil / $rekomendasi->target_kalori * 100) : 0],
                    ['Protein', number_format($rekomendasi->total_protein_hasil, 1) . ' gram', $rekomendasi->target_protein > 0 ? ($rekomendasi->total_protein_hasil / $rekomendasi->target_protein * 100) : 0],
                    ['Karbohidrat', number_format($rekomendasi->total_karbohidrat_hasil, 1) . ' gram', $rekomendasi->target_karbohidrat > 0 ? ($rekomendasi->total_karbohidrat_hasil / $rekomendasi->target_karbohidrat * 100) : 0],
                    ['Lemak', number_format($rekomendasi->total_lemak_hasil, 1) . ' gram', $rekomendasi->target_lemak > 0 ? ($rekomendasi->total_lemak_hasil / $rekomendasi->target_lemak * 100) : 0],
                    ['Biaya', 'Rp ' . number_format($rekomendasi->total_biaya_hasil, 0, ',', '.'), $rekomendasi->target_biaya > 0 ? ($rekomendasi->total_biaya_hasil / $rekomendasi->target_biaya * 100) : 0],
                ] as [$label, $val, $pct])
                <div class="text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 font-medium">{{ $label }}</span>
                        <span class="font-bold text-blue-800">
                            {{ $val }}
                            <span class="text-xs font-normal text-gray-400">({{ number_format($pct, 0) }}%)</span>
                        </span>
                    </div>
                    <div class="mt-1 h-1.5 w-full rounded-full bg-blue-100">
                        <div class="h-1.5 rounded-full {{ $pct > 115 ? 'bg-red-400' : ($pct >= 90 ? 'bg-primary-500' : 'bg-blue-400') }}"
                             style="width: {{ min($pct, 100) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ============ DAFTAR KOMBINASI BAHAN ============ --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-6">
        <h2 class="text-base font-extrabold text-gray-700 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-list-ul text-blue-600"></i> Kombinasi Bahan yang Digunakan
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-600">Bahan</th>
                        <th class="px-3 py-2 text-right text-xs font-bold text-gray-600">Jumlah</th>
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-600">Satuan</th>
                        <th class="px-3 py-2 text-right text-xs font-bold text-gray-600">Kalori</th>
                        <th class="px-3 py-2 text-right text-xs font-bold text-gray-600">Protein</th>
                        <th class="px-3 py-2 text-right text-xs font-bold text-gray-600">Karbo</th>
                        <th class="px-3 py-2 text-right text-xs font-bold text-gray-600">Lemak</th>
                        <th class="px-3 py-2 text-right text-xs font-bold text-gray-600">Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($rekomendasi->details as $d)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 font-semibold text-gray-800">{{ $d->bahan->nama_bahan }}</td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($d->jumlah, 2) }}</td>
                        <td class="px-3 py-2 text-gray-500">{{ $d->bahan->satuan }}</td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($d->kaloriTotal(), 1) }} kkal</td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($d->proteinTotal(), 1) }} g</td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($d->karbohidratTotal(), 1) }} g</td>
                        <td class="px-3 py-2 text-right text-gray-700">{{ number_format($d->lemakTotal(), 1) }} g</td>
                        <td class="px-3 py-2 text-right text-gray-700">Rp {{ number_format($d->biayaTotal(), 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-gray-300 bg-primary-50 font-bold text-sm">
                        <td colspan="3" class="px-3 py-2 text-right text-gray-600">TOTAL</td>
                        <td class="px-3 py-2 text-right text-primary-700">{{ number_format($rekomendasi->total_kalori_hasil, 1) }} kkal</td>
                        <td class="px-3 py-2 text-right text-primary-700">{{ number_format($rekomendasi->total_protein_hasil, 1) }} g</td>
                        <td class="px-3 py-2 text-right text-primary-700">{{ number_format($rekomendasi->total_karbohidrat_hasil, 1) }} g</td>
                        <td class="px-3 py-2 text-right text-primary-700">{{ number_format($rekomendasi->total_lemak_hasil, 1) }} g</td>
                        <td class="px-3 py-2 text-right text-primary-700">Rp {{ number_format($rekomendasi->total_biaya_hasil, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($rekomendasi->catatan)
        <div class="mt-4 p-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-600">
            <span class="font-semibold">Catatan:</span> {{ $rekomendasi->catatan }}
        </div>
        @endif
    </div>
</div>
@endsection

