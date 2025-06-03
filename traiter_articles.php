<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $type_content = $_POST['type_content'] ?? '';
    $imagePath = null;

    // Gérer l'upload d'image
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = basename($_FILES['image']['name']);
        $uniqueName = uniqid() . "_" . $filename;
        $targetFile = $targetDir . $uniqueName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            echo "Erreur lors de l'upload de l'image.";
            exit;
        }
    }

    // Insérer les données dans la base SQLite
    try {
        $db = new PDO('sqlite:articles.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare("INSERT INTO articles (title, content, image, type_content) VALUES (:title, :content, :image, :type_content)");
        $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':image' => $imagePath,
            ':type_content' => $type_content,
            
        ]);

        echo "Article ajouté avec succès.";
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>