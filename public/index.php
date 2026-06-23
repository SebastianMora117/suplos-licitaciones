<?php
require_once __DIR__ . '/../core/Bootstrap.php';
require_once __DIR__ . '/../core/Router.php';

use App\Controllers\OfertaController;
use App\Controllers\ActividadController;

$router = new Router();

// API JSON
$router->get('/api/ofertas',         [OfertaController::class,    'index']);
$router->get('/api/ofertas/show',    [OfertaController::class,    'show']);
$router->post('/api/ofertas/store',  [OfertaController::class,    'store']);
$router->post('/api/ofertas/update', [OfertaController::class,    'update']);
$router->get('/api/ofertas/export',  [OfertaController::class,    'export']);
$router->get('/api/actividades',     [ActividadController::class, 'index']);

// Vistas
$router->get('/',               fn() => require __DIR__ . '/../views/ofertas/index.php');
$router->get('/ofertas',        fn() => require __DIR__ . '/../views/ofertas/index.php');
$router->get('/ofertas/create', fn() => require __DIR__ . '/../views/ofertas/create.php');
$router->get('/ofertas/edit',   fn() => require __DIR__ . '/../views/ofertas/edit.php');
$router->get('/ofertas/show',   fn() => require __DIR__ . '/../views/ofertas/show.php');

$router->resolve($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);