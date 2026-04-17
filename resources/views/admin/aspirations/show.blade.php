@extends('layouts.admin')

@section('title', 'Detail Aspirasi')
@section('subtitle', 'Lihat detail dan berikan tanggapan')

@section('content')
<div class="max-w-3xl">
    <!-- Aspiration Detail -->
    <div class="glass-card rounded-xl p-6 mb-6 slide-up">
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500/50 to-purple-500/50 flex items-center justify-center text-lg font-bold">
                    {{ strtoupper(substr($aspiration->user->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white/90">{{ $aspiration->user->name }}</h3>
                    <p class="text-xs text-white/40">{{ $aspiration->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            <span class="px-3 py-1.5 rounded-full text-xs status-{{ $aspiration->status }}">
                {{ $aspiration->status === 'pending' ? 'Menunggu' : ($aspiration->status === 'processing' ? 'Diproses' : 'Selesai') }}
            </span>
        </div>

        <div class="mb-4">
            <span class="px-2.5 py-1 rounded-full text-xs bg-white/5 border border-white/10">{{ $aspiration->category->name }}</span>
        </div>

        <h4 class="text-white/90 font-semibold text-lg mb-3">{{ $aspiration->title }}</h4>
        <p class="text-white/60 text-sm leading-relaxed whitespace-pre-wrap">{{ $aspiration->description }}</p>
    </div>

    <!-- Update Form -->
    <div class="glass-card rounded-xl p-6 slide-up" style="animation-delay: 0.2s">
        <h4 class="text-sm font-semibold text-white/70 mb-4 uppercase tracking-wider">Tanggapan Admin</h4>
        <form method="POST" action="{{ route('admin.aspirations.update', $aspiration) }}">
            @csrf
            @method('PUT')
            <div class="mb-5">
                <label class="block text-sm text-white/60 mb-2">Status Penyelesaian</label>
                <select name="status" class="glass-select w-full rounded-lg px-4 py-3 text-sm">
                    <option value="pending" {{ $aspiration->status === 'pending' ? 'selected' : '' }}>⏳ Menunggu (Pending)</option>
                    <option value="processing" {{ $aspiration->status === 'processing' ? 'selected' : '' }}>🔄 Sedang Diproses</option>
                    <option value="completed" {{ $aspiration->status === 'completed' ? 'selected' : '' }}>✅ Selesai</option>
                </select>
            </div>
            <div class="mb-5">
                <label class="block text-sm text-white/60 mb-2">Umpan Balik / Feedback</label>
                <textarea name="feedback" rows="4" class="glass-input w-full rounded-lg px-4 py-3 text-sm resize-none"
                          placeholder="Tulis tanggapan atau umpan balik untuk siswa...">{{ old('feedback', $aspiration->feedback) }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-lg text-sm font-medium">Simpan Tanggapan</button>
                <a href="{{ route('admin.dashboard') }}" class="text-white/40 hover:text-white/70 text-sm transition">← Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
