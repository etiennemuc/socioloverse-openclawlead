<?php
/**
 * SocioloVerse — Snapshot-API
 * 
 * POST /api/snapshot?snap_id=X
 *   Analysiert ein hochgeladenes Bild via Ollama (LLaVA oder ähnlich)
 */

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Nur POST erlaubt']);
    exit;
}

$snap_id = (int)($_POST['snap_id'] ?? ($_GET['snap_id'] ?? 0));
if (!$snap_id) {
    http_response_code(400);
    echo json_encode(['error' => 'snap_id fehlt']);
    exit;
}

// Snapshot laden
$stmt = $db->prepare("SELECT * FROM snapshots WHERE id = ?");
$stmt->bind_param('i', $snap_id);
$stmt->execute();
$snap = $stmt->get_result()->fetch_assoc();

if (!$snap) {
    http_response_code(404);
    echo json_encode(['error' => 'Snapshot nicht gefunden']);
    exit;
}

// Status auf processing setzen
$db->query("UPDATE snapshots SET analysis_status='processing' WHERE id=$snap_id");

try {
    $image_path = __DIR__ . '/../uploads/' . $snap['image_path'];
    
    if (!file_exists($image_path)) {
        throw new Exception('Bild nicht gefunden');
    }
    
    // Ollama LLaVA Prompt
    $prompt = <<<PROMPT
Du bist ein soziologischer Beobachter mit einem naiven und neugierigen Blick (Naive & Curious).

Beschreibe das Bild aus soziologischer Perspektive. Gehe dabei auf folgende Aspekte ein:

1. **Was siehst du?** Eine neutrale Beschreibung der Szene.
2. **Was ist unsichtbar?** Welche sozialen Strukturen, Machtverhältnisse oder Selbstverständlichkeiten zeigen sich in dieser Szene?
3. **Wer spricht? Wer fehlt?** Welche Stimmen, Perspektiven, Gegenöffentlichkeiten sind sichtbar – und welche fehlen?
4. **Welche Kategorie würde Soziologisch-Sehen-Lernen hier anwenden?** (z.B. soziale Rolle, Interaktion, Institution, Norm, Abweichung, Macht, Klasse, Geschlecht)
5. **Die naive Frage:** Was würde ein Kind hier fragen? Was ist so selbstverständlich, dass es niemand mehr hinterfragt? Daran entlang können wir die soziologische Irritation entfalten.

Schreibe auf Deutsch, max. 300 Wörter. Im Stil eines neugierigen Tagebucheintrags.
PROMPT;

    // Bild als Base64
    $image_data = base64_encode(file_get_contents($image_path));
    
    $llava_payload = json_encode([
        'model' => 'llava:latest',
        'prompt' => $prompt,
        'stream' => false,
        'options' => ['temperature' => 0.7, 'num_predict' => 1000],
        'images' => [$image_data]
    ]);
    
    $ch = curl_init('http://localhost:11434/api/generate');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $llava_payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 120,
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200 || !$response) {
        throw new Exception("Ollama nicht verfügbar (HTTP $http_code)");
    }
    
    $data = json_decode($response, true);
    $analysis = trim($data['response'] ?? '');
    
    if (empty($analysis)) {
        throw new Exception('Keine Analyse erhalten');
    }
    
    // Speichern
    $stmt = $db->prepare("UPDATE snapshots SET analysis_text=?, analysis_status='done' WHERE id=?");
    $stmt->bind_param('si', $analysis, $snap_id);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'snap_id' => $snap_id]);
    
} catch (Exception $e) {
    $db->query("UPDATE snapshots SET analysis_status='failed' WHERE id=$snap_id");
    
    // Fallback-Analyse speichern
    $fallback = <<<FALLBACK
**Analyse nicht verfügbar**

Der Bildanalyse-Dienst (Ollama mit LLaVA) ist nicht erreichbar.

**Mögliche Gründe:**
- Ollama läuft nicht lokal
- LLaVA-Modell nicht installiert (`ollama pull llava`)
- Timeout

**Bis dahin – mach den Schnappschuss selbst:**

1. **Was siehst du?** Beschreib die Szene neutral.
2. **Was fehlt?** Welche Stimme ist nicht im Bild?
3. **Die naive Frage:** Was würde ein Kind hier fragen?
FALLBACK;
    
    $stmt = $db->prepare("UPDATE snapshots SET analysis_text=?, analysis_status='failed' WHERE id=?");
    $stmt->bind_param('si', $fallback, $snap_id);
    $stmt->execute();
    
    http_response_code(200); // Immer noch OK – Fallback ist informativ
    echo json_encode(['success' => false, 'error' => $e->getMessage(), 'fallback' => true]);
}
