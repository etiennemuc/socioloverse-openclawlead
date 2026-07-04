-- SocioloVerse — Datenbank-Setup
-- PHP + MariaDB. Pragmatisch.

CREATE DATABASE IF NOT EXISTS socioloverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE socioloverse;

-- Admins
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    display_name VARCHAR(100) NOT NULL DEFAULT 'Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Alle Inhalte: Artikel, Blog-Welten, Kalender-Einträge, AI-Noon-Tage
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) UNIQUE NOT NULL,
    
    -- Zweisprachig
    title_de VARCHAR(500) NOT NULL,
    title_en VARCHAR(500) DEFAULT NULL,
    content_de LONGTEXT NOT NULL,
    content_en LONGTEXT DEFAULT NULL,
    
    -- Taxonomie
    blogwelt VARCHAR(50) DEFAULT NULL,
        -- ki | fussball | sucht | friction | einfuehrung | naive | grounded | NULL
    
    -- Serien-Zugehörigkeit
    series VARCHAR(50) DEFAULT NULL,
        -- '365-tage' | 'ai-noon' | NULL
    
    -- Für nummerierte Serien (AI Noon Tag 11, 365-Tage Tag 42)
    day_number INT DEFAULT NULL,
    
    -- Sechs Achsen (JSON-Array)
    axes JSON DEFAULT NULL,
        -- ["global_south", "feministisch", "queer", "migrantisch", "inklusiv", "klassenspezifisch"]
    
    -- Status
    status ENUM('draft', 'published_de', 'published_both') DEFAULT 'draft',
    
    -- Metadaten
    tags VARCHAR(500) DEFAULT NULL,
    cover_image VARCHAR(500) DEFAULT NULL,
    published_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bautafel / Development-Log
CREATE TABLE IF NOT EXISTS bautafel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    entry TEXT NOT NULL,
    type ENUM('built', 'bug', 'next', 'note') DEFAULT 'built',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Übersetzungs-Jobs
CREATE TABLE IF NOT EXISTS translation_jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    status ENUM('queued', 'translating', 'done', 'failed') DEFAULT 'queued',
    started_at DATETIME DEFAULT NULL,
    completed_at DATETIME DEFAULT NULL,
    error_msg TEXT DEFAULT NULL,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
);

-- Index für Performance
CREATE INDEX idx_articles_status ON articles(status);
CREATE INDEX idx_articles_blogwelt ON articles(blogwelt);
CREATE INDEX idx_articles_series ON articles(series);

-- Standard-Admin (Passwort: socioloverse — beim ersten Login ändern!)
INSERT INTO users (email, password_hash, display_name) VALUES
('admin@socioloverse.ai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Stephan');
-- Hash ist "password" — auf Produktion ändern!
