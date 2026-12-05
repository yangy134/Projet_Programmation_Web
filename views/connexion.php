<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style_navigation.css">
    <link rel="stylesheet" href="assets/style_connexion.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mogra&display=swap" rel="stylesheet">
    <title>Connexion - scape game</title>
</head>
<body>
    <header>
        <nav>
            <a href="/Projet_web/Projet_Programmation_Web/">
                <img src="assets/Logo-escapegame-blanc.png" alt="logo de l'escape game">
            </a>
            <ul>
                <li>La meilleure escape game du monde!!!</li>
            </ul>
            <form action="/Projet_web/Projet_Programmation_Web/connexion" method="get">
                <button type="submit">Se connecter</button>
            </form>
        </nav>
    </header>
    <div class="connexion">
        <form action="/Projet_web/Projet_Programmation_Web/">
            <label>Ton nom: <input type="text" name="user"></label><br>
            <label>Ton mot de passe: <input type="password" name="pass" ></label><br>
            <button>Envoyer</button>
        </form>
    </div>
    <p>bonsoir world!!</p>
</body>
</html>