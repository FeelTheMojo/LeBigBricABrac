<?php
session_start();

// Vérifier accès
if (!isset($_SESSION['user_id'])) {
    header("Location: pageauthentification.php");
    exit;
}

// Connexion à la base
try {
    $db = new PDO('sqlite:articles.db');
    $articles = $db->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des articles</title>
    <link rel="stylesheet" href="liste_articlescss.css">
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


    <h3>GESTION ARTICLES / NOUVELLES</h3>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Titre</th>
                <th>Type</th>
                <th>Auteur</th>
                <th>Date</th>
                <th>Document</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($articles as $article): ?>
            <tr>
                <td>
                    <?php if (!empty($article['image']) && file_exists($article['image'])): ?>
                        <img src="<?= htmlspecialchars($article['image']) ?>" alt="image">
                    <?php else: ?>
                        Aucune image
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($article['title']) ?></td>
                <td><?= htmlspecialchars($article['type_content']) ?></td>
                <td><?= htmlspecialchars($article['created_by']) ?></td>
                <td><?= htmlspecialchars($article['created_at']) ?></td>
                <td>
                 <?php if (!empty($article['image']) && file_exists($article['document'])): ?>
                        <a href="<?= htmlspecialchars($article['document']) ?>" target="_blank"> Télécharger le document</a>
                    <?php else: ?>
                        Aucun document
                    <?php endif; ?>
                </td>
                <td>
                <?= ucfirst($article['status'] ?? 'standby') ?></td>

                <td>
                    <form action="changer_statut.php" method="POST" style="display:inline;">
                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                    <input type="hidden" name="status" value="standby">
                    <button class="btn-status" type="submit">Stand-by</button>
                </form>

                <form action="changer_statut.php" method="POST" style="display:inline;">
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                <input type="hidden" name="status" value="valide">
                <button class="btn-status" type="submit">Validé</button>
                </form>

                <form action="changer_statut.php" method="POST" style="display:inline;">
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                <input type="hidden" name="status" value="publie">
                <button class="btn-status" type="submit">Publié</button>
                </form>

                    <br>
                    <a href="supprimer_article.php?id=<?= $article['id'] ?>" onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
