<?php
// Admin Login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $db->prepare("SELECT id, email, password_hash, display_name FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['display_name'];
        header('Location: /admin/dashboard');
        exit;
    }
    $error = 'E-Mail oder Passwort falsch.';
}
?><!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title>Login — SocioloVerse Admin</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="login-page">
    <h1>SocioloVerse</h1>
    <h2 style="font-weight:normal;font-size:18px;margin-bottom:32px">Admin-Zugang</h2>
    <?php if ($error): ?><p style="color:#c00;margin-bottom:16px"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <input type="email" name="email" placeholder="E-Mail" required>
        <input type="password" name="password" placeholder="Passwort" required>
        <button type="submit" style="width:100%">Anmelden</button>
    </form>
    <p style="margin-top:24px;font-size:13px;color:#999"><a href="/">← Zurück zum Magazin</a></p>
</div>
</body></html>
