<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-xl font-semibold text-white/90 mb-1">Selamat Datang!</h2>
    <p class="text-sm text-white/40 mb-6">Masuk ke akunmu untuk melanjutkan</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm text-white/60 mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="glass-input w-full rounded-lg px-4 py-3 text-sm"
                   placeholder="email@contoh.com">
            @error('email')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-sm text-white/60 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="glass-input w-full rounded-lg px-4 py-3 text-sm"
                   placeholder="••••••••">
            @error('password')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="w-4 h-4 rounded border-white/20 bg-white/5 text-indigo-500 focus:ring-indigo-500/30">
                <span class="text-sm text-white/50">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-indigo-400 hover:text-indigo-300 transition">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full py-3 rounded-lg text-sm font-semibold">
            Masuk
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-white/30">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300 transition font-medium">Daftar</a>
        </p>
    </div>
</x-guest-layout>
