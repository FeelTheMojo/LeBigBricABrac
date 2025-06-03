<?php
ini_set('upload_max_filesize', '10M');
ini_set('post_max_size', '12M');

session_start();
$created_by = $_SESSION['user_id'] ?? null; // Assure-toi que la session est bien démarrée et que user_id existe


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

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo "Erreur de téléchargement : " . $_FILES['image']['error'];
    exit;
}
$documentPath = null;

if (!empty($_FILES['document']['name'])) {
    $docDir = "documents/";
    
    if (!is_dir($docDir)) {
        mkdir($docDir, 0755, true);
    }

    $docName = basename($_FILES['document']['name']);
    $uniqueDoc = uniqid() . "_" . $docName;
    $docFile = $docDir . $uniqueDoc;

    if ($_FILES['document']['error'] !== UPLOAD_ERR_OK) {
        echo "Erreur lors de l'upload du document : " . $_FILES['document']['error'];
        exit;
    }

    if (move_uploaded_file($_FILES['document']['tmp_name'], $docFile)) {
        $documentPath = $docFile;
    } else {
        echo "Erreur lors de l'enregistrement du fichier.";
        exit;
    }
}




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

        $stmt = $db->prepare("INSERT INTO articles (title, content, image, type_content, created_by, document) VALUES (:title, :content, :image, :type_content, :created_by, :document)");
        $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':image' => $imagePath,
            ':type_content' => $type_content,
            ':created_by' => $created_by,
            ':document' => $documentPath
            
        ]);

        echo "Article ajouté avec succès.";
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>