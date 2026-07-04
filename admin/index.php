<?php
/**
 * SocioloVerse — Admin-Panel Einstieg
 *
 * Wird vom Router bei /admin* aufgerufen.
 * Sub-Routing intern.
 */

require_once __DIR__ . '/../config.php';

// Prüfen ob DB da ist
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Wenn keine DB: Setup-Link anzeigen
if ($db->connect_error) {
    ?><!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>SocioloVerse — Setup</title>
    <link rel="stylesheet" href="/assets/css/style.css"></head><body>
    <div class="container" style="margin-top:80px;text-align:center">
        <h1>⚡ Datenbank einrichten</h1>
        <div class="setup-notice" style="text-align:left;max-width:600px;margin:32px auto">
            <p>Führe folgenden Befehl aus:</p>
            <pre>mysql -u root &lt; <?= BASE_PATH ?>data/schema.sql</pre>
            <p>Dann lade die Seite neu.</p>
        </div>
    </div></body></html>
    <?php exit;
}

// Einfaches Admin-Routing
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = rtrim($path, '/');

// Admin-Login (immer erreichbar)
if ($path === '/admin' || $path === '/admin/login') {
    require __DIR__ . '/login.php';
    exit;
}

// Alles andere: Session prüfen
if (empty($_SESSION['admin_id'])) {
    header('Location: /admin/login');
    exit;
}

// Sub-Routing
switch (true) {
    case $path === '/admin' || $path === '/admin/dashboard':
        require __DIR__ . '/dashboard.php';
        break;
    case $path === '/admin/articles':
        require __DIR__ . '/articles.php';
        break;
    case $path === '/admin/article-new':
        require __DIR__ . '/article-edit.php';
        break;
    case preg_match('#^/admin/article-edit/(\d+)$#', $path, $m):
        $_GET['id'] = $m[1];
        require __DIR__ . '/article-edit.php';
        break;
    case $path === '/admin/ai-noon':
        require __DIR__ . '/ai-noon.php';
        break;
    case $path === '/admin/bautafel':
        require __DIR__ . '/bautafel.php';
        break;
    case $path === '/admin/translations':
        require __DIR__ . '/translations.php';
        break;
    case $path === '/admin/glossar':
        require __DIR__ . '/glossar.php';
        break;
    case $path === '/admin/snapshots':
        require __DIR__ . '/snapshots.php';
        break;
    case $path === '/admin/logout':
        session_destroy();
        header('Location: /admin/login');
        break;
    default:
        require __DIR__ . '/dashboard.php';
}

$db->close();
