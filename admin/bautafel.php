<?php
/**
 * SocioloVerse — Bautafel (Development-Log)
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entry'])) {
    $stmt = $db->prepare("INSERT INTO bautafel (date, entry, type) VALUES (CURDATE(), ?, ?)");
    $stmt->bind_param('ss', $_POST['entry'], $_POST['type']);
    $stmt->execute();
    header('Location: /admin/bautafel');
    exit;
}

$entries = $db->query("SELECT * FROM bautafel ORDER BY created_at DESC LIMIT 50");
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>Bautafel — SocioloVerse Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>📊 SocioloVerse</h2>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/articles">Artikel</a>
        <a href="/admin/article-new">+ Neuer Artikel</a>
        <a href="/admin/ai-noon">AI Noon</a>
        <a href="/admin/bautafel" class="active">Bautafel</a>
        <a href="/admin/logout" style="margin-top:32px;color:#666">← Abmelden</a>
    </aside>
    <main class="admin-content">
        <h1>🪧 Bautafel</h1>
        <p style="color:#666;margin-bottom:24px">Was wurde gebaut? Was ist kaputt? Was kommt als nächstes?</p>
        
        <form method="post" style="max-width:600px;margin-bottom:40px">
            <label>Neuer Eintrag</label>
            <textarea name="entry" style="min-height:100px" required></textarea>
            <div style="display:flex;gap:12px;align-items:center">
                <label style="margin:0">Typ:</label>
                <select name="type" style="width:auto;margin:0">
                    <option value="built">🟢 Gebaut</option>
                    <option value="bug">🔴 Bug</option>
                    <option value="next">🔵 Nächster Schritt</option>
                    <option value="note">🟡 Notiz</option>
                </select>
                <button type="submit">Eintragen</button>
            </div>
        </form>
        
        <h2>Verlauf</h2>
        <?php while ($e = $entries->fetch_assoc()): ?>
        <div style="background:white;border:1px solid var(--border);padding:16px;border-radius:4px;margin-bottom:8px">
            <div style="display:flex;justify-content:space-between;font-size:13px;color:#999;margin-bottom:8px;font-family:var(--font-sans)">
                <span>
                    <?= match($e['type']) { 'built' => '🟢', 'bug' => '🔴', 'next' => '🔵', 'note' => '🟡' } ?>
                    <?= date('d.m.Y', strtotime($e['date'])) ?>
                </span>
                <span><?= $e['type'] ?></span>
            </div>
            <p style="font-size:15px"><?= nl2br(htmlspecialchars($e['entry'])) ?></p>
        </div>
        <?php endwhile; ?>
    </main>
</div>
</body></html>
