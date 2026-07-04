<?php
/**
 * SocioloVerse — Registrierung
 */
$page_title = 'Registrieren — SocioloVerse.AI';
require_once __DIR__ . '/../lib/header.php';
?>
<div class="content-narrow">
    <h1 style="font-family:var(--font-display);font-size:32px;font-weight:700;margin-bottom:8px">Konto erstellen</h1>
    <p class="text-muted mb-32">Dein soziologischer Begleiter. Werde Teil von SocioloVerse.</p>
    
    <div id="register-form" style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:32px">
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:14px;font-weight:500;margin-bottom:6px;color:var(--fg)">E-Mail</label>
            <input type="email" id="reg-email" placeholder="deine@email.de"
                   style="width:100%;padding:10px 14px;background:var(--bg);border:1px solid var(--border);border-radius:6px;color:var(--fg);font-size:15px">
        </div>
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:14px;font-weight:500;margin-bottom:6px;color:var(--fg)">Name (optional)</label>
            <input type="text" id="reg-name" placeholder="Dein Anzeigename"
                   style="width:100%;padding:10px 14px;background:var(--bg);border:1px solid var(--border);border-radius:6px;color:var(--fg);font-size:15px">
        </div>
        <div style="margin-bottom:24px">
            <label style="display:block;font-size:14px;font-weight:500;margin-bottom:6px;color:var(--fg)">Passwort</label>
            <input type="password" id="reg-password" placeholder="Mindestens 8 Zeichen"
                   style="width:100%;padding:10px 14px;background:var(--bg);border:1px solid var(--border);border-radius:6px;color:var(--fg);font-size:15px">
        </div>
        <button onclick="register()" style="width:100%;padding:12px;background:var(--primary);color:white;border:none;border-radius:6px;font-size:16px;font-weight:600;cursor:pointer">
            Registrieren
        </button>
        <p id="reg-message" class="mt-16" style="font-size:14px;text-align:center"></p>
        <p class="mt-16" style="font-size:14px;text-align:center;color:var(--fg-muted)">
            Bereits registriert? <a href="/login">Anmelden</a>
        </p>
    </div>
</div>

<script>
async function register() {
    const email = document.getElementById('reg-email').value;
    const name = document.getElementById('reg-name').value;
    const password = document.getElementById('reg-password').value;
    const msg = document.getElementById('reg-message');
    
    msg.style.color = 'var(--fg-muted)';
    msg.textContent = 'Wird registriert…';
    
    try {
        const res = await fetch('/api/register', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({email, password, name})
        });
        const data = await res.json();
        
        if (res.ok) {
            msg.style.color = 'var(--accent)';
            msg.textContent = '✅ Registrierung erfolgreich! Leite weiter…';
            setTimeout(() => { window.location.href = '/mein-bereich'; }, 1000);
        } else {
            msg.style.color = '#e74c3c';
            msg.textContent = '❌ ' + (data.error || 'Fehler bei der Registrierung');
        }
    } catch(e) {
        msg.style.color = '#e74c3c';
        msg.textContent = '❌ Verbindungsfehler';
    }
}
</script>

<?php require_once __DIR__ . '/../lib/footer.php'; ?>
