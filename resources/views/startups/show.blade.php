@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-7xl mx-auto px-page-margin">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-section lg:gap-gutter-xl">
            <!-- Startup Detail -->
            <div class="lg:col-span-3 space-y-gutter-lg">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface">
                    @if ($startup->logo && Storage::disk('public')->exists($startup->logo))
                        <img src="{{ asset('storage/' . $startup->logo) }}" alt="{{ $startup->name }}" class="w-full h-64 object-cover">
                    @else
                        <div class="w-full h-64 bg-light-surface-container-low flex items-center justify-center text-light-outline">
                            <span class="material-symbols-outlined text-display-lg">business</span>
                        </div>
                    @endif
                    <div class="p-gutter-lg">
                        <div class="flex items-center justify-between mb-gutter-md">
                            <h1 class="font-headline text-headline-lg text-light-on-surface">{{ $startup->name }}</h1>
                            <span class="inline-flex items-center gap-gutter-xs rounded bg-success-container text-on-success-container font-label text-label-sm px-gutter-sm py-gutter-xs">
                                <span class="material-symbols-outlined text-label-sm">check_circle</span>
                                <span>{{ ucfirst($startup->status) }}</span>
                            </span>
                        </div>
                        <p class="font-body text-body-md text-light-on-surface-variant mb-gutter-lg line-clamp-4">{{ $startup->description }}</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md text-light-on-surface-variant">
                            <p class="font-body text-body-sm"><span class="font-label text-label-sm text-light-on-surface">Program Studi:</span> {{ $startup->studyProgram->name ?? '-' }}</p>
                            <p class="font-body text-body-sm"><span class="font-label text-label-sm text-light-on-surface">Didirikan:</span> {{ optional($startup->founded_at)->format('d F Y') ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-gutter-lg">
                    <h2 class="font-headline text-headline-md text-light-on-surface mb-gutter-md">Produk Unggulan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                        @foreach ($startup->products as $product)
                        <article class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md hover:shadow-sm transition-shadow duration-card-hover ease-card-hover">
                            <div class="h-32 rounded-lg overflow-hidden mb-gutter-md bg-light-surface-container-low flex items-center justify-center">
                                @if ($product->image && Storage::disk('public')->exists($product->image))
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-light-outline">
                                        <span class="material-symbols-outlined text-headline-lg">shopping_bag</span>
                                    </div>
                                @endif
                            </div>
                            <h3 class="font-title text-title-md text-light-on-surface mb-gutter-xs line-clamp-2">{{ $product->name }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant mb-gutter-md line-clamp-2">{{ $product->description }}</p>
                            <div class="flex items-baseline justify-between">
                                <span class="font-title text-title-lg text-light-on-surface">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <a href="#" class="font-label text-label-sm text-light-primary hover:text-light-primary/80 underline underline-offset-4">Beli</a>
                            </div>
                        </article>
                        @empty
                        <p class="text-body-sm text-light-on-surface-variant">Belum ada produk yang diunggah oleh startup ini.</p>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-gutter-lg">
                <div class="sticky top-gutter-md">
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-lg">
                        <h3 class="font-title text-title-sm text-light-on-surface mb-gutter-md uppercase tracking-wider">Aksi</h3>
                        <div class="space-y-gutter-sm">
                            <a href="{{ route('startups.index') }}" class="w-full inline-flex items-center justify-center min-h-tap-target px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-light-on-surface font-label text-label-sm hover:bg-light-surface-container-low transition-colors">
                                Kembali ke Daftar
                            </a>
                            <a href="{{ route('products.index') }}" class="w-full inline-flex items-center justify-center min-h-tap-target px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-light-on-surface font-label text-label-sm hover:bg-light-surface-container-low transition-colors">
                                Lihat Semua Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
