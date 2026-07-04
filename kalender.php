<?php
/**
 * SocioloVerse — 365-Tage-Soziologie-Kalender (Design 2026)
 * /kalender              → Aktueller Monat
 * /kalender/2026-07      → Monatsansicht
 * /kalender/tag/12       → Einzelner Tag
 */

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

require_once __DIR__ . '/lib/render-article.php';

// ================================================================
// Einzeltag: /kalender/tag/12
// ================================================================
if (preg_match('#^/kalender/tag/(\d+)$#', $path, $m)) {
    $day_nr = (int)$m[1];
    
    $stmt = $db->prepare("SELECT * FROM articles 
                           WHERE series IN ('365-tage', 'ai-noon') 
                           AND day_number = ? 
                           AND status IN ('published_de', 'published_both')
                           LIMIT 1");
    $stmt->bind_param('i', $day_nr);
    $stmt->execute();
    $article = $stmt->get_result()->fetch_assoc();
    
    $project_start = new DateTime('2026-07-01');
    $article_date = (clone $project_start)->modify('+' . ($day_nr - 1) . ' days');
    $date_formatted = $article_date->format('d.m.Y');
    $prev_day = max(1, $day_nr - 1);
    $next_day = min(365, $day_nr + 1);
    
    $page_title = 'Tag ' . $day_nr . '/365 — 365 Tage Soziologie — SocioloVerse.AI';
    require_once __DIR__ . '/lib/header.php';
    ?>
    
    <div class="article-detail">
        <div class="series-badge">365 Tage Soziologie · Tag <?= $day_nr ?>/365 · <?= $date_formatted ?></div>
        
        <?php if ($article): 
            $toc = build_toc($article['content_de']);
            $html_content = render_article($article['content_de']);
        ?>
            <h1><?= htmlspecialchars($article['title_de']) ?></h1>
            
            <?php if (!empty($toc)): ?>
                <?= render_toc($toc) ?>
            <?php endif; ?>
            
            <div class="article-content">
                <?= $html_content ?>
            </div>
            
            <?php if ($article['status'] === 'published_both' && $article['title_en']): ?>
                <hr>
                <p class="text-muted" style="font-size:14px"><a href="/kalender/tag/<?= $day_nr ?>?lang=en">🇬🇧 Read in English</a></p>
            <?php endif; ?>
        <?php else: ?>
            <h1>Tag <?= $day_nr ?>/365</h1>
            <div class="content-narrow text-center">
                <p style="font-size:48px;margin-bottom:16px">📅</p>
                <p class="text-muted">Dieser Beitrag erscheint am <?= $date_formatted ?>.</p>
            </div>
        <?php endif; ?>
        
        <div class="article-nav">
            <?php if ($prev_day < $day_nr): ?>
                <a href="/kalender/tag/<?= $prev_day ?>">← Tag <?= $prev_day ?></a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>
            <a href="/kalender">📅 Zum Kalender</a>
            <?php if ($next_day > $day_nr): ?>
                <a href="/kalender/tag/<?= $next_day ?>">Tag <?= $next_day ?> →</a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>
        </div>
    </div>
    
    <?php
    require_once __DIR__ . '/lib/footer.php';
    exit;
}

// ================================================================
// Monatsansicht
// ================================================================
if (preg_match('#^/kalender/(\d{4})-(\d{2})$#', $path, $m)) {
    $year = (int)$m[1]; $month = (int)$m[2];
} else {
    $year = (int)date('Y'); $month = (int)date('m');
}

$project_start = new DateTime('2026-07-01');
$project_end   = new DateTime('2027-06-30');
$month_name = strftime('%B %Y', mktime(0, 0, 0, $month, 1, $year));

$articles = $db->query("SELECT day_number, title_de, slug FROM articles 
                        WHERE series IN ('365-tage', 'ai-noon') 
                        AND day_number IS NOT NULL 
                        AND status IN ('published_de', 'published_both')
                        ORDER BY day_number ASC")->fetch_all(MYSQLI_ASSOC);

$day_map = [];
foreach ($articles as $a) { $day_map[(int)$a['day_number']] = $a; }

$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
$first_day_weekday = (int)date('w', mktime(0, 0, 0, $month, 1, $year));
$first_day_weekday = $first_day_weekday === 0 ? 6 : $first_day_weekday - 1;

$total_published = count($articles);
$total_planned = 365;

$prev_month = $month == 1 ? 12 : $month - 1;
$prev_year = $month == 1 ? $year - 1 : $year;
$next_month = $month == 12 ? 1 : $month + 1;
$next_year = $month == 12 ? $year + 1 : $year;

$month_themes = [
    '2026-07' => ['title' => 'Soziologisch sehen lernen', 'subtitle' => 'Einführung in Blick, Begriff und Irritation'],
    '2026-08' => ['title' => 'Strukturen erkennen', 'subtitle' => 'Wie Gesellschaft unsichtbar wirkt'],
    '2026-09' => ['title' => 'Ungleichheit verstehen', 'subtitle' => 'Klassen, Schichten, Milieus'],
    '2026-10' => ['title' => 'Kultur und Alltag', 'subtitle' => 'Was uns selbstverständlich geworden ist'],
    '2026-11' => ['title' => 'Institutionen und Organisationen', 'subtitle' => 'Wie Regeln Wirklichkeit schaffen'],
    '2026-12' => ['title' => 'Wissen und Wissenschaft', 'subtitle' => 'Wer bestimmt, was gilt?'],
    '2027-01' => ['title' => 'Wandel und Konflikt', 'subtitle' => 'Bewegung, Bruch, Transformation'],
    '2027-02' => ['title' => 'Globalisierung und Postkolonialität', 'subtitle' => 'Die Welt im Blick'],
    '2027-03' => ['title' => 'Technik und Digitalisierung', 'subtitle' => 'Gesellschaft im Code'],
    '2027-04' => ['title' => 'Körper, Geschlecht, Identität', 'subtitle' => 'Soziale Konstruktionen im Fokus'],
    '2027-05' => ['title' => 'Öffentlichkeit und Demokratie', 'subtitle' => 'Sprechen, Hören, Entscheiden'],
    '2027-06' => ['title' => 'Rückblick und Ausblick', 'subtitle' => 'Was bleibt? Was kommt?'],
];
$key = "$year-$month";
$theme = $month_themes[$key] ?? ['title' => '', 'subtitle' => ''];

$page_title = '365 Tage Soziologie — ' . $month_name . ' — SocioloVerse.AI';
require_once __DIR__ . '/lib/header.php';
?>

<div class="calendar-page">
    <div class="series-badge">365 Tage Soziologie</div>
    <h1 style="font-family:var(--font-display);font-size:clamp(28px,4vw,36px);font-weight:700;margin-bottom:12px">Ein Jahr. Zwölf Themen. 365 Texte.</h1>
    <p class="text-muted" style="margin-bottom:24px">Vom 1. Juli 2026 bis 30. Juni 2027 erscheint täglich ein soziologischer Kurzbeitrag – jeder mit eingebauter Gegenstimme.</p>
    
    <div class="progress-bar">
        <div class="progress-bar-fill" style="width: <?= min(100, $total_published / $total_planned * 100) ?>%"></div>
    </div>
    <p class="calendar-stats">
        <strong><?= $total_published ?></strong> von <?= $total_planned ?> Tagen veröffentlicht (<?= round($total_published / $total_planned * 100) ?>%)
        · <strong><?= $total_planned - $total_published ?></strong> geplant
    </p>
    
    <div class="view-toggle">
        <a href="/kalender" class="active">📅 Monat</a>
        <a href="/kalender/liste">📋 Liste</a>
    </div>
    
    <?php if ($theme['title']): ?>
    <div class="month-theme">
        <strong>Monatsthema: <?= htmlspecialchars($theme['title']) ?></strong>
        <div class="theme-sub"><?= htmlspecialchars($theme['subtitle']) ?></div>
    </div>
    <?php endif; ?>
    
    <div class="calendar-header-bar">
        <div class="calendar-nav">
            <?php if ("$prev_year-$prev_month" >= '2026-07'): ?>
            <a href="/kalender/<?= $prev_year ?>-<?= sprintf('%02d', $prev_month) ?>">← <?= strftime('%B', mktime(0,0,0,$prev_month,1,$prev_year)) ?></a>
            <?php endif; ?>
        </div>
        <h2 style="font-family:var(--font-display);font-size:20px;font-weight:600"><?= $month_name ?></h2>
        <div class="calendar-nav">
            <?php if ("$next_year-$next_month" <= '2027-06'): ?>
            <a href="/kalender/<?= $next_year ?>-<?= sprintf('%02d', $next_month) ?>"><?= strftime('%B', mktime(0,0,0,$next_month,1,$next_year)) ?> →</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="calendar-weekdays">
        <div>Mo</div><div>Di</div><div>Mi</div><div>Do</div><div>Fr</div><div>Sa</div><div>So</div>
    </div>
    
    <div class="calendar-grid">
        <?php for ($i = 0; $i < $first_day_weekday; $i++): ?>
            <div class="calendar-day empty"></div>
        <?php endfor; ?>
        
        <?php for ($day = 1; $day <= $days_in_month; $day++): 
            $current = new DateTime("$year-$month-$day");
            if ($current < $project_start || $current > $project_end) {
                echo '<div class="calendar-day empty"></div>';
                continue;
            }
            $project_day = $project_start->diff($current)->days + 1;
            $has_article = isset($day_map[$project_day]);
            $cls = $has_article ? 'published' : '';
        ?>
            <div class="calendar-day <?= $cls ?>">
                <div class="day-nr"><?= $day ?>.</div>
                <div class="day-badge">#<?= $project_day ?></div>
                <?php if ($has_article): ?>
                    <a href="/kalender/tag/<?= $project_day ?>">
                        <div class="day-title"><?= htmlspecialchars($day_map[$project_day]['title_de']) ?></div>
                    </a>
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>
    
    <p class="calendar-legend">
        <span>🟢 Online</span>
        <span>⬜ Geplant</span>
    </p>
</div>

<?php require_once __DIR__ . '/lib/footer.php'; ?>
