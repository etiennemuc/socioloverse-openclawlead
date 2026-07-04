<?php
/**
 * SocioloVerse — API Router
 * 
 * Sub-Routing für API-Endpunkte.
 * Alle Endpunkte geben JSON zurück.
 */

require_once __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');

$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Datenbank nicht verfügbar']);
    exit;
}

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request = rtrim($request, '/');
$method = $_SERVER['REQUEST_METHOD'];

// /api/translate — Übersetzung auslösen
if (strpos($request, '/api/translate') === 0) {
    require __DIR__ . '/translate.php';
    exit;
}

// /api/publish — Artikel veröffentlichen
if (strpos($request, '/api/publish') === 0) {
    require __DIR__ . '/publish.php';
    exit;
}

// /api/snapshot — Foto-Analyse
if (strpos($request, '/api/snapshot') === 0) {
    require __DIR__ . '/snapshot.php';
    exit;
}

// /api/status — Übersetzungsstatus abfragen
if (strpos($request, '/api/status') === 0) {
    require __DIR__ . '/status.php';
    exit;
}

// /api/register — Registration
// /api/login — Login
// /api/me — Aktueller User
// /api/logout — Logout
if (strpos($request, '/api/register') === 0 || strpos($request, '/api/login') === 0 || strpos($request, '/api/me') === 0 || strpos($request, '/api/logout') === 0) {
    require __DIR__ . '/auth.php';
    exit;
}

// Fallback
http_response_code(200);
echo json_encode(['status' => 'ok', 'message' => 'SocioloVerse API läuft. Endpunkte: /api/translate, /api/status, /api/publish, /api/register, /api/login, /api/me, /api/logout']);
