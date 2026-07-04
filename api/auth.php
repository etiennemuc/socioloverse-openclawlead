<?php
/**
 * SocioloVerse — Auth API
 * POST /api/register
 * POST /api/login
 * GET  /api/me
 */

require_once __DIR__ . '/../lib/auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// ================================================================
// POST /api/register
// ================================================================
if ($method === 'POST' && strpos($path, '/api/register') !== false) {
    $input = json_decode(file_get_contents('php://input'), true);
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $name = trim($input['name'] ?? '');
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_response(['error' => 'Ungültige E-Mail-Adresse'], 400);
    }
    if (strlen($password) < 8) {
        json_response(['error' => 'Passwort muss mindestens 8 Zeichen haben'], 400);
    }
    if (empty($name)) {
        $name = explode('@', $email)[0];
    }
    
    // Prüfen ob Email bereits existiert
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        json_response(['error' => 'Diese E-Mail ist bereits registriert'], 409);
    }
    
    // User anlegen
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $token = bin2hex(random_bytes(32));
    $stmt = $db->prepare("INSERT INTO users (email, password_hash, display_name, role, verify_token) VALUES (?, ?, ?, 'user', ?)");
    $stmt->bind_param('ssss', $email, $hash, $name, $token);
    
    if (!$stmt->execute()) {
        json_response(['error' => 'Registrierung fehlgeschlagen'], 500);
    }
    
    $user_id = $db->insert_id;
    
    // Auto-Login: Session setzen
    $_SESSION['user_id'] = $user_id;
    
    $jwt = jwt_encode(['user_id' => $user_id, 'email' => $email, 'role' => 'user']);
    
    json_response([
        'success' => true,
        'message' => 'Registrierung erfolgreich',
        'user' => ['id' => $user_id, 'email' => $email, 'name' => $name, 'role' => 'user'],
        'token' => $jwt
    ], 201);
}

// ================================================================
// POST /api/login
// ================================================================
if ($method === 'POST' && strpos($path, '/api/login') !== false) {
    $input = json_decode(file_get_contents('php://input'), true);
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    
    if (!$user || !password_verify($password, $user['password_hash'])) {
        json_response(['error' => 'E-Mail oder Passwort falsch'], 401);
    }
    
    // Letzten Login aktualisieren
    $db->query("UPDATE users SET last_login = NOW() WHERE id = {$user['id']}");
    
    // Session setzen
    $_SESSION['user_id'] = $user['id'];
    
    $jwt = jwt_encode([
        'user_id' => $user['id'],
        'email' => $user['email'],
        'role' => $user['role']
    ]);
    
    json_response([
        'success' => true,
        'message' => 'Login erfolgreich',
        'user' => [
            'id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['display_name'],
            'role' => $user['role']
        ],
        'token' => $jwt
    ]);
}

// ================================================================
// GET /api/me
// ================================================================
if ($method === 'GET' && strpos($path, '/api/me') !== false) {
    $user = socio_current_user($db);
    if (!$user) {
        json_response(['error' => 'Nicht eingeloggt'], 401);
    }
    json_response([
        'user' => [
            'id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['display_name'],
            'role' => $user['role'],
            'verified' => (bool)$user['email_verified'],
            'created_at' => $user['created_at']
        ]
    ]);
}

// ================================================================
// POST /api/logout
// ================================================================
if ($method === 'POST' && strpos($path, '/api/logout') !== false) {
    $_SESSION = [];
    session_destroy();
    json_response(['success' => true, 'message' => 'Ausgeloggt']);
}

// ================================================================
// Keine passende Route
// ================================================================
json_response(['error' => 'Unbekannter API-Endpunkt'], 404);
