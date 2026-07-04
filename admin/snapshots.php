<?php
/**
 * SocioloVerse — Schnappschuss-Verwaltung (Admin)
 */
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$snapshots = $db->query("SELECT * FROM snapshots ORDER BY created_at DESC");
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>Schnappschüsse — SocioloVerse Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>📊 SocioloVerse</h2>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/articles">Artikel</a>
        <a href="/admin/article-new">+ Neuer Artikel</a>
        <a href="/admin/ai-noon">AI Noon</a>
        <a href="/admin/glossar">📖 Glossar</a>
        <a href="/admin/translations">🌍 Übersetzungen</a>
        <a href="/admin/snapshots" class="active">📸 Schnappschüsse</a>
        <a href="/admin/bautafel">Bautafel</a>
        <a href="/admin/logout" style="margin-top:32px;color:#666">← Abmelden</a>
    </aside>
    <main class="admin-content">
        <h1>📸 Schnappschüsse</h1>
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Titel</th><th>Bild</th><th>Status</th><th>Datum</th><th></th></tr></thead>
            <tbody>
            <?php while ($s = $snapshots->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $s['id'] ?></td>
                    <td><?= htmlspecialchars($s['title']) ?></td>
                    <td><img src="/uploads/<?= htmlspecialchars($s['image_path']) ?>" style="width:80px;height:60px;object-fit:cover;border-radius:4px"></td>
                    <td>
                        <?= match($s['analysis_status']) {
                            'done' => '<span style="color:#2a9d8f">✅ Fertig</span>',
                            'processing' => '<span style="color:#e9c46a">⏳ Läuft</span>',
                            'queued' => '<span style="color:#999">⏳ Wartet</span>',
                            'failed' => '<span style="color:#c00">❌ Fehler</span>',
                            default => $s['analysis_status']
                        } ?>
                    </td>
                    <td><?= date('d.m.Y H:i', strtotime($s['created_at'])) ?></td>
                    <td><a href="/entdecken/ergebnis/<?= $s['id'] ?>" target="_blank">Ansehen</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body></html>
