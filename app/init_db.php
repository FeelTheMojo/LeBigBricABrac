<?php
$dbPath = '/var/www/html/data/articles.db';

try {
    // utilise bien $dbPath ici
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query_articles = "
    CREATE TABLE IF NOT EXISTS articles (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        content TEXT NOT NULL,
        image TEXT,
        created_by INTEGER,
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

    echo "Base de données initialisée. c'est good :)";
} catch (PDOException $e) {
    echo "Base de donnée non initialisé, c'est pas good -_-' : " . $e->getMessage();
}