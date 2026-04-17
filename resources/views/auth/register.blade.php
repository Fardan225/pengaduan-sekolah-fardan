<x-guest-layout>
    <h2 class="text-xl font-semibold text-white/90 mb-1">Buat Akun Baru</h2>
    <p class="text-sm text-white/40 mb-6">Daftarkan dirimu sebagai siswa</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label for="name" class="block text-sm text-white/60 mb-2">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="glass-input w-full rounded-lg px-4 py-3 text-sm"
                   placeholder="Nama lengkapmu">
            @error('name')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm text-white/60 mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="glass-input w-full rounded-lg px-4 py-3 text-sm"
                   placeholder="email@contoh.com">
            @error('email')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-sm text-white/60 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="glass-input w-full rounded-lg px-4 py-3 text-sm"
                   placeholder="Minimal 8 karakter">
            @error('password')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm text-white/60 mb-2">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="glass-input w-full rounded-lg px-4 py-3 text-sm"
                   placeholder="Ulangi password">
            @error('password_confirmation')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full py-3 rounded-lg text-sm font-semibold">
            Daftar
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-white/30">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 transition font-medium">Masuk</a>
        </p>
    </div>
</x-guest-layout>
