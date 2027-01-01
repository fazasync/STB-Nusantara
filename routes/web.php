<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\IncubationController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StartupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public portal routes
Route::get('/', [PublicPortalController::class, 'index'])->name('home');
Route::get('/pkkmb-2027', [PublicPortalController::class, 'pkkmbRegistration'])->name('pkkmb.registration');
Route::post('/pkkmb-2027', [PublicPortalController::class, 'pkkmbRegister'])->name('pkkmb.register');
Route::get('/program-studi', [PublicPortalController::class, 'programs'])->name('programs');
Route::get('/startups', [PublicPortalController::class, 'startups'])->name('startups.index');
Route::get('/startups/{startup}', [PublicPortalController::class, 'startup'])->name('startups.show');
Route::get('/produk', [PublicPortalController::class, 'products'])->name('products.index');
Route::get('/inkubasi', [PublicPortalController::class, 'incubation'])->name('incubation');
Route::get('/berita', [PublicPortalController::class, 'news'])->name('news');
Route::get('/pengumuman', [PublicPortalController::class, 'announcements'])->name('announcements');
Route::get('/fasilitas', [PublicPortalController::class, 'facilities'])->name('facilities');

// Admin routes (auth + role:admin middleware)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('startups', StartupController::class);
    Route::resource('products', ProductController::class);
    Route::resource('incubation', IncubationController::class);
});

// Authentication routes
Route::get('/login', [ProfileController::class, 'login'])->name('login');
Route::post('/login', [ProfileController::class, 'authenticate'])->name('login.submit');
Route::post('/logout', [ProfileController::class, 'logout'])->name('logout');
