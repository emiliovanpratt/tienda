<?php 
use Core\Router;
use App\Http\LandingController;

$router->get('/', [LandingController::class, 'index'], 'home');
$router->get('/products', [LandingController::class, 'index'], 'product');
