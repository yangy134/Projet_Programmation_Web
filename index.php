<?php
session_start();

require 'flight/autoload.php';

Flight::set('flight.handle_errors', false);



//Les routes !!

Flight::route('/', function () {
    Flight::render('accueil');
});


Flight::start();

?>