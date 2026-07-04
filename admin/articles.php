<?php
/**
 * SocioloVerse — Artikel-Übersicht (Admin)
 */
$articles = $db->query("SELECT id, title_de, status, blogwelt, series, day_number, updated_at FROM articles ORDER BY updated_at DESC");
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>Artikel — SocioloVerse Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>📊 SocioloVerse</h2>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/articles" class="active">Artikel</a>
        <a href="/admin/article-new">+ Neuer Artikel</a>
        <a href="/admin/ai-noon">AI Noon</a>
        <a href="/admin/bautafel">Bautafel</a>
        <a href="/admin/logout" style="margin-top:32px;color:#666">← Abmelden</a>
    </aside>
    <main class="admin-content">
        <h1>Alle Artikel</h1>
        <table class="admin-table">
            <thead><tr><th>Titel</th><th>Blog-Welt</th><th>Serie</th><th>Tag</th><th>Status</th><th>Zuletzt bearbeitet</th><th></th></tr></thead>
            <tbody>
            <?php while ($a = $articles->fetch_assoc()): ?>
                <tr>
                    <td><a href="/admin/article-edit/<?= $a['id'] ?>"><?= htmlspecialchars($a['title_de'] ?: '(ohne Titel)') ?></a></td>
                    <td><?= htmlspecialchars($a['blogwelt'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($a['series'] ?? '-') ?></td>
                    <td><?= $a['day_number'] ?? '-' ?></td>
                    <td><span class="status-<?= $a['status'] ?>"><?= $a['status'] ?></span></td>
                    <td><?= date('d.m.Y', strtotime($a['updated_at'])) ?></td>
                    <td><a href="/admin/article-edit/<?= $a['id'] ?>">Bearbeiten</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body></html>
