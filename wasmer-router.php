<?php

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$publicFile = __DIR__.'/public'.($uri === '/' ? '/index.php' : $uri);

if ($uri !== '/' && is_file($publicFile)) {
    $extension = pathinfo($publicFile, PATHINFO_EXTENSION);
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
    ];

    if (isset($mimeTypes[$extension])) {
        header('Content-Type: '.$mimeTypes[$extension]);
    }

    readfile($publicFile);

    return true;
}

if (str_starts_with($uri, '/storage/')) {
    $storageRoot = getenv('WASMER_PUBLIC_STORAGE') ?: '/data/storage/app/public';
    $storedFile = rtrim($storageRoot, '/').'/'.ltrim(substr($uri, strlen('/storage/')), '/');

    if (is_file($storedFile)) {
        $mime = mime_content_type($storedFile) ?: 'application/octet-stream';
        header('Content-Type: '.$mime);
        readfile($storedFile);

        return true;
    }
}

chdir(__DIR__.'/public');
require __DIR__.'/public/index.php';
