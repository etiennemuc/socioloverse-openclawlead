<?php
/**
 * SocioloVerse — Artikel-Editor (Design 2026)
 */

require_once __DIR__ . '/../lib/auth.php';
$user = socio_current_user($db);
if (!$user || !in_array($user['role'], ['admin', 'editor'])) {
    header('Location: /admin/login');
    exit;
}

// Slug aus Query oder POST holen
$slug = $_GET['slug'] ?? $_POST['slug'] ?? null;
$article = null;
$is_new = true;

if ($slug) {
    $stmt = $db->prepare("SELECT * FROM articles WHERE slug = ?");
    $stmt->bind_param('s', $slug);
    $stmt->execute();
    $article = $stmt->get_result()->fetch_assoc();
    $is_new = !$article;
}

// POST: Speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug = $_POST['slug'] ?? '';
    $title_de = $_POST['title_de'] ?? '';
    $content_de = $_POST['content_de'] ?? '';
    $blogwelt = $_POST['blogwelt'] ?: null;
    $series = $_POST['series'] ?: null;
    $day_number = $_POST['day_number'] ? (int)$_POST['day_number'] : null;
    $tags = $_POST['tags'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    
    if (!$slug && $title_de) {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9\-]+/', '-', $title_de), '-'));
    }
    
    $existing = $db->query("SELECT id FROM articles WHERE slug = '$slug' AND id " . ($article ? "!= {$article['id']}" : "IS NOT NULL"))->fetch_assoc();
    if ($existing) {
        $slug = $slug . '-' . time();
    }
    
    if ($is_new) {
        $stmt = $db->prepare("INSERT INTO articles (slug, title_de, content_de, blogwelt, series, day_number, tags, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param('ssssssis', $slug, $title_de, $content_de, $blogwelt, $series, $day_number, $tags, $status);
    } else {
        $stmt = $db->prepare("UPDATE articles SET slug=?, title_de=?, content_de=?, blogwelt=?, series=?, day_number=?, tags=?, status=?, published_at=IF(?='draft', NULL, NOW()) WHERE id=?");
        $stmt->bind_param('ssssssissi', $slug, $title_de, $content_de, $blogwelt, $series, $day_number, $tags, $status, $status, $article['id']);
    }
    
    if ($stmt->execute()) {
        if ($is_new) $slug = $db->insert_id ? $slug : $slug;
        header('Location: /admin/article-edit?slug=' . urlencode($slug) . '&saved=1');
        exit;
    }
}

$saved = isset($_GET['saved']);
$page_title = ($is_new ? 'Neuer Artikel' : htmlspecialchars($article['title_de'])) . ' — Admin';
$blogwelten = [
    '' => '— Keine —', 'ki' => 'Soziologie der KI', 'fussball' => 'Soziologie des Fußballs',
    'sucht' => 'Soziologie der Sucht', 'friction' => 'Social Friction',
    'einfuehrung' => 'Einführung Soziologie', 'naive' => 'Naive & Curious', 'grounded' => 'Grounded Theory'
];
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="/admin/assets/admin.css">
    <style>
        .editor-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .editor-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        textarea { min-height: 500px; font-family: 'JetBrains Mono', monospace; font-size: 13px; line-height: 1.7; }
        .meta-group { margin-bottom: 16px; }
        .meta-group label { display: block; font-size: 12px; font-weight: 600; color: hsl(215,20%,60%); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.05em; }
        .save-bar { position: sticky; bottom: 0; background: hsl(220,30%,8%,0.95); backdrop-filter: blur(8px); border-top: 1px solid hsl(220,20%,18%); padding: 16px 0; margin-top: 32px; }
        .save-bar .inner { display: flex; align-items: center; justify-content: space-between; max-width: 1100px; margin: 0 auto; padding: 0 24px; }
        .save-bar .status-select { display: flex; align-items: center; gap: 12px; }
        .save-bar select { width: auto; margin: 0; }
        .flash { animation: flash 0.5s ease; }
        @keyframes flash { 0%,100%{opacity:1} 50%{opacity:0.5} }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <div class="logo">⚙️ SocioloVerse<span>.AI</span> <span style="font-size:13px;color:hsl(215,20%,60%);margin-left:8px">Artikel-Editor</span></div>
            <nav class="admin-nav">
                <a href="/admin/dashboard">Dashboard</a>
                <a href="/admin/articles">Artikel</a>
                <a href="/">← Seite</a>
            </nav>
        </div>
    </div>

    <div class="container" style="padding-bottom:100px">
        <?php if ($saved): ?>
            <div class="card flash" style="border-color:hsl(174,60%,50%);background:hsl(174,60%,50%,0.08)">
                ✅ <strong>Gespeichert!</strong> 
                <a href="/artikel/<?= htmlspecialchars($slug) ?>" style="margin-left:12px" target="_blank">👁 Ansehen</a>
                <a href="/kalender/tag/<?= $article['day_number'] ?? '' ?>" style="margin-left:8px" target="_blank">📅 Im Kalender</a>
            </div>
        <?php endif; ?>

        <h1><?= $is_new ? '✏️ Neuen Artikel schreiben' : '✏️ ' . htmlspecialchars($article['title_de']) ?></h1>
        
        <form method="post">
            <div class="editor-grid">
                <div class="meta-group">
                    <label>Titel (DE)</label>
                    <input name="title_de" value="<?= htmlspecialchars($article['title_de'] ?? '') ?>" required placeholder="Aussagekräftiger Titel">
                </div>
                <div class="meta-group">
                    <label>Slug</label>
                    <input name="slug" value="<?= htmlspecialchars($article['slug'] ?? '') ?>" placeholder="wird automatisch ausgefüllt">
                </div>
            </div>
            
            <div class="editor-grid-3">
                <div class="meta-group">
                    <label>Blog-Welt</label>
                    <select name="blogwelt">
                        <?php foreach ($blogwelten as $k => $v): 
                            $sel = ($article['blogwelt'] ?? '') === $k ? 'selected' : '';
                        ?>
                            <option value="<?= $k ?>" <?= $sel ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="meta-group">
                    <label>Serie</label>
                    <select name="series" onchange="document.getElementById('day-group').style.display=this.value?'':'none'">
                        <option value="">— Keine —</option>
                        <option value="ai-noon" <?= ($article['series'] ?? '') === 'ai-noon' ? 'selected' : '' ?>>🤖 AI Noon</option>
                        <option value="365-tage" <?= ($article['series'] ?? '') === '365-tage' ? 'selected' : '' ?>>📅 365 Tage Soziologie</option>
                    </select>
                </div>
                <div class="meta-group" id="day-group" style="display:<?= ($article['series'] ?? '') ? '' : 'none' ?>">
                    <label>Tag-Nummer</label>
                    <input name="day_number" type="number" value="<?= htmlspecialchars($article['day_number'] ?? '') ?>" placeholder="z.B. 4">
                </div>
            </div>
            
            <div class="meta-group">
                <label>Tags (kommagetrennt)</label>
                <input name="tags" value="<?= htmlspecialchars($article['tags'] ?? '') ?>" placeholder="#durkheim #soziale-tatsachen #postkolonial">
            </div>
            
            <div class="meta-group">
                <label>Inhalt (Markdown)</label>
                <div class="editor-toolbar" style="margin-top:8px">
                    <button type="button" onclick="wrap('**','**')" title="Fett">B</button>
                    <button type="button" onclick="wrap('*','*')" title="Kursiv">I</button>
                    <button type="button" onclick="wrap('## ','')" title="Überschrift">H2</button>
                    <button type="button" onclick="wrap('### ','')" title="Unterüberschrift">H3</button>
                    <button type="button" onclick="wrap('> ','')" title="Zitat">"</button>
                    <button type="button" onclick="wrap('- ','')" title="Liste">•</button>
                    <button type="button" onclick="wrap('---\n','')" title="Trennlinie">——</button>
                    <button type="button" onclick="wrap('[','](url)')" title="Link">🔗</button>
                </div>
                <textarea name="content_de" id="editor" placeholder="Hier steht der Artikel im Markdown-Format …"><?= htmlspecialchars($article['content_de'] ?? '') ?></textarea>
            </div>
            
            <div class="save-bar">
                <div class="inner">
                    <div class="status-select">
                        <label style="margin:0;font-size:13px;white-space:nowrap;color:hsl(215,20%,60%)">Status:</label>
                        <select name="status">
                            <option value="draft" <?= ($article['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>📄 Entwurf</option>
                            <option value="published_de" <?= ($article['status'] ?? '') === 'published_de' ? 'selected' : '' ?>>🌍 DE veröffentlichen</option>
                            <option value="published_both" <?= ($article['status'] ?? '') === 'published_both' ? 'selected' : '' ?>>🌍🌎 DE + EN</option>
                        </select>
                    </div>
                    <div style="display:flex;gap:8px">
                        <a href="/admin/articles" class="btn btn-secondary">Abbrechen</a>
                        <button type="submit" class="btn btn-primary" style="padding:10px 32px">💾 Speichern</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
    function wrap(before, after) {
        const ta = document.getElementById('editor');
        const start = ta.selectionStart, end = ta.selectionEnd;
        const text = ta.value;
        ta.value = text.substring(0, start) + before + text.substring(start, end) + after + text.substring(end);
        ta.focus();
        ta.selectionStart = start + before.length;
        ta.selectionEnd = end + before.length;
    }
    </script>
</body>
</html>
