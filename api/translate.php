<?php
/**
 * SocioloVerse — Übersetzungs-API
 * 
 * Übersetzt einen Artikel von DE → EN.
 * Unterstützt DeepL (bevorzugt) und Ollama (Fallback).
 * 
 * POST /api/translate
 *   article_id (required)
 *   target_lang (optional, default: 'en')
 */

// Nur POST
if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Nur POST erlaubt']);
    exit;
}

$article_id = (int)($_POST['article_id'] ?? ($_GET['article_id'] ?? 0));
if (!$article_id) {
    http_response_code(400);
    echo json_encode(['error' => 'article_id fehlt']);
    exit;
}

// Artikel laden
$stmt = $db->prepare("SELECT id, slug, title_de, content_de, title_en, content_en, status FROM articles WHERE id = ?");
$stmt->bind_param('i', $article_id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();

if (!$article) {
    http_response_code(404);
    echo json_encode(['error' => 'Artikel nicht gefunden']);
    exit;
}

if (empty($article['content_de'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Kein deutscher Inhalt zum Übersetzen']);
    exit;
}

// Translation-Job anlegen/aktualisieren
$stmt = $db->prepare("INSERT INTO translation_jobs (article_id, status, started_at) VALUES (?, 'translating', NOW()) 
                       ON DUPLICATE KEY UPDATE status='translating', started_at=NOW(), completed_at=NULL, error_msg=NULL");
$stmt->bind_param('i', $article_id);
$stmt->execute();

try {
    $translation = translate_content($article['title_de'], $article['content_de']);
    
    // Update Artikel
    $stmt = $db->prepare("UPDATE articles SET title_en = ?, content_en = ? WHERE id = ?");
    $stmt->bind_param('ssi', $translation['title'], $translation['content'], $article_id);
    $stmt->execute();
    
    // Status automatisch auf published_both, wenn DE already published
    if ($article['status'] === 'published_de') {
        $db->query("UPDATE articles SET status='published_both' WHERE id=$article_id");
    }
    
    // Job als erledigt markieren
    $stmt = $db->prepare("UPDATE translation_jobs SET status='done', completed_at=NOW() WHERE article_id=?");
    $stmt->bind_param('i', $article_id);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'title_en' => $translation['title'],
        'length' => strlen($translation['content']),
        'source' => $translation['source']
    ]);
    
} catch (Exception $e) {
    // Job als fehlgeschlagen markieren
    $stmt = $db->prepare("UPDATE translation_jobs SET status='failed', error_msg=? WHERE article_id=?");
    $error_msg = $e->getMessage();
    $stmt->bind_param('si', $error_msg, $article_id);
    $stmt->execute();
    
    http_response_code(500);
    echo json_encode(['error' => 'Übersetzung fehlgeschlagen: ' . $e->getMessage()]);
}

/**
 * Übersetzt einen Titel und Markdown-Content von DE → EN.
 * 
 * Versucht zuerst DeepL, dann Ollama, dann Mock.
 */
function translate_content(string $title_de, string $content_de): array {
    // Versuche DeepL
    if (defined('TRANSLATE_API_KEY') && TRANSLATE_API_KEY && defined('TRANSLATE_ENDPOINT') && TRANSLATE_ENDPOINT) {
        return translate_deepl($title_de, $content_de);
    }
    
    // Versuche Ollama (lokal)
    $ollama_result = translate_ollama($title_de, $content_de);
    if ($ollama_result !== null) {
        return $ollama_result;
    }
    
    // Fallback: Kein Übersetzungsdienst verfügbar
    throw new Exception(
        'Kein Übersetzungsdienst konfiguriert. ' .
        'Setze TRANSLATE_API_KEY (DeepL) in config.php oder installiere Ollama lokal.'
    );
}

/**
 * Übersetzung via DeepL API.
 */
function translate_deepl(string $title_de, string $content_de): array {
    $text = "Titel: $title_de\n\n$content_de";
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => TRANSLATE_ENDPOINT . '?auth_key=' . TRANSLATE_API_KEY,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'text' => $text,
            'source_lang' => 'DE',
            'target_lang' => 'EN',
            'preserve_formatting' => '1'
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 60,
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200 || !$response) {
        throw new Exception("DeepL-Fehler (HTTP $http_code)");
    }
    
    $data = json_decode($response, true);
    $translated = $data['translations'][0]['text'] ?? '';
    
    // Titel und Content wieder trennen
    $title_en = '';
    $content_en = $translated;
    
    if (str_starts_with($translated, 'Title:')) {
        $parts = explode("\n\n", $translated, 2);
        $title_en = trim(str_replace('Title:', '', $parts[0]));
        $content_en = $parts[1] ?? '';
    } elseif (str_starts_with($translated, 'Title :')) {
        $parts = explode("\n\n", $translated, 2);
        $title_en = trim(str_replace('Title :', '', $parts[0]));
        $content_en = $parts[1] ?? '';
    }
    
    // Fallback: Titel einzeln übersetzen
    if (empty($title_en)) {
        $title_en = translate_single($title_de, 'DE', 'EN');
    }
    
    if (empty($content_en)) {
        $content_en = $translated;
    }
    
    return [
        'title' => $title_en ?: $title_de,
        'content' => $content_en ?: $translated,
        'source' => 'deepl'
    ];
}

/**
 * Übersetzung via Ollama (lokales LLM).
 * Markdown-sicher: Erhält Formatierung.
 */
function translate_ollama(string $title_de, string $content_de): ?array {
    // Prüfen ob Ollama läuft
    $ch = @curl_init('http://localhost:11434/api/tags');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    $response = @curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200 || !$response) {
        return null; // Ollama nicht verfügbar
    }
    
    $prompt = <<<PROMPT
You are a professional translator. Translate the following German Markdown text to English.

Rules:
- Preserve ALL Markdown formatting exactly (headings, bold, italic, lists, code blocks, links, quotes, horizontal rules)
- Preserve the structure and paragraph breaks
- Translate naturally, not word-by-word
- Keep technical terms and proper names as they are
- Return ONLY the translated text, no explanations

TITLE TO TRANSLATE:
$title_de

CONTENT TO TRANSLATE:
$content_de
PROMPT;

    $payload = json_encode([
        'model' => 'llama3.2:latest',
        'prompt' => $prompt,
        'stream' => false,
        'options' => ['temperature' => 0.3, 'num_predict' => 4000]
    ]);
    
    $ch = curl_init('http://localhost:11434/api/generate');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 120,
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200 || !$response) {
        return null;
    }
    
    $data = json_decode($response, true);
    $translated = trim($data['response'] ?? '');
    
    if (empty($translated)) {
        return null;
    }
    
    // Extrahiere Titel (erste Zeile) und Content (Rest)
    $lines = explode("\n", $translated, 2);
    $title_en = trim($lines[0]);
    $content_en = trim($lines[1] ?? '');
    
    // Bereinige: Wenn der Titel mit "Title:" oder "TITLE:" beginnt
    $title_en = preg_replace('/^(Title|TITLE|Titel)[:\s]*/i', '', $title_en);
    
    return [
        'title' => $title_en ?: $title_de,
        'content' => $content_en ?: $translated,
        'source' => 'ollama'
    ];
}

/**
 * Übersetzt einen einzelnen Satz (für DeepL Fallback beim Titel).
 */
function translate_single(string $text, string $from, string $to): string {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => TRANSLATE_ENDPOINT . '?auth_key=' . TRANSLATE_API_KEY,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'text' => $text,
            'source_lang' => $from,
            'target_lang' => $to,
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    return $data['translations'][0]['text'] ?? $text;
}
