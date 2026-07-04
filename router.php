<?php
/**
 * SocioloVerse — Mini-Router
 * 
 * Übersetzt URL-Pfade in PHP-Includes.
 * Ermöglicht saubere URLs ohne Framework.
 */

require_once __DIR__ . '/config.php';

// Globale DB-Verbindung
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request = rtrim($request, '/');
$method = $_SERVER['REQUEST_METHOD'];

// Statische Assets direkt ausliefern lassen (vom Dev-Server oder nginx)
if (preg_match('/^\/(assets|uploads|peer\/assets)\//', $request)) {
    return false; // PHP-Server: gibt Datei direkt aus
}

// Prompt Peer SPA (React) — alle /peer/* Anfragen an index.html
if (strpos($request, '/peer') === 0) {
    // Statische Dateien in /peer/ direkt ausliefern
    $peer_file = __DIR__ . $request;
    if (is_file($peer_file)) {
        return false;
    }
    // SPA-Fallback: alles an index.html
    readfile(__DIR__ . '/peer/index.html');
    exit;
}
}

// ============================================================
// ROUTING
// ============================================================

// Startseite
if ($request === '' || $request === '/') {
    require __DIR__ . '/index.php';
    exit;
}

// Admin-Routen (nur mit Session)
if (strpos($request, '/admin') === 0) {
    require __DIR__ . '/admin/index.php';
    exit;
}

// API-Routen
if (strpos($request, '/api') === 0) {
    require __DIR__ . '/api/index.php';
    exit;
}

// Artikel anzeigen
if (preg_match('#^/artikel/([a-zA-Z0-9\-]+)$#', $request, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/artikel.php';
    exit;
}

// Blog-Welten — URL-Slug → DB-Code Mapping
$blogwelt_map = [
    'soziologie-der-ki' => 'ki',
    'soziologie-des-fussballs' => 'fussball',
    'soziologie-der-sucht' => 'sucht',
    'social-friction' => 'friction',
    'einfuehrung-soziologie' => 'einfuehrung',
    'naive-und-neugierig' => 'naive',
    'grounded-theory' => 'grounded',
];
foreach ($blogwelt_map as $url_slug => $db_code) {
    if ($request === '/' . $url_slug) {
        $_GET['blogwelt'] = $db_code;
        require __DIR__ . '/blogwelt.php';
        exit;
    }
}

// AI Noon — CompuVerse / Naive & Curious: AI Edition
// URLs: /ai-noon, /ai-noon/tag/12, /ai-noon/alle, /ai-noon/bautafel
if (strpos($request, '/ai-noon') === 0) {
    require __DIR__ . '/ai-noon.php';
    exit;
}

// 365-Tage-Soziologie-Kalender
// URLs: /kalender, /kalender/2026-07, /kalender/tag/12
if (strpos($request, '/kalender') === 0) {
    require __DIR__ . '/kalender.php';
    exit;
}

// CompuVerse — Verstehen / Learning Hub
if (strpos($request, '/verstehen/erklaerungen') === 0) {
    require __DIR__ . '/erklaerungen.php';
    exit;
}
if (strpos($request, '/verstehen/glossar') === 0) {
    $_GET['from_cv'] = true;
    require __DIR__ . '/pages/glossar.php';
    exit;
}
if (strpos($request, '/verstehen') === 0) {
    require __DIR__ . '/verstehen.php';
    exit;
}

// Snapshot / Entdecken
if (strpos($request, '/entdecken') === 0) {
    require __DIR__ . '/entdecken.php';
    exit;
}

// Glossar (direkt)
if (strpos($request, '/glossar') === 0) {
    require __DIR__ . '/pages/glossar.php';
    exit;
}

// Projekte
if (strpos($request, '/projekte') === 0) {
    require __DIR__ . '/projekte.php';
    exit;
}

// Werkstatt
if (strpos($request, '/werkstatt') === 0) {
    require __DIR__ . '/bautafel.php';
    exit;
}

// User-Seiten
if ($request === '/registrieren') {
    require __DIR__ . '/pages/register.php';
    exit;
}
if ($request === '/login') {
    require __DIR__ . '/pages/login.php';
    exit;
}
if ($request === '/mein-bereich') {
    require __DIR__ . '/pages/mein-bereich.php';
    exit;
}

// Statische Seiten
$static_pages = ['impressum', 'datenschutz', 'ueber', 'wer-schreibt-mit'];
if (in_array(ltrim($request, '/'), $static_pages)) {
    require __DIR__ . '/pages/' . ltrim($request, '/') . '.php';
    exit;
}

// 404
http_response_code(404);
require __DIR__ . '/pages/404.php';
