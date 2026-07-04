<?php
// Admin Dashboard
$article_count = $db->query("SELECT COUNT(*) FROM articles")->fetch_row()[0];
$published_de = $db->query("SELECT COUNT(*) FROM articles WHERE status='published_de' OR status='published_both'")->fetch_row()[0];
$published_both = $db->query("SELECT COUNT(*) FROM articles WHERE status='published_both'")->fetch_row()[0];
$drafts = $db->query("SELECT COUNT(*) FROM articles WHERE status='draft'")->fetch_row()[0];
$ai_noon_done = $db->query("SELECT COUNT(*) FROM articles WHERE series='ai-noon' AND status!='draft'")->fetch_row()[0];
$translation_queue = $db->query("SELECT COUNT(*) FROM translation_jobs WHERE status='queued'")->fetch_row()[0];
$translation_done = $db->query("SELECT COUNT(*) FROM translation_jobs WHERE status='done'")->fetch_row()[0];
$translation_failed = $db->query("SELECT COUNT(*) FROM translation_jobs WHERE status='failed'")->fetch_row()[0];
$glossar_count = $db->query("SELECT COUNT(*) FROM glossary_terms WHERE status='published'")->fetch_row()[0];
$snapshots_count = $db->query("SELECT COUNT(*) FROM snapshots")->fetch_row()[0];

$recent = $db->query("SELECT id, title_de, status, updated_at FROM articles ORDER BY updated_at DESC LIMIT 10");
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>Dashboard — SocioloVerse Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>📊 SocioloVerse</h2>
        <a href="/admin/dashboard" class="active">Dashboard</a>
        <a href="/admin/articles">Artikel</a>
        <a href="/admin/article-new">+ Neuer Artikel</a>
        <a href="/admin/ai-noon">AI Noon</a>
        <a href="/admin/glossar">📖 Glossar</a>
        <a href="/admin/translations">🌍 Übersetzungen</a>
        <a href="/admin/snapshots">📸 Schnappschüsse</a>
        <a href="/admin/bautafel">Bautafel</a>
        <a href="/admin/logout" style="margin-top:32px;color:#666">← Abmelden</a>
    </aside>
    <main class="admin-content">
        <h1>Dashboard</h1>
        <p style="color:#666;margin-bottom:32px">Angemeldet als <?= htmlspecialchars($_SESSION['admin_name']) ?></p>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;margin-bottom:40px">
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px"><?= $article_count ?></div>
                <div style="font-size:13px;color:#666">Artikel gesamt</div>
            </div>
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px;color:#2a9d8f"><?= $published_de ?></div>
                <div style="font-size:13px;color:#666">DE veröffentlicht</div>
            </div>
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px;color:#264653"><?= $published_both ?></div>
                <div style="font-size:13px;color:#666">DE+EN veröffentlicht</div>
            </div>
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px;color:#999"><?= $drafts ?></div>
                <div style="font-size:13px;color:#666">Entwürfe</div>
            </div>
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px"><?= $ai_noon_done ?></div>
                <div style="font-size:13px;color:#666">AI-Noon-Tage</div>
            </div>
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px;color:#2a9d8f"><?= $translation_done ?></div>
                <div style="font-size:13px;color:#666">Übersetzungen (EN)</div>
            </div>
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px;color:<?= $translation_queue > 0 ? '#e9c46a' : '#999' ?>"><?= $translation_queue ?></div>
                <div style="font-size:13px;color:#666">Übersetzungen (Wartend)</div>
            </div>
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px"><?= $glossar_count ?></div>
                <div style="font-size:13px;color:#666">Glossar-Begriffe</div>
            </div>
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <div style="font-size:32px"><?= $snapshots_count ?></div>
                <div style="font-size:13px;color:#666">Schnappschüsse</div>
            </div>
        </div>
        
        <h2>Letzte Artikel</h2>
        <table class="admin-table">
            <thead><tr><th>Titel</th><th>Status</th><th>Zuletzt bearbeitet</th><th></th></tr></thead>
            <tbody>
            <?php while ($a = $recent->fetch_assoc()): ?>
                <tr>
                    <td><a href="/admin/article-edit/<?= $a['id'] ?>"><?= htmlspecialchars($a['title_de']) ?></a></td>
                    <td><span class="status-<?= $a['status'] ?>"><?= $a['status'] ?></span></td>
                    <td><?= date('d.m.Y H:i', strtotime($a['updated_at'])) ?></td>
                    <td><a href="/admin/article-edit/<?= $a['id'] ?>" style="font-size:13px">Bearbeiten</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body></html>
