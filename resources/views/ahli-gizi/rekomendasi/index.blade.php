@extends('layouts.app')

@section('content')
<div class="py-2 px-2">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800">Rekomendasi Menu</h1>
            <p class="text-sm text-gray-500 mt-1">Riwayat rekomendasi kombinasi bahan yang telah dibuat.</p>
        </div>
        <button onclick="openInitModal()"
            class="inline-flex items-center gap-2 bg-primary-600 text-white px-5 py-2.5 rounded-xl font-bold shadow-sm hover:bg-primary-700 active:scale-[0.99] transition">
            <i class="fa-solid fa-plus text-sm"></i> Buat Rekomendasi
        </button>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        {{--  <div class="h-1.5 w-full bg-primary-600"></div>  --}}
        <div class="overflow-x-auto p-4">
            <table class="w-full datatable" id="rekomendasiTable">
                <thead>
                    <tr class="bg-primary-50 text-primary-700 ring-1 ring-primary-200 text-sm">
                        <th class="px-4 py-3 text-left font-bold">No</th>
                        <th class="px-4 py-3 text-left font-bold">Nama Rekomendasi</th>
                        <th class="px-4 py-3 text-left font-bold">Tanggal</th>
                        <th class="px-4 py-3 text-right font-bold">Target Kalori</th>
                        <th class="px-4 py-3 text-right font-bold">Target Biaya</th>
                        <th class="px-4 py-3 text-center font-bold">Status</th>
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
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $r->tanggal_rekomendasi->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-sm text-right text-gray-600">{{ number_format($r->target_kalori, 0) }} kkal</td>
                        <td class="px-4 py-3 text-sm text-right text-gray-600">Rp {{ number_format($r->target_biaya, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold ring-1 {{ $r->statusBadgeClass() }}">
                                {{ $r->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('ahli-gizi.rekomendasi.show', $r->id) }}" title="Lihat Detail"
                                   class="h-8 w-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent transition-all shadow-sm">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                            <i class="fa-solid fa-clipboard-list text-3xl mb-2 block"></i>
                            Belum ada rekomendasi. Buat yang pertama!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ========================= MODAL INIT ========================= --}}
<div id="initModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] z-50 p-4 overflow-y-auto">
    <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-gray-100 overflow-hidden my-auto">
        <div class="px-6 py-4 bg-primary-600 text-white flex justify-between items-center">
            <div>
                <h2 class="text-lg font-extrabold">Parameter Rekomendasi</h2>
                <p class="text-xs text-white/90 mt-0.5">Tentukan semua target untuk simulasi perhitungan AI.</p>
            </div>
            <button onclick="closeInitModal()" class="text-white hover:text-primary-200 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('ahli-gizi.rekomendasi.store') }}" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Rekomendasi <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_rekomendasi" placeholder="Contoh: Rekomendasi Menu MBG Senin - Anak SD"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Rekomendasi <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_rekomendasi" value="{{ date('Y-m-d') }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Biaya Maksimal per Porsi <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 font-semibold text-sm">Rp</span>
                        <input type="text" id="inputBiayaMask" placeholder="15.000"
                               class="w-full rounded-xl border border-gray-200 pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                        <input type="hidden" name="target_biaya" id="inputBiayaReal" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori Waktu Makan <span class="text-red-500">*</span></label>
                    <select name="kategori_waktu" class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                        <option value="">-- Pilih --</option>
                        <option value="Makan Pagi">Makan Pagi</option>
                        <option value="Makan Siang">Makan Siang</option>
                    </select>
                </div>
                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori Porsi</label>
                    <select name="kategori_porsi" id="kategori_porsi_select" required
                            class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm">
                        <option value="">Pilih porsi...</option>
                        <option value="Porsi Kecil">Porsi Kecil</option>
                        <option value="Porsi Besar">Porsi Besar</option>
                    </select>
                    <p id="kategori_porsi_hint" class="text-[11px] text-primary-600 font-medium mt-1.5 hidden"></p>
                </div>

                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Target Porsi (Jumlah Anak)</label>
                    <div class="relative">
                        <input type="number" name="target_porsi" min="1" value="1" required
                               class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <span class="text-gray-500 text-sm">Porsi</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between mb-2 border-b pb-2">
                <h3 class="text-sm font-bold text-gray-700 flex items-center gap-1.5">
                    <i class="fa-solid fa-bullseye text-primary-500 text-xs"></i> Target AKG
                </h3>
                <span id="akg_range_badge" class="hidden text-[10px] font-semibold px-2.5 py-1 rounded-full bg-primary-100 text-primary-700 ring-1 ring-primary-200"></span>
            </div>
            <p class="text-[11px] text-gray-400 mb-3">Nilai diisi otomatis dari porsi. Anda bisa mengubahnya secara manual jika perlu.</p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Target Kalori (kkal)</label>
                    <input type="number" step="0.01" id="inp_target_kalori" name="target_kalori" placeholder="Pilih porsi dulu..."
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                    <p id="hint_kalori" class="text-[10px] text-gray-400 mt-1 hidden"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Target Protein (g)</label>
                    <input type="number" step="0.01" id="inp_target_protein" name="target_protein" placeholder="Pilih porsi dulu..."
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                    <p id="hint_protein" class="text-[10px] text-gray-400 mt-1 hidden"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Target Karbohidrat (g)</label>
                    <input type="number" step="0.01" id="inp_target_karbohidrat" name="target_karbohidrat" placeholder="Pilih porsi dulu..."
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                    <p id="hint_karbohidrat" class="text-[10px] text-gray-400 mt-1 hidden"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Target Lemak (g)</label>
                    <input type="number" step="0.01" id="inp_target_lemak" name="target_lemak" placeholder="Pilih porsi dulu..."
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                    <p id="hint_lemak" class="text-[10px] text-gray-400 mt-1 hidden"></p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeInitModal()"
                        class="px-5 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition text-sm">Batal</button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-primary-600 text-white font-bold hover:bg-primary-700 transition text-sm shadow-sm">
                    <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Simulasikan Rekomendasi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    @if(session('success')) window.laravelSuccessMessage = "{{ session('success') }}"; @endif
    @if(session('error'))   window.laravelErrorMessage = "{{ session('error') }}"; @endif

    function openInitModal() {
        const m = document.getElementById('initModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeInitModal() {
        const m = document.getElementById('initModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    document.addEventListener('click', (e) => {
        if (e.target?.id === 'initModal') closeInitModal();
    });

    // Format input rupiah
    const inputMask = document.getElementById('inputBiayaMask');
    const inputReal = document.getElementById('inputBiayaReal');
    inputMask.addEventListener('input', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        inputReal.value = val;
        if(val) {
            this.value = parseInt(val, 10).toLocaleString('id-ID');
        }
    });

    // Data AKG per kategori porsi (nilai tengah dari range standar).
    // Range: Porsi Kecil: Kalori 450-525, Protein 15-23, Karbo 65-73, Lemak 15-18
    //        Porsi Besar: Kalori 650-750, Protein 22-34, Karbo 75-105, Lemak 20-26
    const akgDefaults = {
        'Porsi Kecil': {
            kalori:       487.5,  // midpoint 450-525
            protein:      19,     // midpoint 15-23
            karbohidrat:  69,     // midpoint 65-73
            lemak:        16.5,   // midpoint 15-18
            hints: {
                kalori:      'Ref: 450 – 525 kkal',
                protein:     'Ref: 15 – 23 g',
                karbohidrat: 'Ref: 65 – 73 g',
                lemak:       'Ref: 15 – 18 g',
            },
            badge: 'Porsi Kecil · PAUD / TK / SD Kelas 1-3',
            sasaran: 'Untuk anak PAUD atau TK sampai SD Kelas 1 - 3',
        },
        'Porsi Besar': {
            kalori:       700,    // midpoint 650-750
            protein:      28,     // midpoint 22-34
            karbohidrat:  90,     // midpoint 75-105
            lemak:        23,     // midpoint 20-26
            hints: {
                kalori:      'Ref: 650 – 750 kkal',
                protein:     'Ref: 22 – 34 g',
                karbohidrat: 'Ref: 75 – 105 g',
                lemak:       'Ref: 20 – 26 g',
            },
            badge: 'Porsi Besar · SD Kelas 4-6 / SMP / SMA',
            sasaran: 'Untuk anak SD Kelas 4 - 6, SMP, SMA',
        },
    };

    // Keterangan Kategori Porsi + Auto-fill AKG
    const porsiSelect = document.getElementById('kategori_porsi_select');
    const porsiHint   = document.getElementById('kategori_porsi_hint');
    const akgBadge    = document.getElementById('akg_range_badge');

    porsiSelect.addEventListener('change', function() {
        const akg = akgDefaults[this.value];

        if (akg) {
            // Hint sasaran porsi
            porsiHint.innerHTML = '<i class="fa-solid fa-circle-info mr-1"></i>' + akg.sasaran;
            porsiHint.classList.remove('hidden');

            // Badge label di atas field AKG
            akgBadge.textContent = akg.badge;
            akgBadge.classList.remove('hidden');

            // Auto-fill nilai ke input
            document.getElementById('inp_target_kalori').value      = akg.kalori;
            document.getElementById('inp_target_protein').value     = akg.protein;
            document.getElementById('inp_target_karbohidrat').value = akg.karbohidrat;
            document.getElementById('inp_target_lemak').value       = akg.lemak;

            // Tampilkan hint range referensi di bawah setiap input
            const hintMap = {
                kalori: 'hint_kalori', protein: 'hint_protein',
                karbohidrat: 'hint_karbohidrat', lemak: 'hint_lemak',
            };
            for (const [key, id] of Object.entries(hintMap)) {
                const el = document.getElementById(id);
                el.textContent = akg.hints[key];
                el.classList.remove('hidden');
            }
        } else {
            // Reset
            porsiHint.classList.add('hidden');
            porsiHint.innerHTML = '';
            akgBadge.classList.add('hidden');
            akgBadge.textContent = '';
            ['inp_target_kalori','inp_target_protein','inp_target_karbohidrat','inp_target_lemak']
                .forEach(id => { document.getElementById(id).value = ''; });
            ['hint_kalori','hint_protein','hint_karbohidrat','hint_lemak']
                .forEach(id => {
                    const el = document.getElementById(id);
                    el.classList.add('hidden'); el.textContent = '';
                });
        }
    });
</script>
@endpush
@endsection


