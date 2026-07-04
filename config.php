<?php
/**
 * SocioloVerse — Konfiguration
 * 
 * Lokale Entwicklung. Vor Produktion durch echte Werte ersetzen.
 */

// Datenbank
define('DB_HOST', 'localhost');
define('DB_NAME', 'socioloverse');
define('DB_USER', 'root');
define('DB_PASS', '');

// Pfade
define('BASE_URL', 'http://localhost:8888');
define('BASE_PATH', __DIR__ . '/');

// Übersetzungs-API (optional, erstmal Platzhalter)
define('TRANSLATE_API_KEY', '');
define('TRANSLATE_ENDPOINT', '');

// Session
ini_set('session.use_strict_mode', 1);
session_start();

// JWT Secret (lokal dev - vor Produktion ändern)
define('JWT_SECRET', 'socioloverse-dev-' . date('Ymd') . '-local-only');
define('JWT_EXPIRY', 86400 * 7); // 7 Tage
