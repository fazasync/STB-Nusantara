<!DOCTYPE html><html lang="id" class="scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Utama — Sekolah Tinggi Bisnis Nusantara</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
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
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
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
</head>
<body class="bg-light-background text-light-on-background font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Sticky Header -->
    <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
        <div class="flex items-center justify-between min-h-tap-target py-gutter-sm gap-gutter-md">
          <!-- Brand Logo -->
          <a href="#beranda" class="inline-flex items-center gap-gutter-sm min-h-tap-target focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
            <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 3L2 8L12 13L22 8L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
                <path d="M6 10.5V16.5C6 18.433 8.686 20 12 20C15.314 20 18 18.433 18 16.5V10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                <circle cx="19" cy="14" r="2" fill="#F4A261"></circle>
              </svg>
            </div>
            <div class="flex flex-col">
              <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface leading-tight">STB Nusantara</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant">Sekolah Tinggi Bisnis</span>
            </div>
          </a>

          <!-- Desktop Navigation -->
          <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-xs">
            <a href="#beranda" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
              <span data-design-text-token="label-lg">Beranda</span>
            </a>
            <a href="#program-studi" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
              <span data-design-text-token="label-lg">Program Studi</span>
            </a>
            <a href="#berita" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
              <span data-design-text-token="label-lg">Berita</span>
            </a>
            <a href="#inkubator-bisnis" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
              <span data-design-text-token="label-lg">Inkubator Bisnis</span>
            </a>
            <a href="#fasilitas" class="inline-flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
              <span data-design-text-token="label-lg">Fasilitas</span>
            </a>
          </nav>

          <!-- Desktop CTA + Mobile Hamburger -->
          <div class="flex items-center gap-gutter-sm">
            <a href="{{ route('pkkmb.registration') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="hidden sm:inline-flex items-center justify-center min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
              <span data-design-text-token="label-lg">Daftar PMB 2027</span>
            </a>

            <button id="mobile-menu-toggle" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav" class="lg:hidden inline-flex items-center justify-center w-tap-target h-tap-target rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
              <span id="mobile-menu-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
            </button>
          </div>
        </div>

        <!-- Mobile Collapsible Drawer Menu -->
        <nav id="mobile-nav" aria-label="Navigasi Seluler" hidden class="lg:hidden pb-gutter-md border-t border-light-outline-variant pt-gutter-sm">
          <div class="flex flex-col gap-gutter-xs">
            <a href="#beranda" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
              <span data-design-text-token="label-lg">Beranda</span>
            </a>
            <a href="#sambutan-rektor" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
              <span data-design-text-token="label-lg">Sambutan Rektor</span>
            </a>
            <a href="#program-studi" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
              <span data-design-text-token="label-lg">Program Studi</span>
            </a>
            <a href="#berita" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
              <span data-design-text-token="label-lg">Berita &amp; Pengumuman</span>
            </a>
            <a href="#inkubator-bisnis" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
              <span data-design-text-token="label-lg">Inkubator Bisnis</span>
            </a>
            <a href="#fasilitas" class="mobile-nav-link flex items-center min-h-tap-target px-gutter-md rounded font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
              <span data-design-text-token="label-lg">Fasilitas Kampus</span>
            </a>
            <a href="{{ route('pkkmb.registration') }}" class="mobile-nav-link flex items-center justify-center min-h-tap-target mt-gutter-xs px-gutter-lg rounded bg-light-primary text-light-on-primary font-label text-label-lg">
              <span data-design-text-token="label-lg">Daftar PMB 2027</span>
            </a>
          </div>
        </nav>
      </div>
    </header>

    <main class="flex-1">

      <!-- 1. Hero Banner -->
      <section id="beranda" class="bg-light-primary text-light-on-primary py-section md:py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
              <div>
                <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent font-label text-label-md">
                  <span class="material-symbols-outlined text-title-sm" aria-hidden="true">workspace_premium</span>
                  <span data-design-text-token="label-md">Terakreditasi Unggul · Kampus Bisnis &amp; Kewirausahaan</span>
                </span>
              </div>

              <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">Sekolah Tinggi Bisnis Nusantara</h1>

              <p data-component-id="typography-body" data-component-type="typography" data-component-variant="body" data-design-text-token="body-lg" class="font-body text-body-lg text-light-primary-container max-w-prose text-pretty">Membentuk pemimpin bisnis strategis dan wirausahawan digital yang berintegritas, siap bersaing di ekosistem ekonomi global melalui pembelajaran berbasis riset dan inkubasi usaha nyata.</p>

              <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-md pt-gutter-xs">
                <a href="#program-studi" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                  <span data-design-text-token="label-lg">Jelajahi Program Studi</span>
                </a>
                <a href="#inkubator-bisnis" class="inline-flex items-center justify-center gap-gutter-sm min-h-tap-target px-gutter-lg py-gutter-sm rounded border border-light-primary-container text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-on-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary-container">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">rocket_launch</span>
                  <span data-design-text-token="label-lg">Lihat Inkubator Bisnis</span>
                </a>
              </div>
            </div>

            <div class="lg:col-span-5">
              <div class="rounded-lg overflow-hidden border border-light-on-primary-container shadow-lg bg-light-surface-container-low">
                <img src="/images/stitch/image_1.png" alt="Gedung utama kampus Sekolah Tinggi Bisnis Nusantara dengan arsitektur kaca modern" class="w-full aspect-video lg:aspect-[4/3] object-cover">
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 2. Sambutan Rektor -->
      <section id="sambutan-rektor" class="py-section md:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4">
              <div class="rounded-lg overflow-hidden bg-light-surface-container-low border border-light-outline-variant">
                <img src="/images/stitch/image_2.png" alt="Potret Prof. Dr. Hendra Wijaya, M.B.A., Rektor Sekolah Tinggi Bisnis Nusantara" class="w-full aspect-[3/4] object-cover">
              </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
              <div class="flex flex-col gap-gutter-sm">
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-secondary">Sambutan Pimpinan Institusi</span>
                <h2 data-component-id="typography-headline" data-component-type="typography" data-component-variant="headline" data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Membangun Ekosistem Bisnis Berbasis Inovasi Mahasiswa</h2>
              </div>

              <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                &#34;Di Sekolah Tinggi Bisnis Nusantara, mahasiswa tidak hanya mempelajari teori manajemen dan keuangan di ruang kelas, tetapi juga langsung menguji gagasan mereka melalui Inkubator Bisnis Mahasiswa bersama mentor industri.&#34;
              </p>

              <div class="flex flex-col gap-gutter-xs">
                <p data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Prof. Dr. Hendra Wijaya, M.B.A.</p>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Ketua / Rektor Sekolah Tinggi Bisnis Nusantara</p>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                <div class="p-gutter-md rounded-md bg-light-surface-container-low">
                  <p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-primary tabular-nums">94%</p>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-balance">Lulusan terserap industri &amp; wirausaha dalam 6 bulan</p>
                </div>
                <div class="p-gutter-md rounded-md bg-light-surface-container-low">
                  <p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-primary tabular-nums">42</p>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Startup mahasiswa aktif dalam binaan inkubator</p>
                </div>
                <div class="p-gutter-md rounded-md bg-light-surface-container-low">
                  <p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-primary tabular-nums">120+</p>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Mitra korporasi, perbankan, dan modal ventura</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Berita Terkini & Pengumuman -->
      <section id="berita" class="py-section md:py-section-lg bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-secondary">Kabar Kampus</span>
              <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Berita Terkini &amp; Pengumuman</h2>
            </div>
            <a href="#berita" data-component-id="button-tertiary" data-component-type="button" data-component-variant="tertiary" class="inline-flex items-center justify-center min-h-tap-target px-gutter-lg py-gutter-sm rounded border border-light-primary bg-light-surface text-light-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary self-start md:self-auto">
              <span data-design-text-token="label-lg">Lihat Arsip Berita</span>
            </a>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <!-- Berita Terkini (2 Kartu) -->
            <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
              <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="flex flex-col justify-between h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
                <div>
                  <img src="/images/stitch/image_3.png" alt="Mahasiswa dan pembicara pada Forum Kewirausahaan Nasional 2026" class="w-full h-48 object-cover">
                  <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                    <p data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">18 Desember 2026</p>
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface text-balance">Forum Kewirausahaan Nasional 2026 Hadirkan 15 Pendiri Startup</h3>
                    <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Mahasiswa mempresentasikan 18 model bisnis berkelanjutan di hadapan mentor industri dan investor tahap awal.</p>
                  </div>
                </div>
                <footer class="px-gutter-lg pb-gutter-lg">
                  <a href="#berita" class="inline-flex items-center gap-gutter-xs min-h-tap-target font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                    <span data-design-text-token="label-lg">Baca Selengkapnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </a>
                </footer>
              </article>

              <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="flex flex-col justify-between h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
                <div>
                  <img src="/images/stitch/image_4.png" alt="Tim mahasiswa berdiskusi mengembangkan prototipe produk di ruang inkubator" class="w-full h-48 object-cover">
                  <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                    <p data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">12 Desember 2026</p>
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface text-balance">Tiga Tim Inkubator STB Nusantara Lolos Hibah Inovasi Kemendikbud</h3>
                    <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Pendanaan akselerasi diberikan untuk pengembangan produk rantai pasok pangan dan aplikasi kasir UMKM.</p>
                  </div>
                </div>
                <footer class="px-gutter-lg pb-gutter-lg">
                  <a href="#berita" class="inline-flex items-center gap-gutter-xs min-h-tap-target font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                    <span data-design-text-token="label-lg">Baca Selengkapnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </a>
                </footer>
              </article>
            </div>

            <!-- Daftar Pengumuman -->
            <aside class="lg:col-span-4 rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                  <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Pengumuman Resmi</h3>
                  <span class="material-symbols-outlined text-light-primary" aria-hidden="true">campaign</span>
                </div>

                <ul class="flex flex-col divide-y divide-light-outline-variant">
                  <li class="py-gutter-sm">
                    <a href="#berita" class="flex flex-col gap-gutter-xs min-h-tap-target justify-center group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                      <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary tabular-nums">22 Des 2026 · Akademik</span>
                      <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface group-hover:text-light-primary group-hover:underline">Jadwal Pengisian KRS Semester Genap 2026/2027</span>
                    </a>
                  </li>
                  <li class="py-gutter-sm">
                    <a href="#inkubator-bisnis" class="flex flex-col gap-gutter-xs min-h-tap-target justify-center group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                      <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary tabular-nums">19 Des 2026 · Inkubator</span>
                      <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface group-hover:text-light-primary group-hover:underline">Pendaftaran Batch 7 Inkubator Bisnis Mahasiswa Dibuka</span>
                    </a>
                  </li>
                  <li class="py-gutter-sm">
                    <a href="#berita" class="flex flex-col gap-gutter-xs min-h-tap-target justify-center group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                      <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary tabular-nums">15 Des 2026 · Beasiswa</span>
                      <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface group-hover:text-light-primary group-hover:underline">Seleksi Beasiswa Prestasi Wirausaha Muda Gelombang II</span>
                    </a>
                  </li>
                  <li class="py-gutter-sm">
                    <a href="#berita" class="flex flex-col gap-gutter-xs min-h-tap-target justify-center group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                      <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary tabular-nums">10 Des 2026 · Perpustakaan</span>
                      <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-surface group-hover:text-light-primary group-hover:underline">Akses Jurnal Keuangan &amp; Riset Pasar Bloomberg Terminal</span>
                    </a>
                  </li>
                </ul>
              </div>

              <a href="#berita" class="inline-flex items-center gap-gutter-xs min-h-tap-target font-label text-label-lg text-light-primary hover:underline">
                <span data-design-text-token="label-lg">Semua Pengumuman</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </aside>
          </div>
        </div>
      </section>

      <!-- 4. Visi & Misi -->
      <section id="visi-misi" class="py-section md:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-5 p-gutter-xl rounded-lg bg-light-primary text-light-on-primary flex flex-col justify-between gap-gutter-lg">
              <div class="flex flex-col gap-gutter-md">
                <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-accent">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                  <span data-design-text-token="label-lg">Visi Institusi</span>
                </span>
                <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-primary text-balance">
                  Menjadi Sekolah Tinggi Bisnis rujukan di Asia Tenggara dalam mencetak pemimpin beretika dan inovator bisnis berbasis teknologi pada tahun 2035.
                </h2>
              </div>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container">
                Berlandaskan integritas akademik, kolaborasi industri, dan keberlanjutan ekonomi.
              </p>
            </div>

            <div class="lg:col-span-7 flex flex-col justify-center gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-secondary">Misi Strategis</span>
                <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-surface">Empat Pilar Pengabdian &amp; Pendidikan</h3>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="p-gutter-lg rounded-md bg-light-surface-container-low flex flex-col gap-gutter-sm">
                  <span class="material-symbols-outlined text-headline-sm text-light-primary" aria-hidden="true">school</span>
                  <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Kurikulum Berbasis Kasus Industri</h4>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Menyelenggarakan pendidikan bisnis aplikatif yang memadukan analitika data dan praktik manajerial mutakhir.</p>
                </div>

                <div class="p-gutter-lg rounded-md bg-light-surface-container-low flex flex-col gap-gutter-sm">
                  <span class="material-symbols-outlined text-headline-sm text-light-primary" aria-hidden="true">lightbulb</span>
                  <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Inkubasi Usaha Mahasiswa</h4>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Membina ide usaha mahasiswa dari tahap prototipe hingga komersialisasi dan kesiapan pendanaan.</p>
                </div>

                <div class="p-gutter-lg rounded-md bg-light-surface-container-low flex flex-col gap-gutter-sm">
                  <span class="material-symbols-outlined text-headline-sm text-light-primary" aria-hidden="true">query_stats</span>
                  <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Riset Ekonomi Terapan</h4>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Menghasilkan kajian bisnis dan tata kelola UMKM yang berdampak langsung bagi kebijakan daerah.</p>
                </div>

                <div class="p-gutter-lg rounded-md bg-light-surface-container-low flex flex-col gap-gutter-sm">
                  <span class="material-symbols-outlined text-headline-sm text-light-primary" aria-hidden="true">handshake</span>
                  <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Jejaring Kemitraan Global</h4>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Memperluas pertukaran pelajar, riset bersama, dan akses pasar bagi produk rintisan sivitas akademika.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 5. Program Studi Grid -->
      <section id="program-studi" class="py-section md:py-section-lg bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
          <div class="flex flex-col gap-gutter-xs mb-gutter-xl">
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-secondary">Pendidikan Tinggi</span>
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Program Studi Unggulan</h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant max-w-prose">Pilihan jenjang Sarjana dan Pascasarjana yang terhubung langsung dengan laboratorium bisnis dan inkubator kampus.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            <a href="#inkubator-bisnis" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant transition-colors duration-state-change ease-state-change hover:border-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary h-full">
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="w-10 h-10 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">business_center</span>
                  </span>
                  <span class="material-symbols-outlined text-light-primary" aria-hidden="true">arrow_outward</span>
                </div>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">S1 Manajemen Bisnis</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Fokus pada strategi korporasi, manajemen operasional, dan kepemimpinan usaha.</p>
              </div>
              <p data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">Akreditasi Unggul · 144 SKS</p>
            </a>

            <a href="#inkubator-bisnis" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant transition-colors duration-state-change ease-state-change hover:border-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary h-full">
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="w-10 h-10 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">devices</span>
                  </span>
                  <span class="material-symbols-outlined text-light-primary" aria-hidden="true">arrow_outward</span>
                </div>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">S1 Bisnis Digital</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Menguasai ekosistem e-commerce, pertumbuhan produk digital, dan analitika pemasaran.</p>
              </div>
              <p data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">Akreditasi Unggul · 144 SKS</p>
            </a>

            <a href="#inkubator-bisnis" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant transition-colors duration-state-change ease-state-change hover:border-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary h-full">
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="w-10 h-10 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">account_balance</span>
                  </span>
                  <span class="material-symbols-outlined text-light-primary" aria-hidden="true">arrow_outward</span>
                </div>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">S1 Akuntansi Keuangan</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Audit forensik, perpajakan digital, dan pelaporan keuangan berkelanjutan (ESG).</p>
              </div>
              <p data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">Akreditasi Baik Sekali · 144 SKS</p>
            </a>

            <a href="#inkubator-bisnis" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant transition-colors duration-state-change ease-state-change hover:border-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary h-full">
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="w-10 h-10 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">trending_up</span>
                  </span>
                  <span class="material-symbols-outlined text-light-primary" aria-hidden="true">arrow_outward</span>
                </div>
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">S2 Magister Manajemen</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Kepemimpinan eksekutif, manajemen investasi, dan transformasi bisnis korporat.</p>
              </div>
              <p data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">Akreditasi Unggul · 42 SKS</p>
            </a>
          </div>
        </div>
      </section>

      <!-- 6. Modul Khusus: Inkubator Bisnis Mahasiswa & Produk -->
      <section id="inkubator-bisnis" class="py-section md:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl flex flex-col gap-section">

          <!-- Header & Filter Chips -->
          <div class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-secondary">Modul Unggulan</span>
                <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Inkubator Bisnis Mahasiswa</h2>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant max-w-prose">Etalase startup rintisan mahasiswa lintas program studi yang dibina dari tahap ideasi hingga siap komersialisasi.</p>
              </div>
              <a href="#kontak" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 self-start md:self-auto">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">rocket_launch</span>
                <span data-design-text-token="label-lg">Ajukan Proposal Inkubasi</span>
              </a>
            </div>

            <!-- Filter Chips by Study Program -->
            <div role="group" aria-label="Filter startup berdasarkan program studi" class="flex flex-wrap items-center gap-gutter-sm">
              <button data-component-id="chip-filter-active" data-component-type="chip" data-component-variant="filter" data-filter="all" aria-pressed="true" type="button" class="startup-filter-chip inline-flex items-center justify-center min-h-tap-target px-gutter-md py-gutter-sm rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
                <span data-design-text-token="label-lg">Semua Prodi</span>
              </button>
              <button data-component-id="chip-filter" data-component-type="chip" data-component-variant="filter" data-filter="S1 Bisnis Digital" aria-pressed="false" type="button" class="startup-filter-chip inline-flex items-center justify-center min-h-tap-target px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
                <span data-design-text-token="label-lg">S1 Bisnis Digital</span>
              </button>
              <button data-component-id="chip-filter" data-component-type="chip" data-component-variant="filter" data-filter="S1 Manajemen Bisnis" aria-pressed="false" type="button" class="startup-filter-chip inline-flex items-center justify-center min-h-tap-target px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
                <span data-design-text-token="label-lg">S1 Manajemen Bisnis</span>
              </button>
              <button data-component-id="chip-filter" data-component-type="chip" data-component-variant="filter" data-filter="S1 Akuntansi Keuangan" aria-pressed="false" type="button" class="startup-filter-chip inline-flex items-center justify-center min-h-tap-target px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
                <span data-design-text-token="label-lg">S1 Akuntansi Keuangan</span>
              </button>
              <button data-component-id="chip-filter" data-component-type="chip" data-component-variant="filter" data-filter="S2 Magister Manajemen" aria-pressed="false" type="button" class="startup-filter-chip inline-flex items-center justify-center min-h-tap-target px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
                <span data-design-text-token="label-lg">S2 Magister Manajemen</span>
              </button>
            </div>

            <!-- Startup Cards Grid with Hover Elevation -->
            <div id="startup-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <!-- Startup 1 -->
              <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-prodi="S1 Manajemen Bisnis" class="startup-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm transition-transform duration-card-hover ease-card-hover hover:-translate-y-1 hover:shadow-lg h-full">
                <header class="flex items-start justify-between gap-gutter-sm">
                  <div class="flex items-center gap-gutter-md">
                    <div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">eco</span>
                    </div>
                    <div>
                      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">TaniLoka ID</h3>
                      <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">S1 Manajemen Bisnis</p>
                    </div>
                  </div>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm shrink-0">
                    <span data-design-text-token="label-sm">Mandiri</span>
                  </span>
                </header>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Platform rantai pasok hasil panen langsung dari petani lokal ke jaringan ritel dan kafe perkotaan.</p>
              </article>

              <!-- Startup 2 -->
              <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-prodi="S1 Bisnis Digital" class="startup-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm transition-transform duration-card-hover ease-card-hover hover:-translate-y-1 hover:shadow-lg h-full">
                <header class="flex items-start justify-between gap-gutter-sm">
                  <div class="flex items-center gap-gutter-md">
                    <div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">point_of_sale</span>
                    </div>
                    <div>
                      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">KasirKita</h3>
                      <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">S1 Bisnis Digital</p>
                    </div>
                  </div>
                  <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm shrink-0">
                    <span data-design-text-token="label-sm">Akselerasi</span>
                  </span>
                </header>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Aplikasi kasir pintar dan pencatatan stok otomatis berbasis cloud untuk warung dan UMKM kuliner.</p>
              </article>

              <!-- Startup 3 -->
              <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-prodi="S1 Manajemen Bisnis" class="startup-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm transition-transform duration-card-hover ease-card-hover hover:-translate-y-1 hover:shadow-lg h-full">
                <header class="flex items-start justify-between gap-gutter-sm">
                  <div class="flex items-center gap-gutter-md">
                    <div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">inventory_2</span>
                    </div>
                    <div>
                      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">NusaPack</h3>
                      <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">S1 Manajemen Bisnis</p>
                    </div>
                  </div>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm shrink-0">
                    <span data-design-text-token="label-sm">Mandiri</span>
                  </span>
                </header>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Produsen kemasan pangan ramah lingkungan berbahan serat tebu dan sekam padi yang mudah terurai.</p>
              </article>

              <!-- Startup 4 -->
              <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-prodi="S1 Akuntansi Keuangan" class="startup-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm transition-transform duration-card-hover ease-card-hover hover:-translate-y-1 hover:shadow-lg h-full">
                <header class="flex items-start justify-between gap-gutter-sm">
                  <div class="flex items-center gap-gutter-md">
                    <div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">receipt_long</span>
                    </div>
                    <div>
                      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">PajakPintar</h3>
                      <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">S1 Akuntansi Keuangan</p>
                    </div>
                  </div>
                  <span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm shrink-0">
                    <span data-design-text-token="label-sm">Akselerasi</span>
                  </span>
                </header>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Asisten pembukuan dan kalkulator kepatuhan pajak otomatis bagi bisnis rintisan dan pekerja lepas.</p>
              </article>

              <!-- Startup 5 -->
              <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-prodi="S1 Bisnis Digital" class="startup-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm transition-transform duration-card-hover ease-card-hover hover:-translate-y-1 hover:shadow-lg h-full">
                <header class="flex flex-wrap items-start justify-between gap-gutter-sm">
                  <div class="flex items-center gap-gutter-md min-w-0">
                    <div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">local_cafe</span>
                    </div>
                    <div class="min-w-0">
                      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">KopiLokal.co</h3>
                      <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">S1 Bisnis Digital</p>
                    </div>
                  </div>
                  <span data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm shrink-0">
                    <span data-design-text-token="label-sm">Pra-Inkubasi</span>
                  </span>
                </header>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Kurasi kopi seduh tetes asal Jawa Barat dan Sumatra dengan model langganan B2B perkantoran.</p>
              </article>

              <!-- Startup 6 -->
              <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-prodi="S2 Magister Manajemen" class="startup-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm transition-transform duration-card-hover ease-card-hover hover:-translate-y-1 hover:shadow-lg h-full">
                <header class="flex items-start justify-between gap-gutter-sm">
                  <div class="flex items-center gap-gutter-md">
                    <div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">savings</span>
                    </div>
                    <div>
                      <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">ModalUMKM</h3>
                      <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">S2 Magister Manajemen</p>
                    </div>
                  </div>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm shrink-0">
                    <span data-design-text-token="label-sm">Mandiri</span>
                  </span>
                </header>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Platform penilaian kelayakan kredit alternatif untuk mempercepat akses pembiayaan mikro.</p>
              </article>
            </div>
          </div>

          <!-- Karosel Produk Unggulan Mahasiswa -->
          <div class="flex flex-col gap-gutter-lg pt-gutter-lg border-t border-light-outline-variant">
            <div class="flex items-center justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Produk Unggulan Inkubator</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Karya fisik dan perangkat lunak siap pakai hasil inovasi tim mahasiswa.</p>
              </div>
              <div class="flex items-center gap-gutter-sm shrink-0">
                <button id="carousel-prev" type="button" aria-label="Produk sebelumnya" class="inline-flex items-center justify-center w-tap-target h-tap-target rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
                </button>
                <button id="carousel-next" type="button" aria-label="Produk berikutnya" class="inline-flex items-center justify-center w-tap-target h-tap-target rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
                </button>
              </div>
            </div>

            <div id="product-carousel" class="flex gap-gutter-lg overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory pb-gutter-xs">
              <!-- Product 1 -->
              <article class="snap-start shrink-0 w-full sm:w-80 rounded-md bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col">
                <img src="/images/stitch/image_5.png" alt="Kemasan Kopi Drip Nusantara produksi KopiLokal.co" class="w-full h-48 object-cover">
                <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary">KopiLokal.co</span>
                  <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Kopi Drip Nusantara (Box 10 Sachet)</h4>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Biji Arabika Gayo &amp; Priangan siap seduh untuk kebutuhan kantor dan hotel.</p>
                </div>
              </article>

              <!-- Product 2 -->
              <article class="snap-start shrink-0 w-full sm:w-80 rounded-md bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col">
                <img src="/images/stitch/image_6.png" alt="Kotak makanan biodegradable berbahan serat alami dari NusaPack" class="w-full h-48 object-cover">
                <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary">NusaPack</span>
                  <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">BioBox Serat Sekam Tahan Panas</h4>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Kemasan katering bebas plastik yang terurai alami dalam 45 hari.</p>
                </div>
              </article>

              <!-- Product 3 -->
              <article class="snap-start shrink-0 w-full sm:w-80 rounded-md bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col">
                <div class="w-full h-48 bg-light-primary text-light-on-primary flex flex-col items-center justify-center gap-gutter-sm p-gutter-lg">
                  <span class="material-symbols-outlined text-display-lg" aria-hidden="true">tablet_mac</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-accent">Perangkat Lunak SaaS</span>
                </div>
                <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary">KasirKita</span>
                  <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">KasirKita POS &amp; QRIS Terintegrasi</h4>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Sistem kasir ringan dengan sinkronisasi laporan laba-rugi harian otomatis.</p>
                </div>
              </article>

              <!-- Product 4 -->
              <article class="snap-start shrink-0 w-full sm:w-80 rounded-md bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col">
                <div class="w-full h-48 bg-light-surface-variant text-light-on-surface-variant flex flex-col items-center justify-center gap-gutter-sm p-gutter-lg">
                  <span class="material-symbols-outlined text-display-lg text-light-primary" aria-hidden="true">analytics</span>
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary">Modul Keuangan</span>
                </div>
                <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary">PajakPintar</span>
                  <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Kalkulator SPT &amp; Pembukuan UMKM</h4>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Otomatisasi rekonsiliasi rekening bank dan pelaporan pajak bulanan.</p>
                </div>
              </article>
            </div>
          </div>

          <!-- Linimasa Program Inkubasi -->
          <div class="flex flex-col gap-gutter-lg pt-gutter-lg border-t border-light-outline-variant">
            <div class="flex flex-col gap-gutter-xs">
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Linimasa Program Inkubasi Tahunan</h3>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Siklus pendampingan terstruktur selama 12 bulan untuk setiap angkatan startup mahasiswa.</p>
            </div>

            <ol class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
              <li class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">Januari – Februari</span>
                  <span class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-label text-label-md tabular-nums">1</span>
                </div>
                <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Seleksi &amp; Ideasi</h4>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Penjaringan proposal bisnis lintas prodi dan lokakarya pemetaan masalah pasar.</p>
              </li>

              <li class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">Maret – Mei</span>
                  <span class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-label text-label-md tabular-nums">2</span>
                </div>
                <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Pra-Inkubasi &amp; Validasi</h4>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Pembuatan prototipe awal, uji coba pengguna, dan bimbingan model bisnis mingguan.</p>
              </li>

              <li class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">Juni – September</span>
                  <span class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-label text-label-md tabular-nums">3</span>
                </div>
                <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Akselerasi &amp; Hibah Awal</h4>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Pendanaan benih kampus, pendampingan legalitas usaha, dan strategi akuisisi pelanggan.</p>
              </li>

              <li class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-secondary tabular-nums">Oktober – Desember</span>
                  <span class="w-8 h-8 rounded-full bg-accent text-on-accent flex items-center justify-center font-label text-label-md tabular-nums">4</span>
                </div>
                <h4 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Demo Day &amp; Komersialisasi</h4>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant text-pretty">Presentasi di hadapan mitra modal ventura dan peluncuran produk ke pasar nasional.</p>
              </li>
            </ol>
          </div>

        </div>
      </section>

      <!-- 7. Galeri Fasilitas Kampus -->
      <section id="fasilitas" class="py-section md:py-section-lg bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
          <div class="flex flex-col gap-gutter-xs mb-gutter-xl">
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-secondary">Lingkungan Belajar</span>
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Galeri Fasilitas Kampus</h2>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            <figure class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="/images/stitch/image_7.png" alt="Ruang Co-Working dan Inkubator Bisnis Mahasiswa STB Nusantara" class="w-full aspect-[4/3] object-cover">
              <figcaption class="p-gutter-lg flex flex-col gap-gutter-xs">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Ruang Co-Working Inkubator</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Area kolaborasi 24 jam dengan bilik rapat kedap suara untuk tim startup binaan.</p>
              </figcaption>
            </figure>

            <figure class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="/images/stitch/image_8.png" alt="Laboratorium Pasar Modal dan Analitika Bisnis" class="w-full aspect-[4/3] object-cover">
              <figcaption class="p-gutter-lg flex flex-col gap-gutter-xs">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Lab Trading &amp; Analitika Bisnis</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Dilengkapi 40 stasiun kerja layar ganda untuk simulasi pasar modal dan big data.</p>
              </figcaption>
            </figure>

            <figure class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
              <img src="/images/stitch/image_1.png" alt="Gedung Perpustakaan Bisnis dan Auditorium Utama Kampus" class="w-full aspect-[4/3] object-cover">
              <figcaption class="p-gutter-lg flex flex-col gap-gutter-xs">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Perpustakaan &amp; Auditorium</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Koleksi literatur bisnis digital dan aula seminar berkapasitas 500 peserta.</p>
              </figcaption>
            </figure>
          </div>
        </div>
      </section>

    </main>

    <!-- 8. Footer (Collapsible on Mobile 360px) -->
    <footer id="kontak" class="bg-light-primary text-light-on-primary pt-section pb-gutter-xl">
      <div class="max-w-7xl mx-auto px-page-margin md:px-gutter-xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-light-on-primary-container">

          <!-- Brand & Contact Info -->
          <div class="md:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
              <div class="w-10 h-10 rounded bg-accent text-on-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
              </div>
              <div>
                <p data-design-text-token="title-md" class="font-title text-title-md text-light-on-primary">STB Nusantara</p>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary-container">Sekolah Tinggi Bisnis Nusantara</p>
              </div>
            </div>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container max-w-prose">
              Jl. Jenderal Sudirman Kav. 48, Kebayoran Baru, Jakarta Selatan 12190
            </p>
            <div class="flex flex-col gap-gutter-xs">
              <a href="tel:+62215550198" class="inline-flex items-center gap-gutter-sm min-h-tap-target text-body-sm text-light-on-primary hover:underline tabular-nums">
                <span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">call</span>
                <span data-design-text-token="body-sm">+62 21 5550 198</span>
              </a>
              <a href="mailto:halo@stbnusantara.ac.id" class="inline-flex items-center gap-gutter-sm min-h-tap-target text-body-sm text-light-on-primary hover:underline">
                <span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">mail</span>
                <span data-design-text-token="body-sm">halo@stbnusantara.ac.id</span>
              </a>
            </div>
          </div>

          <!-- Collapsible Column 1: Akademik -->
          <div class="md:col-span-2">
            <button type="button" aria-expanded="false" aria-controls="footer-col-akademik" class="footer-accordion-btn md:hidden w-full flex items-center justify-between min-h-tap-target py-gutter-sm border-t border-light-on-primary-container text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent">
              <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-primary">Akademik</span>
              <span class="material-symbols-outlined transition-transform duration-state-change" aria-hidden="true">expand_more</span>
            </button>
            <h3 data-design-text-token="title-sm" class="hidden md:block font-title text-title-sm text-light-on-primary mb-gutter-md">Akademik</h3>
            <ul id="footer-col-akademik" class="hidden md:flex flex-col gap-gutter-xs pb-gutter-sm md:pb-0">
              <li><a href="#program-studi" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">S1 Manajemen Bisnis</a></li>
              <li><a href="#program-studi" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">S1 Bisnis Digital</a></li>
              <li><a href="#program-studi" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">S1 Akuntansi Keuangan</a></li>
              <li><a href="#program-studi" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">S2 Magister Manajemen</a></li>
            </ul>
          </div>

          <!-- Collapsible Column 2: Inkubator -->
          <div class="md:col-span-3">
            <button type="button" aria-expanded="false" aria-controls="footer-col-inkubator" class="footer-accordion-btn md:hidden w-full flex items-center justify-between min-h-tap-target py-gutter-sm border-t border-light-on-primary-container text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent">
              <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-primary">Inkubator Bisnis</span>
              <span class="material-symbols-outlined transition-transform duration-state-change" aria-hidden="true">expand_more</span>
            </button>
            <h3 data-design-text-token="title-sm" class="hidden md:block font-title text-title-sm text-light-on-primary mb-gutter-md">Inkubator Bisnis</h3>
            <ul id="footer-col-inkubator" class="hidden md:flex flex-col gap-gutter-xs pb-gutter-sm md:pb-0">
              <li><a href="#inkubator-bisnis" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">Direktori Startup Mahasiswa</a></li>
              <li><a href="#inkubator-bisnis" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">Katalog Produk Inovasi</a></li>
              <li><a href="#inkubator-bisnis" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">Linimasa &amp; Pendaftaran</a></li>
              <li><a href="#inkubator-bisnis" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">Kemitraan Investor</a></li>
            </ul>
          </div>

          <!-- Collapsible Column 3: Layanan Kampus -->
          <div class="md:col-span-2">
            <button type="button" aria-expanded="false" aria-controls="footer-col-layanan" class="footer-accordion-btn md:hidden w-full flex items-center justify-between min-h-tap-target py-gutter-sm border-t border-light-on-primary-container text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent">
              <span data-design-text-token="title-sm" class="font-title text-title-sm text-light-on-primary">Layanan Kampus</span>
              <span class="material-symbols-outlined transition-transform duration-state-change" aria-hidden="true">expand_more</span>
            </button>
            <h3 data-design-text-token="title-sm" class="hidden md:block font-title text-title-sm text-light-on-primary mb-gutter-md">Layanan Kampus</h3>
            <ul id="footer-col-layanan" class="hidden md:flex flex-col gap-gutter-xs pb-gutter-sm md:pb-0">
              <li><a href="#berita" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">Portal Akademik (SIAKAD)</a></li>
              <li><a href="#fasilitas" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">Perpustakaan Digital</a></li>
              <li><a href="#berita" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">Pusat Karier &amp; Alumni</a></li>
              <li><a href="#visi-misi" class="inline-flex items-center min-h-tap-target md:min-h-0 md:py-gutter-xs text-body-sm text-light-primary-container hover:text-light-on-primary">Penjaminan Mutu</a></li>
            </ul>
          </div>

        </div>

        <div class="pt-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-sm">
          <p data-design-text-token="label-md" class="font-label text-label-md text-light-primary-container tabular-nums">
            © 2026 Sekolah Tinggi Bisnis Nusantara. Seluruh hak cipta dilindungi.
          </p>
          <p data-design-text-token="label-md" class="font-label text-label-md text-light-primary-container">
            Aksesibilitas WCAG AA · Kampus Merdeka
          </p>
        </div>
      </div>
    </footer>

  </div>

  <script>
    (function () {
      // 1. Mobile Hamburger Menu Toggle
      const menuBtn = document.getElementById('mobile-menu-toggle');
      const mobileNav = document.getElementById('mobile-nav');
      const menuIcon = document.getElementById('mobile-menu-icon');

      if (menuBtn && mobileNav && menuIcon) {
        menuBtn.addEventListener('click', function () {
          const isExpanded = menuBtn.getAttribute('aria-expanded') === 'true';
          menuBtn.setAttribute('aria-expanded', String(!isExpanded));
          mobileNav.hidden = isExpanded;
          menuIcon.textContent = isExpanded ? 'menu' : 'close';
        });

        mobileNav.querySelectorAll('.mobile-nav-link').forEach(function (link) {
          link.addEventListener('click', function () {
            menuBtn.setAttribute('aria-expanded', 'false');
            mobileNav.hidden = true;
            menuIcon.textContent = 'menu';
          });
        });
      }

      // 2. Startup Filter Chips by Study Program
      const filterChips = document.querySelectorAll('.startup-filter-chip');
      const startupCards = document.querySelectorAll('.startup-card');

      filterChips.forEach(function (chip) {
        chip.addEventListener('click', function () {
          const selected = chip.getAttribute('data-filter');

          filterChips.forEach(function (c) {
            const isActive = c === chip;
            c.setAttribute('aria-pressed', String(isActive));
            if (isActive) {
              c.classList.remove('bg-light-surface-container-low', 'text-light-on-surface', 'border', 'border-light-outline-variant', 'hover:bg-light-surface-container');
              c.classList.add('bg-light-primary', 'text-light-on-primary');
            } else {
              c.classList.remove('bg-light-primary', 'text-light-on-primary');
              c.classList.add('bg-light-surface-container-low', 'text-light-on-surface', 'border', 'border-light-outline-variant', 'hover:bg-light-surface-container');
            }
          });

          startupCards.forEach(function (card) {
            const cardProdi = card.getAttribute('data-prodi');
            if (selected === 'all' || cardProdi === selected) {
              card.hidden = false;
            } else {
              card.hidden = true;
            }
          });
        });
      });

      // 3. Products Carousel Controls
      const carousel = document.getElementById('product-carousel');
      const prevBtn = document.getElementById('carousel-prev');
      const nextBtn = document.getElementById('carousel-next');

      if (carousel && prevBtn && nextBtn) {
        prevBtn.addEventListener('click', function () {
          carousel.scrollBy({ left: -344, behavior: 'smooth' });
        });
        nextBtn.addEventListener('click', function () {
          carousel.scrollBy({ left: 344, behavior: 'smooth' });
        });
      }

      // 4. Collapsible Footer on Mobile
      const accordionBtns = document.querySelectorAll('.footer-accordion-btn');
      accordionBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          const targetId = btn.getAttribute('aria-controls');
          const targetList = document.getElementById(targetId);
          const icon = btn.querySelector('.material-symbols-outlined');
          const isExpanded = btn.getAttribute('aria-expanded') === 'true';

          btn.setAttribute('aria-expanded', String(!isExpanded));
          if (targetList) {
            if (isExpanded) {
              targetList.classList.add('hidden');
              targetList.classList.remove('flex');
            } else {
              targetList.classList.remove('hidden');
              targetList.classList.add('flex');
            }
          }
          if (icon) {
            icon.style.transform = isExpanded ? 'rotate(0deg)' : 'rotate(180deg)';
          }
        });
      });
    })();
  </script>


</body></html>