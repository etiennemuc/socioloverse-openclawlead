<?php
/**
 * SocioloVerse — Admin-Panel (Design 2026)
 * Wird vom Router bei /admin* aufgerufen. Sub-Routing intern.
 */

require_once __DIR__ . '/../config.php';

// DB prüfen
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_error) {
    ?><!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>Setup — SocioloVerse</title>
    <link rel="stylesheet" href="/admin/assets/admin.css"></head><body class="login-page">
    <div class="login-box"><h1>⚡ Setup</h1><pre style="background:#1a1f2d;padding:16px;border-radius:6px;font-size:13px">mysql -u root &lt; <?= BASE_PATH ?>data/schema.sql</pre></div></body></html>
    <?php exit;
}

// Admin-Routing
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = rtrim($path, '/');

// Login (immer erreichbar)
if ($path === '/admin/login' || $path === '/admin') {
    require __DIR__ . '/login.php';
    exit;
}

// Session-Prüfung für alle anderen Admin-Seiten
require_once __DIR__ . '/../lib/auth.php';
$admin_user = socio_current_user($db);
if (!$admin_user || !in_array($admin_user['role'], ['admin', 'editor'])) {
    header('Location: /admin/login');
    exit;
}

// Sub-Routing
switch (true) {
    case $path === '/admin/dashboard':
        require __DIR__ . '/dashboard.php';
        break;
    case $path === '/admin/articles':
        require __DIR__ . '/articles.php';
        break;
    case $path === '/admin/article-edit' || preg_match('#^/admin/article-edit(/(\d+))?$#', $path, $m):
        if (!empty($m[2])) $_GET['id'] = $m[2];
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
