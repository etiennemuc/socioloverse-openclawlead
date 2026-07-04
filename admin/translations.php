<?php
/**
 * SocioloVerse — Übersetzungs-Übersicht (Admin)
 */
$jobs = $db->query("SELECT tj.*, a.title_de, a.slug, a.status as article_status,
                     CASE WHEN a.content_en IS NOT NULL AND a.content_en != '' THEN 1 ELSE 0 END as has_en
                     FROM translation_jobs tj 
                     RIGHT JOIN articles a ON tj.article_id = a.id 
                     WHERE a.content_de IS NOT NULL AND a.content_de != ''
                     ORDER BY tj.started_at DESC, a.updated_at DESC
                     LIMIT 50");
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>Übersetzungen — SocioloVerse Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>📊 SocioloVerse</h2>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/articles">Artikel</a>
        <a href="/admin/article-new">+ Neuer Artikel</a>
        <a href="/admin/ai-noon">AI Noon</a>
        <a href="/admin/bautafel">Bautafel</a>
        <a href="/admin/translations" class="active">🌍 Übersetzungen</a>
        <a href="/admin/logout" style="margin-top:32px;color:#666">← Abmelden</a>
    </aside>
    <main class="admin-content">
        <h1>🌍 Übersetzungs-Übersicht</h1>
        <p style="color:#666;margin-bottom:24px">Alle Artikel mit deutschem Inhalt und ihrem Übersetzungsstatus.</p>
        
        <table class="admin-table">
            <thead><tr>
                <th>Artikel</th>
                <th>Status EN</th>
                <th>Job-Status</th>
                <th>Übersetzt am</th>
                <th></th>
            </tr></thead>
            <tbody>
            <?php while ($j = $jobs->fetch_assoc()): 
                $has_en = (bool)$j['has_en'];
                $job_status = $j['status'] ?? null;
            ?>
                <tr>
                    <td><a href="/admin/article-edit/<?= $j['article_id'] ?>"><?= htmlspecialchars($j['title_de'] ?: '(ohne Titel)') ?></a></td>
                    <td>
                        <?php if ($has_en): ?>
                            <span style="color:#2a9d8f">✅</span>
                        <?php else: ?>
                            <span style="color:#999">⬜</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($job_status === 'done'): ?>
                            <span style="color:#2a9d8f">✅ Erledigt</span>
                        <?php elseif ($job_status === 'translating'): ?>
                            <span style="color:#e9c46a">⏳ Läuft…</span>
                        <?php elseif ($job_status === 'failed'): ?>
                            <span style="color:#c00">❌ <?= htmlspecialchars($j['error_msg'] ?? 'Fehler') ?></span>
                        <?php elseif ($job_status === 'queued'): ?>
                            <span style="color:#999">⏳ Wartet</span>
                        <?php else: ?>
                            <span style="color:#999">—</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $j['completed_at'] ? date('d.m.Y H:i', strtotime($j['completed_at'])) : '-' ?></td>
                    <td>
                        <?php if (!$has_en && $job_status !== 'translating'): ?>
                            <a href="/api/translate?article_id=<?= $j['article_id'] ?>" 
                               onclick="if(!confirm('Übersetzung starten?')) return false;"
                               style="font-size:13px;color:#2a9d8f">🌍 Übersetzen</a>
                        <?php elseif ($has_en && $job_status !== 'translating'): ?>
                            <a href="/api/translate?article_id=<?= $j['article_id'] ?>" 
                               onclick="if(!confirm('Erneut übersetzen?')) return false;"
                               style="font-size:13px;color:#999">Erneut übersetzen</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body></html>
