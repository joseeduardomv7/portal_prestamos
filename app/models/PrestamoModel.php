<?php

class PrestamoModel
{
    private $db;
    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    public function obtenerClienteParaPrestamo(int $id): ?array
    {
        $s = $this->db->prepare("SELECT id,estado,ine_frente,ine_reverso FROM clientes WHERE id=?");
        $s->bind_param('i', $id);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
    public function usuarioActivo(int $id): bool
    {
        $s = $this->db->prepare("SELECT id FROM usuarios WHERE id=? AND estado='activo'");
        $s->bind_param('i', $id);
        $s->execute();
        $s->store_result();
        return $s->num_rows === 1;
    }
    public function parentescoExiste(int $id): bool
    {
        $s = $this->db->prepare("SELECT id FROM parentescos WHERE id=?");
        $s->bind_param('i', $id);
        $s->execute();
        $s->store_result();
        return $s->num_rows === 1;
    }

    public function obtenerReglaInteres(float $monto, int $meses): ?array
    {
        $s = $this->db->prepare("SELECT id,porcentaje FROM config_intereses
            WHERE activo=1 AND monto_minimo<=? AND (monto_maximo IS NULL OR monto_maximo>=?)
            AND meses_minimo<=? AND (meses_maximo IS NULL OR meses_maximo>=?)
            ORDER BY monto_minimo DESC, meses_minimo DESC, id ASC LIMIT 1");
        $s->bind_param('ddii', $monto, $monto, $meses, $meses);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }

    public function obtenerModalidadActiva(int $id): ?array
    {
        $s = $this->db->prepare("SELECT id,nombre,dias_intervalo FROM config_modalidades WHERE id=? AND activo=1 LIMIT 1");
        $s->bind_param('i', $id);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }

    public function obtenerCapitalDisponibleBloqueado(): float
    {
        $s = $this->db->prepare("SELECT valor FROM configuracion WHERE clave='capital_inicial' LIMIT 1 FOR UPDATE");
        $s->execute();
        $capital = $s->get_result()->fetch_assoc();
        if (!$capital) throw new RuntimeException('No se ha configurado el capital inicial.');

        $res = $this->db->query("SELECT COALESCE(SUM(monto_prestado),0) total FROM prestamos");
        $desembolsado = (float)$res->fetch_assoc()['total'];

        $res = $this->db->query("SELECT COALESCE(SUM(
            COALESCE(capital_recuperado,
                CASE WHEN p.monto_total>0 THEN pg.monto_pagado * p.monto_prestado / p.monto_total ELSE 0 END)
        ),0) total
        FROM pagos pg INNER JOIN prestamos p ON p.id=pg.prestamo_id
        WHERE pg.estado='pagado'");
        $recuperado = (float)$res->fetch_assoc()['total'];

        return round((float)$capital['valor'] - $desembolsado + $recuperado, 2);
    }

    public function listarClientes()
    {
        return $this->db->query("SELECT c.id,c.nombre,c.paterno,c.materno,g.cve_grupo FROM clientes c INNER JOIN grupos g ON c.id_grupo=g.id WHERE c.estado='activo' ORDER BY g.cve_grupo,c.nombre");
    }
    public function listarParentescos()
    {
        return $this->db->query("SELECT id,nombre FROM parentescos ORDER BY nombre");
    }
    public function listarModalidades()
    {
        return $this->db->query("SELECT id,nombre,dias_intervalo FROM config_modalidades WHERE activo=1 ORDER BY dias_intervalo,nombre");
    }

    public function insertarPrestamo(array $d): int
    {
        $s = $this->db->prepare("INSERT INTO prestamos
            (id_cliente,cve_usuario,monto_prestado,interes_porcentaje,monto_total,saldo,no_pagos,parentesco_id,modalidad_id,modalidad,modalidad_intervalo,fecha_inicio,estado)
            VALUES(?,?,?,?,?,?,?,?,?,?,?,?, 'activo')");
        $s->bind_param(
            'iiddddiiisis',
            $d['id_cliente'],
            $d['cve_usuario'],
            $d['monto_prestado'],
            $d['interes_porcentaje'],
            $d['monto_total'],
            $d['saldo'],
            $d['no_pagos'],
            $d['parentesco_id'],
            $d['modalidad_id'],
            $d['modalidad'],
            $d['modalidad_intervalo'],
            $d['fecha_inicio']
        );
        if (!$s->execute() || $s->insert_id <= 0) throw new RuntimeException('No fue posible registrar el préstamo.');
        return (int)$s->insert_id;
    }

    public function insertarPago(int $prestamoId, float $monto, string $fecha): bool
    {
        $s = $this->db->prepare("INSERT INTO pagos(prestamo_id,monto,estado,fecha) VALUES(?,?,'pendiente',?)");
        $s->bind_param('ids', $prestamoId, $monto, $fecha);
        return $s->execute();
    }

    public function listarGruposConPrestamos()
    {
        return $this->db->query("SELECT g.id grupo_id,g.cve_grupo,GROUP_CONCAT(DISTINCT CONCAT(c.paterno,' ',c.materno) SEPARATOR ', ') apellidos FROM prestamos p INNER JOIN clientes c ON p.id_cliente=c.id INNER JOIN grupos g ON c.id_grupo=g.id GROUP BY g.id,g.cve_grupo ORDER BY g.cve_grupo");
    }
    public function buscarGruposConPrestamos(string $q)
    {
        $s = $this->db->prepare("SELECT g.id grupo_id,g.cve_grupo,GROUP_CONCAT(DISTINCT CONCAT(c.paterno,' ',c.materno) SEPARATOR ', ') apellidos
            FROM prestamos p INNER JOIN clientes c ON p.id_cliente=c.id INNER JOIN grupos g ON c.id_grupo=g.id
            WHERE LOWER(g.cve_grupo) LIKE ? OR LOWER(c.paterno) LIKE ? OR LOWER(c.materno) LIKE ? OR LOWER(CONCAT(c.paterno,' ',c.materno)) LIKE ? OR LOWER(CONCAT(c.materno,' ',c.paterno)) LIKE ?
            GROUP BY g.id,g.cve_grupo ORDER BY g.cve_grupo");
        $s->bind_param('sssss', $q, $q, $q, $q, $q);
        $s->execute();
        return $s->get_result();
    }
    public function listarClientesConPrestamos(int $grupoId, string $q = '')
    {
        $sql = "SELECT DISTINCT c.id,c.nombre,c.paterno,c.materno,g.cve_grupo FROM prestamos p INNER JOIN clientes c ON p.id_cliente=c.id INNER JOIN grupos g ON c.id_grupo=g.id WHERE g.id=?";
        if ($q !== '') $sql .= " AND (LOWER(c.nombre) LIKE ? OR LOWER(c.paterno) LIKE ? OR LOWER(c.materno) LIKE ?)";
        $sql .= " ORDER BY c.paterno,c.materno";
        $s = $this->db->prepare($sql);
        if ($q !== '') $s->bind_param('isss', $grupoId, $q, $q, $q);
        else $s->bind_param('i', $grupoId);
        $s->execute();
        return $s->get_result();
    }
    public function obtenerPrestamo(int $id): ?array
    {
        $s = $this->db->prepare("SELECT p.*,c.nombre,c.paterno,c.materno,g.cve_grupo FROM prestamos p INNER JOIN clientes c ON p.id_cliente=c.id INNER JOIN grupos g ON c.id_grupo=g.id WHERE p.id=?");
        $s->bind_param('i', $id);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
    public function listarPrestamosCliente(int $id, string $fecha = '')
    {
        $sql = "
            SELECT
                p.*,
                c.nombre,
                c.paterno,
                c.materno,
                g.cve_grupo
            FROM prestamos p
            INNER JOIN clientes c
                ON p.id_cliente = c.id
            INNER JOIN grupos g
                ON c.id_grupo = g.id
            WHERE p.id_cliente = ?
        ";

        if ($fecha !== '') {
            $sql .= " AND DATE_FORMAT(p.fecha_inicio, '%d/%m/%Y') LIKE ?";
        }

        $sql .= " ORDER BY p.fecha_inicio DESC";

        $s = $this->db->prepare($sql);

        if ($fecha !== '') {
            $buscar = '%' . $fecha . '%';
            $s->bind_param('is', $id, $buscar);
        } else {
            $s->bind_param('i', $id);
        }

        $s->execute();

        return $s->get_result();
    }
    public function listarClientesPorGrupo(int $grupoId)
    {
        $s = $this->db->prepare("
            SELECT
                c.id,
                c.nombre,
                c.paterno,
                c.materno,
                g.cve_grupo
            FROM clientes c
            INNER JOIN grupos g
                ON c.id_grupo = g.id
            WHERE c.estado = 'activo'
            AND c.id_grupo = ?
            ORDER BY
                c.paterno ASC,
                c.materno ASC,
                c.nombre ASC
        ");

        $s->bind_param('i', $grupoId);

        $s->execute();

        return $s->get_result();
    }
    public function clientePerteneceAlGrupo(int $clienteId, int $grupoId): bool
    {
        $s = $this->db->prepare("
            SELECT c.id
            FROM clientes c
            WHERE c.id = ?
            AND c.id_grupo = ?
            AND c.estado = 'activo'
            LIMIT 1
        ");

        $s->bind_param(
            'ii',
            $clienteId,
            $grupoId
        );

        $s->execute();

        $s->store_result();

        return $s->num_rows === 1;
    }
}
