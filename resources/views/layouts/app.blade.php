<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ICSET 2027 - International Conference on Sustainable Economic Transformation')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Noto+Sans+Arabic:wght@400;600;700;800&family=Noto+Sans+SC:wght@400;600;700&family=Noto+Sans+JP:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tailwind CSS (CDN for instant standalone rendering in Laragon) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            DEFAULT: '#0A2558',
                            950: '#04122C',
                            900: '#071D42',
                            800: '#0A2558',
                            700: '#0F3470',
                            600: '#14448F',
                            500: '#1A56AE',
                        },
                        emerald: {
                            DEFAULT: '#0D7A5F',
                            900: '#064E3B',
                            800: '#065F46',
                            700: '#047857',
                            600: '#059669',
                            500: '#0D7A5F',
                            400: '#10B981',
                            300: '#34D399',
                            200: '#A7F3D0',
                            100: '#D1FAE5',
                            50: '#F0FDF4',
                        },
                        gold: {
                            DEFAULT: '#F59E0B',
                            600: '#D97706',
                            500: '#F59E0B',
                            400: '#FBBF24',
                            300: '#FCD34D',
                            200: '#FDE68A',
                            100: '#FEF3C7',
                            50: '#FFFBEB',
                        },
                        // Backward compatibility aliases for existing classes
                        burgundy: {
                            DEFAULT: '#0A2558',
                            950: '#04122C',
                            900: '#071D42',
                            800: '#0A2558',
                            700: '#0F3470',
                            600: '#14448F',
                            500: '#1A56AE',
                        },
                        rose: {
                            DEFAULT: '#0D7A5F',
                            600: '#059669',
                            500: '#0D7A5F',
                            400: '#10B981',
                            300: '#34D399',
                            200: '#A7F3D0',
                            100: '#D1FAE5',
                            50: '#F0FDF4',
                        },
                        cream: '#FEF3C7',
                        ivory: '#FFFFFF',
                        offwhite: '#F8FAFC',
                        petrol: {
                            DEFAULT: '#0A2558',
                            950: '#04122C',
                            900: '#071D42',
                            800: '#0A2558',
                            700: '#0A2558',
                            600: '#0F3470',
                            500: '#14448F',
                        },
                        teal: {
                            DEFAULT: '#0D7A5F',
                            700: '#047857',
                            600: '#059669',
                            500: '#0D7A5F',
                            400: '#10B981',
                            300: '#34D399',
                        },
                        mint: {
                            DEFAULT: '#10B981',
                            600: '#059669',
                            500: '#10B981',
                            400: '#34D399',
                            300: '#6EE7B7',
                            200: '#A7F3D0',
                            100: '#D1FAE5',
                            50: '#F0FDF4',
                        },
                        brand: {
                            DEFAULT: '#0A2558',
                            50: '#F8FAFC',
                            100: '#E2E8F0',
                            200: '#CBD5E1',
                            300: '#94A3B8',
                            400: '#10B981',
                            500: '#0D7A5F',
                            600: '#0A2558',
                            700: '#071D42',
                            800: '#04122C',
                            900: '#020B1A',
                        },
                        accent: {
                            DEFAULT: '#F59E0B',
                            50: '#FFFBEB',
                            100: '#FEF3C7',
                            200: '#FDE68A',
                            300: '#FCD34D',
                            400: '#FBBF24',
                            500: '#F59E0B',
                            600: '#D97706',
                            700: '#B45309',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Lenis Smooth Scrolling (Kadu-style inertia scrolling) -->
    <script src="https://unpkg.com/lenis@1.1.20/dist/lenis.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Lenis smooth scroll styles */
        html.lenis, html.lenis body {
            height: auto;
        }
        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }
        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }
        .lenis.lenis-stopped {
            overflow: hidden;
        }
        .lenis.lenis-scrolling iframe {
            pointer-events: none;
        }

        /* Kadu-inspired smooth card lift & micro-interactions */
        .kadu-card-hover {
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .kadu-card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -15px rgba(128, 0, 32, 0.18);
        }

        /* Rotating Stamp Animation (Kadu signature badge) */
        @keyframes kadu-spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .kadu-spin {
            animation: kadu-spin-slow 16s linear infinite;
        }
        .kadu-spin:hover {
            animation-play-state: paused;
        }

        /* Crisp solid background with subtle architectural grid (NO gradients) */
        .hero-pattern {
            background-color: #0A2558;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        .glass-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }
        .dark-glass {
            background: #0A2558;
            border: 1px solid rgba(13, 122, 95, 0.35);
        }
        /* Solid Flat Component Styling (No AI gradients) */
        .icset-factsheet-card {
            background-color: #0A2558 !important;
            color: #ffffff !important;
            border: 1px solid rgba(16, 185, 129, 0.35) !important;
        }
        .icset-keynote-card {
            background-color: #0A2558 !important;
            color: #ffffff !important;
            border: 1px solid rgba(16, 185, 129, 0.35) !important;
        }
        .icset-speaker-avatar {
            background-color: #071D42 !important;
            color: #ffffff !important;
            font-weight: 800 !important;
        }
        .icset-proceedings-card {
            background-color: #0A2558 !important;
            color: #ffffff !important;
            border: 1px solid rgba(16, 185, 129, 0.35) !important;
        }
        .icset-featured-pricing-card {
            background-color: #0A2558 !important;
            color: #ffffff !important;
            border: 2px solid #F59E0B !important;
        }
        .icset-venue-card {
            background-color: #0A2558 !important;
            color: #ffffff !important;
            border: 1px solid rgba(16, 185, 129, 0.35) !important;
        }
        .icset-cfp-card {
            background-color: #0A2558 !important;
            color: #ffffff !important;
            border: 1px solid rgba(16, 185, 129, 0.35) !important;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased selection:bg-[#0D7A5F] selection:text-white">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Floating Language Selector (Pojok Kiri Bawah) -->
    @include('partials.language-floating')

    <!-- Floating Action Buttons: Contact Us & Check Status (Pojok Kanan Bawah) -->
    @include('partials.floating-actions')

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Initialize Lenis Smooth Scroll (Kadu inertia scrolling effect)
        try {
            if (typeof Lenis !== 'undefined') {
                const lenis = new Lenis({
                    duration: 1.15,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    smoothWheel: true,
                    smoothTouch: false
                });

                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);

                // Smooth scroll anchor links
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function (e) {
                        const targetId = this.getAttribute('href');
                        if (targetId && targetId !== '#') {
                            const targetElem = document.querySelector(targetId);
                            if (targetElem) {
                                e.preventDefault();
                                lenis.scrollTo(targetElem, { offset: -90 });
                            }
                        }
                    });
                });
            }
        } catch (e) {
            console.warn('Lenis smooth scroll failed to initialize:', e);
        }

        // Mobile Menu Toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Active Floating Navbar on Scroll
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('main-nav');
            const pillContainer = document.getElementById('nav-pill-container');
            if (!navbar || !pillContainer) return;
            if (window.scrollY > 30) {
                pillContainer.classList.add('shadow-2xl', 'bg-white', 'border-[#0A2558]/20');
                pillContainer.classList.remove('bg-white/95');
            } else {
                pillContainer.classList.remove('shadow-2xl', 'bg-white', 'border-[#0A2558]/20');
                pillContainer.classList.add('bg-white/95');
            }
        });
    </script>
</body>
</html>
