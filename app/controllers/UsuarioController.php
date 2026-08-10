<?php

require_once __DIR__ . '/../services/UsuarioService.php';
require_once __DIR__ . '/BaseController.php';

class UsuarioController extends BaseController
{
    private $service;

    public function __construct()
    {
        global $conexion;

        $this->service = new UsuarioService($conexion);
    }

    public function registrar()
    {
        $this->requireAuth();
        if (($_SESSION['tipo'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Acceso denegado.');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(
                'index.php?controller=usuario&action=crear'
            );
        }

        $resultado = $this->service->registrar($_POST);

        if ($resultado['success']) {

            $this->redirect(
                'index.php?controller=usuario&action=index'
            );
        }

        $this->view(
            'usuarios/crear',
            [
                'tipoSesion' => $_SESSION['tipo'],
                'error' => $resultado['message'],
                'old' => $_POST
            ]
        );
    }

    public function index()
    {
        $this->requireAuth();
        $page = (int)($_GET['page'] ?? 1);
        if (!isset($_SESSION['cve_usuario'])) {

            $this->redirect(
                'index.php?controller=auth&action=formLogin'
            );
        }

        if (
            isset($_GET['q']) &&
            trim($_GET['q']) !== ''
        ) {

            $usuarios = $this->service->buscarUsuarios(
                $_GET['q']
            );
        } else {

            $usuarios = $this->service->listarUsuarios();
        }

        $data = $this->paginateResult($usuarios, $page, 20);
        $this->view('usuarios/listar', ['usuarios' => $data['items'], 'pagination' => $data['pagination']]);
    }

    public function crear()
    {
        $this->requireAdmin();
        if (!isset($_SESSION['cve_usuario'])) {

            $this->redirect(
                'index.php?controller=auth&action=formLogin'
            );
        }

        $this->view(
            'usuarios/crear',
            [
                'tipoSesion' => $_SESSION['tipo']
            ]
        );
    }

    public function edit()
    {
        $this->requireAuth();
        if (!isset($_SESSION['cve_usuario'])) {
            $this->redirect(
                'index.php?controller=auth&action=formLogin'
            );
        }

        $id = (int)($_GET['id'] ?? 0);

        $usuario = $this->service->obtenerUsuario($id);

        if (!$usuario) {
            $this->redirect(
                'index.php?controller=usuario&action=index'
            );
        }

        $esPerfil = ($id === (int)$_SESSION['id']);

        $puedeEditar =
            $esPerfil ||
            (
                $_SESSION['tipo'] === 'admin' &&
                $usuario['tipo'] === 'empleado'
            );

        if (!$puedeEditar) {
            $this->redirect(
                'index.php?controller=usuario&action=index'
            );
        }

        $this->view('usuarios/editar', [
            'usuario' => $usuario,
            'tipoSesion' => $_SESSION['tipo'],
            'esPerfil' => $esPerfil
        ]);
    }

    public function update()
    {
        $this->requirePost();
        $this->requireAuth();
        $id = (int)($_POST['id'] ?? 0);
        $usuario = $this->service->obtenerUsuario($id);
        if (!$usuario) {
            http_response_code(404);
            exit('Usuario no encontrado.');
        }
        $esPerfil = $id === (int)$_SESSION['id'];
        if (!$esPerfil && !(($_SESSION['tipo'] ?? '') === 'admin' && $usuario['tipo'] === 'empleado')) {
            http_response_code(403);
            exit('No tienes permiso para modificar este usuario.');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die('Método no permitido');
        }

        $resultado = $this->service->actualizar($_POST);

        if ($resultado['success']) {

            $this->redirect(
                'index.php?controller=usuario&action=index'
            );
        }

        $usuario = $this->service->obtenerUsuario(
            (int)$_POST['id']
        );

        $this->view(
            'usuarios/editar',
            [
                'usuario' => $usuario,
                'tipoSesion' => $_SESSION['tipo'],
                'error' => $resultado['message']
            ]
        );
    }

    public function siguienteClave()
    {
        if (!isset($_SESSION['cve_usuario'])) {
            http_response_code(401);
            echo '';
            exit;
        }

        $tipo = $_GET['tipo'] ?? '';

        echo htmlspecialchars(
            $this->service->obtenerSiguienteClave($tipo),
            ENT_QUOTES
        );

        exit;
    }
}
