@extends('layouts.siswa')

@section('title', 'Kirim Aspirasi')
@section('subtitle', 'Sampaikan aspirasi atau pengaduanmu')

@section('content')
<div class="max-w-2xl">
    <div class="glass-card rounded-xl p-6 slide-up">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/5">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-500/20 to-blue-500/20 flex items-center justify-center">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-white/80">Form Pengaduan</h3>
                <p class="text-xs text-white/40">Isi formulir di bawah untuk mengirim aspirasi</p>
            </div>
        </div>

        <form method="POST" action="{{ route('siswa.aspirations.store') }}">
            @csrf
            <div class="mb-5">
                <label for="category_id" class="block text-sm text-white/60 mb-2">Kategori</label>
                <select name="category_id" id="category_id" required class="glass-select w-full rounded-lg px-4 py-3 text-sm">
                    <option value="">— Pilih Kategori —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="title" class="block text-sm text-white/60 mb-2">Judul Aspirasi</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                       class="glass-input w-full rounded-lg px-4 py-3 text-sm"
                       placeholder="Tuliskan judul singkat pengaduanmu...">
                @error('title')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm text-white/60 mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="6" required
                          class="glass-input w-full rounded-lg px-4 py-3 text-sm resize-none"
                          placeholder="Jelaskan secara detail aspirasi atau pengaduanmu...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary px-6 py-3 rounded-lg text-sm font-medium inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Kirim Aspirasi
                </button>
                <a href="{{ route('siswa.dashboard') }}" class="text-white/40 hover:text-white/70 text-sm transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
