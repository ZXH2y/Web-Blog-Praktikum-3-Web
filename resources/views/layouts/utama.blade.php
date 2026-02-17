<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Green Forest Blog') - Peduli Lingkungan</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Plus Jakarta Sans', 'sans-serif'],
                        'display': ['Playfair Display', 'serif'],
                    },
                    colors: {
                        forest: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                            950: '#052e16',
                        }
                    }
                }
            }
        }
    </script>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ========================================
           CUSTOM SCROLLBAR - GREEN THEME
           ======================================== */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(5, 46, 22, 0.3);
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #22c55e, #15803d);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #4ade80, #22c55e);
        }

        /* ========================================
           BACKGROUND SLIDESHOW
           ======================================== */
        .bg-slideshow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }

        .bg-slideshow .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            animation: bgZoom 24s infinite;
            transform: scale(1);
        }

        .bg-slideshow .slide:nth-child(1) {
            animation-delay: 0s;
            background-image: url('https://images.unsplash.com/photo-1448375240586-882707db888b?w=1920&q=80');
        }
        .bg-slideshow .slide:nth-child(2) {
            animation-delay: 6s;
            background-image: url('https://images.unsplash.com/photo-1502082553048-f009c37129b9?w=1920&q=80');
        }
        .bg-slideshow .slide:nth-child(3) {
            animation-delay: 12s;
            background-image: url('https://images.unsplash.com/photo-1440342359743-84fcb8c21c67?w=1920&q=80');
        }
        .bg-slideshow .slide:nth-child(4) {
            animation-delay: 18s;
            background-image: url('https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?w=1920&q=80');
        }

        @keyframes bgZoom {
            0% {
                opacity: 0;
                transform: scale(1);
            }
            4% {
                opacity: 1;
            }
            25% {
                opacity: 1;
                transform: scale(1.08);
            }
            29% {
                opacity: 0;
                transform: scale(1.1);
            }
            100% {
                opacity: 0;
                transform: scale(1);
            }
        }

        /* ========================================
           DARK OVERLAY
           ======================================== */
        .dark-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg,
                rgba(5, 46, 22, 0.65) 0%,
                rgba(0, 0, 0, 0.5) 50%,
                rgba(5, 46, 22, 0.6) 100%
            );
            z-index: -1;
        }

        /* ========================================
           GLASSMORPHISM BASE
           ======================================== */
        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(34, 197, 94, 0.3);
        }

        .glass-sidebar {
            background: rgba(5, 46, 22, 0.4);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            transition: all 0.3s ease;
        }

        .glass-input:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(34, 197, 94, 0.5);
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.15);
            outline: none;
        }

        /* ========================================
           LOADING ANIMATION
           ======================================== */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(5, 46, 22, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-leaf {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(34, 197, 94, 0.3);
            border-top: 3px solid #22c55e;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* ========================================
           ANIMATIONS
           ======================================== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-slideInLeft {
            animation: slideInLeft 0.5s ease-out forwards;
        }

        /* Staggered animation delays */
        .delay-100 { animation-delay: 0.1s; opacity: 0; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; }
        .delay-500 { animation-delay: 0.5s; opacity: 0; }

        /* ========================================
           SIDEBAR STYLES
           ======================================== */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            border-left: 3px solid #22c55e;
            padding-left: 13px;
        }

        .sidebar-link.active {
            background: rgba(34, 197, 94, 0.2);
        }

        /* ========================================
           BUTTON GLOW
           ======================================== */
        .btn-glow {
            background: linear-gradient(135deg, #22c55e, #15803d);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-glow:hover {
            box-shadow: 0 0 30px rgba(34, 197, 94, 0.4);
            transform: translateY(-2px);
        }

        .btn-glow::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            transform: rotate(45deg);
            transition: all 0.5s ease;
        }

        .btn-glow:hover::after {
            left: 100%;
        }

        /* ========================================
           MOBILE SIDEBAR
           ======================================== */
        .sidebar-mobile-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 40;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-mobile-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* ========================================
           PAGINATION STYLING
           ======================================== */
        .pagination-wrapper nav span,
        .pagination-wrapper nav a {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            color: white !important;
            border-radius: 10px !important;
            padding: 8px 14px !important;
            margin: 0 2px !important;
            transition: all 0.3s ease !important;
        }

        .pagination-wrapper nav a:hover {
            background: rgba(34, 197, 94, 0.2) !important;
            border-color: rgba(34, 197, 94, 0.4) !important;
        }

        .pagination-wrapper nav span[aria-current="page"] span {
            background: linear-gradient(135deg, #22c55e, #15803d) !important;
            border-color: #22c55e !important;
        }

        .pagination-wrapper nav p {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        /* ========================================
           PARTICLE FLOAT
           ======================================== */
        .floating-particle {
            position: fixed;
            width: 4px;
            height: 4px;
            background: rgba(34, 197, 94, 0.3);
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body class="font-sans min-h-screen text-white antialiased">

    {{-- Page Loader --}}
    <div class="page-loader" id="pageLoader">
        <div class="text-center">
            <div class="loader-leaf mx-auto mb-4"></div>
            <p class="text-forest-400 text-sm font-medium tracking-widest uppercase">Green Forest</p>
        </div>
    </div>

    {{-- Background Slideshow --}}
    <div class="bg-slideshow">
        <div class="slide"></div>
        <div class="slide"></div>
        <div class="slide"></div>
        <div class="slide"></div>
    </div>

    {{-- Dark Overlay --}}
    <div class="dark-overlay"></div>

    {{-- Floating Particles --}}
    <div id="particles"></div>

    @yield('konten')

    {{-- SweetAlert Notifications --}}
    @if(session('sukses'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("sukses") }}',
                background: 'rgba(5, 46, 22, 0.95)',
                color: '#fff',
                confirmButtonColor: '#22c55e',
                backdrop: 'rgba(0,0,0,0.5)',
                showClass: { popup: 'animate__animated animate__fadeInDown' },
                hideClass: { popup: 'animate__animated animate__fadeOutUp' }
            });
        });
    </script>
    @endif

    @if(session('gagal'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session("gagal") }}',
                background: 'rgba(80, 10, 10, 0.95)',
                color: '#fff',
                confirmButtonColor: '#ef4444',
                backdrop: 'rgba(0,0,0,0.5)'
            });
        });
    </script>
    @endif

    {{-- Loading & Particle Scripts --}}
    <script>
        // Page loader
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('pageLoader').classList.add('hidden');
            }, 600);
        });

        // Floating particles
        function createParticles() {
            const container = document.getElementById('particles');
            if (!container) return;
            for (let i = 0; i < 15; i++) {
                const particle = document.createElement('div');
                particle.className = 'floating-particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                particle.style.animationDelay = (Math.random() * 5) + 's';
                particle.style.animation = `float ${Math.random() * 10 + 15}s ease-in-out infinite`;
                container.appendChild(particle);
            }
        }

        // Add float keyframe dynamically
        const style = document.createElement('style');
        style.textContent = `
            @keyframes float {
                0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; }
                25% { transform: translate(${Math.random()*80-40}px, -${Math.random()*100+50}px) scale(1.5); opacity: 0.6; }
                50% { transform: translate(${Math.random()*80-40}px, -${Math.random()*200+100}px) scale(1); opacity: 0.3; }
                75% { transform: translate(${Math.random()*80-40}px, -${Math.random()*100+50}px) scale(1.8); opacity: 0.5; }
            }
        `;
        document.head.appendChild(style);
        createParticles();

        // Initialize Lucide icons
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
