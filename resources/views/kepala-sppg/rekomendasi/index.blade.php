@extends('layouts.app')

@section('content')
<div class="py-2 px-2">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-800">Verifikasi Lanjutan</h1>
        <p class="text-sm text-gray-500 mt-1">Rekomendasi yang sudah disetujui CDP dan menunggu approval Anda.</p>
    </div>

    @if ($rekomendasis->isEmpty())
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-12 text-center">
        <i class="fa-solid fa-stamp text-4xl text-violet-300 mb-3 block"></i>
        <p class="text-gray-500 font-medium">Tidak ada rekomendasi yang menunggu approval Anda.</p>
    </div>
    @else
    <div class="space-y-4">
        @foreach ($rekomendasis as $r)
        <div class="rounded-2xl border border-blue-100 bg-white shadow-sm overflow-hidden">
            <div class="h-1 bg-blue-500"></div>
            <div class="p-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div>
                        <div class="font-extrabold text-gray-900 text-base">{{ $r->nama_rekomendasi }}</div>
                        <div class="text-xs text-gray-500 mt-1 flex items-center gap-3 flex-wrap">
                            <span><i class="fa-solid fa-user fa-xs"></i> {{ $r->ahliGizi->name }}</span>
                            <span><i class="fa-solid fa-calendar fa-xs"></i> {{ $r->tanggal_rekomendasi->format('d M Y') }}</span>
                        </div>
                        @if ($r->catatan_cdp)
                        <div class="mt-2 text-xs text-blue-700 bg-blue-50 rounded-lg px-3 py-1.5 inline-block">
                            <i class="fa-solid fa-comment-dots fa-xs"></i> CDP: {{ $r->catatan_cdp }}
                        </div>
                        @endif
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold ring-1 {{ $r->statusBadgeClass() }} shrink-0">
                        {{ $r->statusLabel() }}
                    </span>
                </div>

                {{-- Summary --}}
                <div class="mt-4 grid grid-cols-2 sm:grid-cols-5 gap-3">
                    @foreach([
                        ['Kalori', number_format($r->target_kalori,0).' kkal', number_format($r->total_kalori_hasil,0).' kkal'],
                        ['Protein', number_format($r->target_protein,1).' g', number_format($r->total_protein_hasil,1).' g'],
                        ['Karbo', number_format($r->target_karbohidrat,1).' g', number_format($r->total_karbohidrat_hasil,1).' g'],
                        ['Lemak', number_format($r->target_lemak,1).' g', number_format($r->total_lemak_hasil,1).' g'],
                        ['Biaya', 'Rp '.number_format($r->target_biaya,0,',','.'), 'Rp '.number_format($r->total_biaya_hasil,0,',','.')],
                    ] as [$label, $target, $hasil])
                    <div class="bg-gray-50 rounded-xl p-3 text-xs">
                        <div class="font-semibold text-gray-500 mb-1">{{ $label }}</div>
                        <div class="text-gray-400">Target: {{ $target }}</div>
                        <div class="font-bold text-gray-800">Hasil: {{ $hasil }}</div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <a href="{{ route('kepala-sppg.rekomendasi.show', $r->id) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-sm font-bold hover:bg-gray-200 transition">
                        <i class="fa-solid fa-eye"></i> Detail Lengkap
                    </a>
                    <button type="button"
                        onclick='openVerifikasiModal({{ $r->id }}, "setuju", @json($r->nama_rekomendasi))'
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary-600 text-white text-sm font-bold hover:bg-primary-700 transition">
                        <i class="fa-solid fa-stamp"></i> Setujui Final
                    </button>
                    <button type="button"
                        onclick='openVerifikasiModal({{ $r->id }}, "tolak", @json($r->nama_rekomendasi))'
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 ring-1 ring-red-200 text-sm font-bold hover:bg-red-100 transition">
                        <i class="fa-solid fa-xmark"></i> Tolak
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- ========================= MODAL VERIFIKASI SPPG ========================= --}}
<div id="verifikasiModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] z-50 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl border border-gray-100 overflow-hidden">
        <div id="verifikasiModalHeader" class="px-6 py-4 text-white">
            <h2 class="text-lg font-extrabold" id="verifikasiModalTitle">Verifikasi Final</h2>
            <p class="text-xs text-white/90 mt-0.5" id="verifikasiModalSubtitle">—</p>
        </div>
        <form method="POST" id="verifikasiForm" class="p-6">
            @csrf
            <input type="hidden" name="aksi" id="verifikasiAksi">
            <p id="konfirmasiText" class="text-gray-700 mb-4 font-medium hidden">Apakah Anda yakin ingin menyetujui final rekomendasi ini?</p>
            <div id="catatanContainer">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Alasan Penolakan <span class="text-red-500">*</span></label>
                <textarea name="catatan_sppg" id="catatanInput" rows="3" placeholder="Masukkan alasan penolakan..."
                          class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-violet-200 focus:border-violet-400 outline-none"></textarea>
            </div>
            <div class="mt-5 flex justify-end gap-3">
                <button type="button" onclick="closeVerifikasiModal()"
                        class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition text-sm">Batal</button>
                <button type="submit" id="verifikasiSubmitBtn"
                        class="px-4 py-2.5 rounded-xl text-white font-bold transition text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    @if(session('success')) window.laravelSuccessMessage = "{{ session('success') }}"; @endif
    @if(session('error'))   window.laravelErrorMessage = "{{ session('error') }}"; @endif

    function openVerifikasiModal(id, aksi, nama) {
        const isSetuju = aksi === 'setuju';
        document.getElementById('verifikasiAksi').value = aksi;
        document.getElementById('verifikasiForm').action = '/kepala-sppg/rekomendasi/' + id + '/verifikasi';
        document.getElementById('verifikasiModalHeader').className = 'px-6 py-4 text-white ' + (isSetuju ? 'bg-primary-600' : 'bg-red-600');
        document.getElementById('verifikasiModalTitle').textContent = isSetuju ? 'Setujui Final' : 'Tolak Rekomendasi';
        document.getElementById('verifikasiModalSubtitle').textContent = nama;
        
        const catContainer = document.getElementById('catatanContainer');
        const catInput = document.getElementById('catatanInput');
        const konfirmasiText = document.getElementById('konfirmasiText');
        
        if (isSetuju) {
            catContainer.classList.add('hidden');
            catInput.removeAttribute('required');
            catInput.value = ''; // clear
            konfirmasiText.classList.remove('hidden');
        } else {
            catContainer.classList.remove('hidden');
            catInput.setAttribute('required', 'required');
            konfirmasiText.classList.add('hidden');
        }

        const btn = document.getElementById('verifikasiSubmitBtn');
        btn.className = 'px-4 py-2.5 rounded-xl text-white font-bold transition text-sm ' + (isSetuju ? 'bg-primary-600 hover:bg-primary-700' : 'bg-red-600 hover:bg-red-700');
        btn.textContent = isSetuju ? 'Ya, Setujui Final' : 'Simpan';
        const m = document.getElementById('verifikasiModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeVerifikasiModal() {
        const m = document.getElementById('verifikasiModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    document.addEventListener('click', (e) => {
        if (e.target?.id === 'verifikasiModal') closeVerifikasiModal();
    });
</script>
@endpush
@endsection


