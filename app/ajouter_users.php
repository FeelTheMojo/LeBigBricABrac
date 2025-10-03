<?php 
try{
    $db = new PDO('sqlite:/var/www/html/data/articles.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $usernameAdmin ='admin';
    $passwordAdmin = password_hash('motdepasse123', PASSWORD_DEFAULT);
    $roleAdmin = 'admin';

    $stmt =$db->prepare("INSERT INTO users (username,password,role) VALUES (?, ? ,?)");
    $stmt->execute([$usernameAdmin, $passwordAdmin, $roleAdmin]);
    echo "Admin ajouté avec succès.";

    $usernameRedac= 'redacteur';
    $passwordRedac = password_hash('monmotdepasse456', PASSWORD_DEFAULT);
    $roleRedac= 'redacteur';

    $stmt =$db->prepare("INSERT INTO users (username,password,role) VALUES (?, ? ,?)");
    $stmt->execute([$usernameRedac, $passwordRedac, $roleRedac]);
    echo " Rédak ajouté avec succès.";

}  catch
    (PDOException $e) {
    echo "ERREUR : " .$e->getMessage();
    }
?>