<?php
/**
 * SocioloVerse — CompuVerse (Verstehen)
 * 
 * Der KI-Lernbereich. Hier versteht man, was unter der Haube steckt.
 * 
 * /verstehen              → Landingpage
 * /verstehen/glossar      → Glossar (weiterleitung)
 * /verstehen/erklaerungen → Grundlagenerklärungen
 */

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// DB
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Zähler
$ai_noon_count = $db->query("SELECT COUNT(*) FROM articles WHERE series='ai-noon' AND status IN ('published_de','published_both')")->fetch_row()[0];
$glossar_count = $db->query("SELECT COUNT(*) FROM glossary_terms WHERE status='published'")->fetch_row()[0];

// Letzte AI-Noon-Einträge
$latest = $db->query("SELECT day_number, title_de, slug FROM articles 
                       WHERE series='ai-noon' AND status IN ('published_de','published_both')
                       ORDER BY day_number DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CompuVerse — KI verstehen · SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>
.cv-hero { text-align:center; padding:60px 0 40px; }
.cv-hero h1 { font-size:42px; margin-bottom:8px; }
.cv-hero .sub { color:#666; font-size:18px; }
.cv-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:24px; margin:40px 0; }
.cv-card { background:white; border:1px solid var(--border); border-radius:4px; padding:24px; }
.cv-card:hover { box-shadow:0 2px 12px rgba(0,0,0,0.06); }
.cv-card h2 { font-size:20px; margin-bottom:8px; }
.cv-card p { font-size:15px; color:#666; line-height:1.5; margin-bottom:12px; }
.cv-card a { color:var(--accent); font-family:var(--font-sans); font-size:14px; }
.cv-card .count { font-family:var(--font-sans); font-size:12px; color:#999; text-transform:uppercase; letter-spacing:1px; }
.cv-motto { font-style:italic; color:#666; text-align:center; max-width:600px; margin:0 auto; padding:24px; font-size:18px; }
</style>
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/verstehen">Verstehen</a><a href="/projekte">Projekte</a><a href="/werkstatt">Werkstatt</a><a href="/verstehen"  class="active">Verstehen</a><a href="/kalender">365 Tage</a><a href="/ai-noon">AI Noon</a></nav>
    </div>
</header>
<main>
    <div class="container" style="max-width:800px">
        <div class="cv-hero">
            <p style="font-family:var(--font-sans);font-size:13px;color:var(--accent);text-transform:uppercase;letter-spacing:1px">CompuVerse</p>
            <h1>Understand AI. Try code. Keep your judgement.</h1>
            <p class="sub">KI ist kein Zauber – sie ist Mathematik, Statistik und vor allem: Gesellschaft. <br>CompuVerse ist der Ort, an dem wir verstehen, was unter der Haube steckt.</p>
        </div>
        
        <div class="cv-motto">
            „Als Soziologe KI zu verstehen heißt nicht, programmieren zu können. Es heißt zu verstehen, was programmiert wurde – und warum.“
        </div>
        
        <div class="cv-grid">
            <div class="cv-card">
                <p class="count">☀️ AI Noon · <?= $ai_noon_count ?>/365 Tage</p>
                <h2>365-Tage-Tagebuch</h2>
                <p>Von Power User zu Senior AI Consultant. Jeden Mittag ein neuer Begriff, ein neues Konzept, eine neue Erkenntnis.</p>
                <a href="/ai-noon">Zum Tagebuch →</a>
            </div>
            
            <div class="cv-card">
                <p class="count">📖 Glossar · <?= $glossar_count ?> Begriffe</p>
                <h2>KI-Glossar</h2>
                <p>Von <strong>Attention</strong> bis <strong>Vektor</strong>. Kurze, verständliche Erklärungen der wichtigsten KI-Begriffe – mit soziologischem Blick.</p>
                <a href="/glossar">Zum Glossar →</a>
            </div>
            
            <div class="cv-card">
                <p class="count">📚 Erklärungen</p>
                <h2>Grundlagen</h2>
                <p>Was ist ein Embedding? Wie funktioniert Training? Warum halluzinieren Modelle? Die großen Fragen, verständlich beantwortet.</p>
                <a href="/verstehen/erklaerungen">Zu den Erklärungen →</a>
            </div>
        </div>
        
        <?php if (!empty($latest)): ?>
        <div style="margin-top:24px">
            <h3 style="font-size:16px;font-weight:normal;color:#666;margin-bottom:12px">Zuletzt bei AI Noon</h3>
            <div>
            <?php foreach ($latest as $d): ?>
                <div style="padding:8px 0;border-bottom:1px solid var(--border);font-size:15px">
                    <span style="font-family:var(--font-sans);font-size:12px;color:#999">Tag <?= $d['day_number'] ?> · </span>
                    <a href="/ai-noon/tag/<?= $d['day_number'] ?>" style="color:var(--text);text-decoration:none">
                        <?= htmlspecialchars($d['title_de']) ?>
                    </a>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div style="text-align:center;margin:48px 0">
            <p style="font-size:14px;color:#999">Noch mehr entdecken:</p>
            <p style="font-family:var(--font-sans);font-size:14px;margin-top:8px">
                <a href="/entdecken" style="color:var(--accent)">🔍 Naive & Curious – Die soziologische Irritation</a>
            </p>
        </div>
    </div>
</main>
<footer class="site-footer"><p>CompuVerse · SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
