<?php
/**
 * SocioloVerse — Snapshot (Entdecken)
 * 
 * Foto hochladen → soziologische Lesart.
 * 
 * /entdecken              → Upload-Formular
 * /entdecken/ergebnis/X   → Analyse-Ergebnis
 */

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ================================================================
// Ergebnis anzeigen: /entdecken/ergebnis/X
// ================================================================
if (preg_match('#^/entdecken/ergebnis/(\d+)$#', $path, $m)) {
    $snap_id = (int)$m[1];
    
    $stmt = $db->prepare("SELECT * FROM snapshots WHERE id = ?");
    $stmt->bind_param('i', $snap_id);
    $stmt->execute();
    $snap = $stmt->get_result()->fetch_assoc();
    
    if (!$snap) {
        http_response_code(404);
        echo "<h1>Nicht gefunden</h1><p><a href='/entdecken'>← Neuer Schnappschuss</a></p>";
        exit;
    }
    
    require_once __DIR__ . '/lib/render-article.php';
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Schnappschuss — Naive & Curious · SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/entdecken" class="active">Entdecken</a><a href="/verstehen">Verstehen</a><a href="/projekte">Projekte</a><a href="/werkstatt">Werkstatt</a><a href="/verstehen" >Verstehen</a></nav>
    </div>
</header>
<main class="container" style="padding:40px 24px;max-width:700px">
    <p style="font-family:var(--font-sans);font-size:13px;color:var(--accent);text-transform:uppercase;letter-spacing:1px">
        Naive & Curious · Schnappschuss #<?= $snap['id'] ?> · <?= date('d.m.Y H:i', strtotime($snap['created_at'])) ?>
    </p>
    <h1>🔍 Soziologische Lesart</h1>
    
    <?php if ($snap['image_path']): ?>
    <div style="margin:24px 0">
        <img src="/uploads/<?= htmlspecialchars($snap['image_path']) ?>" alt="Schnappschuss" style="max-width:100%;border-radius:4px;border:1px solid var(--border)">
    </div>
    <?php endif; ?>
    
    <?php if ($snap['analysis_text']): ?>
        <div class="article-content" style="font-size:17px;line-height:1.7">
            <?= render_article($snap['analysis_text']) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($snap['analysis_status'] === 'processing'): ?>
    <div style="padding:40px;text-align:center;background:var(--accent-light);border-radius:4px;margin:24px 0">
        <p style="font-size:32px">⏳</p>
        <p>Analyse läuft… Seite neu laden für Ergebnis.</p>
    </div>
    <?php endif; ?>
    
    <p style="margin-top:32px"><a href="/entdecken">📸 Neuer Schnappschuss</a></p>
</main>
<footer class="site-footer"><p>SocioloVerse.AI — <a href="/projekte">Projekte</a> · <a href="/werkstatt">Werkstatt</a> · <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
<?php
    exit;
}

// ================================================================
// Upload-Formular: /entdecken
// ================================================================
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['snapshot'])) {
    $file = $_FILES['snapshot'];
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($ext, $allowed)) {
            $upload_dir = __DIR__ . '/uploads';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            
            $filename = uniqid('snap_') . '.' . $ext;
            $dest = $upload_dir . '/' . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $dest)) {
                // In DB speichern
                $title = $_POST['title'] ?? 'Schnappschuss';
                $desc = $_POST['description'] ?? '';
                $status = 'queued';
                $stmt = $db->prepare("INSERT INTO snapshots (title, image_path, description, analysis_status) VALUES (?, ?, ?, ?)");
                $stmt->bind_param('ssss', $title, $filename, $desc, $status);
                $stmt->execute();
                $snap_id = $db->insert_id;
                
                // Analyse asynchron anstoßen (via API, wenn curl verfügbar)
                if (function_exists('curl_init')) {
                    @curl_setopt_array($ch = curl_init(), [
                        CURLOPT_URL => 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/api/snapshot',
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => http_build_query(['snap_id' => $snap_id]),
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_TIMEOUT => 2,
                    ]);
                    @curl_exec($ch);
                    @curl_close($ch);
                }
                
                header('Location: /entdecken/ergebnis/' . $snap_id);
                exit;
            } else {
                $error = 'Fehler beim Speichern.';
            }
        } else {
            $error = 'Nur Bilder erlaubt: JPG, PNG, GIF, WebP.';
        }
    } else {
        $error = 'Fehler beim Upload.';
    }
}

// Letzte Schnappschüsse
$recent = $db->query("SELECT id, title, image_path, created_at FROM snapshots ORDER BY created_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html><html lang="de"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Naive & Curious — Entdecken · SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>
.snap-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:12px; margin-top:16px; }
.snap-thumb { 
    background:white; border:1px solid var(--border); border-radius:4px; overflow:hidden; 
}
.snap-thumb img { width:100%; height:150px; object-fit:cover; }
.snap-thumb .info { padding:8px 12px; font-size:13px; font-family:var(--font-sans); }
.snap-thumb .info a { color:var(--text); text-decoration:none; }
.snap-thumb .info a:hover { color:var(--accent); }
.upload-area {
    border:2px dashed var(--border); border-radius:4px; padding:60px 24px; 
    text-align:center; cursor:pointer; transition:all 0.2s;
}
.upload-area:hover { border-color:var(--accent); background:var(--accent-light); }
</style>
</head><body>
<header class="site-header">
    <div class="container">
        <a href="/" class="logo">SocioloVerse<span>.AI</span></a>
        <nav><a href="/">Lesen</a><a href="/entdecken" class="active">Entdecken</a><a href="/verstehen">Verstehen</a><a href="/projekte">Projekte</a><a href="/werkstatt">Werkstatt</a><a href="/verstehen" >Verstehen</a></nav>
    </div>
</header>
<main class="container" style="padding:40px 24px;max-width:700px">
    <p style="font-family:var(--font-sans);font-size:13px;color:var(--accent);text-transform:uppercase;letter-spacing:1px">Naive & Curious</p>
    <h1>🔍 Entdecken</h1>
    <p style="color:#666;margin:8px 0 24px;font-size:17px">
        Der soziologische Blick auf das Alltägliche. Mach ein Foto von einer Szene, einer Begegnung, einem Gegenstand – und lass dich überraschen, was die Soziologie darin sieht.
    </p>
    
    <?php if ($error): ?>
        <div style="background:#f8d7da;padding:12px;border-radius:4px;margin-bottom:16px;color:#c00"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <!-- Upload -->
    <form method="post" enctype="multipart/form-data">
        <label for="title">Titel (optional)</label>
        <input type="text" name="title" placeholder="z.B. Warteschlange am Kiosk" style="margin-bottom:8px">
        
        <label for="description">Beschreibung (optional)</label>
        <input type="text" name="description" placeholder="Was siehst du? Was fällt dir auf?" style="margin-bottom:16px">
        
        <div class="upload-area" onclick="document.getElementById('file-input').click()">
            <p style="font-size:48px;margin-bottom:8px">📸</p>
            <p style="font-size:16px"><strong>Klick zum Hochladen</strong></p>
            <p style="font-size:14px;color:#999">JPG, PNG, GIF, WebP · max. 10 MB</p>
            <input type="file" name="snapshot" id="file-input" accept="image/*"  onchange="this.form.submit()">
        </div>
        <button type="submit" style="margin-top:16px;width:100%">🔍 Analysieren lassen</button>
    </form>
    
    <!-- Letzte Schnappschüsse -->
    <?php if (!empty($recent)): ?>
    <h2 style="margin-top:40px;font-size:16px;color:#666">Letzte Entdeckungen</h2>
    <div class="snap-grid">
        <?php foreach ($recent as $s): ?>
        <div class="snap-thumb">
            <?php if ($s['image_path']): ?>
            <a href="/entdecken/ergebnis/<?= $s['id'] ?>">
                <img src="/uploads/<?= htmlspecialchars($s['image_path']) ?>" alt="<?= htmlspecialchars($s['title']) ?>">
            </a>
            <?php endif; ?>
            <div class="info">
                <a href="/entdecken/ergebnis/<?= $s['id'] ?>"><?= htmlspecialchars($s['title']) ?></a>
                <br><span style="color:#999"><?= date('d.m.Y', strtotime($s['created_at'])) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>
<footer class="site-footer"><p>SocioloVerse.AI — <a href="/projekte">Projekte</a> · <a href="/werkstatt">Werkstatt</a> · Naive & Curious · <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
<script>
document.getElementById('file-input')?.addEventListener('change', function() {
    if (this.files.length > 0) {
        document.querySelector('form button').textContent = '⏳ Wird hochgeladen…';
        document.querySelector('form button').disabled = true;
    }
});
</script>
</body></html>
