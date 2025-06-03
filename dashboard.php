<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: pageauthentification.php"); // ta page de login
    exit;
}

$username = $_SESSION ['username'] ?? '---';
$role = $_SESSION['role'] ?? '---';

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="dashboardcss.css">
</head>
<body>
    <header>
        <h2>Tableau de bord</h2>
         <nav>
            <ul>
                <li><a href="logout.php"> Se déconnecter</a></li>
            </ul>
        </nav>
    </header>

        <div class="dashboard-welcome">
        <h2>Bienvenue <?= htmlspecialchars($username) ?> !</h2>
        <p>Vous êtes connecté en tant que <?= htmlspecialchars($role) ?>.</p>
        </div>

        <div class="dashboard-list">
            <button ><a href="ajouter_articles.php">AJOUTER ARTICLES OU NOUVELLES</a></button>
            <button ><a href="liste_articles.php">CONSULTER ARTICLES OU NOUVELLES</a></button>
        </div>

</body>
</html>