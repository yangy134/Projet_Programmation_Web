<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style_navigation.css">
    <link rel="stylesheet" href="assets/style_score.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mogra&display=swap" rel="stylesheet">
    <title>Score</title>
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
        <p id="bravo"> Bravo ! Tu as réussi !</p>
        <div class="affichage_score" id="nv2">
            <h2 id="titre">Tu as braqué le musée Jacques Chirac !!</h2>
            <div class="grid_herisson">
                <img src="../images/herisson.png" alt="un herisson">
                <p>Nouveaux hérissons trouvés: </p>
                <p>0</p>
            </div>

            <div class="recap">
                <h2>Récap' des scores</h2>
                <p id="score_actuel"> Cette partie: <?php if (!empty($score_actuel)) : ?> <?= htmlspecialchars($score_actuel)?> <?php else: ?> 0 <?php endif; ?> </p>
                <p id="meilleur_score"> Ton meilleur score: <?php if (!empty($score_nv2)) : ?> <?= htmlspecialchars($score_nv2[0]['nv2_score'])?> <?php else: ?> 0 <?php endif; ?> </p>
            </div>

            <div class="leaderboard_niveau">
                <h2>Leaderboard du niveau</h2>
                    <?php if (!empty($lead_nv2)) : ?>
                        <ul>
                            <?php foreach ($lead_nv2 as $joueur) : ?>
                                <li  <?php if (isset($_SESSION['user']) && $joueur['pseudo'] == $_SESSION['user']) : ?> class="connecte" <?php endif; ?> >
                                    <?= htmlspecialchars($joueur['pseudo']) ?> : <?= htmlspecialchars($joueur['score']) ?> points
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <p> Aucun score enregistré ! </p>
                    <?php endif; ?>
                </div>

                <form action="/niveaux">
                    <button> Retourner sur la page des niveaux</button>
                </form>

            </div>
        </div>


    <canvas id="canvas-confettis" style="position:fixed; top:0; left:0; width:100%; height:100%; pointer-events:none; z-index:9999;"></canvas>
    <script src="scripts/confettis.js"></script>

        </div>
    </div>

    
</body>
</html>