@extends('admin.layout')

@section('content')
<div class="space-y-section">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-gutter-lg gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-lg-mobile mb-gutter-xs">Ubah Produk</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">Ubah data produk "{{ old('name', $product->name) }}".</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
            <span class="material-symbols-outlined text-label-sm">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="max-w-xl">
        @csrf
        @method('PUT')

        <div class="space-y-gutter-md">
            <div>
                <label for="startup_id" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Startup Pemilik</label>
                <select name="startup_id" id="startup_id" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                    <option value="">Pilih startup</option>
                    @foreach ($startups as $startup)
                        <option value="{{ $startup->id }}" {{ old('startup_id', $product->startup_id) == $startup->id ? 'selected' : '' }}>{{ $startup->name }}</option>
                    @endforeach
                </select>
                @error('startup_id')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Nama Produk</label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('name')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('slug')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Deskripsi</label>
                <textarea name="description" id="description" rows="4" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('price')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Gambar Saat Ini</label>
                <div class="mb-gutter-md">
                    @if ($product->image && Storage::disk('public')->exists($product->image))
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-20 h-20 rounded object-cover border border-light-outline-variant">
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Ganti gambar di bawah jika diperlukan.</p>
                    @else
                        <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada gambar.</p>
                    @endif
                </div>
                <label for="image" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Ganti Gambar</label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Unggah file gambar baru (PNG, JPG, WebP). Maksimal 2 MB.</p>
                @error('image')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-gutter-lg flex gap-gutter-md">
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded-lg bg-light-primary text-light-on-primary font-label text-label-md transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                <span class="material-symbols-outlined text-label-md">save</span>
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded-lg bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
