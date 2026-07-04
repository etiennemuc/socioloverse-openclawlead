<?php
/**
 * SocioloVerse — Projekte-Seite
 * 
 * Alle Projekte, Magazine, Serien auf einen Blick.
 */

$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$categories = $db->query("SELECT DISTINCT category FROM projects ORDER BY category");
$all_projects = $db->query("SELECT * FROM projects ORDER BY sort_order ASC");
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Projekte — SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>
.proj-header { text-align:center; padding:40px 0; }
.proj-header h1 { font-size:36px; margin-bottom:8px; }
.proj-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:20px; margin:32px 0; }
.proj-card { background:white; border:1px solid var(--border); border-radius:4px; padding:24px; }
.proj-card:hover { box-shadow:0 2px 12px rgba(0,0,0,0.06); }
.proj-card .category { font-family:var(--font-sans); font-size:11px; text-transform:uppercase; letter-spacing:1px; color:var(--accent); margin-bottom:8px; }
.proj-card h2 { font-size:20px; margin-bottom:4px; }
.proj-card h2 a { color:var(--text); text-decoration:none; }
.proj-card h2 a:hover { color:var(--accent); }
.proj-card .subtitle { font-size:14px; color:#666; margin-bottom:8px; }
.proj-card p { font-size:15px; color:#444; line-height:1.5; }
.proj-card .status { 
    display:inline-block; font-size:11px; font-family:var(--font-sans); padding:2px 8px; 
    border-radius:10px; margin-top:12px; 
}
.proj-card .status.active { background:#e8f5e9; color:#2e7d32; }
.proj-card .status.planned { background:#fff3e0; color:#e65100; }
.proj-card .status.archived { background:#f5f5f5; color:#999; }
</style>
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/verstehen">Verstehen</a><a href="/kalender">365 Tage</a><a href="/projekte" class="active">Projekte</a></nav>
    </div>
</header>
<main>
    <div class="container" style="max-width:800px">
        <div class="proj-header">
            <h1>Projekte &amp; Werkstatt</h1>
            <p style="color:#666;font-size:17px">Was gerade passiert, was geplant ist, woran gebaut wird.</p>
        </div>
        
        <?php 
        $current_cat = '';
        $first = true;
        ?>
        
        <?php while ($p = $all_projects->fetch_assoc()): ?>
            <?php if ($p['category'] !== $current_cat): 
                $current_cat = $p['category']; 
                if (!$first) echo '</div>'; 
                $first = false;
            ?>
                <h2 style="font-size:22px;margin:32px 0 16px;padding-bottom:8px;border-bottom:2px solid var(--accent);display:inline-block">
                    <?= htmlspecialchars($current_cat) ?>
                </h2>
                <div class="proj-grid">
            <?php endif; ?>
            
            <div class="proj-card">
                <div class="category"><?= htmlspecialchars($p['category']) ?></div>
                <h2>
                    <?php if ($p['url']): ?>
                        <a href="<?= htmlspecialchars($p['url']) ?>" target="_blank"><?= htmlspecialchars($p['title']) ?></a>
                    <?php else: ?>
                        <?= htmlspecialchars($p['title']) ?>
                    <?php endif; ?>
                </h2>
                <?php if ($p['subtitle']): ?>
                    <div class="subtitle"><?= htmlspecialchars($p['subtitle']) ?></div>
                <?php endif; ?>
                <p><?= htmlspecialchars($p['description']) ?></p>
                <div class="status <?= $p['status'] ?>">
                    <?= match($p['status']) {
                        'active' => '✅ Aktiv',
                        'planned' => '🔮 Geplant',
                        'archived' => '📦 Archiviert',
                        default => $p['status']
                    } ?>
                </div>
            </div>
        <?php endwhile; ?>
        <?php if (!$first) echo '</div>'; ?>
        
        <div style="text-align:center;padding:32px 0;color:#999;font-size:14px">
            <p>SocioloVerse.AI · PsycholoVerse.live · Studera · Research Companion · Prompt Peer</p>
        </div>
    </div>
</main>
<footer class="site-footer">
    <p>SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a> · <a href="/projekte">Projekte</a></p>
</footer>
</body></html>
