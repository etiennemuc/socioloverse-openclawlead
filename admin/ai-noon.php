<?php
/**
 * AI-Noon-Admin — Tag-Editor mit Auto-Increment
 */
// Letzten Tag finden
$last = $db->query("SELECT MAX(day_number) FROM articles WHERE series='ai-noon'")->fetch_row()[0];
$next_day = ($last ? $last + 1 : 1);

// Wenn POST: neuen AI-Noon-Tag anlegen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $day = (int)($_POST['day_number'] ?? $next_day);
    $title_de = $_POST['title_de'] ?? '';
    $content_de = $_POST['content_de'] ?? '';
    $tags = $_POST['tags'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    $slug = 'ai-noon-tag-' . $day;
    
    // Check ob schon existiert
    $check = $db->prepare("SELECT id FROM articles WHERE series='ai-noon' AND day_number=?");
    $check->bind_param('i', $day);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();
    
    if ($existing) {
        // Update
        $stmt = $db->prepare("UPDATE articles SET title_de=?, content_de=?, tags=?, status=? WHERE id=?");
        $stmt->bind_param('ssssi', $title_de, $content_de, $tags, $status, $existing['id']);
    } else {
        $stmt = $db->prepare("INSERT INTO articles (slug, title_de, content_de, series, day_number, tags, status, published_at) VALUES (?, ?, ?, 'ai-noon', ?, ?, ?, NOW())");
        $stmt->bind_param('ssssss', $slug, $title_de, $content_de, $day, $tags, $status);
    }
    
    $stmt->execute();
    header('Location: /admin/ai-noon?saved=' . $day);
    exit;
}

// Vorhandene Tage laden
$ai_noon_days = $db->query("SELECT id, day_number, title_de, status FROM articles WHERE series='ai-noon' ORDER BY day_number DESC");

$saved_day = $_GET['saved'] ?? null;
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>AI Noon — Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>📊 SocioloVerse</h2>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/articles">Artikel</a>
        <a href="/admin/article-new">+ Neuer Artikel</a>
        <a href="/admin/ai-noon" class="active">AI Noon</a>
        <a href="/admin/bautafel">Bautafel</a>
        <a href="/admin/logout" style="margin-top:32px;color:#666">← Abmelden</a>
    </aside>
    <main class="admin-content">
        <?php if ($saved_day): ?>
        <div style="background:#d4edda;padding:12px;border-radius:4px;margin-bottom:16px">✅ Tag <?= (int)$saved_day ?> gespeichert.</div>
        <?php endif; ?>
        
        <h1>AI Noon — Tagebuch-Redaktion</h1>
        <p style="color:#666;margin-bottom:24px">
            Nächster freier Tag: <strong>#<?= $next_day ?></strong>
            · <a href="/themen" style="color:var(--accent)">📅 365-Tage-Kalender ansehen</a>
        </p>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px">
            <!-- Editor -->
            <div>
                <form method="post">
                    <div style="display:grid;grid-template-columns:80px 1fr;gap:12px">
                        <div>
                            <label>Tag</label>
                            <input name="day_number" type="number" value="<?= $next_day ?>" style="width:80px">
                        </div>
                        <div>
                            <label>Titel</label>
                            <input name="title_de" placeholder="z.B. Training: Wo kommen die Daten her?" required>
                        </div>
                    </div>
                    <label>Tags</label>
                    <input name="tags" placeholder="#training #pretraining">
                    <label>Inhalt (Markdown)</label>
                    <textarea name="content_de" style="min-height:500px;font-size:14px"></textarea>
                    
                    <div style="display:flex;gap:12px;align-items:center">
                        <select name="status" style="width:auto;margin:0">
                            <option value="draft">Entwurf</option>
                            <option value="published_de">DE veröffentlichen</option>
                            <option value="published_both">DE + EN</option>
                        </select>
                        <button type="submit">💾 Speichern</button>
                    </div>
                </form>
            </div>
            
            <!-- Übersicht veröffentlichter Tage -->
            <div>
                <h2>Veröffentlichte Tage</h2>
                <table class="admin-table">
                    <thead><tr><th>Tag</th><th>Titel</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php while ($d = $ai_noon_days->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $d['day_number'] ?></td>
                            <td><?= htmlspecialchars($d['title_de'] ?: '(ohne Titel)') ?></td>
                            <td><span class="status-<?= $d['status'] ?>"><?= $d['status'] ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body></html>
