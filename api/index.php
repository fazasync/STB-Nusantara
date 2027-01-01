<?php

require __DIR__ . '/../vendor/autoload.php';

// Memuat aplikasi
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Mengambil Kernel dan menghandle request
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);