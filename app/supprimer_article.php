<?php

if (!isset($_SESSION['user_id'])) {
    header("Location: /index.php?page=page_authentification");
    exit;
}


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID invalide.";
    exit;
}

$id = (int) $_GET['id'];

try {
    $db = new PDO('sqlite:/var/www/data/articles.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

 
    $stmt = $db->prepare("SELECT image, document FROM articles WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($article) {
        if (!empty($article['image'])) {
            $imagePath = __DIR__ . '/../public/' . ltrim($article['image'], '/');
            if (file_exists($imagePath)) {
                unlink($imagePath);
        }
    }
       if (!empty($article['document'])) {
            $documentPath = __DIR__ . '/../public/' . ltrim($article['document'], '/');
            if (file_exists($documentPath)) {
                unlink($documentPath);
            }
        }

        $stmt = $db->prepare("DELETE FROM articles WHERE id = :id");
        $stmt->execute([':id' => $id]);

        header("Location:/index.php?page=liste_articles");
        exit;
    } else {
        echo "Article introuvable.";
    }

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
