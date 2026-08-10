<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/HomeService.php';

class HomeController extends BaseController
{
    private HomeService $service;

    public function __construct()
    {
        global $conexion;

        $this->service = new HomeService($conexion);
    }

    public function index(): void
    {
        if (!isset($_SESSION['cve_usuario'])) {
            $this->redirect(
                'index.php?controller=auth&action=formLogin'
            );
        }

        $cveUsuario = $_SESSION['cve_usuario'];

        $datos = $this->service->obtenerDatosInicio($cveUsuario);

        $this->view('home/index', $datos);
    }
}
