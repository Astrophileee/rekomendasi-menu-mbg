<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'App MBG - Rekomendasi Menu' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.tailwindcss.min.css">
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="flex min-h-screen bg-slate-50">
        @include('layouts.partials.sidebar')
        <div id="sidebarOverlay"
            class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"
            onclick="toggleSidebar()"></div>

        <div class="flex-1 flex flex-col min-w-0">
            @include('layouts.partials.header')

            <main class="flex-1 p-4 sm:p-6">
                <div class="max-w-7xl mx-auto">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 sm:p-6 lg:p-8">
                        @yield('content')
                    </div>
                </div>
            </main>

            <footer class="py-3 text-center text-xs text-slate-400 border-t border-slate-200">
                &copy; {{ date('Y') }} Aplikasi MBG &mdash; Rekomendasi Menu Program Makan Bergizi Gratis
            </footer>
        </div>
    </div>

    {{-- Modal Edit Profil Global --}}
    <div id="globalProfileModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] z-50 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 bg-primary-600 text-white sticky top-0">
                <h2 class="text-lg font-extrabold">Edit Profil</h2>
                <p class="text-xs text-white/90 mt-0.5">Ubah nama atau password Anda.</p>
            </div>
            <form method="POST" action="{{ route('profile.modal-update') }}" class="p-6">
                @csrf
                @method('PATCH')
                
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama / Username</label>
                    <input type="text" name="name" value="{{ Auth::user()?->name }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()?->email }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none" required>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Biarkan kosong jika tidak ingin diubah"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-400 outline-none">
                </div>

                <div class="mt-5 flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeProfileModal()"
                            class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition text-sm">Batal</button>
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl bg-primary-600 text-white font-bold hover:bg-primary-700 transition text-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    @stack('scripts')
    <script>
        function openProfileModal() {
            const m = document.getElementById('globalProfileModal');
            if (m) {
                m.classList.remove('hidden');
                m.classList.add('flex');
            }
        }
        function closeProfileModal() {
            const m = document.getElementById('globalProfileModal');
            if (m) {
                m.classList.add('hidden');
                m.classList.remove('flex');
            }
        }
        // Jika ada pesan error validasi, otomatis buka modal lagi
        @if($errors->has('name') || $errors->has('password'))
            document.addEventListener('DOMContentLoaded', () => {
                openProfileModal();
            });
        @endif
    </script>
</body>
</html>

