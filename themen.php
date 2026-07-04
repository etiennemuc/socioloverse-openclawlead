<?php
/**
 * SocioloVerse — 365-Tage-Kalender (Monatsansicht)
 * 
 * Zeigt den 365-Tage-Soziologie-Kalender als Monatsraster.
 * Start: 01.07.2026 → Tag 1 = 01.07.2026, Tag 365 = 30.06.2027
 */

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Monat aus URL oder aktuellen Monat
if (preg_match('#^/themen/(\d{4})-(\d{2})$#', $path, $m)) {
    $year = (int)$m[1];
    $month = (int)$m[2];
} else {
    $year = (int)date('Y');
    $month = (int)date('m');
}

$project_start = new DateTime('2026-07-01'); // Start des 365-Tage-Projekts
$month_name = strftime('%B %Y', mktime(0, 0, 0, $month, 1, $year));

// Alle veröffentlichten AI-Noon-Tage laden
$month_articles = $db->query("SELECT day_number, title_de, slug, status FROM articles 
                               WHERE series='ai-noon' 
                               AND day_number IS NOT NULL 
                               AND status IN ('published_de', 'published_both')
                               ORDER BY day_number ASC")->fetch_all(MYSQLI_ASSOC);

// In Map umwandeln: day_number => article
$day_map = [];
foreach ($month_articles as $a) {
    $day_map[(int)$a['day_number']] = $a;
}

// Monats-Tage berechnen
$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
$first_day_weekday = (int)date('w', mktime(0, 0, 0, $month, 1, $year)); // 0=Sun
$first_day_weekday = $first_day_weekday === 0 ? 6 : $first_day_weekday - 1; // 0=Mon

// Gesamt-Zähler
$total_published = count($month_articles);
$total_planned = 365;

// Navigation und Monats-Fortschritt
$prev_month = $month == 1 ? 12 : $month - 1;
$prev_year = $month == 1 ? $year - 1 : $year;
$next_month = $month == 12 ? 1 : $month + 1;
$next_year = $month == 12 ? $year + 1 : $year;

// Helper: Welcher Tag im Projekt ist ein bestimmtes Datum?
function project_day_number(int $y, int $m, int $d): ?int {
    global $project_start;
    $date = new DateTime("$y-$m-$d");
    if ($date < $project_start) return null;
    $diff = $project_start->diff($date);
    return $diff->days + 1; // Tag 1 = 01.07.2026
}
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>365 Tage Soziologie — <?= $month_name ?> — SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>
.calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
.calendar-nav a { color: var(--accent); text-decoration: none; font-family: var(--font-sans); font-size: 14px; }
.calendar-nav a:hover { text-decoration: underline; }
.calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
.calendar-day { 
    background: white; border: 1px solid var(--border); border-radius: 4px; 
    min-height: 80px; padding: 6px; position: relative;
}
.calendar-day .day-nr { font-family: var(--font-sans); font-size: 12px; color: #999; }
.calendar-day.published { border-color: var(--accent); background: var(--accent-light); }
.calendar-day.empty { background: transparent; border-color: transparent; }
.calendar-day a { text-decoration: none; color: var(--text); }
.calendar-day a:hover { text-decoration: underline; }
.calendar-day .day-title { font-size: 12px; line-height: 1.3; margin-top: 4px; }
.progress-bar { height: 6px; background: var(--border); border-radius: 3px; margin: 16px 0; overflow: hidden; }
.progress-bar-fill { height: 100%; background: var(--accent); border-radius: 3px; }
</style>
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/themen">365 Tage</a><a href="/admin">Admin</a></nav>
    </div>
</header>
<main class="container" style="padding:40px 24px;max-width:800px">
    <p style="font-family:var(--font-sans);font-size:13px;color:var(--accent);text-transform:uppercase;letter-spacing:1px">365 Tage Soziologie</p>
    <h1>Ein Jahr. Zwölf Themen. 365 Texte.</h1>
    <p style="color:#666;margin:12px 0 8px">Vom 1. Juli 2026 bis 30. Juni 2027 erscheint täglich ein Beitrag – jeder mit eingebauter Gegenstimme.</p>
    
    <div class="progress-bar">
        <div class="progress-bar-fill" style="width: <?= min(100, $total_published / $total_planned * 100) ?>%"></div>
    </div>
    <p style="font-family:var(--font-sans);font-size:14px;color:#666;margin-bottom:24px">
        <strong><?= $total_published ?></strong> von <?= $total_planned ?> Tagen veröffentlicht (<?= round($total_published / $total_planned * 100) ?>%)
    </p>
    
    <div class="calendar-header">
        <div class="calendar-nav">
            <a href="/themen/<?= $prev_year ?>-<?= sprintf('%02d', $prev_month) ?>">← Vorheriger Monat</a>
        </div>
        <h2 style="font-size:20px;font-weight:normal"><?= $month_name ?></h2>
        <div class="calendar-nav">
            <?php if ($year < 2027 || $month < 6): ?>
            <a href="/themen/<?= $next_year ?>-<?= sprintf('%02d', $next_month) ?>">Nächster Monat →</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;margin-bottom:8px;font-family:var(--font-sans);font-size:11px;color:#999;text-transform:uppercase;text-align:center">
        <div>Mo</div><div>Di</div><div>Mi</div><div>Do</div><div>Fr</div><div>Sa</div><div>So</div>
    </div>
    
    <div class="calendar-grid">
        <?php for ($i = 0; $i < $first_day_weekday; $i++): ?>
            <div class="calendar-day empty"></div>
        <?php endfor; ?>
        
        <?php for ($day = 1; $day <= $days_in_month; $day++): 
            $project_day = project_day_number($year, $month, $day);
            $has_article = $project_day && isset($day_map[$project_day]);
            $cls = $has_article ? 'published' : '';
        ?>
            <div class="calendar-day <?= $cls ?>">
                <div class="day-nr"><?= $day ?>.</div>
                <?php if ($project_day): ?>
                    <div style="font-family:var(--font-sans);font-size:10px;color:#ccc">#<?= $project_day ?></div>
                <?php endif; ?>
                <?php if ($has_article): ?>
                    <a href="/artikel/<?= htmlspecialchars($day_map[$project_day]['slug']) ?>">
                        <div class="day-title"><?= htmlspecialchars($day_map[$project_day]['title_de']) ?></div>
                    </a>
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>
    
    <p style="margin-top:48px"><a href="/">← Zurück zur Startseite</a></p>
</main>
<footer class="site-footer"><p>SocioloVerse.AI — <a href="/projekte">Projekte</a> · <a href="/werkstatt">Werkstatt</a> · <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
