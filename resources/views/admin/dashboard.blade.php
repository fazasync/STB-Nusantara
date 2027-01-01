@extends('admin.layout')

@section('content')
<div class="space-y-section">
    <header class="flex flex-col md:flex-row md:items-center justify-between mb-gutter-lg gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-lg-mobile mb-gutter-xs">Dashboard Admin</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">
                Selamat datang, {{ auth()->user()->name }}. Ringkasan data inkubator bisnis dan produk hari ini.
            </p>
        </div>
        <div class="flex items-center gap-gutter-sm">
            <span class="inline-flex items-center gap-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container px-gutter-md py-gutter-xs font-label text-label-sm">
                <span class="material-symbols-outlined text-label-sm">admin_panel_settings</span>
                Administrator
            </span>
        </div>
    </header>

    <!-- Stat cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        <div class="group rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-md transition-shadow duration-state-change ease-state-change">
            <div class="flex items-center justify-between mb-gutter-md">
                <div class="w-12 h-12 rounded-lg bg-light-primary-container text-light-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md">business</span>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant">Startup</span>
            </div>
            <h3 class="font-headline text-headline-lg text-light-on-surface leading-tight">{{ $startupsCount ?? 0 }}</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Total startup mahasiswa terdaftar</p>
            <a href="{{ route('admin.startups.index') }}" class="inline-flex items-center gap-gutter-xs mt-gutter-md font-label text-label-sm text-light-primary hover:text-light-primary/80">
                Kelola
                <span class="material-symbols-outlined text-label-sm">arrow_forward</span>
            </a>
        </div>

        <div class="group rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-md transition-shadow duration-state-change ease-state-change">
            <div class="flex items-center justify-between mb-gutter-md">
                <div class="w-12 h-12 rounded-lg bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md">shopping_bag</span>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant">Produk</span>
            </div>
            <h3 class="font-headline text-headline-lg text-light-on-surface leading-tight">{{ $productsCount ?? 0 }}</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Total produk unggulan startup</p>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-gutter-xs mt-gutter-md font-label text-label-sm text-light-primary hover:text-light-primary/80">
                Kelola
                <span class="material-symbols-outlined text-label-sm">arrow_forward</span>
            </a>
        </div>

        <div class="group rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-md transition-shadow duration-state-change ease-state-change">
            <div class="flex items-center justify-between mb-gutter-md">
                <div class="w-12 h-12 rounded-lg bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md">task_alt</span>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant">Program</span>
            </div>
            <h3 class="font-headline text-headline-lg text-light-on-surface leading-tight">{{ $incubationsCount ?? 0 }}</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Total program inkubasi aktif</p>
            <a href="{{ route('admin.incubation.index') }}" class="inline-flex items-center gap-gutter-xs mt-gutter-md font-label text-label-sm text-light-primary hover:text-light-primary/80">
                Kelola
                <span class="material-symbols-outlined text-label-sm">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- Quick actions -->
    <div class="bg-light-surface rounded-lg border border-light-outline-variant p-gutter-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-gutter-lg gap-gutter-sm">
            <h2 class="font-headline text-headline-md text-light-on-surface">Aksi Cepat</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Kelola data inkubator bisnis dengan cepat.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            <a href="{{ route('admin.startups.create') }}" class="flex items-center gap-gutter-md rounded-lg border border-light-outline-variant p-gutter-md hover:bg-light-surface-container-low transition-colors">
                <span class="w-10 h-10 rounded bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">add_business</span>
                </span>
                <div>
                    <h3 class="font-title text-title-md text-light-on-surface">Tambah Startup</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Daftarkan startup baru.</p>
                </div>
            </a>
            <a href="{{ route('admin.products.create') }}" class="flex items-center gap-gutter-md rounded-lg border border-light-outline-variant p-gutter-md hover:bg-light-surface-container-low transition-colors">
                <span class="w-10 h-10 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">add_shopping_cart</span>
                </span>
                <div>
                    <h3 class="font-title text-title-md text-light-on-surface">Tambah Produk</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Tambah produk unggulan.</p>
                </div>
            </a>
            <a href="{{ route('admin.incubation.create') }}" class="flex items-center gap-gutter-md rounded-lg border border-light-outline-variant p-gutter-md hover:bg-light-surface-container-low transition-colors">
                <span class="w-10 h-10 rounded bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">add_task</span>
                </span>
                <div>
                    <h3 class="font-title text-title-md text-light-on-surface">Tambah Program</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Buat program inkubasi baru.</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Navigation shortcuts -->
    <div class="bg-light-surface rounded-lg border border-light-outline-variant p-gutter-lg">
        <h2 class="font-headline text-headline-md text-light-on-surface mb-gutter-md">Navigasi</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
            <a href="{{ route('admin.startups.index') }}" class="flex items-center justify-between rounded-lg border border-light-outline-variant p-gutter-md hover:bg-light-surface-container-low transition-colors">
                <span class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary">business</span>
                    <span class="font-title text-title-md text-light-on-surface">Kelola Startup</span>
                </span>
                <span class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center justify-between rounded-lg border border-light-outline-variant p-gutter-md hover:bg-light-surface-container-low transition-colors">
                <span class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary">shopping_bag</span>
                    <span class="font-title text-title-md text-light-on-surface">Kelola Produk</span>
                </span>
                <span class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
            </a>
            <a href="{{ route('admin.incubation.index') }}" class="flex items-center justify-between rounded-lg border border-light-outline-variant p-gutter-md hover:bg-light-surface-container-low transition-colors">
                <span class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary">task_alt</span>
                    <span class="font-title text-title-md text-light-on-surface">Kelola Program</span>
                </span>
                <span class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
            </a>
        </div>
    </div>
</div>
@endsection