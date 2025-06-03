<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ajouter-articlescss.css">

    <title>Ajouter un article ou une nouvelle</title>
</head>

<body>
    <header>
        <h2>Le Big Bric à Brac</h2>
        <nav>
            <ul>
                <li> <a href="page_authentification.php">Se déconnecter</a></li>
            </ul>
        </nav>
    </header>

    <section class="form-add">
        <h2> Ajouter un article / ou une Long Story Short</h2>
        <form action="traiter_articles.php" method="POST" enctype="multipart/form-data">
            
            <div class="titre-nouvelle">
                <label for="title"> Titre de l'article / nouvelle :</label>
                <input type="text" name="title" id="title" required>
                
            </div>

            <select name="type_content" id="type_content" required>
                <option value="article">Article</option>
                <option value="nouvelle">Nouvelle</option>
            </select>


            <div class="contenu-nouvelle">
                <label for="content" required> Contenu du post : </label>
                <textarea name="content" id="content" rows="20" cols="70"></textarea>
            
            </div>

            <div class="couverture">
                <label for="image"></label>
            <input type="file" name="image" id="image" required>
            </div>

            <input type="submit" value="Envoyer l'article/nouvelle dans la zone d'attente">

        </form>

    </section>


</body>

</html>