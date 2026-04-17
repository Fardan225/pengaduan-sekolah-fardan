<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Pengaduan Sekolah') }} - Siswa</title>
    <meta name="description" content="Sistem Pengaduan dan Aspirasi Sekolah - Portal Siswa">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-[Inter] antialiased gradient-bg min-h-screen text-white">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 glass-panel flex flex-col fixed h-full z-30">
            <div class="p-6 border-b border-white/5">
                <h1 class="text-xl font-bold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">
                    📋 Pengaduan
                </h1>
                <p class="text-xs text-white/40 mt-1">Portal Siswa</p>
            </div>
            <nav class="flex-1 p-4 space-y-1">
                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm {{ request()->routeIs('siswa.dashboard') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Riwayat Saya
                </a>
                <a href="{{ route('siswa.aspirations.create') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm {{ request()->routeIs('siswa.aspirations.create') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                    Kirim Aspirasi
                </a>
            </nav>
            <div class="p-4 border-t border-white/5">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center text-sm font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white/80">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-white/40">Siswa</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left text-xs text-white/40 hover:text-red-400 transition-colors px-2 py-1">
                        ← Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64">
            <header class="glass-panel border-b border-white/5 px-8 py-4 sticky top-0 z-20">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-white/90">@yield('title', 'Dashboard Siswa')</h2>
                        <p class="text-xs text-white/40">@yield('subtitle', 'Sampaikan aspirasi dan pengaduanmu')</p>
                    </div>
                    <div class="text-xs text-white/30">
                        {{ now()->format('l, d M Y') }}
                    </div>
                </div>
            </header>

            @if(session('success'))
                <div class="mx-8 mt-4 toast">
                    <div class="glass-card rounded-lg px-4 py-3 flex items-center gap-3 border-l-4 border-emerald-400">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm text-emerald-300">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
