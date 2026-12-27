@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-7xl mx-auto px-page-margin">
        <header class="mb-section-lg">
            <h1 class="font-headline text-display-lg-mobile mb-gutter-xs">Fasilitas Kampus</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Jelajahi fasilitas pendukung kegiatan belajar mengajar dan wirausaha di STB Nusantara.
            </p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($facilities as $facility)
            <article class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-sm transition-shadow duration-card-hover ease-card-hover group">
                <div class="h-32 rounded-lg overflow-hidden mb-gutter-md bg-light-surface-container-low flex items-center justify-center">
                    @if ($facility->image && Storage::disk('public')->exists($facility->image))
                        <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-card-hover ease-card-hover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-light-outline">
                            <span class="material-symbols-outlined text-headline-lg">location_on</span>
                        </div>
                    @endif
                </div>
                <h3 class="font-title text-title-lg text-light-on-surface mb-gutter-sm line-clamp-2">{{ $facility->name }}</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mb-gutter-md line-clamp-3">{{ $facility->description }}</p>
                <div class="flex items-center gap-gutter-xs">
                    <span class="material-symbols-outlined text-label-sm text-light-on-surface-variant">location_on</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $facility->location }}</span>
                </div>
            </article>
            @empty
            <p class="text-body-sm text-light-on-surface-variant">Belum ada fasilitas yang tersedia.</p>
            @endforeach
        </div>
    </div>
</section>
@endsection
