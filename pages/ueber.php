<?php
$titles = [
    'impressum' => 'Impressum',
    'datenschutz' => 'Datenschutz',
    'ueber' => 'Über SocioloVerse',
    'wer-schreibt-mit' => 'Wer schreibt mit?',
    'glossar' => 'Glossar',
];
$contents = [
    'impressum' => 'Angaben gemäß §5 TMG… [bitte ergänzen]',
    'datenschutz' => 'Inhalt folgt.',
    'ueber' => 'SocioloVerse.AI ist ein soziologisches Online-Magazin von Dr. Stephan Pflaum. Mit Human in the Loop.',
    'wer-schreibt-mit' => 'KI als Co-Autorin. Human in the Loop. Transparenz.',
    'glossar' => 'Glossar folgt.',
];

$slug = basename(__FILE__, '.php');
$title = $titles[$slug] ?? 'SocioloVerse.AI';
$content = $contents[$slug] ?? 'Seite nicht gefunden.';
?><!DOCTYPE html><html lang="de"><head><meta charset="UTF-8"><title><?= $title ?> — SocioloVerse.AI</title>
<link rel="stylesheet" href="/assets/css/style.css"></head><body>
<header class="site-header"><div class="container"><a href="/" class="logo">SocioloVerse<span>.AI</span></a></div></header>
<main class="container" style="padding:60px 24px;max-width:700px">
    <h1><?= $title ?></h1>
    <p style="margin-top:16px"><?= nl2br(htmlspecialchars($content)) ?></p>
    <p style="margin-top:32px"><a href="/">← Zurück</a></p>
</main>
<footer class="site-footer"><p>SocioloVerse.AI — <a href="/impressum">Impressum</a> · <a href="/datenschutz">Datenschutz</a></p></footer>
</body></html>
