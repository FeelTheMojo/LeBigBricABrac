<?php
session_start();

$page= $_GET ['page'] ??'home';

$routes = [ 
    'home' => 'home.php', 
    'about' => 'about.php', 
    'contact' => 'contact.php',
    'ajouter_articles' => 'ajouter_articles.php', 
    'dashboard' => 'dashboard.php', 
    'liste_articles' => 'liste_articles.php',
    'page_authentification' => 'page_authentification.php', 
    'supprimer_article' => '../app/supprimer_article.php', 
    'traiter_articles' => '../app/traiter_articles.php',
    'changer_statut' => '../app/changer_statut.php', 
    'init_db' => '../app/init_db.php', 
    'login' => '../app/login.php', 
    'logout' => '../app/logout.php', 
];

if (isset($routes[$page])){

    require $routes[$page];

}else {
    http_response_code(404);
}
?>