<?php
/**
 * SocioloVerse — Blog-Welten-Seite (Design 2026)
 * Zeigt alle Artikel einer Blog-Welt.
 */

$blogwelt = $_GET['blogwelt'] ?? '';
$label_map = [
    'ki' => 'Soziologie der KI',
    'fussball' => 'Soziologie des Fußballs',
    'sucht' => 'Soziologie der Sucht',
    'friction' => 'Social Friction',
    'einfuehrung' => 'Einführung in die Soziologie',
    'naive' => 'Naive & Curious',
    'grounded' => 'Grounded Theory',
];

$label = $label_map[$blogwelt] ?? htmlspecialchars($blogwelt);
$page_title = $label . ' — SocioloVerse.AI';

$stmt = $db->prepare("SELECT id, slug, title_de, content_de, series, day_number, published_at FROM articles 
                       WHERE blogwelt = ? AND status IN ('published_de', 'published_both')
                       ORDER BY published_at DESC");
$stmt->bind_param('s', $blogwelt);
$stmt->execute();
$articles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/lib/header.php';
?>

<div class="blogwelt-header">
    <h1><?= $label ?></h1>
    <p><?= count($articles) ?> Artikel</p>
</div>

<div class="container" style="padding-bottom:80px">
    <?php if (empty($articles)): ?>
        <p class="empty-state">Noch keine Artikel in dieser Blog-Welt. <a href="/">← Zurück</a></p>
    <?php else: ?>
        <div class="article-grid">
        <?php foreach ($articles as $a): ?>
            <article class="article-card">
                <?php if ($a['series'] === 'ai-noon'): ?>
                    <div class="card-badge">AI Noon — Tag <?= (int)$a['day_number'] ?>/365</div>
                <?php elseif ($a['series'] === '365-tage'): ?>
                    <div class="card-badge">365 Tage — Tag <?= (int)$a['day_number'] ?></div>
                <?php endif; ?>
                <h3><a href="/artikel/<?= htmlspecialchars($a['slug']) ?>"><?= htmlspecialchars($a['title_de']) ?></a></h3>
                <p><?= htmlspecialchars(substr(strip_tags($a['content_de']), 0, 200)) ?>…</p>
                <time><?= date('d.m.Y', strtotime($a['published_at'])) ?></time>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <a href="/" class="back-link">← Alle Artikel</a>
</div>

<?php require_once __DIR__ . '/lib/footer.php'; ?>
