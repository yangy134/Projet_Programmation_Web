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
                <img src="../images/louvre.avif" alt="">
                <p> Niveau 1: Un braquage trop facile ...</p>
                <?php if ((!empty($niveaux_faits[0]['nv1_fini'])) && ($niveaux_faits[0]['nv1_fini'] === 't')) : ?>
                    <p> Score: <?php if (!empty($scores_niveaux)) : ?> <?= htmlspecialchars($scores_niveaux[0]['nv1_score'])?> <?php else: ?> 0 <?php endif; ?> </p>
                <?php else: ?>
                    <p> Pas de score </p>
                <?php endif; ?>
            </a>

            <a class="niveau" href="/niveau2">
                <img src="../images/chirac.jpg" alt="">
                <p> Niveau 2: Enchanté, moi c'est Chirac ! </p>
                <?php if ((!empty($niveaux_faits[0]['nv2_fini'])) && ($niveaux_faits[0]['nv2_fini'] === 't')) : ?>
                    <p> Score: <?php if (!empty($scores_niveaux)) : ?> <?= htmlspecialchars($scores_niveaux[0]['nv2_score'])?> <?php else: ?> 0 <?php endif; ?> </p>
                <?php else: ?>
                    <p> Pas de score </p>
                <?php endif; ?>
            </a>

            <div class="blocage">
                <a class="niveau">
                    <img src="../images/temple_egypte.jpeg" alt="">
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
                    <img src="../images/titanic.webp" alt="">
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