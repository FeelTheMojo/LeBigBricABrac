<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /app/page_authentification.php"); // ta page de login
    exit;
}

$username = $_SESSION ['username'] ?? '---';
$role = $_SESSION['role'] ?? '---';

?>
<?php

try {
    $db = new PDO('sqlite:/var/www/data/articles.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->query("SELECT * FROM articles ORDER BY created_at DESC");
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="/dashboardcss.css">
</head>
<body>
    <header>
        <h2>Tableau de bord</h2>
         <nav>
            <ul>
                <li><a href="/app/logout.php"> Se déconnecter</a></li>
            </ul>
        </nav>
    </header>

       <?php if ($username !== '---' && $role !== '---'): ?>
    <div class="dashboard-welcome">
        <h2>Bienvenue <?= htmlspecialchars($username) ?> !</h2>
        <p>Vous êtes connecté en tant que <?= htmlspecialchars($role) ?>.</p>
    </div>
<?php endif; ?>

        <div class="dashboard-list">
            <button ><a href="/app/ajouter_articles.php">AJOUTER ARTICLES OU NOUVELLES</a></button>
            <button ><a href="/app/liste_articles.php">CONSULTER ARTICLES OU NOUVELLES</a></button>
        </div>

</body>
</html>