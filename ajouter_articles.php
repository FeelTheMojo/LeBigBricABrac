<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <title>Ajouter un article ou une nouvelle</title>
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
    
    <div class="bienvenu">
    <h2>Bienvenu membre REDAKS</h2>
    <a href="deconnexion.php">Se déconnecter</a>
    </div>


    <section class="form-add">
        <h2> Ajouter un article / ou une Long Story Short</h2>
        <form action="traiter_articles.php" method="POST" enctype="multipart/form-data">
            
            <div class="titre-nouvelle">
                <label for="title"> Titre de la nouvelle :</label>
                <input type="text" name="title" id="title" required>
                
            </div>

            <div class="contenu-nouvelle">
                <label for="content"> Contenu de la nouvelle : </label>
                <textarea name="content" id="content" rows="20" cols="70"></textarea>
            
            </div>

            <div class="couverture">
                <label for="image"></label>
            <input type="file" name="image" id="image">
            </div>

            <input type="submit" value="Publier la nouvelle/article">

        
        </form>

    </section>


</body>

</html>