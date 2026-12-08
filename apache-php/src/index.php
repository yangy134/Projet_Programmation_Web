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

Flight::route('/niveau1', function () {
    Flight::render('niveau1');
});

Flight::route('GET /api/objets', function () {
    $db = Flight::get("db");
    $result = pg_query($db, "SELECT * FROM objets");
    $objets = pg_fetch_all($result);
    Flight::json($objets);
});

Flight::start();

?>