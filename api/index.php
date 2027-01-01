<?php

require __DIR__ . '/../vendor/autoload.php';

// JANGAN gunakan require_once 'bootstrap/app.php' karena gagal memuat service
// Kita gunakan entry point standar Laravel 11/12/13+ yang sudah teruji untuk Vercel
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Manually register config service provider yang selalu hilang
$app->register(Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class);
$app->register(Illuminate\View\ViewServiceProvider::class);

// Boot kernel
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);