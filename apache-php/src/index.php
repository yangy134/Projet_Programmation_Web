<?php

session_start();

require 'flight/autoload.php';

Flight::set('flight.handle_errors', false);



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


Flight::start();

?>