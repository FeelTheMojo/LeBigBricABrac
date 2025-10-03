<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new PDO('sqlite:/var/www/html/data/articles.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Nettoyage des entrées
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');


        if ($username === '' || $password === '') {
            echo "<p style='color:red;'>Merci de remplir tous les champs.</p>";
            exit;
        }

        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            // Enregistrer l’utilisateur en session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];

            header("Location:/index.php?page=dashboard");
            exit;
        } else {
            echo "<p style='color:red;'>Identifiants ou mot de passe incorrects.</p>";
        }

    } catch (PDOException $e) {
        http_response_code(500);
        echo "ERREUR DB : " . htmlspecialchars($e->getMessage());
    }
}
?>