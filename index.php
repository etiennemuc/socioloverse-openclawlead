<?php
/**
 * SocioloVerse — Startseite (Design 2026)
 * DB kommt aus router.php ($db global)
 */

if (!isset($db) || $db->connect_error) {
    $setup_needed = true;
} else {
    $setup_needed = false;
    $result = $db->query("SELECT id, slug, title_de, blogwelt, published_at, 
                          SUBSTRING(content_de, 1, 200) AS excerpt 
                          FROM articles 
                          WHERE status IN ('published_de', 'published_both') 
                          ORDER BY published_at DESC LIMIT 6");
    $articles = $result->fetch_all(MYSQLI_ASSOC);

    // Kalender-Tage für "Previously on"
    $cal_days = $db->query("SELECT id, slug, title_de, day_number, published_at 
                            FROM articles 
                            WHERE series = '365-tage' AND status IN ('published_de', 'published_both')
                            ORDER BY published_at DESC LIMIT 6");
    $calendar_days = $cal_days->fetch_all(MYSQLI_ASSOC);
}
?>
<?php $page_title = 'SocioloVerse.AI — Understand. Apply. Keep thinking.'; ?>
<?php require_once __DIR__ . '/lib/header.php'; ?>
        <!-- Hero -->
        <section class="hero">
            <div class="container">
                <img src="/assets/img/socioloverse-icon.png" alt="SocioloVerse" class="hero-icon">
                <h1>How society works — in <span>(extra)ordinary</span> places</h1>
                <p class="subtitle">A sociological AI magazine with 'Human in the Loop' — to read, discover, question, discuss, apply, and think further.</p>
                <p class="hero-hint">🔍 Starting July 1, 2026 · Relaunch · 365 Days of Sociology</p>
                
                <div class="blogwelt-nav">
                    <a href="/soziologie-der-ki">🤖 Soziologie der KI</a>
                    <a href="/soziologie-des-fussballs">⚽ Soziologie des Fußballs</a>
                    <a href="/soziologie-der-sucht">🍷 Soziologie der Sucht</a>
                    <a href="/social-friction">⚡ Social Friction</a>
                    <a href="/einfuehrung-soziologie">📖 Einführung Soziologie</a>
                    <a href="/naive-und-neugierig">🔍 Naive &amp; Curious</a>
                    <a href="/grounded-theory">🏗️ Grounded Theory</a>
                </div>
            </div>
        </section>

        <!-- Neueste Artikel -->
        <section class="articles container">
            <h2 class="section-title">
                <div class="badge">Aktuelles</div>
                Neueste Artikel
            </h2>
            
            <?php if ($setup_needed): ?>
            <div class="setup-notice">
                <h3>⚡ Datenbank einrichten</h3>
                <p>Bitte erstelle die Datenbank mit:</p>
                <pre>mysql -u root < data/schema.sql</pre>
                <p>Dann starte den Dev-Server neu.</p>
            </div>
            <?php elseif (empty($articles)): ?>
                <p class="empty-state">Noch keine Artikel veröffentlicht. <a href="/admin">Zum Admin-Panel</a></p>
            <?php else: ?>
                <div class="article-grid">
                <?php foreach ($articles as $a): ?>
                    <article class="article-card">
                        <div class="card-badge"><?= htmlspecialchars($a['blogwelt'] ?? 'Allgemein') ?></div>
                        <h3><a href="/artikel/<?= htmlspecialchars($a['slug']) ?>"><?= htmlspecialchars($a['title_de']) ?></a></h3>
                        <p><?= htmlspecialchars($a['excerpt']) ?>…</p>
                        <time><?= date('d.m.Y', strtotime($a['published_at'])) ?></time>
                    </article>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- From thinking lab into practice -->
        <section class="lab-section container">
            <h2 class="section-title">
                <div class="badge">Anwendung</div>
                What does all this actually do?
            </h2>
            <p class="text-muted mb-32" style="max-width:700px">In SocioloVerse I test AI and agent systems on interesting but harmless, non-personal data. That produces real tools for students — from enrollment to PhD.</p>
            
            <div class="lab-grid">
                <div class="lab-card">
                    <h3>Studera</h3>
                    <p>An AI assistant from freshman to PhD.</p>
                    <a href="https://stud-life-cycle.com/" class="lab-link">Zum Tool →</a>
                </div>
                <div class="lab-card">
                    <h3>PeerAte</h3>
                    <p>An AI assistant that provokes correct, honest, and reflective prompting.</p>
                    <a href="https://myai.socioloverse.ai/" class="lab-link">Zum Tool →</a>
                </div>
                <div class="lab-card">
                    <h3>Forschungsbegleiter:in</h3>
                    <p>For students writing an empirical thesis.</p>
                    <a href="https://research.einbisschensoziologieschadetnie.de/" class="lab-link">Zum Tool →</a>
                </div>
            </div>
        </section>

        <!-- Previously on... -->
        <section class="recent-section container">
            <h2 class="section-title">
                <div class="badge">Archiv</div>
                Previously on …
            </h2>
            <div class="recent-list">
                <?php if (!empty($calendar_days)): ?>
                    <?php foreach ($calendar_days as $d): ?>
                    <a href="/artikel/<?= htmlspecialchars($d['slug']) ?>" class="recent-item">
                        <span class="recent-badge">365 Tage</span>
                        <span class="recent-title"><?= htmlspecialchars($d['title_de']) ?></span>
                        <span class="recent-date"><?= date('d. M Y', strtotime($d['published_at'])) ?></span>
                    </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">Noch keine Kalender-Tage veröffentlicht.</p>
                <?php endif; ?>
            </div>
        </section>
<?php require_once __DIR__ . '/lib/footer.php'; ?>
