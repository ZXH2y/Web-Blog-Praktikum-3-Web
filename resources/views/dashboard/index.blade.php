@extends('layouts.aplikasi')

@section('judul', 'Dashboard')

@section('isi')
{{-- Header --}}
<div class="mb-8 animate-fadeInUp">
    <div class="flex items-center gap-3 mb-2">
        <div class="w-2 h-8 rounded-full bg-gradient-to-b from-forest-400 to-forest-600"></div>
        <h1 class="text-2xl md:text-3xl font-display font-bold text-white">Dashboard</h1>
    </div>
    <p class="text-white/40 text-sm ml-5">Selamat datang kembali, <span class="text-forest-400">{{ $user->nama }}</span></p>
</div>

{{-- Welcome Card --}}
<div class="glass rounded-2xl p-6 md:p-8 mb-8 animate-fadeInUp delay-100">
    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-forest-400 to-forest-600 flex items-center justify-center text-white text-2xl font-bold shadow-lg flex-shrink-0">
            {{ strtoupper(substr($user->nama, 0, 1)) }}
        </div>
        <div class="flex-1">
            <h2 class="text-xl font-bold text-white mb-1">Halo, {{ $user->nama }}!</h2>
            <p class="text-white/40 text-sm mb-3">Terima kasih telah bergabung dalam misi menjaga lingkungan kita bersama.</p>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                    {{ $user->role === 'admin' ? 'bg-amber-500/20 text-amber-400 border border-amber-500/20' : 'bg-forest-500/20 text-forest-400 border border-forest-500/20' }}">
                    <i data-lucide="{{ $user->role === 'admin' ? 'shield' : 'user' }}" class="w-3 h-3"></i>
                    {{ $user->role }}
                </span>
                <span class="text-white/20 text-xs">
                    <i data-lucide="mail" class="w-3 h-3 inline mr-1"></i>
                    {{ $user->email }}
                </span>
            </div>
        </div>
        <a href="/postingan/tambah" class="btn-glow inline-flex items-center gap-2 px-6 py-3 rounded-xl text-white font-semibold text-sm flex-shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Postingan
        </a>
    </div>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    {{-- Postingan Saya --}}
    <div class="glass-card rounded-2xl p-6 animate-fadeInUp delay-200">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-forest-500/15 flex items-center justify-center">
                <i data-lucide="file-text" class="w-6 h-6 text-forest-400"></i>
            </div>
            <span class="text-[10px] text-forest-400 font-bold uppercase tracking-widest">Milik Saya</span>
        </div>
        <h3 class="text-3xl font-bold text-white mb-1">{{ $jumlahPostinganSaya }}</h3>
        <p class="text-white/40 text-sm">Postingan yang Anda tulis</p>
    </div>

    {{-- Total Postingan --}}
    <div class="glass-card rounded-2xl p-6 animate-fadeInUp delay-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-blue-500/15 flex items-center justify-center">
                <i data-lucide="layers" class="w-6 h-6 text-blue-400"></i>
            </div>
            <span class="text-[10px] text-blue-400 font-bold uppercase tracking-widest">Total</span>
        </div>
        <h3 class="text-3xl font-bold text-white mb-1">{{ $jumlahSemuaPostingan }}</h3>
        <p class="text-white/40 text-sm">Seluruh postingan di blog</p>
    </div>

    {{-- Role Status --}}
    <div class="glass-card rounded-2xl p-6 animate-fadeInUp delay-400">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl {{ $user->role === 'admin' ? 'bg-amber-500/15' : 'bg-purple-500/15' }} flex items-center justify-center">
                <i data-lucide="{{ $user->role === 'admin' ? 'crown' : 'user-check' }}"
                   class="w-6 h-6 {{ $user->role === 'admin' ? 'text-amber-400' : 'text-purple-400' }}"></i>
            </div>
            <span class="text-[10px] {{ $user->role === 'admin' ? 'text-amber-400' : 'text-purple-400' }} font-bold uppercase tracking-widest">Status</span>
        </div>
        <h3 class="text-3xl font-bold text-white mb-1 capitalize">{{ $user->role }}</h3>
        <p class="text-white/40 text-sm">
            {{ $user->role === 'admin' ? 'Akses penuh ke semua fitur' : 'Bisa menulis postingan baru' }}
        </p>
    </div>
</div>

{{-- Quick Actions --}}
<div class="glass rounded-2xl p-6 animate-fadeInUp delay-500">
    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
        <i data-lucide="zap" class="w-5 h-5 text-forest-400"></i>
        Aksi Cepat
    </h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <a href="/postingan/tambah" class="glass-card rounded-xl p-4 flex items-center gap-4 group">
            <div class="w-10 h-10 rounded-lg bg-forest-500/15 flex items-center justify-center group-hover:bg-forest-500/25 transition">
                <i data-lucide="edit-3" class="w-5 h-5 text-forest-400"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">Tulis Artikel</p>
                <p class="text-xs text-white/30">Buat postingan baru</p>
            </div>
        </a>

        <a href="/beranda" class="glass-card rounded-xl p-4 flex items-center gap-4 group">
            <div class="w-10 h-10 rounded-lg bg-blue-500/15 flex items-center justify-center group-hover:bg-blue-500/25 transition">
                <i data-lucide="globe" class="w-5 h-5 text-blue-400"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">Jelajahi Beranda</p>
                <p class="text-xs text-white/30">Baca artikel terbaru</p>
            </div>
        </a>

        <a href="/beranda" class="glass-card rounded-xl p-4 flex items-center gap-4 group">
            <div class="w-10 h-10 rounded-lg bg-purple-500/15 flex items-center justify-center group-hover:bg-purple-500/25 transition">
                <i data-lucide="book-open" class="w-5 h-5 text-purple-400"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">Semua Postingan</p>
                <p class="text-xs text-white/30">Lihat semua artikel</p>
            </div>
        </a>
    </div>
</div>
@endsection
