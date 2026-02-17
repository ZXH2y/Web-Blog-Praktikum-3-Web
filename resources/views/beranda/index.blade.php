@extends('layouts.aplikasi')

@section('judul', 'Beranda')

@section('isi')
{{-- Header --}}
<div class="mb-8 animate-fadeInUp">
    <div class="flex items-center gap-3 mb-2">
        <div class="w-2 h-8 rounded-full bg-gradient-to-b from-forest-400 to-forest-600"></div>
        <h1 class="text-2xl md:text-3xl font-display font-bold text-white">Beranda</h1>
    </div>
    <p class="text-white/40 text-sm ml-5">Berita & artikel terbaru seputar kepedulian lingkungan</p>
</div>

{{-- Post Count Badge --}}
<div class="mb-6 animate-fadeInUp delay-100">
    <div class="glass inline-flex items-center gap-2 px-4 py-2 rounded-full">
        <i data-lucide="newspaper" class="w-4 h-4 text-forest-400"></i>
        <span class="text-sm text-white/60">
            Total <span class="text-forest-400 font-semibold">{{ $postingan->total() }}</span> postingan
        </span>
    </div>
</div>

{{-- Posts Grid --}}
@if($postingan->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($postingan as $index => $post)
            <article class="glass-card rounded-2xl overflow-hidden animate-fadeInUp" style="animation-delay: {{ ($index % 9) * 0.08 }}s; opacity: 0;">
                {{-- Image --}}
                @if($post->gambar)
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ asset('storage/' . $post->gambar) }}"
                             alt="{{ $post->judul }}"
                             class="w-full h-full object-cover transition-transform duration-500 hover:scale-110"
                             onerror="this.parentElement.innerHTML='<div class=\'w-full h-full bg-gradient-to-br from-forest-900/50 to-forest-800/30 flex items-center justify-center\'><i data-lucide=\'image\' class=\'w-12 h-12 text-forest-600/40\'></i></div>'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    </div>
                @else
                    <div class="relative h-48 bg-gradient-to-br from-forest-900/50 to-forest-800/30 flex items-center justify-center">
                        <div class="text-center">
                            <i data-lucide="leaf" class="w-12 h-12 text-forest-600/40 mx-auto mb-2"></i>
                            <p class="text-forest-600/30 text-xs">Tanpa Gambar</p>
                        </div>
                    </div>
                @endif

                {{-- Content --}}
                <div class="p-5">
                    {{-- Title --}}
                    <h3 class="text-lg font-bold text-white mb-2 line-clamp-2 leading-tight">
                        {{ $post->judul }}
                    </h3>

                    {{-- Excerpt --}}
                    <p class="text-white/40 text-sm leading-relaxed mb-4 line-clamp-3">
                        {{ Str::limit($post->isi, 120) }}
                    </p>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between pt-4 border-t border-white/5">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-forest-400 to-forest-600 flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr($post->user->nama, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-xs font-medium text-white/70">{{ $post->user->nama }}</p>
                                <p class="text-[10px] text-white/30">
                                    {{ $post->user->role === 'admin' ? 'Admin' : 'Penulis' }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-white/30">
                                <i data-lucide="calendar" class="w-3 h-3 inline mr-1"></i>
                                {{ $post->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    {{-- Tombol Edit & Hapus (pemilik atau admin) --}}
                    @if(Auth::id() === $post->user_id || Auth::user()->role === 'admin')
                        <div class="flex items-center gap-2 pt-3 mt-3 border-t border-white/5">
                            <a href="{{ route('postingan.edit', $post->id) }}"
                               class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium
                                      bg-amber-500/10 text-amber-400 border border-amber-500/15
                                      hover:bg-amber-500/20 hover:border-amber-500/30 transition-all duration-300">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                Edit
                            </a>
                            <form action="{{ route('postingan.hapus', $post->id) }}" method="POST" class="flex-1"
                                  onsubmit="return konfirmasiHapus(event, '{{ addslashes($post->judul) }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium
                                               bg-red-500/10 text-red-400 border border-red-500/15
                                               hover:bg-red-500/20 hover:border-red-500/30 transition-all duration-300">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($postingan->hasPages())
        <div class="mt-10 flex justify-center pagination-wrapper animate-fadeInUp">
            {{ $postingan->links() }}
        </div>
    @endif
@else
    {{-- Empty State --}}
    <div class="glass rounded-2xl p-12 text-center animate-fadeInUp">
        <i data-lucide="inbox" class="w-16 h-16 text-white/10 mx-auto mb-4"></i>
        <h3 class="text-xl font-bold text-white/40 mb-2">Belum Ada Postingan</h3>
        <p class="text-white/20 text-sm mb-6">Jadilah yang pertama menulis artikel tentang lingkungan!</p>
        <a href="/postingan/tambah" class="btn-glow inline-flex items-center gap-2 px-6 py-3 rounded-xl text-white font-semibold text-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tulis Postingan Pertama
        </a>
    </div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }, 100);
    });

    function konfirmasiHapus(event, judul) {
        event.preventDefault();
        const form = event.target;

        Swal.fire({
            title: 'Hapus Postingan?',
            html: `Postingan <strong class="text-red-400">"${judul}"</strong> akan dihapus secara permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#374151',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: 'rgba(30, 10, 10, 0.95)',
            color: '#fff',
            backdrop: 'rgba(0,0,0,0.6)',
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

        return false;
    }
</script>
@endpush