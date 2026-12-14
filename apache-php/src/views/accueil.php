<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style_navigation.css">
    <link rel="stylesheet" href="assets/style_accueil.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mogra&display=swap" rel="stylesheet">
    <title>Escape Game</title>
</head>
<body>

    <header>
        <nav>
            <a href="/">
                <img src="images/Logo-escapegame-blanc.png" alt="logo de l'escape game">
            </a>
            <ul>
                <li>La meilleure escape game du monde!!!</li>
            </ul>
            <?php 
                    if(isset($_POST['user'])){
                    $_SESSION['user'] = $_POST['user'];
                    };
                    if (isset($_SESSION['user'])) { 
                    ?>
                        <form action="/connexion">
                            <button type="submit"> Bonjour <?php echo $_SESSION['user'] ?> </button>
                        </form> 
                    <?
                    } else { 
                    ?> 
                    <form action="/connexion">
                        <button type="submit">Se connecter</button>
                    </form>
                    <?
                    } 
                ?> 
        </nav>
    </header>

    <div class="contenu">

        <h1>Salut à toi jeune voleur !</h1>

        <div class="menu_jeu">
            <a class="jouer" href="/niveaux">
                <div id='imageVoleur'>
                    <p id='texteJouer'>Jouer</p>
                </div>
            </a>
        </div>

        <div class="hall_of_fame">
            <h2> Hall of fame ! </h2>
            <p>All time</p>
            <?php if (!empty($score_joueur)) :  ?> <p id="score_joueur"> Votre score : <?= htmlspecialchars($score_joueur[0]['score']) ?> points </p> <?php endif; ?> 
            <?php if (!empty($hallOfFame)) : ?>
                <ul>
                    <?php foreach ($hallOfFame as $joueur) : ?>
                        <li  <?php if (isset($_SESSION['user']) && $joueur['pseudo'] == $_SESSION['user']) : ?> class="connecte" <?php endif; ?> >
                            <?= htmlspecialchars($joueur['pseudo']) ?> : <?= htmlspecialchars($joueur['score']) ?> points
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p> Aucun score enregistré ! </p>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>