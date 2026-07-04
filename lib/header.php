<?php
/**
 * SocioloVerse — Shared Header (Design 2026)
 * Einbinden: require_once __DIR__ . '/lib/header.php';
 * Setze $page_title und optional $page_nav_active vor include.
 */
$page_title = $page_title ?? 'SocioloVerse.AI — Understand. Apply. Keep thinking.';
$nav_active = $nav_active ?? '';
?><!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400&family=Source+Sans+3:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="icon" href="/assets/img/socioloverse-icon.png" type="image/png">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-left">
                <a href="/" class="logo-link">
                    <img src="/assets/img/socioloverse-logo.png" alt="SocioloVerse" class="logo-icon">
                    <span class="logo-text">SocioloVerse<span>.AI</span></span>
                </a>
            </div>
            <nav class="header-nav">
                <a href="/" class="<?= $nav_active === 'lesen' ? 'active' : '' ?>">Lesen</a>
                <a href="/kalender" class="<?= $nav_active === 'kalender' ? 'active' : '' ?>">365 Tage</a>
                <a href="/ai-noon" class="<?= $nav_active === 'ai-noon' ? 'active' : '' ?>">AI Noon</a>
                <a href="/verstehen" class="<?= $nav_active === 'verstehen' ? 'active' : '' ?>">Verstehen</a>
                <a href="/entdecken" class="<?= $nav_active === 'entdecken' ? 'active' : '' ?>">Entdecken</a>
                <a href="/mein-bereich" class="<?= $nav_active === 'mein-bereich' ? 'active' : '' ?>">🧑 Mein Bereich</a>
                <a href="/admin" class="<?= $nav_active === 'admin' ? 'active' : '' ?>">Admin</a>
            </nav>
            <div class="header-actions">
                <a href="/psycholoverse" class="lang-switch" style="border-color:var(--accent);color:var(--accent);font-size:12px">PsycholoVerse ↗</a>
                <button class="lang-switch">DE</button>
            </div>
        </div>
    </header>
    <main>
