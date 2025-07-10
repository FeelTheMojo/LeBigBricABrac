<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
    <title>Le Big Bric à Brac</title>
</head>

<body>

    <header>
        <h2><a href="index.html">Le Big Bric à Brac</a></h2>
        <nav>
            <ul>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="form-add">
        <h2> PAGE DE CONNEXION POUR LES REDAKS</h2>

        <form action="/app/login.php" method="POST">    
            <div class="titre-nouvelle">
                <label for="username"> IDENTIFIANT</label>
                <input type="text" name="username" id="username" required>
                
            </div>

            <div class="contenu-nouvelle">
                <label for="password"> MOT DE PASSE : </label>
                <input type="password" name="password" id="password" required>
            
            </div>

            <input type="submit" value="Se connecter à la REDAKS">

        
        </form>
    </section>
</body>

</html>