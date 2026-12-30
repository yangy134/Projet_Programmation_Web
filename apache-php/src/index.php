<?php

session_start();

require 'flight/autoload.php';



Flight::set('flight.handle_errors', false);

$host = "db";
$port = "5432";
$dbname = "mydb";
$user = "postgres";
$mdp = "postgres";

$conn_string = "host={$host} port = {$port} dbname = {$dbname} user = {$user} password = {$mdp}";
$conn = pg_connect($conn_string);



Flight::set("db",$conn);

//Les routes !!

Flight::route('/', function () {
    // Récupère le hall of fame
    $db = Flight::get("db");
    $sql = "SELECT pseudo, (nv1_score + nv2_score + nv3_score + nv4_score) AS score FROM joueur ORDER BY score DESC LIMIT 5";
    $result = pg_query($db, $sql);
    $hallOfFame = pg_fetch_all($result);
    // Récupère le score du joueur sélectionné
    if (isset($_SESSION['user'])) { 
        // On récupère le score du joueur
        $user = $_SESSION['user'];
        $sql = "SELECT (nv1_score + nv2_score + nv3_score + nv4_score) AS score FROM joueur WHERE $1 = pseudo LIMIT 1";
        $result = pg_query_params($db, $sql, array($user));
        $score_joueur = pg_fetch_all($result);
        Flight::render('accueil', ['hallOfFame' => $hallOfFame, "score_joueur" => $score_joueur]);
    } else{
        Flight::render('accueil', ['hallOfFame' => $hallOfFame]);
    }; 
});

Flight::route('POST /inscrit', function () {

    $db = Flight::get("db");

    // On enregistre l'élément créé dans la BDD
    if (isset($_POST['user']) and isset($_POST['pass'])) {

        $user = $_POST['user'];
        $pass = $_POST['pass'];

        // On vérifie que le pseudo n'est pas déjà pris
        $sql = "SELECT * FROM joueur WHERE pseudo = $1";
        $result = pg_query_params($db, $sql, array($user));
        if ($result && pg_num_rows($result)){
            // S'il est déjà pris, on renvoie un pop-up
            echo "<script>
            alert('Ce pseudo est déjà pris!');
            window.location.href = 'inscription';
            </script>";
        }else{
            // Sinon, on enregsitre le nouveau compte et on redirige vers le menu
            $sql = "INSERT INTO joueur (pseudo, mdp, nv1_fini, nv1_score, nv2_fini, nv2_score, nv3_fini, nv3_score, nv4_fini, nv4_score) 
            VALUES ($1, $2, false, 0, false, 0, false, 0, false, 0)";
            $result = pg_query_params($db, $sql, array($user, $pass));
            Flight::redirect('/');
        }
    } 
});

Flight::route('POST /tentative_connexion', function () {
    $db = Flight::get("db");
    // On regarde si le pseudo et le mot de passe sont bien dans la BDD
    $user = $_POST['user'];
    $pass = $_POST['pass']; 

    $sql = "SELECT * FROM joueur WHERE pseudo = $1 AND mdp = $2";
    $result = pg_query_params($db, $sql, array($user, $pass));
    if ($result && pg_num_rows($result)){
        $_SESSION['user'] = $user;
        $_SESSION['pass'] = $pass;
        // S'il existe bien un élément, tout va bien
        Flight::redirect('/');
    } else{
        // Sinon on refuse la connexion
        $_POST['user'] = null;
        $_POST['pass'] = null;
        echo "<script>
            alert('Pseudo ou mot de passe incorrect!');
            window.location.href = 'connexion';
            </script>";
        Flight::render('connexion');
    }
});

// Gestion des connexions

Flight::route('/connexion', function () {
    Flight::render('connexion');
});

Flight::route('/deconnexion', function () {
    if (isset($_SESSION['user'])) { 
        $_SESSION['user'] = null;
    } 
    Flight::redirect('/');
});

Flight::route('/inscription', function () {
    Flight::render('inscription');
});

Flight::route('/score_nv1', function () {
    // On récupère un score actuel si on en a un
    if (isset($_GET['score'])){
        $score_actuel = $_GET['score'];
    }else{
        $score_actuel = 0;
    }
    // On récupère le score dans la requête GET s'il y est
    if (isset($_GET['score']) && isset($_SESSION['user'])){
        $score = $_GET['score'];
        // On modifie le score du joueur et le statut du niveau
        $db = Flight::get("db");
        $user = $_SESSION['user'];
        $sql = "UPDATE joueur SET nv1_score = $1, nv1_fini = $2 WHERE $3 = pseudo AND ($4 > nv1_score)";
        $result = pg_query_params($db, $sql, array($score, true, $user, $score));
    } 
    // Récupère le leaderboard du niveau 1
    $db = Flight::get("db");
    $sql = "SELECT pseudo, nv1_score AS score FROM joueur ORDER BY score DESC LIMIT 5";
    $result = pg_query($db, $sql);
    $lead_nv1 = pg_fetch_all($result);
    // On récupère les score si un joueur est connecté
    if (isset($_SESSION['user'])) { 
        $db = Flight::get("db");
        $user = $_SESSION['user'];
        // On récupère les scores du joueur
        $sql = "SELECT nv1_score FROM joueur WHERE $1 = pseudo LIMIT 1";
        $result = pg_query_params($db, $sql, array($user));
        $score_nv1 = pg_fetch_all($result);
        // Puis on renvoie dans la requête les informations
        Flight::render('score_nv1', ['score_nv1' => $score_nv1, "lead_nv1" => $lead_nv1, "score_actuel" => $score_actuel]);
    }else{
        Flight::render('score_nv1');
    };
});

Flight::route('/score_nv2', function () {
        // On récupère un score actuel si on en a un
    if (isset($_GET['score'])){
        $score_actuel = $_GET['score'];
    }else{
        $score_actuel = 0;
    }
    // On récupère le score dans la requête GET s'il y est
    if (isset($_GET['score']) && isset($_SESSION['user'])){
        $score = $_GET['score'];
        // On modifie le score du joueur et le statut du niveau
        $db = Flight::get("db");
        $user = $_SESSION['user'];
        $sql = "UPDATE joueur SET nv2_score = $1, nv2_fini = $2 WHERE $3 = pseudo AND ($4 > nv2_score)";
        $result = pg_query_params($db, $sql, array($score, true, $user, $score));
    } 
    // Récupère le leaderboard du niveau 2
    $db = Flight::get("db");
    $sql = "SELECT pseudo, nv2_score AS score FROM joueur ORDER BY score DESC LIMIT 5";
    $result = pg_query($db, $sql);
    $lead_nv2 = pg_fetch_all($result);
    // On récupère les score si un joueur est connecté
    if (isset($_SESSION['user'])) { 
        $db = Flight::get("db");
        $user = $_SESSION['user'];
        // On récupère les scores du joueur
        $sql = "SELECT nv2_score FROM joueur WHERE $1 = pseudo LIMIT 1";
        $result = pg_query_params($db, $sql, array($user));
        $score_nv2 = pg_fetch_all($result);
        // Puis on renvoie dans la requête les informations
        Flight::render('score_nv2', ['score_nv2' => $score_nv2, "lead_nv2" => $lead_nv2, "score_actuel" => $score_actuel]);
    }else{
        Flight::render('score_nv2');
    };
});

Flight::route('/niveaux', function () {
    // On récupère les score si un joueur est connecté
    if (isset($_SESSION['user'])) { 
        $db = Flight::get("db");
        $user = $_SESSION['user'];
        // On récupère les scores du joueur
        $sql = "SELECT nv1_score, nv2_score, nv3_score, nv4_score FROM joueur WHERE $1 = pseudo LIMIT 1";
        $result = pg_query_params($db, $sql, array($user));
        $scores_niveaux = pg_fetch_all($result);
        // On récupère les niveaux qu'il a fait
        $sql2 = "SELECT nv1_fini, nv2_fini, nv3_fini, nv4_fini FROM joueur WHERE $1 = pseudo LIMIT 1";
        $result = pg_query_params($db, $sql2, array($user));
        $niveaux_faits = pg_fetch_all($result);
        // Puis on renvoie dans la requête les informations
        Flight::render('niveaux', ['scores_niveaux' => $scores_niveaux, 'niveaux_faits' => $niveaux_faits]);
    } else{
        Flight::render('niveaux');
    }; 
});

Flight::route('/niveau@N', function (string $N) {
    Flight::render('niveau'.$N);
});


Flight::route('GET /api/objets/niveau@N', function (string $N) {
    $db = Flight::get("db");
    $result = pg_query($db, "SELECT id,name,type,valeur,path,ST_X(position::geometry) as lat, ST_Y(position::geometry) as long,minZoom FROM objets WHERE niveau=".$N);
    $objets = pg_fetch_all($result);
    Flight::json($objets);
});

Flight::route("GET /api/objets/niveau@N/@n", function (string $n, string $N) {
    $db = Flight::get("db");
    $result = pg_query($db, "SELECT id,name,type,valeur,path,ST_X(position::geometry) as lat, ST_Y(position::geometry) as long,minZoom FROM objets WHERE niveau=".$N." AND id=".$n);
    $objets = pg_fetch_all($result);
    Flight::json($objets);
});

Flight::start();

?>