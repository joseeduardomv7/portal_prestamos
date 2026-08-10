<?php

class GrupoModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function obtenerTodos()
    {
        $sql = "
            SELECT
                g.id,
                g.cve_grupo,
                g.paterno,
                g.materno,
                g.telefono,
                g.fecha_registro,
                COUNT(c.id) AS total_clientes
            FROM grupos g
            LEFT JOIN clientes c
                ON c.id_grupo = g.id
            GROUP BY
                g.id,
                g.cve_grupo,
                g.paterno,
                g.materno,
                g.telefono,
                g.fecha_registro
            ORDER BY
                CAST(SUBSTRING_INDEX(g.cve_grupo, '-', -1) AS UNSIGNED) ASC
        ";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->execute();
        return $stmt->get_result();
    }

    public function buscar($texto)
    {
        $texto = trim($texto);

        if ($texto === '') {
            return $this->obtenerTodos();
        }

        if (function_exists('mb_strtolower')) {
            $texto = mb_strtolower($texto, 'UTF-8');
        } else {
            $texto = strtolower($texto);
        }

        $q = "%{$texto}%";

        $sql = "
            SELECT
                g.id,
                g.cve_grupo,
                g.paterno,
                g.materno,
                g.telefono,
                g.fecha_registro,
                COUNT(c.id) AS total_clientes
            FROM grupos g
            LEFT JOIN clientes c
                ON c.id_grupo = g.id
            WHERE
                LOWER(g.cve_grupo) LIKE ?
                OR LOWER(g.paterno) LIKE ?
                OR LOWER(g.materno) LIKE ?
                OR g.telefono LIKE ?
                OR LOWER(CONCAT(g.paterno, ' ', g.materno)) LIKE ?
            GROUP BY
                g.id,
                g.cve_grupo,
                g.paterno,
                g.materno,
                g.telefono,
                g.fecha_registro
            ORDER BY
                CAST(SUBSTRING_INDEX(g.cve_grupo, '-', -1) AS UNSIGNED) ASC
        ";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("sssss", $q, $q, $q, $q, $q);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function obtenerPorId($id)
    {
        $stmt = $this->conexion->prepare("
            SELECT
                id,
                cve_grupo,
                paterno,
                materno,
                telefono,
                fecha_registro
            FROM grupos
            WHERE id = ?
        ");

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function existeClave($cveGrupo)
    {
        $stmt = $this->conexion->prepare("
            SELECT id
            FROM grupos
            WHERE cve_grupo = ?
            LIMIT 1
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $cveGrupo);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->num_rows > 0;
    }

    public function crear($data)
    {
        $stmt = $this->conexion->prepare("
            INSERT INTO grupos (
                cve_grupo,
                paterno,
                materno,
                telefono
            )
            VALUES (?, ?, ?, ?)
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssss",
            $data['cve_grupo'],
            $data['paterno'],
            $data['materno'],
            $data['telefono']
        );

        return $stmt->execute();
    }

    public function actualizar($id, $data)
    {
        $stmt = $this->conexion->prepare("
            UPDATE grupos
            SET
                paterno = ?,
                materno = ?,
                telefono = ?
            WHERE id = ?
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssi",
            $data['paterno'],
            $data['materno'],
            $data['telefono'],
            $id
        );

        return $stmt->execute();
    }

    public function tieneClientes($id)
    {
        $stmt = $this->conexion->prepare("
            SELECT COUNT(*) AS total
            FROM clientes
            WHERE id_grupo = ?
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result()->fetch_assoc();

        return ((int)($resultado['total'] ?? 0)) > 0;
    }

    public function eliminar($id)
    {
        $stmt = $this->conexion->prepare("
            DELETE FROM grupos
            WHERE id = ?
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    public function obtenerSiguienteClave()
    {
        $sql = "
            SELECT cve_grupo
            FROM grupos
            WHERE cve_grupo REGEXP '^GRP-[0-9]{3}$'
            ORDER BY CAST(SUBSTRING_INDEX(cve_grupo, '-', -1) AS UNSIGNED) DESC
            LIMIT 1
        ";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return 'GRP-001';
        }

        $stmt->execute();

        $resultado = $stmt->get_result()->fetch_assoc();

        if (!$resultado) {
            return 'GRP-001';
        }

        $ultimoNumero = (int) substr($resultado['cve_grupo'], 4);

        $siguienteNumero = $ultimoNumero + 1;

        return 'GRP-' . str_pad($siguienteNumero, 3, '0', STR_PAD_LEFT);
    }
}
