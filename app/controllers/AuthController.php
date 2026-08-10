<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/AuthService.php';

class AuthController extends BaseController
{
    private AuthService $service;

    public function __construct()
    {
        global $conexion;

        $this->service = new AuthService($conexion);
    }

    public function formLogin(): void
    {
        $error = '';

        require_once '../app/views/auth/login.php';
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->redirect(
                'index.php?controller=auth&action=formLogin'
            );
        }

        $resultado = $this->service->login($_POST);

        if ($resultado['success']) {

            $this->redirect(
                'index.php?controller=home&action=index'
            );
        }

        $error = $resultado['message'];

        require_once '../app/views/auth/login.php';
    }

    public function logout(): void
    {
        $_SESSION = [];

        session_destroy();

        $this->redirect(
            'index.php?controller=auth&action=formLogin'
        );
    }
}
