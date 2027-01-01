@extends('layouts.app')

@section('content')
<section class="py-section">
    <div class="max-w-xl mx-auto px-page-margin">
        <h1 class="font-headline text-headline-lg mb-gutter-md text-center">Pendaftaran PKKMB 2027</h1>
        <p class="font-body text-body-md text-light-on-surface-variant mb-section text-center">
            Daftarkan diri Anda untuk mengikuti kegiatan PKKMB Sekolah Tinggi Bisnis Nusantara 2027.
        </p>

        @if (session('success'))
            <div class="rounded-lg bg-success-container text-on-success-container p-gutter-md mb-gutter-lg">
                <p class="font-body text-body-sm">{{ session('success') }}</p>
            </div>
        @endif

        <form action="{{ route('pkkmb.register') }}" method="POST" class="space-y-gutter-lg">
            @csrf
            <div>
                <label class="block font-label text-label-lg mb-gutter-xs">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full rounded border-light-outline-variant p-gutter-sm">
            </div>
            <div>
                <label class="block font-label text-label-lg mb-gutter-xs">NIM</label>
                <input type="text" name="nim" required class="w-full rounded border-light-outline-variant p-gutter-sm">
            </div>
            <div>
                <label class="block font-label text-label-lg mb-gutter-xs">Program Studi</label>
                <select name="study_program" required class="w-full rounded border-light-outline-variant p-gutter-sm">
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Manajemen">Manajemen</option>
                    <option value="Akuntansi">Akuntansi</option>
                </select>
            </div>
            <div>
                <label class="block font-label text-label-lg mb-gutter-xs">Nomor HP</label>
                <input type="text" name="phone" class="w-full rounded border-light-outline-variant p-gutter-sm">
            </div>
            <div>
                <label class="block font-label text-label-lg mb-gutter-xs">Email</label>
                <input type="email" name="email" class="w-full rounded border-light-outline-variant p-gutter-sm">
            </div>
            <button type="submit" class="w-full min-h-tap-target rounded bg-light-primary text-light-on-primary font-label text-label-lg">
                Daftar Sekarang
            </button>
        </form>
    </div>
</section>
@endsection
