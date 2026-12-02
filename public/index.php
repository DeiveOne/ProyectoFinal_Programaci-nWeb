<?php
declare(strict_types=1);

session_start();
require dirname(__DIR__) . '/app/Core/Database.php';
require dirname(__DIR__) . '/app/Models/User.php';
require dirname(__DIR__) . '/app/Models/Client.php';
require dirname(__DIR__) . '/app/Models/Matter.php';
require dirname(__DIR__) . '/app/Models/Dashboard.php';
require dirname(__DIR__) . '/app/Models/Report.php';
require dirname(__DIR__) . '/app/Controllers/AuthController.php';
require dirname(__DIR__) . '/app/Controllers/ClientController.php';
require dirname(__DIR__) . '/app/Controllers/MatterController.php';
require dirname(__DIR__) . '/app/Controllers/UserController.php';
require dirname(__DIR__) . '/app/Controllers/DashboardController.php';
require dirname(__DIR__) . '/app/Controllers/ReportController.php';

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$route = $_GET['route'] ?? 'login';
$roleAccess = [
    'dashboard_admin' => ['Admin'],
    'dashboard_procurador' => ['Procurador'],
    'clients' => ['Admin', 'Procurador'],
    'matters' => ['Admin', 'Procurador'],
    'users' => ['Admin'],
    'reports' => ['Admin'],
];
if (isset($roleAccess[$route]) && !in_array($_SESSION['rol'] ?? null, $roleAccess[$route], true)) {
    if (!isset($_SESSION['rol'])) {
        header('Location: index.php?route=login');
    } else {
        http_response_code(403);
        echo 'No tienes permisos para acceder a este módulo.';
    }
    exit;
}

switch ($route) {
    case 'login':
        (new AuthController(Database::connect()))->login();
        break;
    case 'forgot':
        (new AuthController(Database::connect()))->forgot();
        break;
    case 'reset':
        (new AuthController(Database::connect()))->reset();
        break;
    case 'dashboard_admin':
        (new DashboardController(Database::connect()))->admin();
        break;
    case 'dashboard_procurador':
        (new DashboardController(Database::connect()))->procurador();
        break;
    case 'clients':
        (new ClientController(Database::connect()))->index();
        break;
    case 'matters':
        (new MatterController(Database::connect()))->index();
        break;
    case 'users':
        (new UserController(Database::connect()))->index();
        break;
    case 'reports':
        (new ReportController(Database::connect()))->matters();
        break;
    case 'logout':
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?route=login');
        break;
    default:
        http_response_code(404);
        echo 'Página no encontrada.';
}
