<?php
// Admin Dashboard (Design 2026)
require_once __DIR__ . '/../lib/auth.php';

$user = socio_current_user($db);
if (!$user || !in_array($user['role'], ['admin', 'editor'])) {
    header('Location: /admin/login');
    exit;
}

// Statistiken
$article_count = $db->query("SELECT COUNT(*) FROM articles")->fetch_row()[0];
$published = $db->query("SELECT COUNT(*) FROM articles WHERE status IN ('published_de','published_both')")->fetch_row()[0];
$drafts = $db->query("SELECT COUNT(*) FROM articles WHERE status='draft'")->fetch_row()[0];
$users_total = $db->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$users_recent = $db->query("SELECT COUNT(*) FROM users WHERE created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_row()[0];
$cal_published = $db->query("SELECT COUNT(*) FROM articles WHERE series='365-tage' AND status IN ('published_de','published_both')")->fetch_row()[0];
$cal_total = 365;

// Letzte Artikel
$recent = $db->query("SELECT slug, title_de, status, blogwelt, published_at, series, day_number FROM articles ORDER BY updated_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SocioloVerse Admin</title>
    <link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <div class="logo">⚙️ SocioloVerse<span>.AI</span></div>
            <nav class="admin-nav">
                <a href="/admin/dashboard">Dashboard</a>
                <a href="/admin/articles">Artikel</a>
                <a href="/admin/ai-noon">AI Noon</a>
                <a href="/admin/glossar">Glossar</a>
                <a href="/admin/bautafel">Bautafel</a>
                <a href="/mein-bereich">👤 <?= htmlspecialchars($user['display_name']) ?></a>
                <a href="/" style="color:hsl(24,82%,50%)">← Seite</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <h1>Dashboard</h1>
        
        <!-- Stats -->
        <div class="card-grid">
            <div class="stat-card">
                <div class="number"><?= $published ?></div>
                <div class="label">Veröffentlicht</div>
            </div>
            <div class="stat-card">
                <div class="number"><?= $drafts ?></div>
                <div class="label">Entwürfe</div>
            </div>
            <div class="stat-card">
                <div class="number"><?= $users_total ?></div>
                <div class="label">Registrierte User</div>
            </div>
            <div class="stat-card">
                <div class="number"><?= $users_recent ?></div>
                <div class="label">Neu (7 Tage)</div>
            </div>
        </div>

        <!-- Kalender-Fortschritt -->
        <div class="card">
            <h2>📅 365-Tage-Kalender</h2>
            <div style="height:8px;background:hsl(220,20%,14%);border-radius:4px;overflow:hidden;margin-bottom:8px">
                <div style="height:100%;width:<?= min(100, $cal_published/$cal_total*100) ?>%;background:linear-gradient(90deg,hsl(174,60%,50%),hsl(24,82%,50%));border-radius:4px"></div>
            </div>
            <p style="font-size:14px;color:hsl(215,20%,60%)">
                <strong style="color:white"><?= $cal_published ?></strong> von <?= $cal_total ?> Tagen · <?= round($cal_published/$cal_total*100) ?>%
                <a href="/admin/articles" style="margin-left:16px">+ Neuen Tag anlegen</a>
            </p>
        </div>

        <!-- Letzte Artikel -->
        <div class="card">
            <h2>Letzte Bearbeitungen</h2>
            <table>
                <thead>
                    <tr>
                        <th>Titel</th>
                        <th>Status</th>
                        <th>Serie</th>
                        <th>Datum</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $a): ?>
                    <tr>
                        <td><a href="/admin/article-edit?slug=<?= htmlspecialchars($a['slug']) ?>"><?= htmlspecialchars($a['title_de']) ?></a></td>
                        <td>
                            <span class="badge <?= in_array($a['status'], ['published_de','published_both']) ? 'badge-published' : 'badge-draft' ?>">
                                <?= $a['status'] === 'published_both' ? 'DE+EN' : ($a['status'] === 'published_de' ? 'DE' : 'Entwurf') ?>
                            </span>
                        </td>
                        <td style="color:hsl(215,20%,60%);font-size:12px">
                            <?= $a['series'] === '365-tage' ? 'Tag '.$a['day_number'] : ($a['series'] === 'ai-noon' ? 'AI Noon #'.$a['day_number'] : htmlspecialchars($a['blogwelt'] ?? '')) ?>
                        </td>
                        <td style="color:hsl(215,20%,60%);font-size:12px"><?= $a['published_at'] ? date('d.m.Y', strtotime($a['published_at'])) : '–' ?></td>
                        <td><a href="/admin/article-edit?slug=<?= htmlspecialchars($a['slug']) ?>" class="btn btn-secondary btn-sm">Bearbeiten</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <h2>⚡ Quick Actions</h2>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="/admin/article-edit" class="btn btn-primary">Neuer Artikel</a>
                <a href="/admin/article-edit?series=365-tage" class="btn btn-secondary">Neuer Kalender-Tag</a>
                <a href="/admin/article-edit?series=ai-noon" class="btn btn-secondary">Neuer AI-Noon-Tag</a>
                <a href="/admin/bautafel" class="btn btn-secondary">Bautafel-Update</a>
            </div>
        </div>
    </div>
</body>
</html>