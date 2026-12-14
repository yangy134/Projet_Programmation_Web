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
        <h1>Choisis ton niveau !</h1>
        <div class="choix_niveaux">

            <a class="niveau" href="/niveau1">
                <img src="https://s3.travel-cdn.net/pictures/22891/raw_edited.jpg?rev=7" alt="">
                <p> Niveau 1: Un braquage trop facile ...</p>
                <?php if ((!empty($niveaux_faits[0]['nv1_fini'])) && ($niveaux_faits[0]['nv1_fini'] === 't')) : ?>
                    <p> Score: <?php if (!empty($scores_niveaux)) : ?> <?= htmlspecialchars($scores_niveaux[0]['nv1_score'])?> <?php else: ?> 0 <?php endif; ?> </p>
                <?php else: ?>
                    <p> Pas de score </p>
                <?php endif; ?>
            </a>

            <a class="niveau" href="/niveau2">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSzFi-nk2lY_0v0VLsGGqKs1Oq007F6OMAutec863rYbw&s" alt="">
                <p> Niveau 2: Enchanté, moi c'est Chirac ! </p>
                <?php if ((!empty($niveaux_faits[0]['nv2_fini'])) && ($niveaux_faits[0]['nv2_fini'] === 't')) : ?>
                    <p> Score: <?php if (!empty($scores_niveaux)) : ?> <?= htmlspecialchars($scores_niveaux[0]['nv2_score'])?> <?php else: ?> 0 <?php endif; ?> </p>
                <?php else: ?>
                    <p> Pas de score </p>
                <?php endif; ?>
            </a>

            <div class="blocage">
                <a class="niveau">
                    <img src="https://cdn.generationvoyage.fr/2025/02/Entree-du-Temple-de-Louxor-au-coucher-de-soleil-en-Egypte.jpeg" alt="">
                    <p> Niveau 3: Ces trucs pointus là ? </p>
                    <?php if ((!empty($niveaux_faits[0]['nv3_fini'])) && ($niveaux_faits[0]['nv3_fini'] === 't')) : ?>
                        <p> Score: <?php if (!empty($scores_niveaux)) : ?> <?= htmlspecialchars($scores_niveaux[0]['nv3_score'])?> <?php else: ?> 0 <?php endif; ?> </p>
                    <?php else: ?>
                        <p> Pas de score </p>
                    <?php endif; ?>
                </a>
            </div>

            <div class="blocage">
                <a class="niveau">
                    <img src="https://media.vanityfair.fr/photos/60d34cccb8495767dcde9498/1:1/w_630,h_630,c_limit/vf_titanicrevelationsslider_5972.jpeg" alt="">
                    <p> Niveau 4: Jack ! Je vole !</p>
                    <?php if ((!empty($niveaux_faits[0]['nv4_fini'])) && ($niveaux_faits[0]['nv4_fini'] === 't')) : ?>
                        <p> Score: <?php if (!empty($scores_niveaux)) : ?> <?= htmlspecialchars($scores_niveaux[0]['nv4_score'])?> <?php else: ?> 0 <?php endif; ?> </p>
                    <?php else: ?>
                        <p> Pas de score </p>
                    <?php endif; ?>
                </a>
            </div>

        </div>
    </div>
</body>
</html>