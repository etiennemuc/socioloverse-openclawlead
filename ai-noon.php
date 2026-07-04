<?php
/**
 * SocioloVerse — AI Noon Kalender
 * 
 * Der AI-Noon-Tagebuch-Kalender: 365 Tage KI-Lernen.
 * Tag 1 = 22.06.2026 (Start FAZ AI Conference)
 * 
 * /ai-noon               → Aktuell + letzte Einträge
 * /ai-noon/tag/12        → Einzelner Tag
 * /ai-noon/alle          → Alle Einträge als Liste
 * /ai-noon/bautafel      → Bautafel
 */

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// ================================================================
// Bautafel
// ================================================================
if ($path === '/ai-noon/bautafel') {
    require __DIR__ . '/ai-noon-bau.php';
    exit;
}

// ================================================================
// Einzeltag: /ai-noon/tag/12
// ================================================================
if (preg_match('#^/ai-noon/tag/(\d+)$#', $path, $m)) {
    $day_nr = (int)$m[1];
    
    $stmt = $db->prepare("SELECT * FROM articles 
                           WHERE series='ai-noon' 
                           AND day_number = ? 
                           AND status IN ('published_de', 'published_both')
                           LIMIT 1");
    $stmt->bind_param('i', $day_nr);
    $stmt->execute();
    $article = $stmt->get_result()->fetch_assoc();
    
    // Projekt-Datum (Start: 22.06.2026)
    $project_start = new DateTime('2026-06-22');
    $article_date = (clone $project_start)->modify('+' . ($day_nr - 1) . ' days');
    $date_formatted = $article_date->format('d.m.Y');
    
    // Badges erreicht?
    $badges = [1 => '🏅 Kickoff', 2 => '🏅 First look at code', 3 => '🏅 Vibe Coding'];
    $badge = $badges[$day_nr] ?? '';
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Noon — Tag <?= $day_nr ?> — CompuVerse · SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/kalender">365 Tage</a><a href="/ai-noon">AI Noon</a><a href="/admin">Admin</a></nav>
    </div>
</header>
<main class="container" style="padding:40px 24px;max-width:720px">
    <?php if ($article): 
        require_once __DIR__ . '/lib/render-article.php';
        $toc = build_toc($article['content_de']);
        $html_content = render_article($article['content_de']);
    ?>
        <p style="font-family:var(--font-sans);font-size:13px;color:#8b4513;text-transform:uppercase;letter-spacing:1px">
            AI Noon — Tag <?= $day_nr ?>/365 · <?= $date_formatted ?>
            <?php if ($badge): ?> · <?= $badge ?><?php endif; ?>
        </p>
        <h1><?= htmlspecialchars($article['title_de']) ?></h1>
        
        <?php if (!empty($toc)): ?>
            <?= render_toc($toc) ?>
        <?php endif; ?>
        
        <div class="article-content" style="font-size:18px;line-height:1.8;margin-top:32px">
            <?= $html_content ?>
        </div>
        <?php if ($article['tags']): ?>
        <p style="margin-top:24px;font-family:var(--font-sans);font-size:13px;color:#999">
            <?= htmlspecialchars($article['tags']) ?>
        </p>
        <?php endif; ?>
    <?php else: ?>
        <p style="font-family:var(--font-sans);font-size:13px;color:#999">AI Noon — Tag <?= $day_nr ?></p>
        <h1>Tag <?= $day_nr ?>/365</h1>
        <div style="padding:40px;text-align:center;color:#999">
            <p style="font-size:48px;margin-bottom:16px">☀️</p>
            <p>Dieser Eintrag erscheint am <?= $date_formatted ?>.</p>
        </div>
    <?php endif; ?>
    
    <div style="display:flex;justify-content:space-between;margin-top:48px;font-family:var(--font-sans);font-size:14px">
        <a href="/ai-noon/tag/<?= max(1, $day_nr - 1) ?>">← Tag <?= max(1, $day_nr - 1) ?></a>
        <a href="/ai-noon">☀️ AI Noon</a>
        <a href="/ai-noon/tag/<?= min(365, $day_nr + 1) ?>">Tag <?= min(365, $day_nr + 1) ?> →</a>
    </div>
</main>
<footer class="site-footer"><p>CompuVerse · SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
<?php
    exit;
}

// ================================================================
// Alle Einträge als Liste: /ai-noon/alle
// ================================================================
$is_list = (strpos($path, '/ai-noon/alle') === 0);

// Alle veröffentlichten AI-Noon-Tage
$all_days = $db->query("SELECT day_number, title_de, slug, status, published_at, tags 
                        FROM articles 
                        WHERE series='ai-noon' 
                        AND day_number IS NOT NULL 
                        AND status IN ('published_de', 'published_both')
                        ORDER BY day_number DESC
                        LIMIT 365")->fetch_all(MYSQLI_ASSOC);

$total_published = count($all_days);
$next_day = $total_published + 1;

// Letzten 3 für Highlights
$latest = array_slice($all_days, 0, 3);

$project_start = new DateTime('2026-06-22');
$today_label = 'Tag ' . ((clone $project_start)->diff(new DateTime())->days + 1) . '/365';
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Noon — CompuVerse · SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>
.badge-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 8px; margin: 24px 0; }
.badge-card { background: #fff9f0; border: 1px solid #e8d5b0; border-radius: 4px; padding: 12px; font-size: 14px; }
.badge-card a { text-decoration: none; color: var(--text); }
.badge-card a:hover { color: var(--accent); }
.entry-list { list-style: none; padding: 0; }
.entry-list li { padding: 12px 0; border-bottom: 1px solid var(--border); display: flex; gap: 12px; align-items: baseline; }
.entry-list li .day-nr { font-family: var(--font-sans); font-size: 14px; color: var(--accent); min-width: 60px; }
.entry-list li a { text-decoration: none; color: var(--text); }
.entry-list li a:hover { text-decoration: underline; }
</style>
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/kalender">365 Tage</a><a href="/ai-noon">AI Noon</a><a href="/admin">Admin</a></nav>
    </div>
</header>
<main class="container" style="padding:40px 24px;max-width:800px">
    <p style="font-family:var(--font-sans);font-size:13px;color:#8b4513;text-transform:uppercase;letter-spacing:1px">CompuVerse — <?= $today_label ?></p>
    
    <h1>AI Noon — Naive & Curious: AI Edition</h1>
    <p style="color:#666;margin:8px 0 24px;font-size:18px">365 days. Every noon. From power user to senior AI consultant.</p>
    
    <!-- Überschrift: Wie es begann -->
    <div style="background:#faf6ef;border:1px solid #e8d5b0;padding:20px;border-radius:4px;margin-bottom:24px">
        <details>
            <summary style="cursor:pointer;font-weight:bold">📖 How it all began</summary>
            <div style="margin-top:12px;font-size:15px;line-height:1.6">
                <p>Am 22. Juni 2026, auf der FAZ AI Conference in Frankfurt, fragte ich eine KI, wie gut ich eigentlich bin. Die Antwort war ehrlich. Prompt Engineering: weit über Durchschnitt. Vibe Coding: beeindruckend für einen Nicht-Programmierer. Aber technische Tiefe fehlte.</p>
                <p>Also: 365 Tage. Jeden Mittag. Von Power User zu Senior AI Consultant. Als Soziologe, der die Brücke zwischen Tech und Gesellschaft baut.</p>
                <p><a href="https://www.faz-konferenzen.de/kuenstliche-intelligenz/" target="_blank">🔗 FAZ AI Conference 2026</a></p>
            </div>
        </details>
    </div>
    
    <!-- Fortschritt -->
    <div class="progress-bar" style="height:6px;background:var(--border);border-radius:3px;margin:16px 0;overflow:hidden">
        <div class="progress-bar-fill" style="height:100%;background:#8b4513;width:<?= min(100, $total_published / 365 * 100) ?>%"></div>
    </div>
    <p style="font-family:var(--font-sans);font-size:14px;color:#666;margin-bottom:24px">
        <?= $total_published ?> / 365
        · <a href="/ai-noon/bautafel" style="color:var(--accent)">🏗️ Bautafel</a>
    </p>
    
    <!-- Badges -->
    <?php if (!empty($latest)): ?>
    <div class="badge-grid">
        <?php foreach ($latest as $d): 
            $doy = (int)$d['day_number'];
            // Labels für besondere Tage
            $label = '';
            if ($doy === 1) $label = '🏅 Kickoff';
            elseif ($doy === 10) $label = '🏅 Double digits';
            elseif ($doy === 7) $label = '🏅 First week complete';
            else $label = '🏅 ' . htmlspecialchars(explode(':', $d['title_de'] ?? $d['title_en'] ?? '')[0]);
        ?>
        <div class="badge-card">
            <a href="/ai-noon/tag/<?= $doy ?>">
                <strong><?= $label ?></strong>
                <br><span style="font-size:12px;color:#999">Tag <?= $doy ?></span>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <!-- View Toggle -->
    <div style="margin:24px 0">
        <?php if ($is_list): ?>
            <a href="/ai-noon" style="color:#999">🗂️ Aktuell</a>
            <span style="color:var(--accent);font-weight:bold;margin-left:8px">📋 Alle Einträge</span>
        <?php else: ?>
            <span style="color:var(--accent);font-weight:bold">🗂️ Aktuell</span>
            <a href="/ai-noon/alle" style="margin-left:8px;color:#999">📋 Alle Einträge</a>
        <?php endif; ?>
    </div>
    
    <?php if ($is_list): ?>
        <!-- Alle Einträge als Liste -->
        <h2>Alle <?= $total_published ?> Einträge</h2>
        <ul class="entry-list">
        <?php foreach ($all_days as $d): ?>
            <li>
                <span class="day-nr">Tag <?= $d['day_number'] ?></span>
                <a href="/ai-noon/tag/<?= $d['day_number'] ?>"><?= htmlspecialchars($d['title_de']) ?></a>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <!-- Aktuell + letzte Einträge -->
        <?php if (!empty($latest)): 
            $current = $latest[0];
        ?>
        <div style="background:white;border:1px solid var(--border);padding:24px;border-radius:4px;margin-bottom:24px">
            <p style="font-family:var(--font-sans);font-size:12px;color:#8b4513;text-transform:uppercase;letter-spacing:1px">
                Tag <?= $current['day_number'] ?>/365
            </p>
            <h3 style="margin:8px 0 12px">
                <a href="/ai-noon/tag/<?= $current['day_number'] ?>" style="text-decoration:none;color:var(--text)">
                    <?= htmlspecialchars($current['title_de']) ?>
                </a>
            </h3>
            <?php if ($current['tags']): ?>
                <p style="font-family:var(--font-sans);font-size:13px;color:#999">
                    <?= htmlspecialchars($current['tags']) ?>
                </p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <p style="text-align:center"><a href="/ai-noon/alle">→ Alle <?= $total_published ?> Einträge anzeigen</a></p>
    <?php endif; ?>
</main>
<footer class="site-footer"><p>CompuVerse · SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
<?php
