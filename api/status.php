<?php
/**
 * SocioloVerse — Status-API
 * 
 * GET /api/status?article_id=X — Übersetzungsstatus eines Artikels
 * GET /api/status?type=translations — Alle Übersetzungs-Jobs
 */

if ($method !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Nur GET erlaubt']);
    exit;
}

// Status eines einzelnen Artikels
if ($article_id = (int)($_GET['article_id'] ?? 0)) {
    $stmt = $db->prepare("SELECT a.id, a.slug, a.title_de, a.title_en, a.content_en IS NOT NULL AND a.content_en != '' as has_en,
                          tj.status as translation_status, tj.started_at, tj.completed_at, tj.error_msg
                          FROM articles a
                          LEFT JOIN translation_jobs tj ON a.id = tj.article_id
                          WHERE a.id = ?");
    $stmt->bind_param('i', $article_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if (!$result) {
        http_response_code(404);
        echo json_encode(['error' => 'Nicht gefunden']);
        exit;
    }
    
    $result['has_en'] = (bool)$result['has_en'];
    echo json_encode($result);
    exit;
}

// Alle aktuellen Jobs
if (($_GET['type'] ?? '') === 'translations') {
    $jobs = $db->query("SELECT tj.*, a.title_de, a.slug, a.status 
                        FROM translation_jobs tj 
                        JOIN articles a ON tj.article_id = a.id 
                        ORDER BY tj.started_at DESC LIMIT 20");
    echo json_encode($jobs->fetch_all(MYSQLI_ASSOC));
    exit;
}

echo json_encode(['error' => 'Parameter fehlen (article_id oder type=translations)']);
