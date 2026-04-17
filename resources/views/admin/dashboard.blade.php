@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Kelola semua aspirasi dan pengaduan siswa')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="glass-card rounded-xl p-5 stat-card stat-total slide-up" style="animation-delay: 0.1s">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-white/40 uppercase tracking-wider">Total Aspirasi</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $totalAspirations }}</p>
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

<!-- Filter Section -->
<div class="glass-card rounded-xl p-6 mb-6 slide-up" style="animation-delay: 0.5s">
    <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
        <div>
            <label class="block text-xs text-white/40 mb-1.5">Kategori</label>
            <select name="category_id" class="glass-select w-full rounded-lg px-3 py-2.5 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-white/40 mb-1.5">Status</label>
            <select name="status" class="glass-select w-full rounded-lg px-3 py-2.5 text-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-white/40 mb-1.5">Nama Siswa</label>
            <input type="text" name="student" value="{{ request('student') }}" placeholder="Cari siswa..." class="glass-input w-full rounded-lg px-3 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-xs text-white/40 mb-1.5">Bulan</label>
            <select name="month" class="glass-select w-full rounded-lg px-3 py-2.5 text-sm">
                <option value="">Semua Bulan</option>
                @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                @endfor
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary px-5 py-2.5 rounded-lg text-sm font-medium flex-1">Filter</button>
            <a href="{{ route('admin.dashboard') }}" class="glass-input px-3 py-2.5 rounded-lg text-sm text-center hover:bg-white/10 transition">Reset</a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="glass-card rounded-xl overflow-hidden slide-up" style="animation-delay: 0.6s">
    <table class="glass-table">
        <thead>
            <tr>
                <th class="text-left">Siswa</th>
                <th class="text-left">Judul</th>
                <th class="text-left">Kategori</th>
                <th class="text-left">Status</th>
                <th class="text-left">Tanggal</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aspirations as $aspiration)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500/50 to-purple-500/50 flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr($aspiration->user->name, 0, 1)) }}
                            </div>
                            <span>{{ $aspiration->user->name }}</span>
                        </div>
                    </td>
                    <td class="max-w-[200px] truncate">{{ $aspiration->title }}</td>
                    <td>
                        <span class="px-2.5 py-1 rounded-full text-xs bg-white/5 border border-white/10">{{ $aspiration->category->name }}</span>
                    </td>
                    <td>
                        <span class="px-2.5 py-1 rounded-full text-xs status-{{ $aspiration->status }}">
                            {{ $aspiration->status === 'pending' ? 'Menunggu' : ($aspiration->status === 'processing' ? 'Diproses' : 'Selesai') }}
                        </span>
                    </td>
                    <td class="text-white/50 text-xs">{{ $aspiration->created_at->format('d M Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.aspirations.show', $aspiration) }}" class="inline-flex items-center gap-1 text-indigo-400 hover:text-indigo-300 text-xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-12">
                        <div class="text-white/20">
                            <svg class="w-16 h-16 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-sm">Belum ada aspirasi yang masuk</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($aspirations->hasPages())
        <div class="p-4 border-t border-white/5">
            {{ $aspirations->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
