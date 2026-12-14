<?php

// El servidor integrat només serveix directament els fitxers d'estil.
if (PHP_SAPI === 'cli-server') {
    $requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $requestedFile = realpath(__DIR__ . DIRECTORY_SEPARATOR . ltrim($requestPath, '/\\'));
    $assetsDirectory = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'assets');

    if (
        $requestedFile !== false
        && $assetsDirectory !== false
        && strpos(strtolower($requestedFile), strtolower($assetsDirectory . DIRECTORY_SEPARATOR)) === 0
        && is_file($requestedFile)
    ) {
        return false;
    }
}

require_once __DIR__ . '/helpers/View.php';
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/Router.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$router = new Router();

$router->addRoute('GET', '/', 'HomeController', 'index');
$router->addRoute('GET', '/tasques', 'TaskController', 'index');
$router->addRoute('GET', '/tasques/create', 'TaskController', 'create');
$router->addRoute('POST', '/tasques', 'TaskController', 'store');
$router->addRoute('GET', '/tasques/{id}/edit', 'TaskController', 'edit');
$router->addRoute('POST', '/tasques/{id}', 'TaskController', 'update');
$router->addRoute('POST', '/tasques/{id}/delete', 'TaskController', 'delete');

$router->dispatch();