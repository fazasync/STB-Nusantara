@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-7xl mx-auto px-page-margin">
        <header class="mb-section-lg">
            <h1 class="font-headline text-display-lg-mobile mb-gutter-xs">Produk Inkubator</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Kumpulan produk unggulan dari startup mahasiswa yang berada dalam program incubasi STB Nusantara.
            </p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($products as $product)
            <article class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg hover:shadow-sm transition-shadow duration-card-hover ease-card-hover group">
                <div class="h-40 rounded-lg overflow-hidden mb-gutter-md bg-light-surface-container-low flex items-center justify-center">
                    @if ($product->image && Storage::disk('public')->exists($product->image))
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-card-hover ease-card-hover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-light-outline">
                            <span class="material-symbols-outlined text-headline-lg">shopping_bag</span>
                        </div>
                    @endif
                </div>
                <div class="mb-gutter-sm">
                    <span class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">{{ $product->startup->name ?? '-' }}</span>
                </div>
                <h3 class="font-title text-title-lg text-light-on-surface mb-gutter-sm line-clamp-2">{{ $product->name }}</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mb-gutter-md line-clamp-3">{{ $product->description }}</p>
                <div class="flex items-baseline justify-between pt-gutter-sm border-t border-light-outline-variant">
                    <span class="font-title text-title-lg text-light-on-surface">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    <a href="#" class="font-label text-label-sm text-light-primary hover:text-light-primary/80 underline underline-offset-4">
                        Pesan Sekarang
                    </a>
                </div>
            </article>
            @empty
            <p class="text-body-sm text-light-on-surface-variant">Belum ada produk yang tersedia.</p>
            @endforeach
        </div>
    </div>
</section>
@endsection
