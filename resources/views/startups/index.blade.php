@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-7xl mx-auto px-page-margin">
        <header class="flex flex-col md:flex-row md:items-center justify-between mb-section-lg gap-gutter-md">
            <div>
                <h1 class="font-headline text-display-lg-mobile mb-gutter-xs">Inkubator Bisnis Mahasiswa</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Temukan startup yang dibina oleh mahasiswa STB Nusantara dan lihat produk unggulannya.
                </p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center justify-center min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90">
                Kelola Data Admin
            </a>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($startups as $startup)
            <article class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-sm transition-shadow duration-card-hover ease-card-hover">
                <div class="h-32 rounded-lg overflow-hidden mb-gutter-md bg-light-surface-container-low flex items-center justify-center">
                    @if ($startup->logo && Storage::disk('public')->exists($startup->logo))
                        <img src="{{ asset('storage/' . $startup->logo) }}" alt="{{ $startup->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-light-outline">
                            <span class="material-symbols-outlined text-headline-lg">business</span>
                        </div>
                    @endif
                </div>
                <h3 class="font-title text-title-lg text-light-on-surface mb-gutter-sm line-clamp-2">{{ $startup->name }}</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mb-gutter-md line-clamp-2">{{ $startup->description }}</p>
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">
                        {{ $startup->studyProgram->name ?? '-' }}
                    </span>
                    <a href="{{ route('startups.show', $startup) }}" class="font-label text-label-sm text-light-primary hover:text-light-primary/80 underline underline-offset-4">
                        Detail
                    </a>
                </div>
            </article>
            @empty
            <p class="text-body-sm text-light-on-surface-variant">Belum ada startup yang terdaftar.</p>
            @endforeach
        </div>
    </div>
</section>
@endsection
