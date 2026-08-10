<?php

class HomeModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function obtenerResumen($cveUsuario)
    {
        $usuario_actual = null;

        $stmt = $this->conexion->prepare(
            "SELECT * FROM usuarios WHERE cve_usuario = ?"
        );

        if ($stmt) {

            $stmt->bind_param('s', $cveUsuario);

            if ($stmt->execute()) {

                $resultado = $stmt->get_result();

                if ($resultado) {
                    $usuario_actual = $resultado->fetch_assoc();
                }
            }

            $stmt->close();
        }

        $res_clientes = $this->conexion->query(
            "SELECT COUNT(*) AS total
             FROM clientes
             WHERE estado = 'activo'"
        );

        $clientes_activos = $res_clientes
            ? (int) $res_clientes->fetch_assoc()['total']
            : 0;

        $res_clientes_total = $this->conexion->query(
            "SELECT COUNT(*) AS total
             FROM clientes"
        );

        $clientes_total = $res_clientes_total
            ? (int) $res_clientes_total->fetch_assoc()['total']
            : 0;

        $res_prestamos = $this->conexion->query(
            "SELECT COUNT(*) AS total
             FROM prestamos
             WHERE estado = 'activo'"
        );

        $prestamos_activos = $res_prestamos
            ? (int) $res_prestamos->fetch_assoc()['total']
            : 0;

        $res_prestamos_total = $this->conexion->query(
            "SELECT COUNT(*) AS total
             FROM prestamos"
        );

        $prestamos_total = $res_prestamos_total
            ? (int) $res_prestamos_total->fetch_assoc()['total']
            : 0;

        $res_total = $this->conexion->query(
            "SELECT SUM(monto_prestado) AS total
             FROM prestamos
             WHERE estado = 'activo'"
        );

        $total_prestado = $res_total
            ? (float) ($res_total->fetch_assoc()['total'] ?? 0)
            : 0;

        $res_interes = $this->conexion->query(
            "SELECT SUM(monto_total - monto_prestado) AS interes_proyectado
             FROM prestamos
             WHERE estado = 'activo'"
        );

        $interes_proyectado = $res_interes
            ? (float) ($res_interes->fetch_assoc()['interes_proyectado'] ?? 0)
            : 0;

        $res_saldo = $this->conexion->query(
            "SELECT SUM(saldo) AS saldo_total
             FROM prestamos
             WHERE estado = 'activo'"
        );

        $saldo_total = $res_saldo
            ? (float) ($res_saldo->fetch_assoc()['saldo_total'] ?? 0)
            : 0;

        $res_capital = $this->conexion->query(
            "SELECT valor FROM configuracion WHERE clave = 'capital_inicial' LIMIT 1"
        );

        $capital_inicial = $res_capital
            ? (float) ($res_capital->fetch_assoc()['valor'] ?? 0)
            : 0;

        $res_desembolsado = $this->conexion->query(
            "SELECT COALESCE(SUM(monto_prestado),0) total FROM prestamos"
        );
        $capital_desembolsado = $res_desembolsado ? (float)$res_desembolsado->fetch_assoc()['total'] : 0.0;

        $res_recuperado = $this->conexion->query(
            "SELECT COALESCE(SUM(COALESCE(pg.capital_recuperado,
                CASE WHEN p.monto_total > 0 THEN pg.monto_pagado * p.monto_prestado / p.monto_total ELSE 0 END)),0) total
             FROM pagos pg INNER JOIN prestamos p ON p.id = pg.prestamo_id
             WHERE pg.estado='pagado'"
        );
        $capital_recuperado = $res_recuperado ? (float)$res_recuperado->fetch_assoc()['total'] : 0.0;

        $capital_disponible = round($capital_inicial - $capital_desembolsado + $capital_recuperado, 2);
        if ($capital_disponible < 0 && abs($capital_disponible) < 0.01) $capital_disponible = 0.0;

        return [
            'usuario_actual' => $usuario_actual,
            'clientes_activos' => $clientes_activos,
            'clientes_total' => $clientes_total,
            'prestamos_activos' => $prestamos_activos,
            'prestamos_total' => $prestamos_total,
            'total_prestado' => $total_prestado,
            'interes_proyectado' => $interes_proyectado,
            'capital_inicial' => $capital_inicial,
            'capital_disponible' => $capital_disponible
        ];
    }
}
