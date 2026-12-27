@extends('layouts.app')

@section('content')
<section class="min-h-[calc(100vh-200px)] flex items-center justify-center px-page-margin py-section">
    <div class="max-w-md w-full">
        <div class="rounded-xl border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
            <div class="text-center mb-section">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm">
                    <div class="w-8 h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3L2 8L12 13L22 8L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
                            <path d="M6 10.5V16.5C6 18.433 8.686 20 12 20C15.314 20 18 18.433 18 16.5V10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                            <circle cx="19" cy="14" r="2" fill="#F4A261"></circle>
                        </svg>
                    </div>
                    <span class="font-headline text-headline-md text-light-on-surface">STB Nusantara</span>
                </a>
                <h2 class="font-headline text-headline-lg text-light-on-surface mt-gutter-md">Masuk Admin</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Masuk untuk mengelola data inkubator bisnis dan produk.</p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-gutter-md">
                @csrf

                <div>
                    <label for="email" class="font-label text-label-sm text-light-on-surface block mb-gutter-xs">Email</label>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}"
                        class="w-full rounded border border-light-outline-variant bg-light-surface text-light-on-surface p-gutter-sm focus:outline-none focus:ring-2 focus:ring-light-primary transition-colors"
                        placeholder="admin@stbnusantara.ac.id">
                    @error('email')
                        <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="font-label text-label-sm text-light-on-surface block mb-gutter-xs">Kata Sandi</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded border border-light-outline-variant bg-light-surface text-light-on-surface p-gutter-sm focus:outline-none focus:ring-2 focus:ring-light-primary transition-colors">
                    @error('password')
                        <p class="font-body text-body-sm text-light-error mt-gutter-xs">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full inline-flex items-center justify-center min-h-tap-target px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                    Masuk
                </button>
            </form>

            <p class="mt-section text-center font-body text-body-sm text-light-on-surface-variant">
                Belum punya akun? Hubungi administrator kampus.
            </p>
        </div>
    </div>
</section>
@endsection
