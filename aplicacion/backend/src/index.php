<?php

use core\Request;
use core\Router;

session_start();

require_once __DIR__ . '/globals.php';

$_ENV = parse_ini_file(dirname(__DIR__, 1) . '/src/config/.env');

// Autoload
spl_autoload_register(function ($clase) {
    $ruta = __DIR__ . '/'
        . str_replace('\\', '/', $clase)
        . '.php';

    if (file_exists($ruta)) {
        require_once $ruta;
    } else {
        error_log("No se encuentra la clase: $ruta");
    }
});

$request = new Request();
$router = new Router();

require_once __DIR__ . '/config/routes.php';

$router->dispatch($request);