<x-guest-layout>
    <!-- Header/Judul Form -->
    <div class="mb-8 text-center sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">SPPG SUKASIRNA</h2>
        <p class="text-sm text-slate-500 mt-2">Silakan masuk menggunakan kredensial resmi Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">{{ __('Alamat Email') }}</label>
            <div class="mt-1.5 relative rounded-md shadow-sm">
                <!-- Icon Email -->
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="block w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg focus:ring-[#0f4c81] focus:border-[#0f4c81] sm:text-sm text-slate-900 bg-slate-50 hover:bg-white transition-colors"
                    placeholder="example@gmail.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700">{{ __('Kata Sandi') }}</label>
            <div class="mt-1.5 relative rounded-md shadow-sm">
                <!-- Icon Password -->
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="block w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg focus:ring-[#0f4c81] focus:border-[#0f4c81] sm:text-sm text-slate-900 bg-slate-50 hover:bg-white transition-colors"
                    placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-2">
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                    class="h-4 w-4 text-[#0f4c81] focus:ring-[#0f4c81] border-slate-300 rounded cursor-pointer">
                <label for="remember_me" class="ml-2 block text-sm text-slate-600 cursor-pointer">
                    {{ __('Ingat Sesi Saya') }}
                </label>
            </div>

            @if (Route::has('password.request'))
                <div class="text-sm">
                    <a href="{{ route('password.request') }}" class="font-medium text-[#0f4c81] hover:text-[#0b3961] transition-colors">
                        {{ __('Lupa kata sandi?') }}
                    </a>
                </div>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-[#0f4c81] hover:bg-[#0b3961] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0f4c81] transition-all">
                {{ __('Masuk') }}
            </button>
        </div>

        <!-- Security Note -->
        <div class="mt-6 text-center">
            <p class="text-xs text-slate-500 flex items-center justify-center gap-1">
                <svg class="w-4 h-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                Sistem Informasi Internal & Terenkripsi
            </p>
        </div>
    </form>
</x-guest-layout>