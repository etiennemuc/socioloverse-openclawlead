<?php
/**
 * SocioloVerse — Mein Bereich (User-Dashboard)
 */
require_once __DIR__ . '/../lib/auth.php';

$user = socio_current_user($db);
require_login($user);

$page_title = 'Mein Bereich — SocioloVerse.AI';
require_once __DIR__ . '/../lib/header.php';

// User-Statistiken laden
$stmt = $db->prepare("SELECT COUNT(*) AS count FROM saved_thoughts WHERE user_id = ?");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$thoughts_count = $stmt->get_result()->fetch_assoc()['count'];

$stmt = $db->prepare("SELECT COUNT(DISTINCT session_id) AS count FROM sociologica_chats WHERE user_id = ?");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$chats_count = $stmt->get_result()->fetch_assoc()['count'];

// Letzte Gedanken laden
$stmt = $db->prepare("SELECT id, title, type, created_at FROM saved_thoughts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$recent_thoughts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<div class="content-medium">
    <h1 style="font-family:var(--font-display);font-size:32px;font-weight:700;margin-bottom:4px">👋 Hallo, <?= htmlspecialchars($user['display_name']) ?></h1>
    <p class="text-muted mb-32">
        <?= htmlspecialchars($user['email']) ?> 
        · <?= $user['role'] === 'admin' ? '🔑 Admin' : '👤 Mitglied' ?>
        · seit <?= date('d.m.Y', strtotime($user['created_at'])) ?>
        · <a href="#" onclick="logout();return false" style="color:var(--fg-muted)">Abmelden</a>
    </p>
    
    <!-- Dashboard-Kacheln -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:40px">
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center">
            <div style="font-size:32px;font-weight:700;color:var(--primary)"><?= (int)$thoughts_count ?></div>
            <div style="font-size:14px;color:var(--fg-muted)">Gespeicherte Gedanken</div>
        </div>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center">
            <div style="font-size:32px;font-weight:700;color:var(--accent)"><?= (int)$chats_count ?></div>
            <div style="font-size:14px;color:var(--fg-muted)">Dialoge mit Sociologica</div>
        </div>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center">
            <div style="font-size:32px;font-weight:700;color:var(--fg-muted)">0</div>
            <div style="font-size:14px;color:var(--fg-muted)">Prompt-Reflexionen</div>
        </div>
    </div>
    
    <!-- Letzte Gedanken -->
    <h2 style="font-family:var(--font-display);font-size:22px;font-weight:600;margin-bottom:16px">📝 Meine Gedanken</h2>
    
    <?php if (empty($recent_thoughts)): ?>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:32px;text-align:center">
            <p class="text-muted">Noch keine Gedanken gespeichert.</p>
            <p class="text-muted mt-8" style="font-size:14px">Sobald du mit Sociologica dialogierst, landen deine Gedanken hier.</p>
        </div>
    <?php else: ?>
        <div class="recent-list">
            <?php foreach ($recent_thoughts as $t): ?>
            <div class="recent-item">
                <span class="recent-badge"><?= htmlspecialchars($t['type']) ?></span>
                <span class="recent-title"><?= htmlspecialchars($t['title'] ?? 'Unbenannt') ?></span>
                <span class="recent-date"><?= date('d.m.Y', strtotime($t['created_at'])) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Schnellzugriff -->
    <div style="margin-top:40px">
        <h2 style="font-family:var(--font-display);font-size:22px;font-weight:600;margin-bottom:16px">⚡ Schnellzugriff</h2>
        <div style="display:flex;flex-wrap:wrap;gap:12px">
            <a href="/kalender" style="padding:12px 24px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);font-size:14px;color:var(--fg);text-decoration:none;transition:all 0.2s">
                📅 365-Tage-Kalender
            </a>
            <a href="/ai-noon" style="padding:12px 24px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);font-size:14px;color:var(--fg);text-decoration:none;transition:all 0.2s">
                🤖 AI Noon
            </a>
            <a href="/dialog" style="padding:12px 24px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);font-size:14px;color:var(--fg);text-decoration:none;transition:all 0.2s">
                💬 Dialog mit Sociologica
            </a>
        </div>
    </div>
</div>

<script>
async function logout() {
    await fetch('/api/logout', {method: 'POST'});
    localStorage.removeItem('socioloverse_token');
    window.location.href = '/';
}
</script>

<?php require_once __DIR__ . '/../lib/footer.php'; ?>
