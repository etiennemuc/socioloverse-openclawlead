<?php
// Einfache statische Seiten
$page = ltrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$pages = [
    'impressum' => ['title' => 'Impressum', 'content' => 'Angaben gemäß §5 TMG… [bitte ergänzen]'],
    'datenschutz' => ['title' => 'Datenschutz', 'content' => 'Inhalt folgt.'],
    'ueber' => ['title' => 'Über SocioloVerse', 'content' => 'SocioloVerse.AI ist ein soziologisches Online-Magazin von Dr. Stephan Pflaum. Mit 'Human in the Loop'.'],
    'wer-schreibt-mit' => ['title' => 'Wer schreibt mit?', 'content' => 'KI als Co-Autorin. Human in the Loop. Transparenz.'],
];
$p = $pages[$page] ?? ['title' => '404', 'content' => 'Seite nicht gefunden.'];
?>
<!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title><?= $p['title'] ?> — SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<header class="site-header"><div class="container"><a href="/" class="logo">SocioloVerse<span>.AI</span></a></div></header>
<main class="container" style="padding:60px 24px;max-width:700px">
    <h1><?= $p['title'] ?></h1>
    <p style="margin-top:16px"><?= nl2br(htmlspecialchars($p['content'])) ?></p>
    <p style="margin-top:32px"><a href="/">← Zurück</a></p>
</main>
<footer class="site-footer"><p>SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
