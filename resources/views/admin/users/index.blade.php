@extends('layouts.app')

@section('content')
<div class="py-2 px-2">
    {{-- HEADER + BUTTON --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800">Kelola User</h1>
            <p class="text-sm text-gray-500 mt-1">Manajemen pengguna dan role dalam sistem MBG.</p>
        </div>
        <button onclick="openCreateModal()"
            class="inline-flex items-center gap-2 bg-primary-600 text-white px-5 py-2.5 rounded-xl font-bold shadow-sm hover:bg-primary-700 active:scale-[0.99] transition">
            <i class="fa-solid fa-user-plus text-sm"></i> Tambah User
        </button>
    </div>

    {{-- TABLE --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        {{--  <div class="h-1.5 w-full bg-primary-600"></div>  --}}
        <div class="overflow-x-auto p-4">
            <table class="w-full datatable" id="usersTable">
                <thead>
                    <tr class="bg-primary-50 text-primary-700 ring-1 ring-primary-200 text-sm">
                        <th class="px-4 py-3 text-left text-sm font-bold">No</th>
                        <th class="px-4 py-3 text-left text-sm font-bold">Nama</th>
                        <th class="px-4 py-3 text-left text-sm font-bold">Email</th>
                        <th class="px-4 py-3 text-left text-sm font-bold">Jabatan</th>
                        <th class="px-4 py-3 text-left text-sm font-bold">Role</th>
                        <th class="px-4 py-3 text-center text-sm font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($users as $i => $user)
                    <tr class="bg-white hover:bg-primary-50/40 transition">
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                {{--  <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center font-bold text-xs ring-1 ring-primary-200">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>  --}}
                                <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->jabatan ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @foreach ($user->roles as $role)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-blue-50 text-[#0f4c81] border border-blue-200 shadow-sm">
                                <i class="fa-solid fa-user-shield opacity-70"></i> {{ $role->name }}
                            </span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button" title="Edit Data"
                                    data-id="{{ $user->id }}"
                                    data-nama="{{ $user->name }}"
                                    data-email="{{ $user->email }}"
                                    data-jabatan="{{ $user->jabatan }}"
                                    data-role="{{ $user->roles->first()?->name }}"
                                    onclick="openEditModal(this.dataset.id, this.dataset.nama, this.dataset.email, this.dataset.jabatan, this.dataset.role)"
                                    class="h-8 w-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent transition-all shadow-sm">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </button>
                                <button type="button" title="Reset Password"
                                    onclick="confirmResetPassword({{ $user->id }})"
                                    class="h-8 w-8 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white border border-amber-200 hover:border-transparent transition-all shadow-sm">
                                    <i class="fa-solid fa-key text-xs"></i>
                                </button>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="confirmDelete(event, this)">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Hapus Pengguna"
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
<div id="createModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] z-50">
    <div class="w-full max-w-md mx-4 rounded-2xl bg-white shadow-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-primary-600 text-white">
            <h2 class="text-lg font-extrabold">Tambah User</h2>
            <p class="text-xs text-white/90 mt-0.5">Password default: <strong>password</strong></p>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                <input type="text" name="name" placeholder="Nama lengkap"
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Email</label>
                <input type="email" name="email" placeholder="email@example.com"
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                @error('email')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Jabatan</label>
                <input type="text" name="jabatan" placeholder="Jabatan (opsional)"
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Role</label>
                <select name="role" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach ($roles as $role)
                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mt-5 flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeCreateModal()"
                        class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition text-sm">Batal</button>
                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-primary-600 text-white font-bold hover:bg-primary-700 transition text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ========================= MODAL EDIT ========================= --}}
<div id="editModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] z-50">
    <div class="w-full max-w-md mx-4 rounded-2xl bg-white shadow-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-primary-600 text-white">
            <h2 class="text-lg font-extrabold">Edit User</h2>
            <p class="text-xs text-white/90 mt-0.5">Perbarui data pengguna.</p>
        </div>
        <form method="POST" id="editForm" class="p-6 space-y-3">
            @csrf @method('PATCH')
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                <input type="text" id="edit_name" name="name"
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Email</label>
                <input type="email" id="edit_email" name="email"
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Jabatan</label>
                <input type="text" id="edit_jabatan" name="jabatan"
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Role</label>
                <select id="edit_role" name="role" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none" required>
                    @foreach ($roles as $role)
                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mt-5 flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition text-sm">Batal</button>
                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 ring-1 ring-blue-200 font-bold hover:bg-blue-100 transition text-sm">Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    @if(session('success'))
        window.laravelSuccessMessage = "{{ session('success') }}";
    @endif
    @if(session('error'))
        window.laravelErrorMessage = "{{ session('error') }}";
    @endif

    function openCreateModal() {
        const m = document.getElementById('createModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeCreateModal() {
        const m = document.getElementById('createModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    function openEditModal(id, name, email, jabatan, role) {
        document.getElementById('edit_name').value    = name;
        document.getElementById('edit_email').value   = email;
        document.getElementById('edit_jabatan').value = jabatan ?? '';
        document.getElementById('edit_role').value    = role ?? '';
        document.getElementById('editForm').action    = '/admin/users/' + id;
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
            title: 'Hapus user ini?',
            text: 'Data user akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(r => { if (r.isConfirmed) form.submit(); });
    }

    function confirmResetPassword(userId) {
        Swal.fire({
            title: 'Reset Password?',
            text: 'Password akan direset ke default: "password"',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d97706',
            confirmButtonText: 'Ya, reset!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(r => {
            if (r.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/users/' + userId + '/reset-password';
                const csrf = document.createElement('input');
                csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';
                const method = document.createElement('input');
                method.type = 'hidden'; method.name = '_method'; method.value = 'PATCH';
                form.appendChild(csrf); form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endpush
@endsection


