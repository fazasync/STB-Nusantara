@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-7xl mx-auto px-page-margin">
        <header class="mb-section-lg">
            <h1 class="font-headline text-display-lg-mobile mb-gutter-xs">Program Studi</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Pilih program studi yang minat dan bakat Anda. Semua program studi di STB Nusantara
                terakreditasi dan siap menghasilkan lulusan siap kerja.
            </p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($studyPrograms as $program)
            <article class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-sm transition-shadow duration-card-hover ease-card-hover group">
                <div class="w-12 h-12 rounded bg-light-primary-container text-light-primary flex items-center justify-center mb-gutter-md group-hover:bg-light-primary group-hover:text-light-on-primary transition-colors duration-card-hover ease-card-hover">
                    <span class="material-symbols-outlined text-title-lg">school</span>
                </div>
                <h3 class="font-title text-title-lg text-light-on-surface mb-gutter-sm group-hover:text-light-primary transition-colors">{{ $program->name }}</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mb-gutter-md line-clamp-3">{{ $program->description }}</p>
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-sm text-light-primary">{{ ucfirst($program->degree) }}</span>
                    <a href="{{ route('startups.index') }}" class="font-label text-label-sm text-light-on-surface hover:text-light-primary underline underline-offset-4">
                        Lihat Startup
                    </a>
                </div>
            </article>
            @empty
            <p class="text-body-sm text-light-on-surface-variant">Belum ada program studi yang tersedia.</p>
            @endforeach
        </div>
    </div>
</section>
@endsection
