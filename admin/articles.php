<?php
/**
 * SocioloVerse — Artikel-Übersicht (Admin Design 2026)
 */
require_once __DIR__ . '/../lib/auth.php';
$user = socio_current_user($db);
if (!$user || !in_array($user['role'], ['admin', 'editor'])) {
    header('Location: /admin/login');
    exit;
}

$series_filter = $_GET['series'] ?? '';
$where = '';
$params = [];
if ($series_filter === '365-tage') { $where = "WHERE series='365-tage'"; }
elseif ($series_filter === 'ai-noon') { $where = "WHERE series='ai-noon'"; }
elseif ($series_filter === 'blog') { $where = "WHERE series IS NULL OR series=''"; }

$articles = $db->query("SELECT id, slug, title_de, status, blogwelt, series, day_number, updated_at FROM articles $where ORDER BY updated_at DESC");
$count = $articles->num_rows;
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel — SocioloVerse Admin</title>
    <link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <div class="logo">⚙️ SocioloVerse<span>.AI</span> <span style="font-size:13px;color:hsl(215,20%,60%);margin-left:8px">Alle Artikel</span></div>
            <nav class="admin-nav">
                <a href="/admin/dashboard">Dashboard</a>
                <a href="/admin/articles" style="color:white">Artikel</a>
                <a href="/admin/ai-noon">AI Noon</a>
                <a href="/admin/bautafel">Bautafel</a>
                <a href="/">← Seite</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h1 style="margin:0">📄 Artikel <span style="font-size:16px;font-weight:400;color:hsl(215,20%,60%)">(<?= $count ?>)</span></h1>
            <a href="/admin/article-edit" class="btn btn-primary">+ Neuer Artikel</a>
        </div>

        <!-- Filter -->
        <div style="display:flex;gap:8px;margin-bottom:20px">
            <a href="/admin/articles" class="btn btn-sm <?= !$series_filter ? 'btn-primary' : 'btn-secondary' ?>">Alle</a>
            <a href="/admin/articles?series=365-tage" class="btn btn-sm <?= $series_filter === '365-tage' ? 'btn-primary' : 'btn-secondary' ?>">📅 365 Tage</a>
            <a href="/admin/articles?series=ai-noon" class="btn btn-sm <?= $series_filter === 'ai-noon' ? 'btn-primary' : 'btn-secondary' ?>">🤖 AI Noon</a>
            <a href="/admin/articles?series=blog" class="btn btn-sm <?= $series_filter === 'blog' ? 'btn-primary' : 'btn-secondary' ?>">📝 Blog</a>
        </div>

        <!-- Tabelle -->
        <div class="card" style="padding:0;overflow:hidden">
            <table>
                <thead>
                    <tr>
                        <th>Titel</th>
                        <th>Status</th>
                        <th>Kategorie</th>
                        <th>Tag</th>
                        <th>Zuletzt</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($count === 0): ?>
                    <tr><td colspan="6" style="text-align:center;color:hsl(215,20%,60%);padding:40px">Keine Artikel gefunden</td></tr>
                    <?php endif; ?>
                    <?php while ($a = $articles->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <a href="/admin/article-edit?slug=<?= htmlspecialchars($a['slug']) ?>" style="font-weight:500">
                                <?= htmlspecialchars(mb_substr($a['title_de'] ?: '(ohne Titel)', 0, 60)) ?>
                            </a>
                        </td>
                        <td>
                            <span class="badge <?= in_array($a['status'], ['published_de','published_both']) ? 'badge-published' : 'badge-draft' ?>">
                                <?= $a['status'] === 'published_both' ? 'DE+EN' : ($a['status'] === 'published_de' ? 'DE' : 'Entwurf') ?>
                            </span>
                        </td>
                        <td style="color:hsl(215,20%,60%);font-size:12px">
                            <?= $a['series'] === '365-tage' ? '📅 365' : ($a['series'] === 'ai-noon' ? '🤖 AI Noon' : htmlspecialchars($a['blogwelt'] ?: '-')) ?>
                        </td>
                        <td style="color:hsl(215,20%,60%);font-size:12px"><?= $a['day_number'] ?? '-' ?></td>
                        <td style="color:hsl(215,20%,60%);font-size:12px"><?= date('d.m.y', strtotime($a['updated_at'])) ?></td>
                        <td>
                            <a href="/admin/article-edit?slug=<?= htmlspecialchars($a['slug']) ?>" class="btn btn-sm btn-secondary">Bearbeiten</a>
                            <a href="/artikel/<?= htmlspecialchars($a['slug']) ?>" class="btn btn-sm btn-secondary" target="_blank">👁</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
