<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\TrajetController;
use App\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Configuration de sécurité
|--------------------------------------------------------------------------
*/

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');

$isHttps = !empty($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

session_start();

/*
|--------------------------------------------------------------------------
| Routage de l'application
|--------------------------------------------------------------------------
*/

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {

    case '/':
        $controller = new HomeController();
        $controller->index();
        break;

    case '/login':
        $controller = new AuthController();
        $controller->login();
        break;

    case '/logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case '/trajets/details':
        $controller = new TrajetController();
        $controller->details();
        break;

    case '/trajets/create':
        $controller = new TrajetController();
        $controller->create();
        break;

    case '/trajets/edit':
        $controller = new TrajetController();
        $controller->edit();
        break;

    case '/trajets/delete':
        $controller = new TrajetController();
        $controller->delete();
        break;

    case '/admin':
        $controller = new AdminController();
        $controller->dashboard();
        break;

    case '/admin/employes':
        $controller = new AdminController();
        $controller->employes();
        break;

    case '/admin/agences':
        $controller = new AdminController();
        $controller->agences();
        break;

    case '/admin/agences/create':
        $controller = new AdminController();
        $controller->agenceCreate();
        break;

    case '/admin/agences/edit':
        $controller = new AdminController();
        $controller->agenceEdit();
        break;

    case '/admin/agences/delete':
        $controller = new AdminController();
        $controller->agenceDelete();
        break;

    case '/admin/trajets':
        $controller = new AdminController();
        $controller->trajets();
        break;

    case '/admin/trajets/delete':
        $controller = new AdminController();
        $controller->trajetDelete();
        break;

    default:
        http_response_code(404);
        echo 'Page introuvable.';
        break;
}
