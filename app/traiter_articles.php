<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/../vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

Configuration::instance([
  'cloud' => [
    'cloud_name' => getenv('CLOUDINARY_CLOUD_NAME') ?: '',
    'api_key' => getenv('CLOUDINARY_API_KEY') ?: '',
    'api_secret' => getenv('CLOUDINARY_API_SECRET') ?: '',
  ],
]);

$created_by = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title= trim($_POST['title'] ?? '');
    $content= trim($_POST['content'] ?? '');
    $type_content= trim($_POST['type_content'] ?? '');

    $imageUrl    = null;
    $documentUrl = null; 

    // --image--
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = new UploadApi();
        $res = $upload->upload($_FILES['image']['tmp_name'], [
            'folder' => 'bric_a_brac/images',
        ]);
        $imageUrl = $res['secure_url'] ?? null;
        if (!$imageUrl) { die("Échec upload image."); }
    }

    // -- doc--
    if (!empty($_FILES['document']['name']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $upload = new UploadApi();
        $resDoc = $upload->upload($_FILES['document']['tmp_name'], [
            'folder'        => 'bric_a_brac/docs',
            'resource_type' => 'raw',
        ]);
        $documentUrl = $resDoc['secure_url'] ?? null;
        if (!$documentUrl) { die("Échec upload document."); }
    }

    // -- bdd--
    try {
        $db = new PDO('sqlite:/var/www/html/data/articles.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare("
            INSERT INTO articles (title, content, image, type_content, created_by, document)
            VALUES (:title, :content, :image, :type_content, :created_by, :document)
        ");
        $stmt->execute([
            ':title'=> $title,
            ':content' => $content,
            ':image'=> $imageUrl,
            ':type_content' => $type_content,
            ':created_by'=> $created_by,
            ':document'=> $documentUrl
        ]);

        header("Location:/index.php?page=liste_articles");
        exit;

    } catch (PDOException $e) {
        die("Erreur base de données : " . $e->getMessage());
    }
}