<?php




ini_set('upload_max_filesize', '10M');
ini_set('post_max_size', '12M');

$created_by = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $type_content = trim($_POST['type_content'] ?? '');

    $imagePath = null;
    $documentPath = null;

    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }


    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imageName = uniqid() . '_' . basename($_FILES['image']['name']);
            $targetImagePath = $uploadDir . $imageName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetImagePath)) {
                $imagePath = 'uploads/' . $imageName;
            } else {
                echo "Erreur lors de l'upload de l'image.";
                exit;
            }
        } else {
            echo "Erreur de téléchargement image : " . $_FILES['image']['error'];
            exit;
        }
    }


    if (!empty($_FILES['document']['name'])) {
        if ($_FILES['document']['error'] === UPLOAD_ERR_OK) {
            $docName = uniqid() . '_' . basename($_FILES['document']['name']);
            $targetDocPath = $uploadDir . $docName;

            if (move_uploaded_file($_FILES['document']['tmp_name'], $targetDocPath)) {
                $documentPath = 'uploads/' . $docName;
            } else {
                echo "Erreur lors de l'upload du document.";
                exit;
            }
        } else {
            echo "Erreur de téléchargement document : " . $_FILES['document']['error'];
            exit;
        }
    }

    try {
        $db = new PDO('sqlite:/var/www/data/articles.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare("INSERT INTO articles (title, content, image, type_content, created_by, document)
                              VALUES (:title, :content, :image, :type_content, :created_by, :document)");
        $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':image' => $imagePath,
            ':type_content' => $type_content,
            ':created_by' => $created_by,
            ':document' => $documentPath
        ]);

        header("Location:/index.php?page=liste_articles");
         exit;

    } catch (PDOException $e) {
        echo "Erreur base de données : " . $e->getMessage();
    }
}
?>