@extends('admin.layout')

@section('content')
<div class="space-y-section">
    <header class="mb-gutter-lg">
        <h1 class="font-headline text-headline-lg-mobile mb-gutter-xs">Dashboard Admin</h1>
        <p class="font-body text-body-sm text-light-on-surface-variant">
            Selamat datang, {{ auth()->user()->name }}. Kelola data inkubator bisnis dan produk dari sini.
        </p>
    </header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider mb-gutter-xs">Startup</p>
                    <h3 class="font-headline text-headline-lg text-light-on-surface">{{ $startupsCount ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded bg-light-primary-container text-light-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-lg">business</span>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider mb-gutter-xs">Produk</p>
                    <h3 class="font-headline text-headline-lg text-light-on-surface">{{ $productsCount ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded bg-light-primary-container text-light-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-lg">shopping_bag</span>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider mb-gutter-xs">Program Inkubasi</p>
                    <h3 class="font-headline text-headline-lg text-light-on-surface">{{ $incubationsCount ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded bg-light-primary-container text-light-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-lg">task_alt</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-light-surface rounded-lg border border-light-outline-variant p-gutter-lg">
        <h2 class="font-headline text-headline-md text-light-on-surface mb-gutter-lg">Aksi Cepat</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            <a href="{{ route('admin.startups.index') }}" class="block rounded-lg border border-light-outline-variant p-gutter-lg text-left hover:bg-light-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-headline-lg block mb-gutter-sm text-light-primary">add_business</span>
                <h3 class="font-title text-title-md text-light-on-surface mb-gutter-xs">Kelola Startup</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">Tambah, ubah, atau hapus data startup mahasiswa.</p>
            </a>
            <a href="{{ route('admin.products.index') }}" class="block rounded-lg border border-light-outline-variant p-gutter-lg text-left hover:bg-light-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-headline-lg block mb-gutter-sm text-light-primary">shopping_bag</span>
                <h3 class="font-title text-title-md text-light-on-surface mb-gutter-xs">Kelola Produk</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">Kelola produk unggulan setiap startup.</p>
            </a>
            <a href="{{ route('admin.incubation.index') }}" class="block rounded-lg border border-light-outline-variant p-gutter-lg text-left hover:bg-light-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-headline-lg block mb-gutter-sm text-light-primary">task_alt</span>
                <h3 class="font-title text-title-md text-light-on-surface mb-gutter-xs">Kelola Program Inkubasi</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">Kelola program incubasi mahasiswa.</p>
            </a>
        </div>
    </div>
</div>
@endsection
