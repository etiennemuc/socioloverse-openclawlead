<?php
/**
 * SocioloVerse — Auth-Bibliothek
 * JWT + Session-Handling für User-Accounts
 */

/**
 * Base64-URL-sicher encodieren
 */
function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

/**
 * Base64-URL-sicher decodieren
 */
function base64url_decode($data) {
    return base64_decode(strtr($data, '-_', '+/'));
}

/**
 * JWT-Token erzeugen
 */
function jwt_encode($payload) {
    $header = base64url_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $payload['iat'] = time();
    $payload['exp'] = time() + JWT_EXPIRY;
    $payload_enc = base64url_encode(json_encode($payload));
    $sig = base64url_encode(hash_hmac('sha256', "$header.$payload_enc", JWT_SECRET, true));
    return "$header.$payload_enc.$sig";
}

/**
 * JWT-Token verifizieren und decodieren
 * Gibt Payload zurück oder null bei Fehler
 */
function jwt_decode($token) {
    $parts = explode('.', $token);
    if (count($parts) !== 3) return null;
    
    $sig = base64url_encode(hash_hmac('sha256', "$parts[0].$parts[1]", JWT_SECRET, true));
    if (!hash_equals($sig, $parts[2])) return null;
    
    $payload = json_decode(base64url_decode($parts[1]), true);
    if (!$payload || !isset($payload['exp']) || $payload['exp'] < time()) return null;
    
    return $payload;
}

/**
 * User aus Session oder JWT laden
 * Gibt User-Array zurück oder null
 */
function socio_current_user($db) {
    // Session-Check
    if (isset($_SESSION['user_id'])) {
        $stmt = $db->prepare("SELECT id, email, display_name, role, email_verified, created_at FROM users WHERE id = ?");
        $stmt->bind_param('i', $_SESSION['user_id']);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    // JWT-Check (Authorization Header)
    $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (preg_match('/^Bearer\s+(.+)$/i', $auth, $m)) {
        $payload = jwt_decode($m[1]);
        if ($payload && isset($payload['user_id'])) {
            $stmt = $db->prepare("SELECT id, email, display_name, role, email_verified, created_at FROM users WHERE id = ?");
            $stmt->bind_param('i', $payload['user_id']);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        }
    }
    
    return null;
}

/**
 * Prüft ob eingeloggt; sonst 401 + Redirect
 */
function require_login($user) {
    if (!$user) {
        if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
            http_response_code(401);
            echo json_encode(['error' => 'Nicht eingeloggt']);
            exit;
        }
        header('Location: /login');
        exit;
    }
}

/**
 * Prüft ob Admin
 */
function require_admin($user) {
    require_login($user);
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Admin-Rechte erforderlich']);
        exit;
    }
}

/**
 * JSON-Antwort senden
 */
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
