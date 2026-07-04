<?php
/**
 * SocioloVerse — KI-Glossar
 * 
 * Kommt aus DB-View, kann aber auch direkt eingebunden werden.
 */
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Alphabet-Filter
$letter = $_GET['letter'] ?? '';
$category = $_GET['kat'] ?? '';
$search = trim($_GET['suche'] ?? '');

// DB-Verbindung
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$where = "WHERE status='published'";
$params = [];
$types = '';

if ($letter && preg_match('/^[A-Z]$/i', $letter)) {
    $where .= " AND term_de LIKE ?";
    $params[] = $letter . '%';
    $types .= 's';
}
if ($category) {
    $where .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}
if ($search) {
    $where .= " AND (term_de LIKE ? OR definition_de LIKE ?)";
    $search_term = '%' . $search . '%';
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'ss';
}

$sql = "SELECT * FROM glossary_terms $where ORDER BY sort_order ASC, term_de ASC";

$stmt = $db->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$terms = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Kategorien für Filter
$categories = $db->query("SELECT DISTINCT category FROM glossary_terms WHERE status='published' ORDER BY category")->fetch_all(MYSQLI_ASSOC);

// Alphabet
$alphabet = range('A', 'Z');
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KI-Glossar — CompuVerse · SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>
.glossar-meta { font-family:var(--font-sans); color:#666; }
.glossar-search { display:flex; gap:8px; margin-bottom:24px; flex-wrap:wrap; }
.glossar-search input { flex:1; min-width:200px; margin:0; }
.glossar-filters { display:flex; gap:4px; flex-wrap:wrap; margin-bottom:24px; }
.glossar-filters a { 
    padding:4px 10px; border:1px solid var(--border); border-radius:3px; 
    text-decoration:none; font-family:var(--font-sans); font-size:13px; color:var(--text-muted);
}
.glossar-filters a:hover, .glossar-filters a.active { background:var(--accent); color:white; border-color:var(--accent); }
.glossar-list { list-style:none; padding:0; }
.glossar-item { 
    background:white; border:1px solid var(--border); border-radius:4px; 
    padding:16px 20px; margin-bottom:8px; 
}
.glossar-item h3 { font-size:18px; margin-bottom:4px; }
.glossar-item .category { 
    font-family:var(--font-sans); font-size:11px; text-transform:uppercase; 
    letter-spacing:1px; color:var(--accent); margin-bottom:8px; 
}
.glossar-item p { font-size:15px; line-height:1.6; color:#444; }
.glossar-count { font-size:14px; color:#999; margin-bottom:16px; }
</style>
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/verstehen" class="active">Verstehen</a><a href="/kalender">365 Tage</a><a href="/ai-noon">AI Noon</a></nav>
    </div>
</header>
<main class="container" style="padding:40px 24px;max-width:800px">
    <p class="glossar-meta">CompuVerse · KI-Glossar · <?= count($terms) ?> Begriffe</p>
    <h1>📖 KI-Glossar</h1>
    <p style="color:#666;margin:8px 0 24px">Von <strong>Attention</strong> bis <strong>Vektor</strong> – Begriffe verständlich erklärt, mit soziologischem Blick.</p>
    
    <!-- Suche -->
    <form class="glossar-search" method="get">
        <input type="text" name="suche" placeholder="Begriff suchen…" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">🔍 Suchen</button>
        <?php if ($search || $letter || $category): ?>
            <a href="/glossar" style="padding:10px 16px;color:var(--text-muted);text-decoration:none;font-family:var(--font-sans);font-size:14px">× Zurücksetzen</a>
        <?php endif; ?>
    </form>
    
    <!-- Alphabet -->
    <div class="glossar-filters">
        <a href="/glossar" class="<?= !$letter && !$category ? 'active' : '' ?>">Alle</a>
        <?php foreach ($alphabet as $l): ?>
            <a href="/glossar?letter=<?= $l ?>" class="<?= $letter === $l ? 'active' : '' ?>"><?= $l ?></a>
        <?php endforeach; ?>
    </div>
    
    <!-- Kategorien -->
    <div class="glossar-filters">
        <?php foreach ($categories as $cat): ?>
            <a href="/glossar?kat=<?= urlencode($cat['category']) ?>" class="<?= $category === $cat['category'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['category']) ?>
            </a>
        <?php endforeach; ?>
    </div>
    
    <!-- Ergebnisse -->
    <p class="glossar-count"><?= count($terms) ?> Begriffe gefunden</p>
    
    <?php if (empty($terms)): ?>
        <div style="padding:40px;text-align:center;color:#999">
            <p style="font-size:48px;margin-bottom:16px">🔍</p>
            <p>Keine Begriffe gefunden.</p>
        </div>
    <?php endif; ?>
    
    <dl class="glossar-list">
    <?php foreach ($terms as $t): ?>
        <div class="glossar-item" id="term-<?= $t['id'] ?>">
            <div class="category"><?= htmlspecialchars($t['category']) ?></div>
            <h3><?= htmlspecialchars($t['term_de']) ?></h3>
            <?php if ($t['term_en']): ?>
                <p style="font-family:var(--font-sans);font-size:13px;color:#999;margin-bottom:8px">🇬🇧 <?= htmlspecialchars($t['term_en']) ?></p>
            <?php endif; ?>
            <p><?= nl2br(htmlspecialchars($t['definition_de'])) ?></p>
        </div>
    <?php endforeach; ?>
    </dl>
</main>
<footer class="site-footer"><p>CompuVerse · SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
