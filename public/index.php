<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
// luego agregarás más controladores aquí

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {

    // LANDING
    case '/':
    case '/index.php':
        require '../app/views/public/landing.php';
        break;

    // AUTH
    case '/auth/login':
        (new AuthController)->login();
        break;

    case '/auth/register':
        (new AuthController)->register();
        break;

    case '/auth/store':
        (new AuthController)->store();
        break;

    case '/auth/authenticate':
        (new AuthController)->authenticate();
        break;

    case '/auth/logout':
        (new AuthController)->logout();
        break;

    // 404 SIMPLE
    default:
        http_response_code(404);
        echo "Página no encontrada";
        break;
}