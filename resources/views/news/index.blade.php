@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-7xl mx-auto px-page-margin">
        <header class="mb-section-lg">
            <h1 class="font-headline text-display-lg-mobile mb-gutter-xs">Berita Kampus</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Baca berita terbaru dari Sekolah Tinggi Bisnis Nusantara dan informasi seputar kegiatan kampus.
            </p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($news as $item)
            <article class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-sm transition-shadow duration-card-hover ease-card-hover group">
                <div class="h-32 rounded-lg overflow-hidden mb-gutter-md bg-light-surface-container-low flex items-center justify-center">
                    @if ($item->image && Storage::disk('public')->exists($item->image))
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-card-hover ease-card-hover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-light-outline">
                            <span class="material-symbols-outlined text-headline-lg">article</span>
                        </div>
                    @endif
                </div>
                <time class="font-label text-label-sm text-light-on-surface-variant block mb-gutter-sm">
                    {{ $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at)->format('d F Y') : '-' }}
                </time>
                <h3 class="font-title text-title-lg text-light-on-surface mb-gutter-sm line-clamp-2 group-hover:text-light-primary transition-colors">{{ $item->title }}</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-3">{{ $item->content }}</p>
                <a href="#" class="font-label text-label-sm text-light-primary hover:text-light-primary/80 underline underline-offset-4">
                    Baca Selengkapnya
                </a>
            </article>
            @empty
            <p class="text-body-sm text-light-on-surface-variant">Belum ada berita yang tersedia.</p>
            @endforeach
        </div>
    </div>
</section>
@endsection
