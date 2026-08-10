<?php
class PagoModel
{
    private $db;
    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    public function obtenerPagoPendiente(int $prestamoId): ?array
    {
        $s = $this->db->prepare("SELECT pg.*,p.monto_prestado,p.monto_total,p.saldo,p.estado estado_prestamo,p.interes_porcentaje
            FROM pagos pg INNER JOIN prestamos p ON p.id=pg.prestamo_id
            WHERE pg.prestamo_id=? AND pg.estado='pendiente' ORDER BY pg.fecha,pg.id LIMIT 1 FOR UPDATE");
        $s->bind_param('i', $prestamoId);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
    public function obtenerReglaMora(int $dias): ?array
    {
        $s = $this->db->prepare("SELECT id,porcentaje_interes,monto_fijo FROM config_mora
            WHERE activo=1 AND dias_atraso_minimo<=? AND (dias_atraso_maximo IS NULL OR dias_atraso_maximo>=?)
            ORDER BY dias_atraso_minimo DESC,id ASC LIMIT 1");
        $s->bind_param('ii', $dias, $dias);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
    public function marcarPagoComoPagado(int $id, float $pagado, float $capital, float $mora, int $dias): bool
    {
        $s = $this->db->prepare("UPDATE pagos SET estado='pagado',monto_pagado=?,capital_recuperado=?,monto_mora=?,dias_atraso=?,fecha_pago_real=NOW() WHERE id=? AND estado='pendiente'");
        $s->bind_param('dddii', $pagado, $capital, $mora, $dias, $id);
        return $s->execute() && $s->affected_rows === 1;
    }
    public function actualizarPrestamo(int $id, float $saldo, string $estado): bool
    {
        $s = $this->db->prepare("UPDATE prestamos SET saldo=?,estado=? WHERE id=?");
        $s->bind_param('dsi', $saldo, $estado, $id);
        return $s->execute();
    }
    public function listarPagosPorPrestamo(int $id)
    {
        $s = $this->db->prepare("SELECT * FROM pagos WHERE prestamo_id=? ORDER BY fecha,id");
        $s->bind_param('i', $id);
        $s->execute();
        return $s->get_result();
    }
    public function obtenerPrestamoConCliente(int $id): ?array
    {
        $s = $this->db->prepare("SELECT p.*,c.nombre,c.paterno,c.materno,c.telefono,g.id grupo_id,g.cve_grupo FROM prestamos p
            INNER JOIN clientes c ON p.id_cliente=c.id INNER JOIN grupos g ON c.id_grupo=g.id WHERE p.id=?");
        $s->bind_param('i', $id);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
    public function obtenerDatosRecibo(int $id): ?array
    {
        $s = $this->db->prepare("SELECT pg.id pago_id,pg.prestamo_id,pg.monto monto_programado,pg.monto_pagado,pg.capital_recuperado,pg.monto_mora,pg.dias_atraso,pg.fecha fecha_vencimiento,pg.fecha_pago_real,pg.estado estado_pago,
            p.monto_prestado,p.interes_porcentaje,p.monto_total,p.saldo,p.no_pagos,p.modalidad,p.modalidad_intervalo,p.fecha_inicio,p.estado estado_prestamo,
            c.id cliente_id,c.nombre cliente_nombre,c.paterno cliente_paterno,c.materno cliente_materno,c.correo cliente_correo,c.telefono cliente_telefono,
            g.id grupo_id,g.cve_grupo,u.nombre usuario_nombre,u.paterno usuario_paterno,u.materno usuario_materno,u.cve_usuario usuario_clave
            FROM pagos pg INNER JOIN prestamos p ON pg.prestamo_id=p.id INNER JOIN clientes c ON p.id_cliente=c.id
            INNER JOIN grupos g ON c.id_grupo=g.id LEFT JOIN usuarios u ON p.cve_usuario=u.id WHERE pg.id=?");
        $s->bind_param('i', $id);
        $s->execute();
        $r = $s->get_result()->fetch_assoc();
        if (!$r) return null;
        $n = $this->db->prepare("SELECT COUNT(*) numero_pago FROM pagos WHERE prestamo_id=? AND (fecha<? OR (fecha=? AND id<=?))");
        $n->bind_param('issi', $r['prestamo_id'], $r['fecha_vencimiento'], $r['fecha_vencimiento'], $r['pago_id']);
        $n->execute();
        $nr = $n->get_result()->fetch_assoc();
        $r['numero_pago'] = (int)($nr['numero_pago'] ?? 1);
        $r['saldo_anterior'] = round((float)$r['saldo'] + (float)$r['monto_programado'], 2);
        return $r;
    }
    public function obtenerPrestamoConClienteForUpdate(int $id): ?array
    {
        $s = $this->db->prepare("SELECT p.*,c.nombre,c.paterno,c.materno,c.telefono,g.id grupo_id,g.cve_grupo FROM prestamos p INNER JOIN clientes c ON p.id_cliente=c.id INNER JOIN grupos g ON c.id_grupo=g.id WHERE p.id=? FOR UPDATE");
        $s->bind_param('i', $id);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
}
