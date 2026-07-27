@extends('layouts.app')

@section('content')
<div class="py-2 px-2">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800">Kelola Bahan</h1>
            <p class="text-sm text-gray-500 mt-1">Data bahan baku beserta nilai gizi dan harga per satuan.</p>
        </div>
        <button onclick="openCreateModal()"
            class="inline-flex items-center gap-2 bg-primary-600 text-white px-5 py-2.5 rounded-xl font-bold shadow-sm hover:bg-primary-700 active:scale-[0.99] transition">
            <i class="fa-solid fa-plus text-sm"></i> Tambah Bahan
        </button>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto p-4">
            <table class="w-full datatable" id="bahansTable">
                <thead>
                    <tr class="bg-primary-50 text-primary-700 ring-1 ring-primary-200 text-sm">
                        <th class="px-4 py-3 text-left font-bold">No</th>
                        <th class="px-4 py-3 text-left font-bold">Nama Bahan</th>
                        <th class="px-4 py-3 text-left font-bold">Kategori</th>
                        <th class="px-4 py-3 text-left font-bold">Satuan</th>
                        <th class="px-4 py-3 text-right font-bold">Stok</th>
                        <th class="px-4 py-3 text-right font-bold">Harga/Satuan</th>
                        <th class="px-4 py-3 text-right font-bold">Kalori</th>
                        <th class="px-4 py-3 text-right font-bold">Protein</th>
                        <th class="px-4 py-3 text-right font-bold">Karbo</th>
                        <th class="px-4 py-3 text-right font-bold">Lemak</th>
                        <th class="px-4 py-3 text-center font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @foreach ($bahans as $i => $bahan)
                    <tr class="bg-white hover:bg-primary-50/40 transition">
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-800">
                            <div class="flex items-center gap-3">
                                <div>{{ $bahan->nama_bahan }}</div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 font-medium">
                            @if ($bahan->kategori === 'Makanan Pokok')
                                <span class="text-orange-600"><i class="fa-solid fa-wheat-awn mr-1"></i> {{ $bahan->kategori }}</span>
                            @elseif ($bahan->kategori === 'Lauk Hewani')
                                <span class="text-rose-600"><i class="fa-solid fa-drumstick-bite mr-1"></i> {{ $bahan->kategori }}</span>
                            @elseif ($bahan->kategori === 'Lauk Nabati')
                                <span class="text-emerald-600"><i class="fa-solid fa-seedling mr-1"></i> {{ $bahan->kategori }}</span>
                            @elseif ($bahan->kategori === 'Sayuran')
                                <span class="text-green-600"><i class="fa-solid fa-carrot mr-1"></i> {{ $bahan->kategori }}</span>
                            @elseif ($bahan->kategori === 'Buah-buahan')
                                <span class="text-purple-600"><i class="fa-solid fa-apple-whole mr-1"></i> {{ $bahan->kategori }}</span>
                            @else
                                {{ $bahan->kategori }}
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $bahan->satuan }}</td>
                        <td class="px-4 py-3 text-sm text-right">
                            @if ($bahan->stok <= 0)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700">Habis</span>
                            @else
                                <span class="font-medium text-gray-800">{{ number_format($bahan->stok, 2) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-right text-gray-700">Rp {{ number_format($bahan->harga_per_satuan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-right text-gray-600">{{ $bahan->kalori_per_satuan }} kkal</td>
                        <td class="px-4 py-3 text-sm text-right text-gray-600">{{ $bahan->protein_per_satuan }} g</td>
                        <td class="px-4 py-3 text-sm text-right text-gray-600">{{ $bahan->karbohidrat_per_satuan }} g</td>
                        <td class="px-4 py-3 text-sm text-right text-gray-600">{{ $bahan->lemak_per_satuan }} g</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button" title="Edit Data"
                                    class="h-8 w-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent transition-all shadow-sm"
                                    onclick='openEditModal(@json($bahan))'>
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </button>
                                <form action="{{ route('pengelola-bahan.bahans.destroy', $bahan->id) }}" method="POST"
                                      onsubmit="confirmDelete(event, this)">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Hapus Bahan"
                                        class="h-8 w-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-500 hover:text-white border border-red-200 hover:border-transparent transition-all shadow-sm">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ========================= MODAL TAMBAH ========================= --}}
<div id="createModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] z-50 p-4">
    <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-gray-100 overflow-hidden max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 bg-blue-50 text-blue-600 hover:bg-blue-100 ring-1 ring-blue-200 sticky top-0">
            <h2 class="text-lg font-extrabold">Tambah Bahan</h2>
            <p class="text-xs text-white/90 mt-0.5">Nilai gizi dihitung per satuan bahan.</p>
        </div>
        <form method="POST" action="{{ route('pengelola-bahan.bahans.store') }}" class="p-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Bahan</label>
                    <input type="text" name="nama_bahan" placeholder="Contoh: Beras Putih"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
                </div>
                <div class="sm:col-span-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
                    <select name="kategori" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach(['Makanan Pokok', 'Lauk Hewani', 'Lauk Nabati', 'Sayuran', 'Buah-buahan'] as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Satuan</label>
                    <select name="satuan" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
                        <option value="">-- Pilih Satuan --</option>
                        @foreach(['gram','kg','liter','ml','buah','porsi','sendok makan','sendok teh'] as $s)
                        <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Stok</label>
                    <input type="number" name="stok" placeholder="0" step="0.01" min="0"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Harga per Satuan (Rp)</label>
                    <input type="number" name="harga_per_satuan" placeholder="0" step="0.01" min="0"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4">
                <div class="text-xs font-bold text-blue-700 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-leaf"></i> Nilai Gizi per Satuan
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach([
                        ['Kalori (kkal)', 'kalori_per_satuan'],
                        ['Protein (gram)', 'protein_per_satuan'],
                        ['Karbohidrat (gram)', 'karbohidrat_per_satuan'],
                        ['Lemak (gram)', 'lemak_per_satuan'],
                        ['Serat (gram)', 'serat_per_satuan'],
                    ] as [$label, $name])
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">{{ $label }}</label>
                        <input type="number" name="{{ $name }}" placeholder="0" step="0.01" min="0" value="0"
                               class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Keterangan</label>
                <textarea name="keterangan" rows="2" placeholder="Keterangan tambahan (opsional)"
                          class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none"></textarea>
            </div>

            <div class="mt-5 flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeCreateModal()"
                        class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition text-sm">Batal</button>
                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 ring-1 ring-blue-200 font-bold hover:bg-blue-100 transition text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ========================= MODAL EDIT ========================= --}}
<div id="editModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] z-50 p-4">
    <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-gray-100 overflow-hidden max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 bg-primary-600 text-white sticky top-0">
            <h2 class="text-lg font-extrabold">Edit Bahan</h2>
            <p class="text-xs text-white/90 mt-0.5">Perbarui data bahan.</p>
        </div>
        <form method="POST" id="editForm" class="p-6">
            @csrf @method('PATCH')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Bahan</label>
                    <input type="text" id="e_nama" name="nama_bahan"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                </div>
                <div class="sm:col-span-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
                    <select id="e_kategori" name="kategori" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach(['Makanan Pokok', 'Lauk Hewani', 'Lauk Nabati', 'Sayuran', 'Buah-buahan'] as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Satuan</label>
                    <select id="e_satuan" name="satuan" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                        @foreach(['gram','kg','liter','ml','buah','porsi','sendok makan','sendok teh'] as $s)
                        <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Stok</label>
                    <input type="number" id="e_stok" name="stok" step="0.01" min="0"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Harga per Satuan (Rp)</label>
                    <input type="number" id="e_harga" name="harga_per_satuan" step="0.01" min="0"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                </div>
            </div>
            <div class="mt-4 rounded-xl border border-primary-100 bg-primary-50 p-4">
                <div class="text-xs font-bold text-primary-700 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-leaf"></i> Nilai Gizi per Satuan
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach([
                        ['Kalori (kkal)', 'e_kalori', 'kalori_per_satuan'],
                        ['Protein (gram)', 'e_protein', 'protein_per_satuan'],
                        ['Karbohidrat (gram)', 'e_karbo', 'karbohidrat_per_satuan'],
                        ['Lemak (gram)', 'e_lemak', 'lemak_per_satuan'],
                        ['Serat (gram)', 'e_serat', 'serat_per_satuan'],
                    ] as [$label, $id, $name])
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">{{ $label }}</label>
                        <input type="number" id="{{ $id }}" name="{{ $name }}" step="0.01" min="0"
                               class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Keterangan</label>
                <textarea id="e_keterangan" name="keterangan" rows="2"
                          class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none"></textarea>
            </div>
            <div class="mt-5 flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition text-sm">Batal</button>
                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-primary-600 text-white font-bold hover:bg-primary-700 transition text-sm">Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    @if(session('success')) window.laravelSuccessMessage = "{{ session('success') }}"; @endif
    @if(session('error'))   window.laravelErrorMessage = "{{ session('error') }}"; @endif

    function openCreateModal() {
        const m = document.getElementById('createModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeCreateModal() {
        const m = document.getElementById('createModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    function openEditModal(bahan) {
        document.getElementById('e_nama').value        = bahan.nama_bahan;
        document.getElementById('e_kategori').value    = bahan.kategori;
        document.getElementById('e_satuan').value      = bahan.satuan;
        document.getElementById('e_stok').value        = bahan.stok;
        document.getElementById('e_harga').value       = bahan.harga_per_satuan;
        document.getElementById('e_kalori').value      = bahan.kalori_per_satuan;
        document.getElementById('e_protein').value     = bahan.protein_per_satuan;
        document.getElementById('e_karbo').value       = bahan.karbohidrat_per_satuan;
        document.getElementById('e_lemak').value       = bahan.lemak_per_satuan;
        document.getElementById('e_serat').value       = bahan.serat_per_satuan;
        document.getElementById('e_keterangan').value  = bahan.keterangan ?? '';
        document.getElementById('editForm').action     = '/pengelola-bahan/bahans/' + bahan.id;
        const m = document.getElementById('editModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeEditModal() {
        const m = document.getElementById('editModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    document.addEventListener('click', (e) => {
        if (e.target?.id === 'createModal') closeCreateModal();
        if (e.target?.id === 'editModal')   closeEditModal();
    });
    function confirmDelete(event, form) {
        event.preventDefault();
        Swal.fire({
            title: 'Hapus bahan ini?',
            text: 'Data bahan akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(r => { if (r.isConfirmed) form.submit(); });
    }
</script>
@endpush
@endsection


