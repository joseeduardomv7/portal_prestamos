<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/GrupoService.php';

class GrupoController extends BaseController
{
    private $service;

    public function __construct()
    {
        if (!isset($_SESSION['id'])) {
            header('Location: index.php?controller=auth&action=formLogin');
            exit;
        }

        global $conexion;
        $this->service = new GrupoService($conexion);
    }

    public function index()
    {
        $q = trim($_GET['q'] ?? '');

        if ($q !== '') {
            $grupos = $this->service->buscarGrupos($q);
        } else {
            $grupos = $this->service->listarGrupos();
        }

        $this->view('grupos/listar', [
            'grupos' => $grupos,
            'q'      => $q
        ]);
    }

    public function crear()
    {
        $siguienteClave = $this->service->obtenerSiguienteClave();

        $this->view('grupos/crear', [
            'old' => [
                'cve_grupo' => $siguienteClave
            ]
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=grupo&action=crear');
        }

        $resultado = $this->service->crearGrupo($_POST);

        if ($resultado['success']) {
            $this->redirect('index.php?controller=grupo&action=index&ok=creado');
        }

        $this->view('grupos/crear', [
            'error' => $resultado['message'] ?? 'No se pudo crear el grupo.',
            'old'   => $_POST
        ]);
    }

    public function editar()
    {
        $id = $this->getIdFromGet();

        if ($id <= 0) {
            $this->redirect('index.php?controller=grupo&action=index');
        }

        $grupo = $this->service->obtenerGrupo($id);

        if (!$grupo) {
            $this->redirect('index.php?controller=grupo&action=index&error=no_encontrado');
        }

        $this->view('grupos/editar', [
            'grupo' => $grupo
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=grupo&action=index');
        }

        $id = $this->getIdFromPost();

        if ($id <= 0) {
            $this->redirect('index.php?controller=grupo&action=index&error=id_invalido');
        }

        $resultado = $this->service->actualizarGrupo($id, $_POST);

        if ($resultado['success']) {
            $this->redirect('index.php?controller=grupo&action=index&ok=actualizado');
        }

        $grupo = $this->service->obtenerGrupo($id);

        if (!$grupo) {
            $this->redirect('index.php?controller=grupo&action=index&error=no_encontrado');
        }

        // Mantener en pantalla lo que el usuario intentó guardar
        $grupoConDatosCapturados = array_merge($grupo, $_POST);

        $this->view('grupos/editar', [
            'grupo' => $grupoConDatosCapturados,
            'error' => $resultado['message'] ?? 'No se pudo actualizar el grupo.'
        ]);
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=grupo&action=index');
        }

        $id = $this->getIdFromPost();

        if ($id <= 0) {
            $this->redirect('index.php?controller=grupo&action=index&error=id_invalido');
        }

        $resultado = $this->service->eliminarGrupo($id);

        if (!$resultado['success']) {
            $error = $resultado['code'] ?? 'no_eliminado';
            $this->redirect("index.php?controller=grupo&action=index&error={$error}");
        }

        $this->redirect('index.php?controller=grupo&action=index&ok=eliminado');
    }

    private function getIdFromGet(): int
    {
        return isset($_GET['id']) ? (int)$_GET['id'] : 0;
    }

    private function getIdFromPost(): int
    {
        return isset($_POST['id']) ? (int)$_POST['id'] : 0;
    }
}
