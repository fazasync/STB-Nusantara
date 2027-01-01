<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Tambahkan ini untuk memaksa bootstrap
$app->bootstrapWith([
    \Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables::class,
    \Illuminate\Foundation\Bootstrap\LoadConfiguration::class,
    \Illuminate\Foundation\Bootstrap\HandleExceptions::class,
    \Illuminate\Foundation\Bootstrap\RegisterFacades::class,
    \Illuminate\Foundation\Bootstrap\RegisterProviders::class,
    \Illuminate\Foundation\Bootstrap\BootProviders::class,
]);

if (isset($_ENV['VERCEL'])) {
    $storagePath = '/tmp'; // Arahkan ke /tmp langsung
    $app->useStoragePath($storagePath);

    // Pastikan folder-folder wajib ada
    $dirs = ['framework/views', 'framework/cache', 'framework/sessions', 'logs'];
    foreach ($dirs as $dir) {
        $path = $storagePath . '/' . $dir;
        if (!is_dir($path)) {
            mkdir($path, 0777, true); // Gunakan 0777 untuk keamanan file system Vercel
        }
    }
}

$app->handleRequest(Request::capture());
