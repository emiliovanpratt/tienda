<?php

use Core\Router;

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Helpers.php';

$router = new Router();

// cargar rutas y pasar el objeto $router
require __DIR__ . '/../routes/web.php';

return $router;
