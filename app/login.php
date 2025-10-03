<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new PDO('sqlite:/var/www/html/data/articles.db');
        
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
    
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location:/index.php?page=dashboard");
            exit;
        } else {
            echo "<p style='color:red;'> Identifiants ou mot de passe incorrects .</p>";
        }

    } catch (PDOException $e) {
        echo " ERREUR DB : " . $e->getMessage();
    }
}
?>
