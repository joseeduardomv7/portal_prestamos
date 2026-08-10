<?php
require_once __DIR__ . '/../models/PagoModel.php';

class PagoService
{
    private $model;
    private $db;
    public function __construct($conexion)
    {
        $this->db = $conexion;
        $this->model = new PagoModel($conexion);
    }

    public function obtenerPrestamo(int $id)
    {
        $p = $this->model->obtenerPrestamoConCliente($id);
        if (!$p) throw new RuntimeException('Préstamo no encontrado.');
        return $p;
    }
    public function listarPagos(int $id)
    {
        return $this->model->listarPagosPorPrestamo($id);
    }

    public function obtenerPagoPendiente(int $prestamoId): ?array
    {
        $p = $this->model->obtenerPrestamoConCliente($prestamoId);
        if (!$p) throw new RuntimeException('Préstamo no encontrado.');
        $r = $this->model->obtenerPagoPendiente($prestamoId);
        if (!$r) throw new RuntimeException('No hay pagos pendientes para este préstamo.');
        return $this->prepararPago($p, $r);
    }

    public function procesarPago(int $prestamoId): array
    {
        $this->db->begin_transaction();
        try {
            $prestamo = $this->model->obtenerPrestamoConClienteForUpdate($prestamoId);
            if (!$prestamo) throw new RuntimeException('Préstamo no encontrado.');
            if ($prestamo['estado'] === 'pagado' || (float)$prestamo['saldo'] <= 0) throw new RuntimeException('El préstamo ya está liquidado.');
            $pago = $this->model->obtenerPagoPendiente($prestamoId);
            if (!$pago) throw new RuntimeException('No hay pagos pendientes para este préstamo.');

            $hoy = new DateTimeImmutable('today');
            $venc = new DateTimeImmutable($pago['fecha']);
            $dias = max(0, (int)$venc->diff($hoy)->format('%r%a'));
            $regla = $dias > 0 ? $this->model->obtenerReglaMora($dias) : null;
            $mora = 0.0;
            if ($regla) {
                $mora = round(((float)$pago['monto'] * ((float)$regla['porcentaje_interes'] / 100)) + (float)$regla['monto_fijo'], 2);
            }
            $programado = (float)$pago['monto'];
            $capital = round(min(
                (float)$prestamo['monto_prestado'],
                $programado * (float)$prestamo['monto_prestado'] / (float)$prestamo['monto_total']
            ), 2);
            $nuevoSaldo = round(max(0, (float)$prestamo['saldo'] - $programado), 2);
            if ($nuevoSaldo < 0.01) $nuevoSaldo = 0.0;
            $estado = $nuevoSaldo === 0.0 ? 'pagado' : 'activo';
            $totalPagado = round($programado + $mora, 2);

            if (!$this->model->marcarPagoComoPagado((int)$pago['id'], $totalPagado, $capital, $mora, $dias))
                throw new RuntimeException('El pago ya fue procesado o no pudo actualizarse.');
            if (!$this->model->actualizarPrestamo($prestamoId, $nuevoSaldo, $estado))
                throw new RuntimeException('No se pudo actualizar el saldo del préstamo.');
            $this->db->commit();
            return ['success' => true, 'prestamo_id' => $prestamoId, 'pago_id' => (int)$pago['id'], 'nuevo_saldo' => $nuevoSaldo, 'estado' => $estado, 'mora' => $mora, 'dias_atraso' => $dias];
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function prepararPago(array $prestamo, array $pago): array
    {
        $hoy = new DateTimeImmutable('today');
        $v = new DateTimeImmutable($pago['fecha']);
        $dias = max(0, (int)$v->diff($hoy)->format('%r%a'));
        $regla = $dias > 0 ? $this->model->obtenerReglaMora($dias) : null;
        $mora = $regla ? round((float)$pago['monto'] * ((float)$regla['porcentaje_interes'] / 100) + (float)$regla['monto_fijo'], 2) : 0;
        $pago['dias_atraso'] = $dias;
        $pago['mora_estimada'] = $mora;
        $pago['total_a_pagar'] = round((float)$pago['monto'] + $mora, 2);
        return $pago;
    }

    public function obtenerDatosRecibo(int $id): array
    {
        $r = $this->model->obtenerDatosRecibo($id);
        if (!$r) throw new RuntimeException('Pago no encontrado.');
        if ($r['estado_pago'] !== 'pagado') throw new RuntimeException('No se puede generar un recibo para un pago pendiente.');
        return $r;
    }
}
