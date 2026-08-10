<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/PagoService.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class PagoController extends BaseController
{
    private $service;
    public function __construct()
    {
        global $conexion;
        $this->service = new PagoService($conexion);
    }

    public function pagar(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $error = 'ID del préstamo no válido.';
            require __DIR__ . '/../views/errors/error.php';
            return;
        }
        try {
            $prestamo = $this->service->obtenerPrestamo($id);
            $pago = $this->service->obtenerPagoPendiente($id);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->service->procesarPago($id);
                $this->redirect("index.php?controller=pago&action=listar&id={$id}");
            }
            $this->view('pagos/pagar', ['prestamo' => $prestamo, 'pago' => $pago]);
        } catch (Throwable $e) {
            $error = $e->getMessage();
            require __DIR__ . '/../views/errors/error.php';
        }
    }

    public function listar(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $error = 'Préstamo no válido.';
            require __DIR__ . '/../views/errors/error.php';
            return;
        }
        try {
            $data = $this->paginateResult($this->service->listarPagos($id), (int)($_GET['page'] ?? 1), 20);
            $this->view('pagos/ver', ['prestamo' => $this->service->obtenerPrestamo($id), 'pagos' => $data['items'], 'pagination' => $data['pagination']]);
        } catch (Throwable $e) {
            $error = $e->getMessage();
            require __DIR__ . '/../views/errors/error.php';
        }
    }

    public function generarRecibo(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $error = 'ID del pago no válido.';
            require __DIR__ . '/../views/errors/error.php';
            return;
        }
        try {
            $recibo = $this->service->obtenerDatosRecibo($id);
            ob_start();
            require __DIR__ . '/../views/pagos/recibo.php';
            $html = ob_get_clean();
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isHtml5ParserEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('letter', 'portrait');
            $dompdf->render();
            $dompdf->stream('recibo_pago_' . $recibo['pago_id'] . '.pdf', ['Attachment' => false]);
            exit;
        } catch (Throwable $e) {
            $error = $e->getMessage();
            require __DIR__ . '/../views/errors/error.php';
        }
    }
}
