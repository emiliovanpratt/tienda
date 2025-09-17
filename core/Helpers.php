<?php
use Core\Router;

/**
 * funcion para debug
 */

if (!function_exists('dd')) {
    function dd($data)
    {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        die();
    }
}

if (!function_exists('route')) {
    /**
     * Genera la URL de una ruta nombrada
     *
     * @param string $name   Nombre de la ruta
     * @param array  $params Parámetros opcionales de la ruta
     *
     * @return string
     */
    function route(string $name, array $params = []): string
    {
        global $router;

        if (!$router instanceof Router) {
            throw new Exception("El router no está disponible en helpers.");
        }

        return $router->route($name, $params);
    }
}