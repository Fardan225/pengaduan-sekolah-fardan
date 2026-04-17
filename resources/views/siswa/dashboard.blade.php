@extends('layouts.siswa')

@section('title', 'Riwayat Aspirasi')
@section('subtitle', 'Pantau status aspirasi dan pengaduanmu')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="glass-card rounded-xl p-5 stat-card stat-total slide-up" style="animation-delay: 0.1s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-white/40 uppercase tracking-wider">Total Saya</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $totalCount }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>
    </div>
    <div class="glass-card rounded-xl p-5 stat-card stat-pending slide-up" style="animation-delay: 0.2s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-white/40 uppercase tracking-wider">Menunggu</p>
                <p class="text-3xl font-bold text-amber-400 mt-1">{{ $pendingCount }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-amber-500/10 flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>
    <div class="glass-card rounded-xl p-5 stat-card stat-processing slide-up" style="animation-delay: 0.3s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-white/40 uppercase tracking-wider">Diproses</p>
                <p class="text-3xl font-bold text-blue-400 mt-1">{{ $processingCount }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </div>
        </div>
    </div>
    <div class="glass-card rounded-xl p-5 stat-card stat-completed slide-up" style="animation-delay: 0.4s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-white/40 uppercase tracking-wider">Selesai</p>
                <p class="text-3xl font-bold text-emerald-400 mt-1">{{ $completedCount }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>
</div>

<!-- Aspirations Grid -->
<div class="flex items-center justify-between mb-6">
    <h3 class="text-white/60 text-sm">Riwayat Aspirasi Saya</h3>
    <a href="{{ route('siswa.aspirations.create') }}" class="btn-primary px-5 py-2.5 rounded-lg text-sm font-medium inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Kirim Aspirasi Baru
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($aspirations as $aspiration)
        <div class="glass-card rounded-xl p-5 flex flex-col slide-up" style="animation-delay: {{ $loop->index * 0.1 }}s">
            <div class="flex items-center justify-between mb-3">
                <span class="px-2.5 py-1 rounded-full text-xs bg-white/5 border border-white/10">{{ $aspiration->category->name }}</span>
                <span class="px-2.5 py-1 rounded-full text-xs status-{{ $aspiration->status }}">
                    {{ $aspiration->status === 'pending' ? '⏳ Menunggu' : ($aspiration->status === 'processing' ? '🔄 Diproses' : '✅ Selesai') }}
                </span>
            </div>
            <h4 class="text-white/90 font-semibold mb-2">{{ $aspiration->title }}</h4>
            <p class="text-white/50 text-sm leading-relaxed mb-4 flex-1 line-clamp-3">{{ $aspiration->description }}</p>

            @if($aspiration->feedback)
                <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-lg p-3 mb-3">
                    <p class="text-xs text-indigo-300 font-medium mb-1">💬 Balasan Admin:</p>
                    <p class="text-xs text-white/60 leading-relaxed">{{ $aspiration->feedback }}</p>
                </div>
            @endif

            <div class="text-xs text-white/30 mt-auto pt-3 border-t border-white/5">
                {{ $aspiration->created_at->diffForHumans() }}
            </div>
        </div>
    @empty
        <div class="col-span-3 text-center py-16">
            <div class="text-white/20">
                <svg class="w-20 h-20 mx-auto mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <p class="text-sm mb-4">Kamu belum mengirim aspirasi apapun</p>
                <a href="{{ route('siswa.aspirations.create') }}" class="btn-primary px-6 py-2.5 rounded-lg text-sm font-medium inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Kirim Aspirasi Pertamamu
                </a>
            </div>
        </div>
    @endforelse
</div>

@if($aspirations->hasPages())
    <div class="mt-6">
        {{ $aspirations->links() }}
    </div>
@endif
@endsection
