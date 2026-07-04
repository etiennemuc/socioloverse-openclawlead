<?php
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . str_replace('/research/', '/', $request);
if (is_file($file)) { return false; }
readfile(__DIR__ . '/index.html');
