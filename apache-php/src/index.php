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
    Flight::render('accueil');
});

Flight::route('/connexion', function () {
    Flight::render('connexion');
});

Flight::route('/niveaux', function () {
    Flight::render('niveaux');
});

Flight::route('/niveau@n', function (string $n) {
    Flight::render('niveau'.$n);
});


Flight::route('GET /api/objets/niveau@n', function (string $n) {
    $db = Flight::get("db");
    $result = pg_query($db, "SELECT id,name,type,valeur,path,ST_X(position::geometry) as lat, ST_Y(position::geometry) as long,minZoom FROM objets WHERE niveau=".$n);
    $objets = pg_fetch_all($result);
    Flight::json($objets);
});

Flight::route("GET /api/objets/niveau@n/@id", function (string $id,string $n) {
    $db = Flight::get("db");
    $result = pg_query($db, "SELECT id,name,type,valeur,path,ST_X(position::geometry) as lat, ST_Y(position::geometry) as long,minZoom FROM objets WHERE niveau='.$n.' AND id=".$id);
    $objets = pg_fetch_all($result);
    Flight::json($objets);
});

Flight::start();

?>