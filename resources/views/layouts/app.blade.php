<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Utama' }} — Sekolah Tinggi Bisnis Nusantara</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        /** @type {import('tailwindcss').Config} */
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'deep-teal': '#0F4C5C',
                        'amber-accent': '#F4A261',
                        'accent': '#F4A261',
                        'on-accent': '#2F1400',
                        'success': '#1B6B4A',
                        'on-success': '#FFFFFF',
                        'success-container': '#D3F3E2',
                        'on-success-container': '#0B3D28',
                        'warning': '#8E4E14',
                        'on-warning': '#FFFFFF',
                        'warning-container': '#FFEDE3',
                        'on-warning-container': '#6F3800',
                        'light-primary': '#0F4C5C',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#DCF5FF',
                        'light-on-primary-container': '#003441',
                        'light-secondary': '#8E4E14',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#FFEDE3',
                        'light-on-secondary-container': '#6F3800',
                        'light-tertiary': '#482700',
                        'light-on-tertiary': '#FFFFFF',
                        'light-tertiary-container': '#FFDCBE',
                        'light-on-tertiary-container': '#2C1600',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#FFFFFF',
                        'light-on-background': '#191C1D',
                        'light-surface': '#FFFFFF',
                        'light-surface-dim': '#E1E2E4',
                        'light-surface-bright': '#FFFFFF',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F3F4F5',
                        'light-surface-container': '#EDEEEF',
                        'light-surface-container-high': '#E7E8E9',
                        'light-surface-container-highest': '#E1E2E4',
                        'light-on-surface': '#191C1D',
                        'light-surface-variant': '#DCE4E7',
                        'light-on-surface-variant': '#40484B',
                        'light-outline': '#70787C',
                        'light-outline-variant': '#C0C8CB',
                        'light-inverse-surface': '#2E3132',
                        'light-inverse-on-surface': '#F0F1F2',
                        'light-inverse-primary': '#9ACEE1',
                        'dark-primary': '#9ACEE1',
                        'dark-on-primary': '#003542',
                        'dark-primary-container': '#0F4C5C',
                        'dark-on-primary-container': '#DCF5FF',
                        'dark-secondary': '#FFB780',
                        'dark-on-secondary': '#4E2600',
                        'dark-secondary-container': '#763C00',
                        'dark-on-secondary-container': '#FFDCC4',
                        'dark-tertiary': '#F3BC87',
                        'dark-on-tertiary': '#492901',
                        'dark-tertiary-container': '#623D13',
                        'dark-on-tertiary-container': '#FFDCBE',
                        'dark-error': '#FFB4AB',
                        'dark-on-error': '#690005',
                        'dark-error-container': '#93000A',
                        'dark-on-error-container': '#FFDAD6',
                        'dark-background': '#111415',
                        'dark-on-background': '#E1E2E4',
                        'dark-surface': '#111415',
                        'dark-surface-dim': '#111415',
                        'dark-surface-bright': '#37393B',
                        'dark-surface-container-lowest': '#0C0F10',
                        'dark-surface-container-low': '#191C1D',
                        'dark-surface-container': '#1D2021',
                        'dark-surface-container-high': '#282A2B',
                        'dark-surface-container-highest': '#333536',
                        'dark-on-surface': '#E1E2E4',
                        'dark-surface-variant': '#40484B',
                        'dark-on-surface-variant': '#C0C8CB',
                        'dark-outline': '#8A9295',
                        'dark-outline-variant': '#40484B',
                        'dark-inverse-surface': '#E1E2E4',
                        'dark-inverse-on-surface': '#2E3132',
                        'dark-inverse-primary': '#306576',
                    },
                    borderRadius: {
                        'sm': '4px',
                        'DEFAULT': '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '64px',
                        'section-lg': '96px',
                        'page-margin': '16px',
                        'tap-target': '44px',
                    },
                    fontFamily: {
                        'display': ['"Inter"', 'sans-serif'],
                        'headline': ['"Inter"', 'sans-serif'],
                        'title': ['"Inter"', 'sans-serif'],
                        'body': ['"Inter"', 'sans-serif'],
                        'label': ['"Inter"', 'sans-serif'],
                    },
                    fontSize: {
                        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.5px', fontWeight: '700' }],
                        'display-lg-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-lg-mobile': ['26px', { lineHeight: '34px', letterSpacing: '-0.2px', fontWeight: '700' }],
                        'headline-md': ['28px', { lineHeight: '36px', letterSpacing: '-0.15px', fontWeight: '600' }],
                        'headline-sm': ['22px', { lineHeight: '30px', letterSpacing: '0px', fontWeight: '600' }],
                        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
                        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
                        'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
                        'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '500' }],
                        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
                        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '500' }],
                    },
                    transitionDuration: {
                        'state-change': '150ms',
                        'surface-enter': '250ms',
                        'card-hover': '200ms',
                    },
                    transitionDelay: {
                        'state-change': '0ms',
                        'surface-enter': '0ms',
                        'card-hover': '0ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                        'card-hover': 'cubic-bezier(0.2, 0, 0, 1)',
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
        [hidden] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @stack('styles')
</head>
<body class="bg-light-background text-light-on-background font-body antialiased">
    <div class="min-h-screen flex flex-col">

        <!-- Sticky Header -->
        <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
                <div class="flex items-center justify-between min-h-tap-target py-gutter-sm gap-gutter-md">
                    <!-- Brand Logo -->
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm min-h-tap-target focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                        <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 3L2 8L12 13L22 8L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
                                <path d="M6 10.5V16.5C6 18.433 8.686 20 12 20C15.314 20 18 18.433 18 16.5V10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                <circle cx="19" cy="14" r="2" fill="#F4A261"></circle>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-title text-title-md text-light-on-surface leading-tight">STB Nusantara</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant">Sekolah Tinggi Bisnis</span>
                        </div>
                    </a>

                    <!-- Desktop Navigation -->
                    <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-xs">
                        <a href="{{ route('home') }}" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('programs') }}" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                            <span>Program Studi</span>
                        </a>
                        <a href="{{ route('news') }}" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                            <span>Berita</span>
                        </a>
                        <a href="{{ route('startups.index') }}" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                            <span>Inkubator Bisnis</span>
                        </a>
                        <a href="{{ route('facilities') }}" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                            <span>Fasilitas</span>
                        </a>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                                <span>Admin Panel</span>
                            </a>
                        @endauth
                    </nav>

                    <!-- Desktop CTA + Mobile Hamburger -->
                    <div class="flex items-center gap-gutter-sm">
                        <a href="{{ route('startups.index') }}" class="hidden sm:inline-flex items-center justify-center min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
                            <span>Daftar PMB 2027</span>
                        </a>

                        @guest
                            <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                                <span>Login Admin</span>
                            </a>
                        @endauth

                        <button id="mobile-menu-toggle" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav" class="lg:hidden inline-flex items-center justify-center w-tap-target h-tap-target rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                            <span id="mobile-menu-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                        </button>
                    </div>
                </div>

                <!-- Mobile Collapsible Drawer Menu -->
                <nav id="mobile-nav" aria-label="Navigasi Seluler" hidden class="lg:hidden pb-gutter-md border-t border-light-outline-variant pt-gutter-sm">
                    <div class="flex flex-col gap-gutter-xs">
                        <a href="{{ route('home') }}" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('programs') }}" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
                            <span>Program Studi</span>
                        </a>
                        <a href="{{ route('news') }}" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
                            <span>Berita &amp; Pengumuman</span>
                        </a>
                        <a href="{{ route('startups.index') }}" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
                            <span>Inkubator Bisnis</span>
                        </a>
                        <a href="{{ route('facilities') }}" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
                            <span>Fasilitas Kampus</span>
                        </a>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
                                <span>Admin Panel</span>
                            </a>
                        @endauth
                        <a href="{{ route('startups.index') }}" class="mobile-nav-link flex items-center justify-center min-h-tap-target mt-gutter-xs px-gutter-lg rounded bg-light-primary text-light-on-primary font-label text-label-lg">
                            <span>Daftar PMB 2027</span>
                        </a>
                    </div>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-light-surface border-t border-light-outline-variant mt-auto">
            <div class="max-w-7xl mx-auto px-page-margin py-section">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter-lg">
                    <div>
                        <h3 class="font-title text-title-md text-light-on-surface mb-gutter-md">STB Nusantara</h3>
                        <p class="text-body-sm text-light-on-surface-variant max-w-prose">
                            Sekolah Tinggi Bisnis Nusantara — membentuk pemimpin bisnis strategis dan wirausahawan digital yang berintegritas.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-label text-label-lg text-light-on-surface mb-gutter-md">Navigasi</h4>
                        <ul class="space-y-gutter-xs">
                            <li><a href="{{ route('home') }}" class="text-body-sm text-light-on-surface-variant hover:text-light-primary">Beranda</a></li>
                            <li><a href="{{ route('programs') }}" class="text-body-sm text-light-on-surface-variant hover:text-light-primary">Program Studi</a></li>
                            <li><a href="{{ route('news') }}" class="text-body-sm text-light-on-surface-variant hover:text-light-primary">Berita &amp; Pengumuman</a></li>
                            <li><a href="{{ route('startups.index') }}" class="text-body-sm text-light-on-surface-variant hover:text-light-primary">Inkubator Bisnis</a></li>
                            <li><a href="{{ route('facilities') }}" class="text-body-sm text-light-on-surface-variant hover:text-light-primary">Fasilitas</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-label text-label-lg text-light-on-surface mb-gutter-md">Kontak</h4>
                        <ul class="space-y-gutter-xs">
                            <li class="text-body-sm text-light-on-surface-variant">Jl. Raya Nusantara, Jakarta</li>
                            <li class="text-body-sm text-light-on-surface-variant">telepon: (021) 1234567</li>
                            <li class="text-body-sm text-light-on-surface-variant">email: info@stbnusantara.ac.id</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-label text-label-lg text-light-on-surface mb-gutter-md">Ikuti Kami</h4>
                        <div class="flex gap-gutter-sm">
                            <a href="#" class="w-10 h-10 rounded bg-light-surface-container-low flex items-center justify-center text-light-on-surface hover:bg-light-surface-container">
                                <span class="material-symbols-outlined">facebook</span>
                            </a>
                            <a href="#" class="w-10 h-10 rounded bg-light-surface-container-low flex items-center justify-center text-light-on-surface hover:bg-light-surface-container">
                                <span class="material-symbols-outlined">instagram</span>
                            </a>
                            <a href="#" class="w-10 h-10 rounded bg-light-surface-container-low flex items-center justify-center text-light-on-surface hover:bg-light-surface-container">
                                <span class="material-symbols-outlined">youtube</span>
                            </a>
                            <a href="#" class="w-10 h-10 rounded bg-light-surface-container-low flex items-center justify-center text-light-on-surface hover:bg-light-surface-container">
                                <span class="material-symbols-outlined">tiktok</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="mt-section pt-section border-t border-light-outline-variant flex flex-col md:flex-row justify-between items-center gap-gutter-md">
                    <p class="text-body-sm text-light-on-surface-variant">
                        &copy; {{ date('Y') }} Sekolah Tinggi Bisnis Nusantara. Hak Cipta Dilindungi.
                    </p>
                    @auth
                        <a href="{{ route('logout') }}" method="POST" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-body-sm text-light-on-surface hover:text-light-primary">
                            Keluar
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    @endauth
                </div>
            </div>
        </footer>

    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-toggle')?.addEventListener('click', function () {
            const nav = document.getElementById('mobile-nav');
            const icon = document.getElementById('mobile-menu-icon');
            const isHidden = nav.hasAttribute('hidden');
            if (isHidden) {
                nav.removeAttribute('hidden');
                icon.textContent = 'close';
                this.setAttribute('aria-expanded', 'true');
            } else {
                nav.setAttribute('hidden', '');
                icon.textContent = 'menu';
                this.setAttribute('aria-expanded', 'false');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
