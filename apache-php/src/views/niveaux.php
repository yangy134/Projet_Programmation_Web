<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style_navigation.css">
    <link rel="stylesheet" href="assets/style_niveaux.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mogra&display=swap" rel="stylesheet">
    <title>Document</title>
</head>
<body>

    <header>
        <nav>
            <a href="../src/">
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
                        <form action="../src/connexion">
                            <button type="submit"> Bonjour <?php echo $_SESSION['user'] ?> </button>
                        </form> 
                    <?
                    } else { 
                    ?> 
                    <form action="../src/connexion">
                        <button type="submit">Se connecter</button>
                    </form>
                    <?
                    } 
                ?>
        </nav>
    </header>

    <div class="contenu">
        <h1>Choisis ton niveau !</h1>
        <div class="choix_niveaux">

            <a class="niveau" href="../src/niveau1">
                <img src="https://s3.travel-cdn.net/pictures/22891/raw_edited.jpg?rev=7" alt="">
                <p> Niveau 1: Un braquage trop facile ...</p>
                <p> Score: 0 </p>
            </a>

            <a class="niveau">
                <img src="https://cdn.generationvoyage.fr/2025/02/Entree-du-Temple-de-Louxor-au-coucher-de-soleil-en-Egypte.jpeg" alt="">
                <p> Niveau 2: Ces trucs pointus là ? </p>
                <p> Score: 0 </p>
            </a>

            <a class="niveau">
                <img src="https://media.vanityfair.fr/photos/60d34cccb8495767dcde9498/1:1/w_630,h_630,c_limit/vf_titanicrevelationsslider_5972.jpeg" alt="">
                <p> Niveau 3: Jack ! Je vole !</p>
                <p> Score: 0 </p>
            </a>

            <a class="niveau">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSzFi-nk2lY_0v0VLsGGqKs1Oq007F6OMAutec863rYbw&s" alt="">
                <p> Niveau 4: Enchanté, moi c'est Chirac ! </p>
                <p> Score: 0 </p>
            </a>

        </div>
    </div>
</body>
</html>