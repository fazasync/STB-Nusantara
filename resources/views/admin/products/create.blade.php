@extends('admin.layout')

@section('content')
<div class="space-y-section">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-gutter-lg gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-lg-mobile mb-gutter-xs">Tambah Produk</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">Tambahkan produk baru milik startup yang terdaftar.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
            <span class="material-symbols-outlined text-label-sm">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="max-w-xl">
        @csrf

        <div class="space-y-gutter-md">
            <div>
                <label for="startup_id" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Startup Pemilik</label>
                <select name="startup_id" id="startup_id" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                    <option value="">Pilih startup</option>
                    @foreach ($startups as $startup)
                        <option value="{{ $startup->id }}" {{ old('startup_id') == $startup->id ? 'selected' : '' }}>{{ $startup->name }}</option>
                    @endforeach
                </select>
                @error('startup_id')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Nama Produk</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('name')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug') }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">URL-friendly identifier untuk halaman detail produk.</p>
                @error('slug')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Deskripsi</label>
                <textarea name="description" id="description" rows="4" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">{{ old('description') }}</textarea>
                @error('description')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" step="0.01" min="0" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('price')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Gambar Produk</label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Unggah file gambar (PNG, JPG, WebP). Maksimal 2 MB.</p>
                @error('image')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-gutter-lg flex gap-gutter-md">
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded-lg bg-light-primary text-light-on-primary font-label text-label-md transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                <span class="material-symbols-outlined text-label-md">save</span>
                Simpan Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded-lg bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
