<?php
require_once __DIR__ . '/db.php';

function getContent($page, $section = null) {
    global $pdo;
    
    try {
        if ($section) {
            $stmt = $pdo->prepare("SELECT * FROM content WHERE page = ? AND section = ? ORDER BY id DESC LIMIT 1");
            $stmt->execute([$page, $section]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM content WHERE page = ? ORDER BY id DESC LIMIT 1");
            $stmt->execute([$page]);
        }
        
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

function getAllContent($page) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM content WHERE page = ? ORDER BY id ASC");
        $stmt->execute([$page]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getContentBySection($page, $section) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM content WHERE page = ? AND section = ? ORDER BY id ASC");
        $stmt->execute([$page, $section]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function displayContent($text, $allowHtml = false) {
    if ($allowHtml) {
        echo $text;
    } else {
        echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

function displayTitle($title, $tag = 'h2') {
    if ($title) {
        echo "<{$tag}>" . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "</{$tag}>";
    }
}

