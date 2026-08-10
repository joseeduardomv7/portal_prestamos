<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/ClienteService.php';

class ClienteController extends BaseController
{

    private $service;

    public function __construct()
    {

        global $conexion;

        $this->service = new ClienteService($conexion);
    }

    public function index()
    {
        $this->requireAuth();
        $page = (int)($_GET['page'] ?? 1);

        if (
            isset($_GET['q']) &&
            trim($_GET['q']) !== ''
        ) {

            $clientes = $this->service->buscarClientes(
                $_GET['q']
            );
        } else {

            $clientes = $this->service->listarClientes();
        }

        $data = $this->paginateResult($clientes, $page, 20);
        $this->view('clientes/listar', [
            'clientes' => $data['items'],
            'pagination' => $data['pagination']
        ]);
    }

    public function crear()
    {
        $this->requireAuth();

        $grupos = $this->service->obtenerGrupos();

        $datosGrupo = null;

        if (
            isset($_GET['cve_grupo']) &&
            $_GET['cve_grupo'] !== ''
        ) {

            $datosGrupo = $this->service->obtenerGrupoPorClave(
                $_GET['cve_grupo']
            );
        }

        $this->view('clientes/crear', [
            'grupos' => $grupos,
            'datosGrupo' => $datosGrupo
        ]);
    }

    public function store()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->redirect(
                'index.php?controller=cliente&action=crear'
            );
        }

        $resultado = $this->service->crearCliente(
            $_POST,
            $_FILES
        );

        if ($resultado['success']) {

            $this->redirect(
                'index.php?controller=cliente&action=index&ok=creado'
            );
        }

        $grupos = $this->service->obtenerGrupos();

        $this->view('clientes/crear', [
            'error' => $resultado['message'],
            'grupos' => $grupos
        ]);
    }

    public function editar()
    {
        $this->requireAuth();

        if (!isset($_GET['id'])) {

            $this->redirect(
                'index.php?controller=cliente&action=index'
            );
        }

        $cliente = $this->service->obtenerCliente(
            (int)$_GET['id']
        );

        if (!$cliente) {

            $this->redirect(
                'index.php?controller=cliente&action=index'
            );
        }

        $this->view('clientes/editar', [
            'cliente' => $cliente
        ]);
    }

    public function update()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->redirect(
                'index.php?controller=cliente&action=index'
            );
        }

        $resultado = $this->service->actualizarCliente(
            (int)$_POST['id'],
            $_POST,
            $_FILES
        );

        if ($resultado['success']) {

            $this->redirect(
                'index.php?controller=cliente&action=index&ok=actualizado'
            );
        }

        $cliente = $this->service->obtenerCliente(
            (int)$_POST['id']
        );

        $this->view('clientes/editar', [
            'cliente' => $cliente,
            'error' => $resultado['message']
        ]);
    }

    public function eliminar()
    {
        $this->requireAuth();

        if (!isset($_GET['id'])) {

            $this->redirect(
                'index.php?controller=cliente&action=index'
            );
        }

        $resultado = $this->service->eliminarCliente(
            (int)$_GET['id']
        );

        if (!$resultado['success']) {

            $this->redirect(
                'index.php?controller=cliente&action=index&error=prestamos'
            );
        }

        $this->redirect(
            'index.php?controller=cliente&action=index&ok=eliminado'
        );
    }
}
