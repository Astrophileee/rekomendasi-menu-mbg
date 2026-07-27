@extends('layouts.app')

@section('content')
<div class="py-2 px-2 md:px-4">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Verifikasi Rekomendasi</h1>
            <p class="text-sm text-slate-500 mt-1.5">Tinjau kelayakan teknis dapur dan setujui atau tolak rekomendasi menu dari Ahli Gizi.</p>
        </div>
    </div>

    @if ($rekomendasis->isEmpty())
    <!-- Tampilan Jika Kosong (Empty State) -->
    <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 p-12 flex flex-col items-center justify-center text-center transition-all">
        <div class="h-20 w-20 bg-white rounded-full flex items-center justify-center shadow-sm mb-4 border border-slate-100">
            <i class="fa-solid fa-clipboard-check text-4xl text-slate-300"></i>
        </div>
        <h3 class="text-lg font-extrabold text-slate-700">Semua Selesai!</h3>
        <p class="text-slate-500 font-medium mt-1">Tidak ada rekomendasi menu yang menunggu verifikasi saat ini.</p>
    </div>
    @else

    <!-- Daftar Rekomendasi -->
    <div class="space-y-5">
        @foreach ($rekomendasis as $r)
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group">

            <!-- Aksen Garis Kiri -->
            <div class="absolute left-0 top-0 w-1.5 h-full bg-amber-400 group-hover:bg-[#0f4c81] transition-colors"></div>

            <div class="p-6 pl-8">
                <!-- Header Kartu -->
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <div class="font-extrabold text-slate-800 text-lg">{{ $r->nama_rekomendasi }}</div>
                        <div class="text-[13px] text-slate-500 mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-2">
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-user-md text-[#0f4c81]/70"></i> {{ $r->ahliGizi->name }}</span>
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-calendar-day text-[#0f4c81]/70"></i> {{ $r->tanggal_rekomendasi->format('d M Y') }}</span>
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-clock-rotate-left text-[#0f4c81]/70"></i> {{ $r->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-bold ring-1 {{ $r->statusBadgeClass() }} shadow-sm shrink-0">
                        {{ $r->statusLabel() }}
                    </span>
                </div>

                {{-- Ringkasan Target vs Hasil --}}
                <div class="mt-6">
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Ringkasan Nutrisi & Biaya</div>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                        @foreach([
                            ['Kalori', number_format($r->target_kalori,0).' kkal', number_format($r->total_kalori_hasil,0).' kkal', 'fa-fire', 'text-orange-500'],
                            ['Protein', number_format($r->target_protein,1).'g', number_format($r->total_protein_hasil,1).'g', 'fa-drumstick-bite', 'text-rose-500'],
                            ['Karbo', number_format($r->target_karbohidrat,1).'g', number_format($r->total_karbohidrat_hasil,1).'g', 'fa-wheat-awn', 'text-amber-500'],
                            ['Lemak', number_format($r->target_lemak,1).'g', number_format($r->total_lemak_hasil,1).'g', 'fa-droplet', 'text-yellow-500'],
                            ['Biaya', 'Rp '.number_format($r->target_biaya,0,',','.'), 'Rp '.number_format($r->total_biaya_hasil,0,',','.'), 'fa-wallet', 'text-emerald-600'],
                        ] as [$label, $target, $hasil, $icon, $iconColor])
                        <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 hover:border-[#0f4c81]/30 transition-colors">
                            <div class="flex items-center gap-2 font-extrabold text-slate-700 text-xs mb-2">
                                <i class="fa-solid {{ $icon }} {{ $iconColor }}"></i> {{ $label }}
                            </div>
                            <div class="flex justify-between items-end mt-1">
                                <div>
                                    <div class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Target</div>
                                    <div class="text-xs text-slate-600 font-semibold">{{ $target }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[9px] text-[#0f4c81] font-bold uppercase tracking-wider">Hasil</div>
                                    <div class="text-xs text-[#0f4c81] font-black">{{ $hasil }}</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('cdp.rekomendasi.show', $r->id) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-50 hover:text-[#0f4c81] transition shadow-sm">
                        <i class="fa-solid fa-file-lines text-slate-400"></i> Detail Lengkap
                    </a>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <!-- Format Pemanggilan JS yang Aman (data-*) -->
                        <button type="button"
                            data-id="{{ $r->id }}"
                            data-nama="{{ $r->nama_rekomendasi }}"
                            onclick="openVerifikasiModal(this.dataset.id, 'tolak', this.dataset.nama)"
                            class="flex-1 sm:flex-none inline-flex justify-center items-center gap-2 px-5 py-2 rounded-xl bg-white text-red-600 hover:bg-red-50 hover:text-red-700 ring-1 ring-red-200 text-sm font-bold transition shadow-sm">
                            <i class="fa-solid fa-xmark"></i> Tolak
                        </button>

                        <button type="button"
                            data-id="{{ $r->id }}"
                            data-nama="{{ $r->nama_rekomendasi }}"
                            onclick="openVerifikasiModal(this.dataset.id, 'setuju', this.dataset.nama)"
                            class="flex-1 sm:flex-none inline-flex justify-center items-center gap-2 px-5 py-2 rounded-xl bg-[#0f4c81] text-white text-sm font-bold hover:bg-[#0b3961] transition shadow-sm">
                            <i class="fa-solid fa-check"></i> Setujui
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- ========================= MODAL VERIFIKASI ========================= --}}
<div id="verifikasiModal" class="fixed inset-0 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm z-50 p-4 transition-opacity">
    <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl border border-slate-100 overflow-hidden transform scale-100 transition-transform">
        <div id="verifikasiModalHeader" class="px-6 py-5 text-white">
            <h2 class="text-xl font-extrabold" id="verifikasiModalTitle">Verifikasi</h2>
            <p class="text-xs text-white/80 mt-1" id="verifikasiModalSubtitle">—</p>
        </div>
        <form method="POST" id="verifikasiForm" class="p-6">
            @csrf
            <input type="hidden" name="aksi" id="verifikasiAksi">

            <p id="konfirmasiText" class="text-slate-700 mb-4 font-semibold text-center hidden">
                Apakah Anda yakin ingin <span class="text-[#0f4c81] font-black">menyetujui</span> rekomendasi menu ini?
            </p>

            <div id="catatanContainer">
                <label class="block text-xs font-bold text-slate-700 mb-2">Alasan Penolakan <span class="text-red-500">*</span></label>
                <textarea name="catatan_cdp" id="catatanInput" rows="3" placeholder="Tuliskan alasan teknis mengapa menu ini ditolak..."
                          class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-100 focus:border-[#0f4c81] outline-none transition-colors"></textarea>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeVerifikasiModal()"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition text-sm">Batal</button>
                <button type="submit" id="verifikasiSubmitBtn"
                        class="px-5 py-2.5 rounded-xl text-white font-bold transition text-sm shadow-sm">Simpan</button>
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
        document.getElementById('verifikasiForm').action = '/cdp/rekomendasi/' + id + '/verifikasi';

        // CSS Dinamis untuk Header Modal
        const header = document.getElementById('verifikasiModalHeader');
        header.className = 'px-6 py-5 text-white ' + (isSetuju ? 'bg-[#0f4c81]' : 'bg-red-600');

        document.getElementById('verifikasiModalTitle').textContent = isSetuju ? 'Setujui Rekomendasi' : 'Tolak Rekomendasi';
        document.getElementById('verifikasiModalSubtitle').textContent = nama;

        const catContainer = document.getElementById('catatanContainer');
        const catInput = document.getElementById('catatanInput');
        const konfirmasiText = document.getElementById('konfirmasiText');

        if (isSetuju) {
            catContainer.classList.add('hidden');
            catInput.removeAttribute('required');
            catInput.value = ''; // Mengosongkan input
            konfirmasiText.classList.remove('hidden');
        } else {
            catContainer.classList.remove('hidden');
            catInput.setAttribute('required', 'required');
            konfirmasiText.classList.add('hidden');
        }

        // CSS Dinamis untuk Tombol Submit
        const btn = document.getElementById('verifikasiSubmitBtn');
        btn.className = 'px-5 py-2.5 rounded-xl text-white font-bold transition text-sm shadow-sm ' +
                       (isSetuju ? 'bg-[#0f4c81] hover:bg-[#0b3961]' : 'bg-red-600 hover:bg-red-700');
        btn.innerHTML = isSetuju ? '<i class="fa-solid fa-check mr-1.5"></i> Ya, Setujui' : '<i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Penolakan';

        const m = document.getElementById('verifikasiModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }

    function closeVerifikasiModal() {
        const m = document.getElementById('verifikasiModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }

    // Menutup modal jika area luar diklik
    document.addEventListener('click', (e) => {
        if (e.target?.id === 'verifikasiModal') closeVerifikasiModal();
    });
</script>
@endpush
@endsection
