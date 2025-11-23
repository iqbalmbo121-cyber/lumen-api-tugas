<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->post('/test', function () {
    $jari = request('jari');
    $luas = 3.14 * $jari * $jari;

    return response()->json([
        "Luas Lingkaran" => $luas
    ]);
});


$router->get('/luas', function () {
    $jari = request('jari');
    return [
        'luas' => 3.14 * $jari * $jari
    ];
});

$router->post('/keliling', function () {
    $jari = request('jari');
    return [
        'keliling' => 2 * 3.14 * $jari
    ];
});


