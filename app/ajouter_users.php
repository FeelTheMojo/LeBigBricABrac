<?php
declare(strict_types=1);


$dbDir  = '/var/www/html/data';
$dbPath = $dbDir . '/articles.db';

if (!is_dir($dbDir)) {
    @mkdir($dbDir, 0777, true);
}

try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT CHECK (role IN ('admin', 'redacteur')) NOT NULL
        )
    ");

    $sql = "
        INSERT INTO users (username, password, role)
        VALUES (:u, :p, :r)
        ON CONFLICT(username) DO UPDATE SET
            password = excluded.password,
            role     = excluded.role
    ";
    $stmt = $db->prepare($sql);

    // Admin
    $stmt->execute([
        ':u' => 'admin',
        ':p' => password_hash('motdepasse123', PASSWORD_DEFAULT),
        ':r' => 'admin',
    ]);

    // Rédacteur
    $stmt->execute([
        ':u' => 'redacteur',
        ':p' => password_hash('monmotdepasse456', PASSWORD_DEFAULT),
        ':r' => 'redacteur',
    ]);

    echo "Utilisateurs ajoutés/mis à jour avec succès.";

} catch (PDOException $e) {
    echo "ERREUR : " . $e->getMessage();
}