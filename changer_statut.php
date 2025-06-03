<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['article_id'] ?? null;
    $status = $_POST['status'] ?? null;

    if ($id && in_array($status, ['standby', 'valide', 'publie'])) {
        try {
            $db = new PDO('sqlite:articles.db');
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $db->prepare("UPDATE articles SET status = :status WHERE id = :id");
            $stmt->execute([
                ':status' => $status,
                ':id' => $id
            ]);

            // Redirection vers la liste ou confirmation
            header('Location: liste_articles.php'); // à adapter selon ta page
            exit;

        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
        }
    } else {
        echo "Requête invalide.";
    }
}
?>
