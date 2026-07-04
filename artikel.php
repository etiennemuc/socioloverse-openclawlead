<?php
/**
 * SocioloVerse — Artikelseite (Design 2026)
 */
if (!isset($db) || $db->connect_error) { echo "<h1>Datenbank nicht verfügbar</h1>"; exit; }

$slug = $_GET['slug'] ?? '';
$stmt = $db->prepare("SELECT * FROM articles WHERE slug = ?");
$stmt->bind_param('s', $slug);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();

if (!$article) {
    http_response_code(404);
    $page_title = 'Nicht gefunden — SocioloVerse.AI';
    require_once __DIR__ . '/lib/header.php';
    echo '<div class="content-narrow text-center"><h1>Nicht gefunden</h1><p class="text-muted mt-16"><a href="/">← Zurück zur Startseite</a></p></div>';
    require_once __DIR__ . '/lib/footer.php';
    exit;
}

$page_title = htmlspecialchars($article['title_de']) . ' — SocioloVerse.AI';
require_once __DIR__ . '/lib/header.php';
require_once __DIR__ . '/lib/render-article.php';

$toc = build_toc($article['content_de']);
$html_content = render_article($article['content_de']);
$series_label = '';
if ($article['series'] === 'ai-noon') {
    $series_label = 'AI Noon — Tag ' . (int)$article['day_number'] . '/365';
} elseif ($article['series'] === '365-tage') {
    $series_label = '365 Tage Soziologie — Tag ' . (int)$article['day_number'];
}
?>
<div class="article-detail">
    <?php if ($series_label): ?>
        <div class="series-badge"><?= $series_label ?></div>
    <?php endif; ?>
    
    <h1><?= htmlspecialchars($article['title_de']) ?></h1>
    
    <div class="article-meta">
        <span><?= date('d.m.Y', strtotime($article['published_at'] ?? $article['created_at'])) ?></span>
        <?php if ($article['blogwelt']): ?>
            <span class="tag">· <?= htmlspecialchars($article['blogwelt']) ?></span>
        <?php endif; ?>
        <?php if ($article['tags']): ?>
            <span class="tag">· <?= htmlspecialchars($article['tags']) ?></span>
        <?php endif; ?>
    </div>
    
    <?php if (!empty($toc)): ?>
        <?= render_toc($toc) ?>
    <?php endif; ?>
    
    <div class="article-content">
        <?= $html_content ?>
    </div>
    
    <?php if ($article['status'] === 'published_both' && $article['title_en']): ?>
        <hr>
        <p class="text-muted" style="font-size:14px"><a href="/artikel/<?= htmlspecialchars($article['slug']) ?>?lang=en">🇬🇧 Read in English</a></p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/lib/footer.php'; ?>
