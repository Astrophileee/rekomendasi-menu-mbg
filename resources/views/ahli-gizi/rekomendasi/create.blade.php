@extends('layouts.app')

@section('content')
<div class="py-2 px-2">
    {{-- HEADER --}}
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('ahli-gizi.rekomendasi.index') }}"
           class="h-9 w-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600 hover:bg-primary-100 hover:text-primary-700 transition">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800">Buat Rekomendasi Menu</h1>
            <p class="text-sm text-gray-500 mt-0.5">Tentukan target AKG, biaya, lalu susun kombinasi bahan.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('ahli-gizi.rekomendasi.store') }}" id="rekomendasiForm">
        @csrf

        {{-- ============ SECTION 1: INFO REKOMENDASI ============ --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-6 mb-5">
            <h2 class="text-base font-extrabold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-primary-600"></i> Informasi Rekomendasi
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Rekomendasi <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_rekomendasi" placeholder="Contoh: Rekomendasi Menu MBG Senin - Anak SD"
                           value="{{ old('nama_rekomendasi') }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none @error('nama_rekomendasi') border-red-400 @enderror" required>
                    @error('nama_rekomendasi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Rekomendasi <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_rekomendasi" value="{{ old('tanggal_rekomendasi', date('Y-m-d')) }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan</label>
                    <input type="text" name="catatan" placeholder="Catatan tambahan (opsional)" value="{{ old('catatan') }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none">
                </div>
            </div>
            
            {{-- Parameter dari Modal (Readonly) --}}
            <div class="mt-4 pt-4 border-t border-gray-100 flex gap-4">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Kategori Waktu Makan</label>
                    <input type="text" value="{{ request('waktu') }}" readonly class="w-full rounded-xl bg-gray-50 border border-gray-200 px-4 py-2 text-sm text-gray-600 outline-none">
                    <input type="hidden" name="kategori_waktu" value="{{ request('waktu') }}">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Kategori Porsi</label>
                    <input type="text" value="{{ request('porsi') }}" readonly class="w-full rounded-xl bg-gray-50 border border-gray-200 px-4 py-2 text-sm text-gray-600 outline-none">
                    <input type="hidden" name="kategori_porsi" value="{{ request('porsi') }}">
                </div>
            </div>
        </div>

        {{-- ============ SECTION 2: TARGET AKG & BIAYA ============ --}}
        <div class="rounded-2xl border border-primary-100 bg-primary-50 shadow-sm p-6 mb-5">
            <h2 class="text-base font-extrabold text-primary-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-bullseye text-primary-600"></i> Target AKG & Biaya
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach([
                    ['Target Kalori (kkal)', 'target_kalori', '2000', request('kalori')],
                    ['Target Protein (gram)', 'target_protein', '60', request('protein')],
                    ['Target Karbohidrat (gram)', 'target_karbohidrat', '300', request('karbo')],
                    ['Target Lemak (gram)', 'target_lemak', '65', request('lemak')],
                ] as [$label, $name, $placeholder, $reqVal])
                <div>
                    <label class="block text-xs font-semibold text-primary-700 mb-1">{{ $label }}</label>
                    <input type="number" step="0.01" name="{{ $name }}" placeholder="{{ $placeholder }}"
                           value="{{ old($name, $reqVal) }}" onkeyup="updateSelisih()"
                           class="target-input w-full rounded-xl border border-primary-200 bg-white px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-300 focus:border-primary-500 outline-none" required>
                    @error($name)<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                @endforeach

                {{-- Khusus Target Biaya (Input dengan Mask Rupiah) --}}
                <div>
                    <label class="block text-xs font-semibold text-primary-700 mb-1">Target Biaya (Rp)</label>
                    <div class="relative">
                        <input type="text" id="targetBiayaMask" placeholder="15.000"
                               value="{{ old('target_biaya', request('biaya_max')) }}"
                               class="w-full rounded-xl border border-primary-200 bg-white px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-300 focus:border-primary-500 outline-none" required>
                        <input type="hidden" name="target_biaya" id="targetBiayaReal" class="target-input" value="{{ old('target_biaya', request('biaya_max')) }}">
                    </div>
                    @error('target_biaya')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="mt-4 text-xs text-primary-800 font-medium">
                Selisih Biaya: <span id="selisih-biaya">- Rp 0</span>
            </div>
        </div>

        {{-- ============ SECTION 3: KOMBINASI BAHAN ============ --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-6 mb-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-extrabold text-gray-700 flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked text-blue-600"></i> Kombinasi Bahan
                </h2>
                <button type="button" onclick="tambahBaris()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 ring-1 ring-blue-200 text-sm font-bold hover:bg-blue-100 transition">
                    <i class="fa-solid fa-plus"></i> Tambah Bahan
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="bahansKombinasiTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-600">Bahan</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-600 w-28">Jumlah</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-600 w-24">Satuan</th>
                            <th class="px-3 py-2 text-right text-xs font-bold text-gray-600 w-28">Kalori</th>
                            <th class="px-3 py-2 text-right text-xs font-bold text-gray-600 w-28">Biaya</th>
                            <th class="px-3 py-2 text-center text-xs font-bold text-gray-600 w-16"></th>
                        </tr>
                    </thead>
                    <tbody id="bahansKombinasiBody">
                        {{-- Baris akan ditambahkan via JS --}}
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-gray-300 bg-gray-50 font-bold text-sm">
                            <td colspan="3" class="px-3 py-3 text-right text-gray-600">Total:</td>
                            <td class="px-3 py-3 text-right text-primary-700" id="totalKalori">0 kkal</td>
                            <td class="px-3 py-3 text-right text-primary-700" id="totalBiaya">Rp 0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @error('bahan_id')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- ============ TOMBOL SUBMIT ============ --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('ahli-gizi.rekomendasi.index') }}"
               class="px-5 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition text-sm">Batal</a>
            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-primary-600 text-white font-bold hover:bg-primary-700 transition text-sm shadow-sm">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Rekomendasi
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    @if(session('success')) window.laravelSuccessMessage = "{{ session('success') }}"; @endif
    @if(session('error'))   window.laravelErrorMessage = "{{ session('error') }}"; @endif

    const bahansData = {!! json_encode($bahans->map(fn($b) => [
        'id'                     => $b->id,
        'nama_bahan'             => $b->nama_bahan,
        'satuan'                 => $b->satuan,
        'kalori_per_satuan'      => (float) $b->kalori_per_satuan,
        'protein_per_satuan'     => (float) $b->protein_per_satuan,
        'karbohidrat_per_satuan' => (float) $b->karbohidrat_per_satuan,
        'lemak_per_satuan'       => (float) $b->lemak_per_satuan,
        'harga_per_satuan'       => (float) $b->harga_per_satuan,
    ])->values()->all()) !!};

    let barisCount = 0;

    function tambahBaris() {
        barisCount++;
        const tbody = document.getElementById('bahansKombinasiBody');
        const row = document.createElement('tr');
        row.id = 'baris-' + barisCount;
        row.className = 'border-b border-gray-100 hover:bg-gray-50';

        const options = bahansData.map(b => `<option value="${b.id}" data-satuan="${b.satuan}" data-kalori="${b.kalori_per_satuan}" data-harga="${b.harga_per_satuan}">${b.nama_bahan}</option>`).join('');

        row.innerHTML = `
            <td class="px-2 py-2">
                <select name="bahan_id[]" onchange="updateBaris(${barisCount})"
                    class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
                    <option value="">-- Pilih Bahan --</option>
                    ${options}
                </select>
            </td>
            <td class="px-2 py-2">
                <input type="number" name="jumlah[]" id="jumlah-${barisCount}" step="0.01" min="0.01" value="1"
                    onchange="hitungBaris(${barisCount})"
                    class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-200 outline-none" required>
            </td>
            <td class="px-2 py-2 text-xs text-gray-500" id="satuan-${barisCount}">—</td>
            <td class="px-2 py-2 text-right text-xs font-medium text-gray-700" id="kal-${barisCount}">0</td>
            <td class="px-2 py-2 text-right text-xs font-medium text-gray-700" id="harga-${barisCount}">0</td>
            <td class="px-2 py-2 text-center">
                <button type="button" onclick="hapusBaris(${barisCount})"
                    class="h-7 w-7 flex items-center justify-center rounded-lg bg-red-100 text-red-600 hover:bg-red-200 transition">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    }

    function updateBaris(id) {
        const sel = document.querySelector(`#baris-${id} select`);
        const opt = sel.options[sel.selectedIndex];
        document.getElementById('satuan-' + id).textContent = opt.dataset.satuan ?? '—';
        hitungBaris(id);
    }

    function hitungBaris(id) {
        const sel   = document.querySelector(`#baris-${id} select`);
        const opt   = sel.options[sel.selectedIndex];
        const jml   = parseFloat(document.getElementById('jumlah-' + id)?.value) || 0;
        const kal   = parseFloat(opt.dataset.kalori) || 0;
        const harga = parseFloat(opt.dataset.harga) || 0;

        document.getElementById('kal-' + id).textContent   = (kal * jml).toFixed(1) + ' kkal';
        document.getElementById('harga-' + id).textContent = 'Rp ' + (harga * jml).toLocaleString('id-ID');
        hitungTotal();
    }

    function hapusBaris(id) {
        document.getElementById('baris-' + id)?.remove();
        hitungTotal();
    }

    function hitungTotal() {
        let totalKal = 0, totalHarga = 0;
        document.querySelectorAll('#bahansKombinasiBody tr').forEach(row => {
            const sel   = row.querySelector('select');
            const input = row.querySelector('input[type=number]');
            if (!sel || !input) return;
            const opt   = sel.options[sel.selectedIndex];
            const jml   = parseFloat(input.value) || 0;
            totalKal   += (parseFloat(opt?.dataset?.kalori) || 0) * jml;
            totalHarga += (parseFloat(opt?.dataset?.harga) || 0) * jml;
        });
        document.getElementById('totalKalori').textContent = totalKal.toFixed(1) + ' kkal';
        document.getElementById('totalBiaya').textContent  = 'Rp ' + totalHarga.toLocaleString('id-ID');
        updateSelisih();
    }

    function updateSelisih() {
        const totalHarga = parseFloat(document.getElementById('targetBiayaReal').value) || 0;
        let currentTotal = 0;
        document.querySelectorAll('#bahansKombinasiBody tr').forEach(row => {
            const sel   = row.querySelector('select');
            const input = row.querySelector('input[type=number]');
            if (!sel || !input) return;
            const opt   = sel.options[sel.selectedIndex];
            const jml   = parseFloat(input.value) || 0;
            currentTotal += (parseFloat(opt?.dataset?.harga) || 0) * jml;
        });
        const selisihBiaya = currentTotal - totalHarga;
        document.getElementById('selisih-biaya').textContent = (selisihBiaya > 0 ? '+ ' : '') + 'Rp ' + selisihBiaya.toLocaleString('id-ID');
        document.getElementById('selisih-biaya').className = 'font-bold ' + (selisihBiaya > 0 ? 'text-red-500' : 'text-blue-500');
    }

    // Input Mask Rupiah untuk Target Biaya
    const targetBiayaMask = document.getElementById('targetBiayaMask');
    const targetBiayaReal = document.getElementById('targetBiayaReal');

    function formatRupiahMask(val) {
        if (!val) return '';
        return parseInt(val, 10).toLocaleString('id-ID');
    }

    if (targetBiayaReal.value) {
        targetBiayaMask.value = formatRupiahMask(targetBiayaReal.value);
    }

    targetBiayaMask.addEventListener('input', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        targetBiayaReal.value = val;
        this.value = formatRupiahMask(val);
        updateSelisih();
    });

    tambahBaris();

    document.getElementById('rekomendasiForm').addEventListener('submit', function(e) {
        const rows = document.querySelectorAll('#bahansKombinasiBody tr');
        if (rows.length === 0) {
            e.preventDefault();
            Swal.fire('Perhatian', 'Tambahkan minimal 1 bahan dalam rekomendasi!', 'warning');
            return;
        }
        let valid = true;
        rows.forEach(row => {
            const sel = row.querySelector('select');
            if (!sel || !sel.value) { valid = false; }
        });
        if (!valid) {
            e.preventDefault();
            Swal.fire('Perhatian', 'Pastikan semua bahan telah dipilih!', 'warning');
        }
    });
</script>
@endpush
@endsection


