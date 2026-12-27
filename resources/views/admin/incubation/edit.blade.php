@extends('admin.layout')

@section('content')
<div class="space-y-section">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-gutter-lg gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-lg-mobile mb-gutter-xs">Ubah Program Inkubasi</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">Ubah data program "{{ old('name', $incubation->name) }}".</p>
        </div>
        <a href="{{ route('admin.incubation.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
            <span class="material-symbols-outlined text-label-sm">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form action="{{ route('admin.incubation.update', $incubation) }}" method="POST" class="max-w-xl">
        @csrf
        @method('PUT')

        <div class="space-y-gutter-md">
            <div>
                <label for="name" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Nama Program</label>
                <input type="text" name="name" id="name" value="{{ old('name', $incubation->name) }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('name')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Deskripsi</label>
                <textarea name="description" id="description" rows="4" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">{{ old('description', $incubation->description) }}</textarea>
                @error('description')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="mentor" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Mentor</label>
                <input type="text" name="mentor" id="mentor" value="{{ old('mentor', $incubation->mentor) }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('mentor')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="start_date" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', optional($incubation->start_date)->format('Y-m-d')) }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('start_date')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="end_date" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" value="{{ old('end_date', optional($incubation->end_date)->format('Y-m-d')) }}" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                @error('end_date')
                    <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="font-label text-label-sm block mb-gutter-xs text-light-on-surface">Status</label>
                <select name="status" id="status" required
                    class="w-full min-h-tap-target px-gutter-md py-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors">
                    <option value="active" {{ old('status', $incubation->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="completed" {{ old('status', $incubation->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="upcoming" {{ old('status', $incubation->status) == 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
                </select>
            </div>
        </div>

        <div class="mt-gutter-lg flex gap-gutter-md">
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded-lg bg-light-primary text-light-on-primary font-label text-label-md transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                <span class="material-symbols-outlined text-label-md">save</span>
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.incubation.index') }}" class="inline-flex items-center justify-center gap-gutter-xs min-h-tap-target px-gutter-lg py-gutter-sm rounded-lg bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
