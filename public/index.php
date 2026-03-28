<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
}

$router = new Router();
$router->get('/', 'HomeController@index');
$router->get('/flights', 'FlightsController@index');
$router->get('/hotels', 'HotelsController@index');
$router->post('/hotels', 'HotelsController@store');
$router->post('/hotels/delete', 'HotelsController@delete');
$router->get('/experiences', 'ExperiencesController@index');
$router->post('/experiences', 'ExperiencesController@store');
$router->post('/experiences/delete', 'ExperiencesController@delete');
$router->get('/manage', 'PagesController@manage');
$router->get('/booking', 'PagesController@booking');
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');
$router->get('/signup', 'AuthController@signup');
$router->post('/signup', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');
$router->get('/api/flights', 'ApiController@flights');
$router->get('/api/cities', 'ApiController@cities');
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
