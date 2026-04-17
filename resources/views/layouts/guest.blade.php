<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Pengaduan Sekolah') }}</title>
    <meta name="description" content="Sistem Pengaduan dan Aspirasi Sekolah">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-[Inter] antialiased gradient-bg min-h-screen text-white">
    <div class="min-h-screen flex flex-col justify-center items-center p-6">
        <!-- Logo -->
        <div class="mb-8 text-center fade-in">
            <a href="/" class="inline-block">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-400 via-purple-400 to-cyan-400 bg-clip-text text-transparent">
                    📋 Pengaduan Sekolah
                </h1>
            </a>
            <p class="text-sm text-white/30 mt-2">Sistem Aspirasi & Pengaduan Siswa</p>
        </div>

        <!-- Card -->
        <div class="w-full max-w-md slide-up">
            <div class="glass-panel rounded-2xl p-8">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
