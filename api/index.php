<?php
// 1. Aktifkan pelaporan error maksimal agar pesan asli terlihat
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

// 2. Bootstrapping
$app = require_once __DIR__ . '/../bootstrap/app.php';

// 3. Penting: Redirect storage ke /tmp untuk Vercel
if (isset($_ENV['VERCEL'])) {
    $storagePath = '/tmp/storage';
    $app->useStoragePath($storagePath);

    $dirs = [
        $storagePath . '/framework/views',
        $storagePath . '/framework/cache',
        $storagePath . '/framework/sessions',
        $storagePath . '/logs'
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }
}

// 4. Handle Request dengan pengaman
try {
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $request = Illuminate\Http\Request::capture();

    // Paksa bind request ke container agar tidak muncul error "class [request] does not exist"
    $app->instance('request', $request);

    $response = $kernel->handle($request);
    $response->send();
    $kernel->terminate($request, $response);
} catch (\Throwable $e) {
    // 5. Jika gagal, tampilkan pesan error aslinya ke layar
    echo "<h1>Laravel Runtime Error (Vercel)</h1>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . ":" . $e->getLine() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}