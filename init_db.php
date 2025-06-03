<?php
try {
    $db = new PDO('sqlite:articles.db');

    $query_articles = "
    CREATE TABLE IF NOT EXISTS articles (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        content TEXT NOT NULL,
        image TEXT,
        created_by INTEGRER,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        type_content TEXT,
        document TEXT,
        status TEXT DEFAULT 'standby'
    )
    ";

    $query_users = "
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        role TEXT CHECK (role IN ('admin', 'redacteur')) NOT NULL
    )
    ";

    $db->exec($query_articles);
    $db->exec($query_users);

    echo "✅ Base de données initialisée avec succès.";
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>