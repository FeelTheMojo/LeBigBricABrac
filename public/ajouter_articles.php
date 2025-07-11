<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">

    <title>Ajouter un article ou LSS</title>
</head>

<body>
    <header>
        <h2>Le Big Bric à Brac</h2>
        <nav>
            <ul>
                <li><a href="/dashboard.php">Retour au tableau de bord</a></li>
                <li><a href="index.php?page=logout">Se déconnecter</a></li>
            </ul>
        </nav>
    </header>

    <section class="form-add">
        <h2> Ajouter un article / ou une Long Story Short</h2>
        <form action="index.php?page=traiter_articles" method="POST" enctype="multipart/form-data">
            
            <div class="titre-nouvelle">
                <label for="title"> TITRE ARTICLE/ LSS :</label>
                <input type="text" name="title" id="title" required>
                
            </div>

            <label for="type_content">SELECTIONNER LE TYPE DE CONTENU :</label>
            <select name="type_content" id="type_content" required>
                <option value="">--CHOISIR UN TYPE DE PUBLICATION--</option>
                <option value="article">ARTICLE</option>
                <option value="nouvelle">NOUVELLE</option>
            </select>


            <div class="contenu-nouvelle">
                <label for="content">Résumé :</label>
                <textarea name="content" id="document" rows="6"  placeholder="Résumé" required></textarea>
            </div>

            <div class="contenu-nouvelle">
                <label for="document">AJOUTER LE FICHIER CONTENANT ARTICLE/LSS:</label>
                <input type="file" name="document" id="document" accept=".pdf,.doc,.docx" required>
            </div>

            <div class="couverture">
            <label for="image">AJOUTER UNE IMAGE DE COUVERTURE :</label>
            <input type="file" name="image" id="image" required>
            </div>

            <input type="submit" value="Envoyer l'article/nouvelle dans la zone d'attente">

        </form>

    </section>


</body>

</html>