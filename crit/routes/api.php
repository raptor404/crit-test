<?php


/** @var \Laravel\Lumen\Routing\Router $router */


$router->get('/spin', 'SpinController@spin');
$router->get('/cashout', 'SpinController@cashOut');
