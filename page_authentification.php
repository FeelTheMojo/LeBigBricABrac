<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Le Big Bric à Brac</title>
</head>

<body>

    <header>
        <h2>Le Big Bric à Brac</h2>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="pageadministrateur.html">Espace Administrateur/Rédacteurs</a></li>
            </ul>
        </nav>
    </header>

    <section class="form-add">
        <h2> PAGE DE CONNEXION POUR LES REDAKS</h2>
        <form action="traiter_articles.php" method="POST" enctype="multipart/form-data">
            
            <div class="titre-nouvelle">
                <label for="title"> IDENTIFIANT</label>
                <input type="text" name="title" id="title" required>
                
            </div>

            <div class="contenu-nouvelle">
                <label for="content"> MOT DE PASSE : </label>
                <input type="texte" name="content" id="content" required>
            
            </div>

            <input type="submit" value="Se connecter à la REDAKS">

        
        </form>
    </section>
</body>

</html>