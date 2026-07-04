<?php
/**
 * SocioloVerse — Login
 */
$page_title = 'Anmelden — SocioloVerse.AI';
require_once __DIR__ . '/../lib/header.php';
?>
<div class="content-narrow">
    <h1 style="font-family:var(--font-display);font-size:32px;font-weight:700;margin-bottom:8px">Anmelden</h1>
    <p class="text-muted mb-32">Willkommen zurück in SocioloVerse.</p>
    
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:32px">
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:14px;font-weight:500;margin-bottom:6px;color:var(--fg)">E-Mail</label>
            <input type="email" id="login-email" placeholder="deine@email.de"
                   style="width:100%;padding:10px 14px;background:var(--bg);border:1px solid var(--border);border-radius:6px;color:var(--fg);font-size:15px">
        </div>
        <div style="margin-bottom:24px">
            <label style="display:block;font-size:14px;font-weight:500;margin-bottom:6px;color:var(--fg)">Passwort</label>
            <input type="password" id="login-password" placeholder="Dein Passwort"
                   style="width:100%;padding:10px 14px;background:var(--bg);border:1px solid var(--border);border-radius:6px;color:var(--fg);font-size:15px">
        </div>
        <button onclick="login()" style="width:100%;padding:12px;background:var(--primary);color:white;border:none;border-radius:6px;font-size:16px;font-weight:600;cursor:pointer">
            Anmelden
        </button>
        <p id="login-message" class="mt-16" style="font-size:14px;text-align:center"></p>
        <p class="mt-16" style="font-size:14px;text-align:center;color:var(--fg-muted)">
            Noch kein Konto? <a href="/registrieren">Registrieren</a>
        </p>
    </div>
</div>

<script>
async function login() {
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    const msg = document.getElementById('login-message');
    
    msg.textContent = 'Wird angemeldet…';
    msg.style.color = 'var(--fg-muted)';
    
    try {
        const res = await fetch('/api/login', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({email, password})
        });
        const data = await res.json();
        
        if (res.ok) {
            msg.style.color = 'var(--accent)';
            msg.textContent = '✅ Erfolgreich angemeldet! Leite weiter…';
            // Token im localStorage speichern (für API-Zugriffe)
            localStorage.setItem('socioloverse_token', data.token);
            setTimeout(() => { window.location.href = '/mein-bereich'; }, 1000);
        } else {
            msg.style.color = '#e74c3c';
            msg.textContent = '❌ ' + (data.error || 'Anmeldung fehlgeschlagen');
        }
    } catch(e) {
        msg.style.color = '#e74c3c';
        msg.textContent = '❌ Verbindungsfehler';
    }
}
</script>

<?php require_once __DIR__ . '/../lib/footer.php'; ?>
