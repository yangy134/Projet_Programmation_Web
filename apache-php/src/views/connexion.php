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
    <div class="connexion">
        <?php 
            if(isset($_POST['user'])){
            $_SESSION['user'] = $_POST['user'];
            };
            if (isset($_SESSION['user'])) { 
            ?>
                <form action="/deconnexion">
                    <button type="submit"> Se déconnecter </button>
                </form> 
            <?
            } else { 
            ?> 
            <form action="/tentative_connexion" method=post>
                <label>Ton nom: <input type="text" name="user"></label><br>
                <label>Ton mot de passe: <input type="password" name="pass" ></label><br>
                <button>Envoyer</button>
            </form>
            <?
            } 
        ?>
        <p>Pas encore inscrit ?</p>
        <form action="/inscription">
            <button>Inscris-toi !</button>
        </form>
        <form action="/score_nv1">
            <button>accès score nv1 (pour test)</button>
        </form>
    </div>
    <p>bonsoir world!!</p>
</body>
</html>