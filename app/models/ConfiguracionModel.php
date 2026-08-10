<?php

class ConfiguracionModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    public function existeInteresSolapado(float $min, ?float $max, int $mesMin, ?int $mesMax): bool
    {
        $result = $this->db->query("SELECT monto_minimo,monto_maximo,meses_minimo,meses_maximo
                                    FROM config_intereses WHERE activo=1");
        while ($row = $result->fetch_assoc()) {
            $montoOverlap = ($max === null || (float)$row['monto_minimo'] <= $max)
                && ($row['monto_maximo'] === null || (float)$row['monto_maximo'] >= $min);
            $mesOverlap = ($mesMax === null || (int)$row['meses_minimo'] <= $mesMax)
                && ($row['meses_maximo'] === null || (int)$row['meses_maximo'] >= $mesMin);
            if ($montoOverlap && $mesOverlap) return true;
        }
        return false;
    }

    public function insertarInteres(float $min, ?float $max, int $mesMin, ?int $mesMax, float $porcentaje, string $descripcion): bool
    {
        $sql = "INSERT INTO config_intereses
                (monto_minimo,monto_maximo,meses_minimo,meses_maximo,porcentaje,descripcion,activo)
                VALUES (?, " . ($max === null ? "NULL" : "?") . ", ?, " . ($mesMax === null ? "NULL" : "?") . ", ?, ?, 1)";
        $stmt = $this->db->prepare($sql);

        if ($max === null && $mesMax === null) {
            $stmt->bind_param("dids", $min, $mesMin, $porcentaje, $descripcion);
        } elseif ($max === null) {
            $stmt->bind_param("diids", $min, $mesMin, $mesMax, $porcentaje, $descripcion);
        } elseif ($mesMax === null) {
            $stmt->bind_param("ddids", $min, $max, $mesMin, $porcentaje, $descripcion);
        } else {
            $stmt->bind_param("ddiids", $min, $max, $mesMin, $mesMax, $porcentaje, $descripcion);
        }
        return $stmt->execute();
    }

    public function listarIntereses()
    {
        return $this->db->query("SELECT * FROM config_intereses ORDER BY monto_minimo, meses_minimo, id");
    }

    public function obtenerInteres(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM config_intereses WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function existeInteresSolapadoExcepto(int $id, float $min, ?float $max, int $mesMin, ?int $mesMax): bool
    {
        $stmt = $this->db->prepare("SELECT monto_minimo,monto_maximo,meses_minimo,meses_maximo FROM config_intereses WHERE activo=1 AND id<>?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $montoOverlap = ($max === null || (float)$row['monto_minimo'] <= $max)
                && ($row['monto_maximo'] === null || (float)$row['monto_maximo'] >= $min);
            $mesOverlap = ($mesMax === null || (int)$row['meses_minimo'] <= $mesMax)
                && ($row['meses_maximo'] === null || (int)$row['meses_maximo'] >= $mesMin);
            if ($montoOverlap && $mesOverlap) return true;
        }
        return false;
    }

    public function actualizarInteres(int $id, float $min, ?float $max, int $mesMin, ?int $mesMax, float $porcentaje, string $descripcion): bool
    {
        $sql = "UPDATE config_intereses SET monto_minimo=?, monto_maximo=" . ($max === null ? "NULL" : "?") . ", meses_minimo=?, meses_maximo=" . ($mesMax === null ? "NULL" : "?") . ", porcentaje=?, descripcion=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        if ($max === null && $mesMax === null) {
            $stmt->bind_param("didsi", $min, $mesMin, $porcentaje, $descripcion, $id);
        } elseif ($max === null) {
            $stmt->bind_param("diidsi", $min, $mesMin, $mesMax, $porcentaje, $descripcion, $id);
        } elseif ($mesMax === null) {
            $stmt->bind_param("ddidsi", $min, $max, $mesMin, $porcentaje, $descripcion, $id);
        } else {
            $stmt->bind_param("ddiidsi", $min, $max, $mesMin, $mesMax, $porcentaje, $descripcion, $id);
        }
        return $stmt->execute();
    }

    public function toggleInteres(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE config_intereses SET activo=IF(activo=1,0,1) WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute() && $stmt->affected_rows === 1;
    }

    public function existeModalidad(string $nombre): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM config_modalidades WHERE nombre=? LIMIT 1");
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function insertarModalidad(string $nombre, int $dias, string $descripcion): bool
    {
        $stmt = $this->db->prepare("INSERT INTO config_modalidades(nombre,dias_intervalo,descripcion,activo) VALUES(?,?,?,1)");
        $stmt->bind_param("sis", $nombre, $dias, $descripcion);
        return $stmt->execute();
    }

    public function listarModalidades()
    {
        return $this->db->query("SELECT * FROM config_modalidades ORDER BY dias_intervalo,nombre,id");
    }

    public function obtenerModalidad(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM config_modalidades WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function existeModalidadExcepto(string $nombre, int $id): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM config_modalidades WHERE nombre=? AND id<>? LIMIT 1");
        $stmt->bind_param("si", $nombre, $id);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function actualizarModalidad(int $id, string $nombre, int $dias, string $descripcion): bool
    {
        $stmt = $this->db->prepare("UPDATE config_modalidades SET nombre=?,dias_intervalo=?,descripcion=? WHERE id=?");
        $stmt->bind_param("sisi", $nombre, $dias, $descripcion, $id);
        return $stmt->execute();
    }

    public function toggleModalidad(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE config_modalidades SET activo=IF(activo=1,0,1) WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute() && $stmt->affected_rows === 1;
    }

    public function existeMoraSolapada(int $min, ?int $max): bool
    {
        $result = $this->db->query("SELECT dias_atraso_minimo,dias_atraso_maximo FROM config_mora WHERE activo=1");
        while ($row = $result->fetch_assoc()) {
            $overlap = ($max === null || (int)$row['dias_atraso_minimo'] <= $max)
                && ($row['dias_atraso_maximo'] === null || (int)$row['dias_atraso_maximo'] >= $min);
            if ($overlap) return true;
        }
        return false;
    }

    public function insertarMora(string $nombre, int $min, ?int $max, float $porcentaje, float $montoFijo, string $descripcion): bool
    {
        $sql = "INSERT INTO config_mora(nombre,dias_atraso_minimo,dias_atraso_maximo,porcentaje_interes,monto_fijo,descripcion,activo)
              VALUES(?,?," . ($max === null ? "NULL" : "?") . ",?,?,?,1)";
        $stmt = $this->db->prepare($sql);
        if ($max === null) $stmt->bind_param("sidds", $nombre, $min, $porcentaje, $montoFijo, $descripcion);
        else $stmt->bind_param("siidds", $nombre, $min, $max, $porcentaje, $montoFijo, $descripcion);
        return $stmt->execute();
    }

    public function listarMoras()
    {
        return $this->db->query("SELECT * FROM config_mora ORDER BY dias_atraso_minimo,id");
    }

    public function obtenerMora(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM config_mora WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function existeMoraSolapadaExcepto(int $id, int $min, ?int $max): bool
    {
        $stmt = $this->db->prepare("SELECT dias_atraso_minimo,dias_atraso_maximo FROM config_mora WHERE activo=1 AND id<>?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $overlap = ($max === null || (int)$row['dias_atraso_minimo'] <= $max)
                && ($row['dias_atraso_maximo'] === null || (int)$row['dias_atraso_maximo'] >= $min);
            if ($overlap) return true;
        }
        return false;
    }

    public function actualizarMora(int $id, string $nombre, int $min, ?int $max, float $porcentaje, float $montoFijo, string $descripcion): bool
    {
        $sql = "UPDATE config_mora SET nombre=?,dias_atraso_minimo=?,dias_atraso_maximo=" . ($max === null ? "NULL" : "?") . ",porcentaje_interes=?,monto_fijo=?,descripcion=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        if ($max === null) $stmt->bind_param("siddsi", $nombre, $min, $porcentaje, $montoFijo, $descripcion, $id);
        else $stmt->bind_param("siiddsi", $nombre, $min, $max, $porcentaje, $montoFijo, $descripcion, $id);
        return $stmt->execute();
    }

    public function toggleMora(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE config_mora SET activo=IF(activo=1,0,1) WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute() && $stmt->affected_rows === 1;
    }

    public function obtenerValor(string $clave): ?string
    {
        $stmt = $this->db->prepare("SELECT valor FROM configuracion WHERE clave=? LIMIT 1");
        $stmt->bind_param("s", $clave);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['valor'] ?? null;
    }

    public function guardarValor(string $clave, float $valor): bool
    {
        $stmt = $this->db->prepare("INSERT INTO configuracion(clave,valor) VALUES(?,?)
            ON DUPLICATE KEY UPDATE valor=VALUES(valor)");
        $stmt->bind_param("sd", $clave, $valor);
        return $stmt->execute();
    }

    public function obtenerCapitalInicial(): float
    {
        return (float)($this->obtenerValor('capital_inicial') ?? 0);
    }

    public function obtenerCapitalComprometido(): float
    {
        $sql = "SELECT COALESCE(SUM(p.monto_prestado * (p.monto_prestado - GREATEST(p.saldo - (p.monto_total-p.monto_prestado),0)) / NULLIF(p.monto_total,0)),0) AS recuperado
              FROM prestamos p WHERE p.estado IN ('activo','vencido')";
        # Capital committed is calculated more reliably from principal outstanding:
        $res = $this->db->query("SELECT COALESCE(SUM(
            CASE WHEN monto_total > 0 THEN monto_prestado * (saldo / monto_total) ELSE 0 END
        ),0) AS comprometido FROM prestamos WHERE estado IN ('activo','vencido')");
        return (float)$res->fetch_assoc()['comprometido'];
    }

    public function actualizarCapitalInicial(float $capital): bool
    {
        $comprometido = $this->obtenerCapitalComprometido();
        if ($capital + 0.005 < $comprometido) return false;
        return $this->guardarValor('capital_inicial', $capital);
    }
}
