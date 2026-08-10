<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/pagination.php';

if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$controller = $_GET['controller'] ?? (isset($_SESSION['id']) ? 'home' : 'auth');
$action = $_GET['action'] ?? (isset($_SESSION['id']) ? 'index' : 'formLogin');

if ($controller !== 'auth' && !isset($_SESSION['id'])) {
    header('Location: index.php?controller=auth&action=formLogin');
    exit;
}

$controllers = [
    'auth' => ['file' => 'AuthController.php', 'class' => 'AuthController'],
    'home' => ['file' => 'HomeController.php', 'class' => 'HomeController'],
    'usuario' => ['file' => 'UsuarioController.php', 'class' => 'UsuarioController'],
    'cliente' => ['file' => 'ClienteController.php', 'class' => 'ClienteController'],
    'grupo' => ['file' => 'GrupoController.php', 'class' => 'GrupoController'],
    'prestamo' => ['file' => 'PrestamoController.php', 'class' => 'PrestamoController'],
    'pago' => ['file' => 'PagoController.php', 'class' => 'PagoController'],
    'configuracion' => ['file' => 'ConfiguracionController.php', 'class' => 'ConfiguracionController'],
    'nota' => ['file' => 'NotaController.php', 'class' => 'NotaController'],
];

if (!isset($controllers[$controller])) {
    http_response_code(404);
    exit('Controlador no encontrado.');
}

require_once __DIR__ . '/../app/controllers/' . $controllers[$controller]['file'];
$controllerInstance = new $controllers[$controller]['class']();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !($controller === 'auth' && $action === 'login')) {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Solicitud no válida. Recarga la página e inténtalo nuevamente.');
    }
}

if (!method_exists($controllerInstance, $action)) {
    http_response_code(404);
    exit('Método no encontrado.');
}

$controllerInstance->$action();
