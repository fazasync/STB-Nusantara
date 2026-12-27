@extends('admin.layout')

@section('content')
<div class="space-y-section">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-gutter-lg gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-lg-mobile mb-gutter-xs">Kelola Produk</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">Kelola produk dari para startup yang terdaftar di inkubator bisnis.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
            <span class="material-symbols-outlined text-label-lg">add</span>
            <span>Tambah Produk</span>
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-success-container text-on-success-container p-gutter-md mb-gutter-lg">
            <p class="font-body text-body-sm">{{ session('success') }}</p>
        </div>
    @endif

    <div class="rounded-lg border border-light-outline-variant bg-light-surface overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-light-outline-variant">
                        <th class="font-label text-label-md text-light-on-surface-variant p-gutter-md">Gambar</th>
                        <th class="font-label text-label-md text-light-on-surface-variant p-gutter-md">Nama Produk</th>
                        <th class="font-label text-label-md text-light-on-surface-variant p-gutter-md">Startup</th>
                        <th class="font-label text-label-md text-light-on-surface-variant p-gutter-md text-right">Harga</th>
                        <th class="font-label text-label-md text-light-on-surface-variant p-gutter-md text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-light-on-surface">
                    @foreach ($products as $product)
                    <tr class="border-b border-light-outline-variant hover:bg-light-surface-container-low transition-colors">
                        <td class="p-gutter-md">
                            @if ($product->image && Storage::disk('public')->exists($product->image))
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-10 h-10 rounded object-cover">
                            @else
                                <div class="w-10 h-10 rounded bg-light-surface-container-low flex items-center justify-center text-light-outline">
                                    <span class="material-symbols-outlined text-label-md">shopping_bag</span>
                                </div>
                            @endif
                        </td>
                        <td class="p-gutter-md font-body text-body-sm">{{ $product->name }}</td>
                        <td class="p-gutter-md font-body text-body-sm">{{ $product->startup->name ?? '-' }}</td>
                        <td class="p-gutter-md font-body text-body-sm text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="p-gutter-md text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="font-label text-label-sm text-light-primary hover:text-light-primary/80 underline underline-offset-4">Ubah</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-label text-label-sm text-light-error hover:text-light-error/80 underline underline-offset-4">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-gutter-lg text-center text-light-on-surface-variant">Belum ada data produk.</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $products->links() }}
    </div>
</div>
@endsection
