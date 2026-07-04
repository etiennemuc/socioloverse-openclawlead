<?php
/**
 * SocioloVerse — Article Renderer
 * 
 * Leichtgewichtiger Markdown-Parser + Inhaltsnavigation (ToC).
 * 
 * Nutzung:
 *   $html = render_article($markdown);
 *   $toc  = build_toc($markdown);  // Array mit ['level'=>1, 'id'=>'...', 'text'=>'...']
 *   echo render_toc($toc);         // HTML für Inhaltsnavigation
 */

/**
 * Markdown → HTML (sicher, subset)
 * Unterstützt: Überschriften, Bold, Italic, Listen, Blockquotes, Code, Links, HR, Absätze
 */
function render_article(string $md): string {
    $html = htmlspecialchars($md, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    
    // Code-Blöcke (``` ... ```) zuerst schützen
    $code_blocks = [];
    $html = preg_replace_callback('/```(\w*)\n(.*?)```/s', function($m) use (&$code_blocks) {
        $lang = htmlspecialchars($m[1]);
        $code = htmlspecialchars($m[2]);
        $key = '%%%CODEBLOCK_' . count($code_blocks) . '%%%';
        $code_blocks[$key] = "<pre><code class=\"language-{$lang}\">{$code}</code></pre>";
        return $key;
    }, $html);
    
    // Inline-Code (`code`)
    $html = preg_replace('/`([^`]+)`/', '<code>$1</code>', $html);
    
    // Horizontale Linien
    $html = preg_replace('/^---$/m', '<hr>', $html);
    
    // Überschriften (mit IDs für ToC)
    $html = preg_replace_callback('/^####\s+(.+)$/m', function($m) {
        $id = slugify($m[1]);
        return "</p><h4 id=\"{$id}\">{$m[1]}</h4><p>";
    }, $html);
    $html = preg_replace_callback('/^###\s+(.+)$/m', function($m) {
        $id = slugify($m[1]);
        return "</p><h3 id=\"{$id}\">{$m[1]}</h3><p>";
    }, $html);
    $html = preg_replace_callback('/^##\s+(.+)$/m', function($m) {
        $id = slugify($m[1]);
        return "</p><h2 id=\"{$id}\">{$m[1]}</h2><p>";
    }, $html);
    $html = preg_replace_callback('/^#\s+(.+)$/m', function($m) {
        $id = slugify($m[1]);
        return "</p><h1 id=\"{$id}\">{$m[1]}</h1><p>";
    }, $html);
    
    // Bold
    $html = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $html);
    
    // Italic
    $html = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $html);
    
    // Links [text](url)
    $html = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2">$1</a>', $html);
    
    // Ungeordnete Listen
    $html = preg_replace_callback('/(?:^[*-]\s+.*(?:\n|$))+/m', function($m) {
        $items = preg_split('/\n+/', trim($m[0]));
        $lis = '';
        foreach ($items as $item) {
            $item = preg_replace('/^[*-]\s+/', '', $item);
            $lis .= "<li>{$item}</li>\n";
        }
        return "<ul>\n{$lis}</ul>";
    }, $html);
    
    // Geordnete Listen
    $html = preg_replace_callback('/(?:^\d+\.\s+.*(?:\n|$))+/m', function($m) {
        $items = preg_split('/\n+/', trim($m[0]));
        $lis = '';
        foreach ($items as $item) {
            $item = preg_replace('/^\d+\.\s+/', '', $item);
            $lis .= "<li>{$item}</li>\n";
        }
        return "<ol>\n{$lis}</ol>";
    }, $html);
    
    // Blockquotes
    $html = preg_replace('/^>\s*(.+)$/m', '<blockquote>$1</blockquote>', $html);
    
    // Absätze: doppelte Newlines → <p>
    $blocks = preg_split('/\n\n+/', $html);
    $paragraphs = [];
    foreach ($blocks as $block) {
        $block = trim($block);
        if (empty($block)) continue;
        
        // Schon ein Block-Element? Dann nicht nochmal wrappen
        if (preg_match('/^<(h[1-6]|ul|ol|blockquote|pre|hr|p)/', $block)) {
            $paragraphs[] = $block;
        } else {
            $paragraphs[] = "<p>{$block}</p>";
        }
    }
    $html = implode("\n", $paragraphs);
    
    // Einfache Zeilenumbrüche innerhalb von Absätzen
    $html = preg_replace('/(?<!<br>)\n(?!<\/?(?:p|h[1-6]|ul|ol|li|blockquote|pre|hr))/', "<br>\n", $html);
    
    // Code-Blöcke wieder einsetzen
    foreach ($code_blocks as $key => $block) {
        $html = str_replace("<p>{$key}</p>", $block, $html);
        $html = str_replace($key, $block, $html);
    }
    
    return $html;
}

/**
 * Baut ToC-Array aus Markdown-Headern
 * Gibt Array zurück: [['level'=>1, 'id'=>'...', 'text'=>'...'], ...]
 */
function build_toc(string $md): array {
    $toc = [];
    $lines = explode("\n", $md);
    foreach ($lines as $line) {
        $line = trim($line);
        if (preg_match('/^(#{1,4})\s+(.+)$/', $line, $m)) {
            $level = strlen($m[1]);
            $text = trim($m[2]);
            $id = slugify($text);
            $toc[] = ['level' => $level, 'id' => $id, 'text' => $text];
        }
    }
    return $toc;
}

/**
 * ToC als HTML-String rendern
 */
function render_toc(array $toc, string $title = 'Inhalt'): string {
    if (empty($toc)) return '';
    
    $html = '<nav class="article-toc" aria-label="Inhaltsnavigation">';
    $html .= "<h4>{$title}</h4>";
    $html .= '<ol>';
    
    foreach ($toc as $item) {
        $indent = str_repeat('&nbsp;&nbsp;', $item['level'] - 1);
        $html .= "<li style=\"margin-left:" . (($item['level'] - 1) * 16) . "px\">";
        $html .= "<a href=\"#{$item['id']}\">{$indent}{$item['text']}</a></li>";
    }
    
    $html .= '</ol></nav>';
    return $html;
}

/**
 * Erzeugt einen URL-freundlichen Slug aus Text
 * (für Anker-IDs in Überschriften)
 */
function slugify(string $text): string {
    $text = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
    // Umlaute ersetzen
    $text = str_replace(['ä', 'ö', 'ü', 'ß', 'é', 'è', 'ê', 'à', 'â', 'ù', 'û', 'ç', 'ñ'], 
                         ['ae', 'oe', 'ue', 'ss', 'e', 'e', 'e', 'a', 'a', 'u', 'u', 'c', 'n'], $text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/\s+/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

/**
 * Kurzfassung (Excerpt) eines Artikels erzeugen
 * Extrahiert die ersten ~200 Zeichen als lesbaren Text
 */
function article_excerpt(string $md, int $max = 200): string {
    // Markdown-Syntax entfernen
    $text = preg_replace('/#{1,6}\s+/', '', $md);
    $text = preg_replace('/[*_~`]/', '', $text);
    $text = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $text);
    $text = preg_replace('/^> /m', '', $text);
    $text = preg_replace('/^[*-]\s+/m', '', $text);
    
    $text = trim($text);
    $strlen_fn = function_exists('mb_strlen') ? 'mb_strlen' : 'strlen';
    $substr_fn = function_exists('mb_substr') ? 'mb_substr' : 'substr';
    $strrpos_fn = function_exists('mb_strrpos') ? 'mb_strrpos' : 'strrpos';
    if ($strlen_fn($text) <= $max) return $text;
    
    // Am Wortende abschneiden
    $excerpt = $substr_fn($text, 0, $max);
    $last_space = $strrpos_fn($excerpt, ' ');
    if ($last_space !== false) {
        $excerpt = $substr_fn($excerpt, 0, $last_space);
    }
    
    return $excerpt . '…';
}
