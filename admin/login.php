<?php
// Admin Login (Design 2026)
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $db->prepare("SELECT id, email, password_hash, display_name, role FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        if ($user['role'] === 'admin' || $user['role'] === 'editor') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['admin_role'] = $user['role'];
            header('Location: /admin/dashboard');
            exit;
        } else {
            $error = 'Keine Admin-Rechte';
        }
    } else {
        $error = 'E-Mail oder Passwort falsch';
    }
}
?><!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — SocioloVerse.AI</title>
    <link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body class="login-page">
    <div class="login-box">
        <h1>⚙️ SocioloVerse<span style="color:hsl(24,82%,50%)">.AI</span></h1>
        <p style="text-align:center;color:hsl(215,20%,60%);margin-bottom:24px;font-size:14px">Admin-Panel</p>
        
        <?php if ($error): ?>
            <p class="error" style="text-align:center;margin-bottom:16px">❌ <?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <label for="email">E-Mail</label>
            <input type="email" id="email" name="email" placeholder="admin@socioloverse.ai" required>
            
            <label for="password">Passwort</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
            
            <button type="submit" class="btn btn-primary">Anmelden</button>
        </form>
        
        <p style="text-align:center;margin-top:16px;font-size:13px;color:hsl(215,20%,60%)">
            <a href="/" style="color:hsl(215,20%,60%)">← Zurück zum Magazin</a>
        </p>
    </div>
</body>
</html>