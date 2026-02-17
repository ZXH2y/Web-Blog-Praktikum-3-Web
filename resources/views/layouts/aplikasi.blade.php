@extends('layouts.utama')

@section('konten')
<div class="flex min-h-screen">

    {{-- SIDEBAR DESKTOP --}}
    <aside class="glass-sidebar hidden lg:flex lg:flex-col w-72 min-h-screen fixed left-0 top-0 z-30 animate-slideInLeft">
        {{-- Logo / Brand --}}
        <div class="p-6 border-b border-white/5">
            <a href="/beranda" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-forest-500 to-forest-700 flex items-center justify-center shadow-lg">
                    <i data-lucide="trees" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white leading-tight">Green Forest</h1>
                    <p class="text-[10px] text-forest-400 font-medium tracking-widest uppercase">Peduli Lingkungan</p>
                </div>
            </a>
        </div>

        {{-- Profile Mini Card --}}
        <div class="p-4">
            <div class="glass rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-forest-400 to-forest-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->nama }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ Auth::user()->role === 'admin' ? 'bg-amber-500/20 text-amber-400' : 'bg-forest-500/20 text-forest-400' }}">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-2 space-y-1">
            <p class="text-[10px] text-white/30 font-bold uppercase tracking-widest px-4 mb-3">Menu Navigasi</p>

            <a href="/beranda" class="sidebar-link {{ request()->is('beranda') ? 'active' : '' }}">
                <i data-lucide="home" class="w-5 h-5"></i>
                <span>Beranda</span>
            </a>

            <a href="/dashboard" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>

            <a href="/postingan/tambah" class="sidebar-link {{ request()->is('postingan/tambah') ? 'active' : '' }}">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                <span>Tambah Postingan</span>
            </a>
        </nav>

        {{-- Logout --}}
        <div class="p-4 border-t border-white/5">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="sidebar-link w-full text-red-400/70 hover:text-red-400 hover:bg-red-500/10 hover:border-l-red-500">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- MOBILE SIDEBAR OVERLAY --}}
    <div class="sidebar-mobile-overlay lg:hidden" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- MOBILE SIDEBAR --}}
    <aside class="glass-sidebar fixed left-0 top-0 z-50 w-72 min-h-screen transform -translate-x-full transition-transform duration-300 lg:hidden" id="mobileSidebar">
        {{-- Same content as desktop sidebar --}}
        <div class="p-6 border-b border-white/5 flex items-center justify-between">
            <a href="/beranda" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-forest-500 to-forest-700 flex items-center justify-center shadow-lg">
                    <i data-lucide="trees" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white leading-tight">Green Forest</h1>
                    <p class="text-[10px] text-forest-400 font-medium tracking-widest uppercase">Peduli Lingkungan</p>
                </div>
            </a>
            <button onclick="toggleSidebar()" class="text-white/50 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-4">
            <div class="glass rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-forest-400 to-forest-600 flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->nama }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ Auth::user()->role === 'admin' ? 'bg-amber-500/20 text-amber-400' : 'bg-forest-500/20 text-forest-400' }}">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-2 space-y-1">
            <p class="text-[10px] text-white/30 font-bold uppercase tracking-widest px-4 mb-3">Menu Navigasi</p>
            <a href="/beranda" class="sidebar-link {{ request()->is('beranda') ? 'active' : '' }}">
                <i data-lucide="home" class="w-5 h-5"></i>
                <span>Beranda</span>
            </a>
            <a href="/dashboard" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="/postingan/tambah" class="sidebar-link {{ request()->is('postingan/tambah') ? 'active' : '' }}">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                <span>Tambah Postingan</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/5">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="sidebar-link w-full text-red-400/70 hover:text-red-400 hover:bg-red-500/10">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 lg:ml-72">
        {{-- Mobile Top Bar --}}
        <div class="lg:hidden glass sticky top-0 z-20 px-4 py-3 flex items-center justify-between">
            <button onclick="toggleSidebar()" class="text-white/70 hover:text-white p-2 rounded-lg hover:bg-white/10 transition">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
            <span class="text-sm font-semibold text-forest-400">Green Forest</span>
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-forest-400 to-forest-600 flex items-center justify-center text-white font-bold text-xs">
                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
            </div>
        </div>

        {{-- Page Content --}}
        <div class="p-4 md:p-6 lg:p-8">
            @yield('isi')
        </div>
    </main>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('active');
    }
</script>
@endsection
