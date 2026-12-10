<?php

session_start();

require 'flight/autoload.php';

/*

Flight::set('flight.handle_errors', false);

$host = "db";
$port = "5432";
$dbname = "mydb";
$user = "postgres";
$mdp = "postgres";

$conn_string = "host={$host} port = {$port} dbname = {$dbname} user = {$user} password = {$mdp}";
$conn = pg_connect($conn_string);

Flight::set("db",$conn);*/

//Les routes !!

Flight::route('/', function () {
    Flight::render('accueil');
});

Flight::route('POST /', function () {
    Flight::render('accueil');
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


Flight::route('/niveaux', function () {
    Flight::render('niveaux');
});

Flight::route('/niveau1', function () {
    Flight::render('niveau1');
});


Flight::route('GET /api/objets/niveau1', function () {
    $db = Flight::get("db");
    $result = pg_query($db, "SELECT id,name,type,valeur,path,ST_X(position::geometry) as lat, ST_Y(position::geometry) as long,minZoom FROM objets WHERE niveau=1");
    $objets = pg_fetch_all($result);
    Flight::json($objets);
});

Flight::route("GET /api/objets/niveau1/@N", function (string $N) {
    $db = Flight::get("db");
    $result = pg_query($db, "SELECT id,name,type,valeur,path,ST_X(position::geometry) as lat, ST_Y(position::geometry) as long,minZoom FROM objets WHERE niveau=1 AND id=".$N);
    $objets = pg_fetch_all($result);
    Flight::json($objets);
});

Flight::start();

?>