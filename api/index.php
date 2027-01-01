<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

// PAKSA Registrasi Service Dasar jika hilang (Fix BindingResolutionException)
$essentialProviders = [
    Illuminate\View\ViewServiceProvider::class,
    Illuminate\Routing\RoutingServiceProvider::class,
    Illuminate\Events\EventServiceProvider::class,
    Illuminate\Filesystem\FilesystemServiceProvider::class,
];

foreach ($essentialProviders as $provider) {
    if (!$app->bound($provider) && !class_exists($provider, false)) {
        $app->register($provider);
    }
}

// Setup Storage untuk Vercel (PENTING)
if (isset($_ENV['VERCEL'])) {
    $app->useStoragePath('/tmp');

    // Pastikan folder untuk compiled views ada di /tmp
    $viewPath = '/tmp/framework/views';
    if (!is_dir($viewPath)) {
        @mkdir($viewPath, 0777, true);
    }

    // Paksa config view mengarah ke /tmp
    $app['config']->set('view.compiled', $viewPath);
}

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);