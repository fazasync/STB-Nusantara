@extends('admin.layout')

@section('content')
<div class="space-y-section">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-gutter-lg gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-lg-mobile mb-gutter-xs">Ubah Startup</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">Ubah data startup "{{ old('name', $startup->name) }}".</p>
        </div>
        <a href="{{ route('admin.startups.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
            <span class="material-symbols-outlined text-label-sm">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form action="{{ route('admin.startups.update', $startup) }}" method="POST" enctype="multipart/form-data" class="max-w-xl">
        @csrf
        @method('PUT')

        <div class="space-y-gutter-md">
            <div>
                <label for="name" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Nama Startup</label>
                <input type="text" name="name" id="name" value="{{ old('name', $startup->name) }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('name')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $startup->slug) }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('slug')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Deskripsi</label>
                <textarea name="description" id="description" rows="4" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">{{ old('description', $startup->description) }}</textarea>
                @error('description')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Logo Saat Ini</label>
                <div class="mb-gutter-md">
                    @if ($startup->logo && Storage::disk('public')->exists($startup->logo))
                        <img src="{{ asset('storage/' . $startup->logo) }}" alt="{{ $startup->name }}" class="w-20 h-20 rounded object-cover border border-light-outline-variant">
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Ganti gambar di bawah jika diperlukan.</p>
                    @else
                        <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada logo.</p>
                    @endif
                </div>
                <label for="logo" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Ganti Logo</label>
                <input type="file" name="logo" id="logo" accept="image/*"
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Unggah file gambar baru (PNG, JPG, WebP). Maksimal 2 MB.</p>
                @error('logo')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="study_program_id" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Program Studi</label>
                <select name="study_program_id" id="study_program_id" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                    <option value="">Pilih program studi</option>
                    @foreach ($studyPrograms as $program)
                        <option value="{{ $program->id }}" {{ old('study_program_id', $startup->study_program_id) == $program->id ? 'selected' : '' }}>{{ $program->name }}</option>
                    @endforeach
                </select>
                @error('study_program_id')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Status</label>
                <select name="status" id="status" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                    <option value="active" {{ old('status', $startup->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status', $startup->status) == 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>

            <div>
                <label for="founded_at" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Tanggal Didirikan</label>
                <input type="date" name="founded_at" id="founded_at" value="{{ old('founded_at', optional($startup->founded_at)->format('Y-m-d')) }}"
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
            </div>
        </div>

        <div class="mt-gutter-lg flex gap-gutter-md">
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded-lg bg-light-primary text-light-on-primary font-label text-label-md transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                <span class="material-symbols-outlined text-label-md">save</span>
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.startups.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded-lg bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
