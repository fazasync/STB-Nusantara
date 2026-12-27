@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-7xl mx-auto px-page-margin">
        <header class="mb-section-lg">
            <h1 class="font-headline text-display-lg-mobile mb-gutter-xs">Pengumuman</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Informasi penting dan pengumuman resmi dari Sekolah Tinggi Bisnis Nusantara bagi seluruh civitas akademika.
            </p>
        </header>

        <div class="space-y-gutter-md">
            @foreach ($announcements as $item)
            <article class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-sm transition-shadow duration-card-hover ease-card-hover group">
                <div class="flex items-start justify-between gap-gutter-md">
                    <div>
                        <time class="font-label text-label-sm text-light-on-surface-variant block mb-gutter-sm">
                            {{ $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at)->format('d F Y') : '-' }}
                        </time>
                        <h3 class="font-title text-title-lg text-light-on-surface mb-gutter-sm line-clamp-2 group-hover:text-light-primary transition-colors">{{ $item->title }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-3">{{ $item->content }}</p>
                    </div>
                    <div class="w-10 h-10 rounded bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg">announcement</span>
                    </div>
                </div>
            </article>
            @empty
            <p class="text-body-sm text-light-on-surface-variant">Belum ada pengumuman yang tersedia.</p>
            @endforeach
        </div>
    </div>
</section>
@endsection
