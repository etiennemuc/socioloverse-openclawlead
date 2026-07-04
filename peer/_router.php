<?php
// Peer-App SPA Router für PHP built-in Server
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $request;
if (is_file($file)) {
    return false;
}
// SPA-Fallback: alle Routen an index.html
readfile(__DIR__ . '/index.html');
