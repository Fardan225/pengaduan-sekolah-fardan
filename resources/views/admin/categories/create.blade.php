@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('subtitle', 'Buat kategori baru untuk klasifikasi pengaduan')

@section('content')
<div class="max-w-lg">
    <div class="glass-card rounded-xl p-6 slide-up">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <div class="mb-5">
                <label for="name" class="block text-sm text-white/60 mb-2">Nama Kategori</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                       class="glass-input w-full rounded-lg px-4 py-3 text-sm"
                       placeholder="Contoh: Fasilitas, Keamanan, Akademik...">
                @error('name')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-lg text-sm font-medium">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="text-white/40 hover:text-white/70 text-sm transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
