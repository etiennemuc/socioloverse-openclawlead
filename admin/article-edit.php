<?php
/**
 * SocioloVerse — Artikel-Editor
 * 
 * Markdown-Editor mit Preview. Angelegt an das AI-Noon-Admin-Panel.
 */

$id = $_GET['id'] ?? null;
$article = null;
$is_new = true;

if ($id) {
    $stmt = $db->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $article = $stmt->get_result()->fetch_assoc();
    $is_new = !$article;
}

// POST: Speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug = $_POST['slug'] ?? '';
    $title_de = $_POST['title_de'] ?? '';
    $content_de = $_POST['content_de'] ?? '';
    $blogwelt = $_POST['blogwelt'] ?? null;
    $series = $_POST['series'] ?? null;
    $day_number = $_POST['day_number'] ? (int)$_POST['day_number'] : null;
    $tags = $_POST['tags'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    
    // Automatischer Slug
    if (!$slug && $title_de) {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9\-]+/', '-', $title_de), '-'));
    }
    
    if ($is_new) {
        $stmt = $db->prepare("INSERT INTO articles (slug, title_de, content_de, blogwelt, series, day_number, tags, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param('ssssssis', $slug, $title_de, $content_de, $blogwelt, $series, $day_number, $tags, $status);
    } else {
        $stmt = $db->prepare("UPDATE articles SET slug=?, title_de=?, content_de=?, blogwelt=?, series=?, day_number=?, tags=?, status=? WHERE id=?");
        $stmt->bind_param('ssssssisi', $slug, $title_de, $content_de, $blogwelt, $series, $day_number, $tags, $status, $id);
    }
    
    if ($stmt->execute()) {
        if ($is_new) $id = $db->insert_id;
        header('Location: /admin/article-edit/' . $id . '?saved=1');
        exit;
    }
}

$saved = isset($_GET['saved']);
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title><?= $is_new ? 'Neuer Artikel' : 'Artikel bearbeiten' ?> — SocioloVerse Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>📊 SocioloVerse</h2>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/articles">Artikel</a>
        <a href="/admin/article-new" class="active">+ Neuer Artikel</a>
        <a href="/admin/ai-noon">AI Noon</a>
        <a href="/admin/bautafel">Bautafel</a>
        <a href="/admin/logout" style="margin-top:32px;color:#666">← Abmelden</a>
    </aside>
    <main class="admin-content">
        <?php if ($saved): ?><div style="background:#d4edda;padding:12px;border-radius:4px;margin-bottom:16px">✅ Gespeichert.</div><?php endif; ?>
        
        <h1><?= $is_new ? 'Neuen Artikel schreiben' : 'Artikel bearbeiten' ?></h1>
        
        <form method="post" style="max-width:1000px">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label>Titel (DE)</label>
                    <input name="title_de" value="<?= htmlspecialchars($article['title_de'] ?? '') ?>" required>
                </div>
                <div>
                    <label>Slug (wird automatisch ausgefüllt)</label>
                    <input name="slug" value="<?= htmlspecialchars($article['slug'] ?? '') ?>" placeholder="artikel-name">
                </div>
            </div>
            
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
                <div>
                    <label>Blog-Welt</label>
                    <select name="blogwelt">
                        <option value="">— Keine —</option>
                        <?php 
                        $welten = ['ki' => 'Soziologie der KI', 'fussball' => 'Soziologie des Fußballs', 
                                   'sucht' => 'Soziologie der Sucht', 'friction' => 'Social Friction',
                                   'einfuehrung' => 'Einführung Soziologie', 'naive' => 'Naive & Curious',
                                   'grounded' => 'Grounded Theory'];
                        foreach ($welten as $k => $v): 
                            $sel = ($article['blogwelt'] ?? '') === $k ? 'selected' : '';
                        ?>
                            <option value="<?= $k ?>" <?= $sel ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Serie</label>
                    <select name="series">
                        <option value="">— Keine —</option>
                        <option value="ai-noon" <?= ($article['series'] ?? '') === 'ai-noon' ? 'selected' : '' ?>>AI Noon</option>
                        <option value="365-tage" <?= ($article['series'] ?? '') === '365-tage' ? 'selected' : '' ?>>365 Tage Soziologie</option>
                    </select>
                </div>
                <div>
                    <label>Tag-Nummer (für Serien)</label>
                    <input name="day_number" type="number" value="<?= htmlspecialchars($article['day_number'] ?? '') ?>" placeholder="z.B. 11">
                </div>
            </div>
            
            <label>Tags (kommagetrennt)</label>
            <input name="tags" value="<?= htmlspecialchars($article['tags'] ?? '') ?>" placeholder="#training #pretraining #finetuning">
            
            <label>Inhalt (Markdown)</label>
            <textarea name="content_de"><?= htmlspecialchars($article['content_de'] ?? '') ?></textarea>
            
            <div style="display:flex;gap:12px;align-items:center">
                <label style="margin:0">Status:</label>
                <select name="status" style="width:auto;margin:0">
                    <option value="draft" <?= ($article['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Entwurf</option>
                    <option value="published_de" <?= ($article['status'] ?? '') === 'published_de' ? 'selected' : '' ?>>DE veröffentlichen</option>
                    <option value="published_both" <?= ($article['status'] ?? '') === 'published_both' ? 'selected' : '' ?>>DE + EN veröffentlichen</option>
                </select>
                <button type="submit">💾 Speichern</button>
                <button type="submit" formaction="/admin/preview" style="background:#666" class="btn-secondary">👁 Vorschau</button>
            </div>
        </form>
        
        <!-- Übersetzung -->
        <?php if (!$is_new && $article['content_de']): ?>
        <hr style="margin:40px 0;border:none;border-top:1px solid var(--border)">
        <h2>🌍 Übersetzung (DE → EN)</h2>
        
        <?php
        // Übersetzungsstatus abfragen
        $tj = $db->prepare("SELECT status, error_msg FROM translation_jobs WHERE article_id = ?");
        $tj->bind_param('i', $id);
        $tj->execute();
        $translation = $tj->get_result()->fetch_assoc();
        
        $has_en = !empty($article['content_en']);
        $t_status = $translation['status'] ?? null;
        ?>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
            <!-- Links: Status -->
            <div style="background:white;border:1px solid var(--border);padding:20px;border-radius:4px">
                <p style="margin-bottom:12px">
                    <strong>Status:</strong>
                    <?php if ($has_en): ?>
                        <span style="color:#2a9d8f">✅ Englische Übersetzung vorhanden</span>
                    <?php elseif ($t_status === 'translating'): ?>
                        <span style="color:#e9c46a">⏳ Übersetzung läuft…</span>
                    <?php elseif ($t_status === 'failed'): ?>
                        <span style="color:#c00">❌ Fehlgeschlagen</span>
                        <?php if (!empty($translation['error_msg'])): ?>
                            <pre style="margin-top:8px;font-size:13px;background:#f8d7da;padding:8px;border-radius:4px"><?= htmlspecialchars($translation['error_msg']) ?></pre>
                        <?php endif; ?>
                    <?php else: ?>
                        <span style="color:#999">⬜ Noch nicht übersetzt</span>
                    <?php endif; ?>
                </p>
                
                <?php if ($has_en): ?>
                    <details style="margin-bottom:12px">
                        <summary style="cursor:pointer;font-size:14px">👁 Englischen Titel anzeigen</summary>
                        <p style="margin-top:8px;padding:8px;background:var(--accent-light);border-radius:4px;font-size:15px">
                            <?= htmlspecialchars($article['title_en'] ?? '(kein Titel)') ?>
                        </p>
                    </details>
                <?php endif; ?>
                
                <p style="font-size:13px;color:#999;margin-top:12px">
                    Die Übersetzung verwendet zuerst DeepL (falls konfiguriert),
                    sonst Ollama (lokal).
                </p>
            </div>
            
            <!-- Rechts: Buttons -->
            <div style="display:flex;flex-direction:column;gap:12px;justify-content:center">
                <?php if ($t_status !== 'translating'): ?>
                <button onclick="translateArticle(<?= $id ?>)" style="background:#2a9d8f;font-size:16px;padding:14px 24px">
                    🌍 Jetzt übersetzen (DE → EN)
                </button>
                <?php endif; ?>
                
                <?php if ($has_en): ?>
                <a href="/artikel/<?= htmlspecialchars($article['slug']) ?>?lang=en" target="_blank" style="text-align:center;padding:10px;border:1px solid var(--border);border-radius:4px;text-decoration:none;color:var(--text);font-family:var(--font-sans);font-size:14px">
                    👁 Englische Version ansehen
                </a>
                <?php endif; ?>
            </div>
        </div>
        
        <script>
        function translateArticle(id) {
            const btn = event.target;
            btn.disabled = true;
            btn.textContent = '⏳ Übersetze…';
            
            fetch('/api/translate', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'article_id=' + id
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    btn.textContent = '✅ Übersetzt! Seite neu laden…';
                    setTimeout(() => location.reload(), 1500);
                } else {
                    btn.textContent = '❌ Fehler: ' + (data.error || 'Unbekannt');
                    btn.disabled = false;
                }
            })
            .catch(err => {
                btn.textContent = '❌ Netzwerkfehler';
                btn.disabled = false;
            });
        }
        </script>
        <?php endif; ?>
    </main>
</div>
</body></html>
