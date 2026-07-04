<?php
/**
 * SocioloVerse — Öffentliche Bautafel / Werkstatt
 * 
 * Zeigt den Entwicklungslog als Chronik.
 */

$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$entries = $db->query("SELECT * FROM bautafel ORDER BY created_at DESC LIMIT 30");
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Werkstatt — SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>
.bau-list { list-style:none; padding:0; margin:0; }
.bau-item { position:relative; padding:16px 0 16px 32px; border-left:2px solid var(--border); margin-left:12px; }
.bau-item::before { content:''; position:absolute; left:-7px; top:20px; width:12px; height:12px; border-radius:50%; background:var(--accent); }
.bau-item .date { font-family:var(--font-sans); font-size:12px; color:#999; margin-bottom:4px; }
.bau-item .type { display:inline-block; font-size:11px; font-family:var(--font-sans); padding:1px 6px; border-radius:3px; margin-right:8px; }
.bau-item .type.feature { background:#d4edda; color:#2e7d32; }
.bau-item .type.fix { background:#fff3cd; color:#856404; }
.bau-item .type.plan { background:#cce5ff; color:#004085; }
.bau-item .type.note { background:#f5f5f5; color:#666; }
.bau-item .text { font-size:15px; line-height:1.5; color:#444; }
</style>
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/verstehen">Verstehen</a><a href="/kalender">365 Tage</a><a href="/projekte">Projekte</a><a href="/werkstatt" class="active">Werkstatt</a></nav>
    </div>
</header>
<main class="container" style="padding:40px 24px;max-width:700px">
    <p style="font-family:var(--font-sans);font-size:13px;color:var(--accent);text-transform:uppercase;letter-spacing:1px">Werkstatt · Development Log</p>
    <h1>🪧 Bautafel</h1>
    <p style="color:#666;margin:8px 0 24px">Was wurde gebaut? Was ist kaputt? Was kommt als nächstes? Die Werkstatt ist das offene Logbuch der Entwicklung.</p>
    
    <?php if ($entries->num_rows === 0): ?>
        <div style="padding:40px;text-align:center;color:#999">
            <p style="font-size:48px;margin-bottom:16px">🪧</p>
            <p>Noch keine Einträge. Die Bautafel füllt sich mit der Entwicklung.</p>
        </div>
    <?php else: ?>
        <ul class="bau-list">
        <?php while ($e = $entries->fetch_assoc()): ?>
            <li class="bau-item">
                <div class="date"><?= date('d.m.Y H:i', strtotime($e['created_at'])) ?></div>
                <div>
                    <span class="type <?= $e['type'] ?>"><?= htmlspecialchars($e['type']) ?></span>
                </div>
                <div class="text"><?= nl2br(htmlspecialchars($e['entry'])) ?></div>
            </li>
        <?php endwhile; ?>
        </ul>
    <?php endif; ?>
    
    <p style="margin-top:32px"><a href="/projekte">← Alle Projekte</a></p>
</main>
<footer class="site-footer"><p>SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a> · <a href="/projekte">Projekte</a> · <a href="/werkstatt">Werkstatt</a></p></footer>
</body></html>
