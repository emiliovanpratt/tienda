<?php 
require_once __DIR__ . '/../vendor/autoload.php';
$router = require_once __DIR__ . '/../bootstrap/app.php';

$router -> dispatch($_SERVER['REQUEST_URI']);