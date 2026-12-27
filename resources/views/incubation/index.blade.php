@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-7xl mx-auto px-page-margin">
        <header class="mb-section-lg">
            <h1 class="font-headline text-display-lg-mobile mb-gutter-xs">Program Inkubasi</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Program incubasi yang membantu mahasiswa mengembangkan ide bisnis menjadi startup nyata dengan bimbingan mentor.
            </p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($programs as $program)
            <article class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-sm transition-shadow duration-card-hover ease-card-hover group">
                <div class="w-12 h-12 rounded bg-light-primary-container text-light-primary flex items-center justify-center mb-gutter-md group-hover:bg-light-primary group-hover:text-light-on-primary transition-colors duration-card-hover ease-card-hover">
                    <span class="material-symbols-outlined text-title-lg">task_alt</span>
                </div>
                <h3 class="font-title text-title-lg text-light-on-surface mb-gutter-sm group-hover:text-light-primary transition-colors">{{ $program->name }}</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mb-gutter-md line-clamp-3">{{ $program->description }}</p>
                <div class="space-y-gutter-xs mb-gutter-md">
                    <p class="font-body text-body-sm text-light-on-surface-variant"><span class="font-label text-label-sm text-light-on-surface">Mentor:</span> {{ $program->mentor }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant"><span class="font-label text-label-sm text-light-on-surface">Mulai:</span> {{ $program->start_date ? \Illuminate\Support\Carbon::parse($program->start_date)->format('d F Y') : '-' }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant"><span class="font-label text-label-sm text-light-on-surface">Selesai:</span> {{ $program->end_date ? \Illuminate\Support\Carbon::parse($program->end_date)->format('d F Y') : '-' }}</p>
                </div>
                <span class="inline-flex items-center gap-gutter-xs rounded bg-success-container text-on-success-container font-label text-label-sm px-gutter-sm py-gutter-xs">
                    <span class="material-symbols-outlined text-label-sm">check_circle</span>
                    <span>{{ ucfirst($program->status) }}</span>
                </span>
            </article>
            @empty
            <p class="text-body-sm text-light-on-surface-variant">Belum ada program incubasi yang tersedia.</p>
            @endforeach
        </div>
    </div>
</section>
@endsection
