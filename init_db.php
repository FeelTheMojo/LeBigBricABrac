<?php 

$db = new SQLite3( 'blog.sqlite');

$db->exec( "CREATE TABLE IF NOT EXISTS users(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    passeword TEXT NOT NULL
    )");



$db->exec( "CREATE TABLE IF NOT EXISTS articles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    contenu TEXT NOT NULL,
    date_publication DATETIME DEFAULT CURRENT_TIMESTAMP)");

    echo "Base de donnée initialiséé avec succès.";
    ?>
