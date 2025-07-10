<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: /app/page_authentification.php");
    exit;
}


try {
    $db = new PDO('sqlite:/var/www/data/articles.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $articles = $db->query("
    SELECT a.*, u.username
    FROM articles a
    LEFT JOIN users u ON a.created_by = u.id
    ORDER BY a.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
}
catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des articles</title>
    <link rel="stylesheet" href="/liste_articlescss.css">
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
                    <?php
                        $imageRelPath = $article['image'] ?? '';
                        $imageWebPath = '/' . ltrim($imageRelPath, '/'); // pour <img src="">
                        $imageFilePath = __DIR__ . '/../' . ltrim($imageRelPath, '/'); // pour file_exists()

                        if (!empty($imageRelPath) && file_exists($imageFilePath)): ?>
                            <img src="/<?= htmlspecialchars($article['image']) ?>" alt="image" style="max-height: 100px;">
                        <?php else: ?>
                        Aucune image
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($article['title']) ?></td>
                <td><?= htmlspecialchars($article['type_content']) ?></td>
                <td><?= htmlspecialchars($article['username']?? 'Inconnu') ?></td>
                <td><?= htmlspecialchars($article['created_at']) ?></td>
                <td>



                 <?php
                    $docRelPath = $article['document'] ?? '';
                    $docWebPath = '/' . ltrim($docRelPath, '/');
                    $docFilePath = __DIR__ . '/../' . ltrim($docRelPath, '/');

                    if (!empty($docRelPath) && file_exists($docFilePath)): ?>
                        <a href="/<?= htmlspecialchars($article['document']) ?>" target="_blank">Télécharger document</a>
                    <?php else: ?>
                    Aucun document
                <?php endif; ?>

                </td>
                <td>
                <?= ucfirst($article['status'] ?? 'standby') ?></td>

                <td>
                    <form action="/app/changer_statut.php" method="POST" style="display:inline;">
                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                    <input type="hidden" name="status" value="standby">
                    <button class="btn-status" type="submit">Stand-by</button>
                </form>

                <form action="/app/changer_statut.php" method="POST" style="display:inline;">
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                <input type="hidden" name="status" value="valide">
                <button class="btn-status" type="submit">Validé</button>
                </form>

                <form action="/app/changer_statut.php" method="POST" style="display:inline;">
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                <input type="hidden" name="status" value="publie">
                <button class="btn-status" type="submit">Publié</button>
                </form>

                    <br>
                    <a href="/app/supprimer_article.php?id=<?= $article['id'] ?>" onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>