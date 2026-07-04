<?php
/**
 * SocioloVerse — Publikations-API
 * 
 * POST /api/publish
 *   article_id (required)
 *   status (optional: 'published_de' oder 'published_both')
 */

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

$status = $_POST['status'] ?? 'published_de';
if (!in_array($status, ['draft', 'published_de', 'published_both'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Ungültiger Status']);
    exit;
}

$stmt = $db->prepare("UPDATE articles SET status = ?, published_at = COALESCE(published_at, NOW()) WHERE id = ?");
$stmt->bind_param('si', $status, $article_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'status' => $status]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Fehler beim Veröffentlichen']);
}
