<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/NotaService.php';
class NotaController extends BaseController
{
    private NotaService $service;
    public function __construct()
    {
        $this->requireAuth();
        global $conexion;
        $this->service = new NotaService($conexion);
    }
    public function index(): void
    {
        $cliente = isset($_GET['cliente_id']) ? (int)$_GET['cliente_id'] : null;
        $prestamo = isset($_GET['prestamo_id']) ? (int)$_GET['prestamo_id'] : null;
        $page = (int)($_GET['page'] ?? 1);
        $data = $this->paginateResult($this->service->listar($cliente > 0 ? $cliente : null, $prestamo > 0 ? $prestamo : null), $page, 20);
        $this->view('notas/listar', ['notas' => $data['items'], 'pagination' => $data['pagination'], 'cliente_id' => $cliente, 'prestamo_id' => $prestamo]);
    }
    public function crear(): void
    {
        $cliente = isset($_GET['cliente_id']) ? (int)$_GET['cliente_id'] : null;
        $prestamo = isset($_GET['prestamo_id']) ? (int)$_GET['prestamo_id'] : null;
        $this->view('notas/crear', ['cliente_id' => $cliente, 'prestamo_id' => $prestamo, 'error' => null]);
    }
    public function store(): void
    {
        $this->requirePost();
        $this->validateCsrf();

        $cliente = isset($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : 0;
        $prestamo = isset($_POST['prestamo_id']) ? (int)$_POST['prestamo_id'] : 0;

        $r = $this->service->crear($_POST, (int)$_SESSION['id']);

        if ($r['success']) {

            $url = 'index.php?controller=nota&action=index';

            if ($cliente > 0) {
                $url .= '&cliente_id=' . $cliente;
            }

            $this->redirect($url);
        }

        $this->view('notas/crear', [
            'cliente_id' => $cliente,
            'prestamo_id' => $prestamo,
            'error' => $r['message']
        ]);
    }
    public function eliminar(): void
    {
        $this->requirePost();
        $this->validateCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $cliente = (int)($_POST['cliente_id'] ?? 0);
        $prestamo = (int)($_POST['prestamo_id'] ?? 0);
        $this->service->eliminar($id);
        $url = 'index.php?controller=nota&action=index';
        if ($cliente) $url .= '&cliente_id=' . $cliente;
        if ($prestamo) $url .= '&prestamo_id=' . $prestamo;
        $this->redirect($url);
    }
}
