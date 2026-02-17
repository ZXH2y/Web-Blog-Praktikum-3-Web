@extends('layouts.utama')

@section('judul', 'Daftar')

@section('konten')
<div class="min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md animate-fadeInUp">

        {{-- Logo --}}
        <div class="text-center mb-8 animate-fadeInUp delay-100">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-forest-500 to-forest-700 flex items-center justify-center shadow-2xl mb-4">
                <i data-lucide="trees" class="w-8 h-8 text-white"></i>
            </div>
            <h1 class="text-3xl font-display font-bold text-white mb-1">Green Forest</h1>
            <p class="text-white/50 text-sm">Blog Peduli Lingkungan</p>
        </div>

        {{-- Register Card --}}
        <div class="glass rounded-2xl p-8 animate-fadeInUp delay-200">
            <div class="text-center mb-6">
                <h2 class="text-xl font-bold text-white">Buat Akun Baru</h2>
                <p class="text-white/40 text-sm mt-1">Bergabung dengan komunitas peduli lingkungan</p>
            </div>

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/20 space-y-1">
                    @foreach($errors->all() as $error)
                        <p class="text-red-400 text-sm flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                            {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.proses') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-medium text-white/60 mb-2">
                        <i data-lucide="user" class="w-4 h-4 inline mr-1"></i>
                        Nama Lengkap
                    </label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                           class="glass-input w-full px-4 py-3 rounded-xl text-white placeholder-white/30"
                           placeholder="Masukkan nama lengkap" required>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-white/60 mb-2">
                        <i data-lucide="mail" class="w-4 h-4 inline mr-1"></i>
                        Alamat Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="glass-input w-full px-4 py-3 rounded-xl text-white placeholder-white/30"
                           placeholder="nama@email.com" required>
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-white/60 mb-2">
                        <i data-lucide="lock" class="w-4 h-4 inline mr-1"></i>
                        Password
                    </label>
                    <input type="password" name="password"
                           class="glass-input w-full px-4 py-3 rounded-xl text-white placeholder-white/30"
                           placeholder="Minimal 6 karakter" required>
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label class="block text-sm font-medium text-white/60 mb-2">
                        <i data-lucide="shield-check" class="w-4 h-4 inline mr-1"></i>
                        Konfirmasi Password
                    </label>
                    <input type="password" name="password_confirmation"
                           class="glass-input w-full px-4 py-3 rounded-xl text-white placeholder-white/30"
                           placeholder="Ketik ulang password" required>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-glow w-full py-3 rounded-xl text-white font-semibold text-sm tracking-wide">
                    <i data-lucide="user-plus" class="w-4 h-4 inline mr-2"></i>
                    Daftar Sekarang
                </button>
            </form>

            {{-- Login Link --}}
            <div class="mt-6 text-center">
                <p class="text-white/40 text-sm">
                    Sudah punya akun?
                    <a href="/login" class="text-forest-400 hover:text-forest-300 font-semibold transition-colors">
                        Masuk
                    </a>
                </p>
            </div>
        </div>

        {{-- Footer --}}
        <div class="text-center mt-6 animate-fadeInUp delay-300">
            <p class="text-white/20 text-xs">&copy; {{ date('Y') }} Green Forest Blog. Peduli Lingkungan, Peduli Masa Depan.</p>
        </div>
    </div>
</div>
@endsection
