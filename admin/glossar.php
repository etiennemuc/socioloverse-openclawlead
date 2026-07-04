<?php
/**
 * SocioloVerse — Glossar-Verwaltung (Admin)
 */
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Neuen Begriff speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $id = (int)($_POST['id'] ?? 0);
    $term_de = $_POST['term_de'];
    $term_en = $_POST['term_en'] ?? '';
    $definition_de = $_POST['definition_de'];
    $definition_en = $_POST['definition_en'] ?? '';
    $category = $_POST['category'] ?? '';
    $tags = $_POST['tags'] ?? '';
    $status = $_POST['status'] ?? 'published';
    
    if ($id > 0) {
        $stmt = $db->prepare("UPDATE glossary_terms SET term_de=?, term_en=?, definition_de=?, definition_en=?, category=?, tags=?, status=? WHERE id=?");
        $stmt->bind_param('sssssssi', $term_de, $term_en, $definition_de, $definition_en, $category, $tags, $status, $id);
    } else {
        $stmt = $db->prepare("INSERT INTO glossary_terms (term_de, term_en, definition_de, definition_en, category, tags, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssss', $term_de, $term_en, $definition_de, $definition_en, $category, $tags, $status);
    }
    $stmt->execute();
    header('Location: /admin/glossar?saved=1');
    exit;
}

// Löschen
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->query("DELETE FROM glossary_terms WHERE id=$id");
    header('Location: /admin/glossar');
    exit;
}

// Begriff zum Bearbeiten
$edit_term = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM glossary_terms WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit_term = $stmt->get_result()->fetch_assoc();
}

$terms = $db->query("SELECT * FROM glossary_terms ORDER BY category, sort_order, term_de");
$categories = $db->query("SELECT DISTINCT category FROM glossary_terms ORDER BY category");
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>Glossar — SocioloVerse Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>📊 SocioloVerse</h2>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/articles">Artikel</a>
        <a href="/admin/article-new">+ Neuer Artikel</a>
        <a href="/admin/ai-noon">AI Noon</a>
        <a href="/admin/glossar" class="active">📖 Glossar</a>
        <a href="/admin/translations">🌍 Übersetzungen</a>
<a href="/admin/projekte">📋 Projekte</a>
        <a href="/admin/bautafel">Bautafel</a>
        <a href="/admin/logout" style="margin-top:32px;color:#666">← Abmelden</a>
    </aside>
    <main class="admin-content">
        <?php if (isset($_GET['saved'])): ?>
        <div style="background:#d4edda;padding:12px;border-radius:4px;margin-bottom:16px">✅ Begriff gespeichert.</div>
        <?php endif; ?>
        
        <h1>📖 Glossar verwalten</h1>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px">
            <!-- Editor -->
            <div>
                <h2><?= $edit_term ? 'Begriff bearbeiten' : 'Neuen Begriff anlegen' ?></h2>
                <form method="post">
                    <?php if ($edit_term): ?>
                        <input type="hidden" name="id" value="<?= $edit_term['id'] ?>">
                    <?php endif; ?>
                    
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                        <div>
                            <label>Begriff (DE)</label>
                            <input name="term_de" value="<?= htmlspecialchars($edit_term['term_de'] ?? '') ?>" required>
                        </div>
                        <div>
                            <label>Begriff (EN)</label>
                            <input name="term_en" value="<?= htmlspecialchars($edit_term['term_en'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                        <div>
                            <label>Kategorie</label>
                            <select name="category">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat['category']) ?>" <?= ($edit_term['category'] ?? '') === $cat['category'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['category']) ?></option>
                                <?php endforeach; ?>
                                <option value="neu" <?= $edit_term && !in_array($edit_term['category'] ?? '', array_column($categories->fetch_all(MYSQLI_ASSOC), 'category')) ? 'selected' : '' ?>>+ Neue Kategorie</option>
                            </select>
                        </div>
                        <div>
                            <label>Status</label>
                            <select name="status">
                                <option value="published" <?= ($edit_term['status'] ?? '') === 'published' ? 'selected' : '' ?>>Veröffentlicht</option>
                                <option value="draft" <?= ($edit_term['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Entwurf</option>
                            </select>
                        </div>
                    </div>
                    
                    <label>Definition (DE)</label>
                    <textarea name="definition_de" style="min-height:120px" required><?= htmlspecialchars($edit_term['definition_de'] ?? '') ?></textarea>
                    
                    <label>Definition (EN)</label>
                    <textarea name="definition_en" style="min-height:80px"><?= htmlspecialchars($edit_term['definition_en'] ?? '') ?></textarea>
                    
                    <label>Tags</label>
                    <input name="tags" value="<?= htmlspecialchars($edit_term['tags'] ?? '') ?>">
                    
                    <button type="submit" name="save">💾 Speichern</button>
                    <?php if ($edit_term): ?>
                        <a href="/admin/glossar" style="margin-left:12px;color:#666">Abbrechen</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Alle Begriffe -->
            <div>
                <h2>Alle Begriffe</h2>
                <div style="max-height:600px;overflow-y:auto">
                    <table class="admin-table">
                        <thead><tr><th>Begriff</th><th>Kategorie</th><th></th></tr></thead>
                        <tbody>
                        <?php $current_cat = ''; ?>
                        <?php while ($t = $terms->fetch_assoc()): ?>
                            <?php if ($t['category'] !== $current_cat): 
                                $current_cat = $t['category']; ?>
                                <tr><td colspan="3" style="font-weight:bold;padding-top:16px"><?= htmlspecialchars($current_cat) ?></td></tr>
                            <?php endif; ?>
                            <tr>
                                <td><?= htmlspecialchars($t['term_de']) ?></td>
                                <td><span style="font-size:12px;color:#999"><?= $t['status'] === 'draft' ? '📝' : '✅' ?></span></td>
                                <td>
                                    <a href="/admin/glossar?edit=<?= $t['id'] ?>" style="font-size:13px">Bearbeiten</a>
                                    <a href="/admin/glossar?delete=<?= $t['id'] ?>" onclick="return confirm('Löschen?')" style="font-size:13px;color:#c00;margin-left:8px">Löschen</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
</body></html>
