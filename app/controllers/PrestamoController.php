<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/PrestamoService.php';

class PrestamoController extends BaseController
{
    private $service;

    public function __construct()
    {
        if (!isset($_SESSION['id'])) {
            $this->redirect('index.php?controller=auth&action=formLogin');
        }

        global $conexion;
        $this->service = new PrestamoService($conexion);
    }

    public function index()
    {
        $this->listar();
    }

    public function listar()
    {
        $data = $this->paginateResult($this->service->obtenerListado($_GET['q'] ?? ''), (int)($_GET['page'] ?? 1), 20);
        $this->view('prestamos/listar', ['res' => $data['items'], 'pagination' => $data['pagination']]);
    }

    public function crear()
    {
        $fromCliente = ($_GET['from'] ?? '') === 'cliente';

        $clientePreseleccionado = isset($_GET['id_cliente'])
            ? (int)$_GET['id_cliente']
            : 0;

        $grupoId = isset($_GET['grupo_id'])
            ? (int)$_GET['grupo_id']
            : 0;

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                $prestamoId = $this->service->crearPrestamo(
                    $_POST,
                    (int)$_SESSION['id']
                );

                $this->redirect(
                    "index.php?controller=pago&action=listar&id={$prestamoId}"
                );
            } catch (Throwable $e) {

                $error = $e->getMessage();
            }
        }

        if ($grupoId > 0) {

            $clientes = $this->service->obtenerClientesPorGrupo(
                $grupoId
            );
        } else {

            $clientes = $this->service->obtenerClientes();
        }

        $this->view('prestamos/crear', [
            'clientes' => $clientes,
            'parentescos' => $this->service->obtenerParentescos(),
            'modalidades' => $this->service->obtenerModalidades(),
            'error' => $error,
            'from_cliente' => $fromCliente,
            'id_cliente_pre' => $clientePreseleccionado,
            'grupo_id' => $grupoId
        ]);
    }

    public function ver()
    {
        $prestamo = $this->service->obtenerPrestamo((int)($_GET['id'] ?? 0));

        if (!$prestamo) {
            $this->redirect('index.php?controller=prestamo&action=listar');
        }

        $this->view('prestamos/ver', ['prestamo' => $prestamo]);
    }

    public function prestamosCliente()
    {
        $clienteId = (int)($_GET['id_cliente'] ?? 0);
        $grupoId = (int)($_GET['grupo_id'] ?? 0);
        $fecha = trim($_GET['fecha'] ?? '');

        if ($clienteId <= 0 || $grupoId <= 0) {
            $this->redirect(
                'index.php?controller=prestamo&action=listar'
            );
        }

        $prestamos = $this->service->obtenerPrestamosCliente(
            $clienteId,
            $fecha
        );

        $data = $this->paginateResult(
            $prestamos,
            (int)($_GET['page'] ?? 1),
            20
        );

        $this->view('prestamos/ver_prestamos', [
            'cliente_id' => $clienteId,
            'grupo_id' => $grupoId,
            'prestamos' => $data['items'],
            'pagination' => $data['pagination']
        ]);
    }

    public function ver_clientes()
    {
        $grupoId = (int)($_GET['id'] ?? 0);

        if ($grupoId <= 0) {
            $this->redirect('index.php?controller=prestamo&action=listar');
        }

        $data = $this->paginateResult($this->service->obtenerClientesConPrestamos($grupoId, $_GET['q'] ?? ''), (int)($_GET['page'] ?? 1), 20);
        $this->view('prestamos/ver_clientes', ['clientes' => $data['items'], 'pagination' => $data['pagination'], 'grupo_id' => $grupoId]);
    }
}
