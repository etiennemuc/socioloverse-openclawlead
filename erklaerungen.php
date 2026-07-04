<?php
/**
 * SocioloVerse — Erklärungen (CompuVerse)
 * 
 * Grundlagen der KI, verständlich erklärt.
 */

// Hauptartikel aus der DB holen, die als `erklaerung` getaggt sind
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$explanations = $db->query("SELECT id, title_de, slug, content_de, tags, published_at 
                             FROM articles 
                             WHERE (tags LIKE '%#erklaerung%' OR blogwelt='ki') 
                             AND status IN ('published_de','published_both')
                             AND series NOT IN ('ai-noon', '365-tage')
                             ORDER BY published_at DESC LIMIT 20")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Erklärungen — CompuVerse · SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/verstehen">Verstehen</a><a href="/projekte">Projekte</a><a href="/werkstatt">Werkstatt</a><a href="/verstehen"  class="active">Verstehen</a><a href="/kalender">365 Tage</a><a href="/ai-noon">AI Noon</a></nav>
    </div>
</header>
<main class="container" style="padding:40px 24px;max-width:700px">
    <p style="font-family:var(--font-sans);font-size:13px;color:var(--accent);text-transform:uppercase;letter-spacing:1px">CompuVerse · Erklärungen</p>
    <h1>📚 Grundlagen</h1>
    <p style="color:#666;margin:8px 0 24px">Was ist ein Embedding? Wie funktioniert Training? Warum halluzinieren Modelle? Hier findest du die Antworten.</p>
    
    <?php if (empty($explanations)): ?>
    <div style="padding:40px;text-align:center;color:#999">
        <p style="font-size:48px;margin-bottom:16px">📚</p>
        <p>Noch keine Erklärungen veröffentlicht. Sobald Artikel mit dem Tag <code>#erklaerung</code> erscheinen, tauchen sie hier auf.</p>
        <p style="margin-top:12px">Bis dahin: <a href="/glossar">📖 Im Glossar stöbern</a></p>
    </div>
    <?php else: ?>
    <div>
    <?php foreach ($explanations as $e): ?>
        <div style="padding:16px 0;border-bottom:1px solid var(--border)">
            <h2 style="font-size:18px;margin-bottom:4px">
                <a href="/artikel/<?= htmlspecialchars($e['slug']) ?>" style="color:var(--text);text-decoration:none">
                    <?= htmlspecialchars($e['title_de']) ?>
                </a>
            </h2>
            <p style="font-size:14px;color:#999;font-family:var(--font-sans)">
                <?= date('d.m.Y', strtotime($e['published_at'])) ?>
            </p>
        </div>
    <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <p style="margin-top:32px"><a href="/verstehen">Verstehen</a><a href="/projekte">Projekte</a><a href="/werkstatt">Werkstatt</a><a href="/verstehen" >← Zurück zu CompuVerse</a></p>
</main>
<footer class="site-footer"><p>CompuVerse · SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
