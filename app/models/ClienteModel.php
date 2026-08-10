<?php

class ClienteModel
{

    private $conexion;

    public function __construct($conexion)
    {

        $this->conexion = $conexion;
    }

    public function crear($data)
    {

        $stmt = $this->conexion->prepare("
            INSERT INTO clientes (
                id_grupo,
                nombre,
                paterno,
                materno,
                correo,
                telefono,
                direccion,
                ine_frente,
                ine_reverso,
                comprobante_domicilio,
                foto,
                estado,
                genero
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "issssssssssss",
            $data['id_grupo'],
            $data['nombre'],
            $data['paterno'],
            $data['materno'],
            $data['correo'],
            $data['telefono'],
            $data['direccion'],
            $data['ine_frente'],
            $data['ine_reverso'],
            $data['comprobante_domicilio'],
            $data['foto'],
            $data['estado'],
            $data['genero']
        );

        return $stmt->execute();
    }

    public function obtenerTodos()
    {

        $sql = "
            SELECT
                c.id,
                c.nombre,
                c.paterno,
                c.materno,
                c.correo,
                c.telefono,
                c.ine_frente,
                c.ine_reverso,
                c.comprobante_domicilio,
                c.direccion,
                c.foto,
                c.fecha_registro,
                c.estado,
                c.genero,
                c.id_grupo,
                g.cve_grupo,

                CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM prestamos p
                        WHERE p.id_cliente = c.id
                    )
                    THEN 0
                    ELSE 1
                END AS puede_eliminarse

            FROM clientes c
            INNER JOIN grupos g
                ON c.id_grupo = g.id
            ORDER BY
                CAST(SUBSTRING_INDEX(g.cve_grupo, '-', -1) AS UNSIGNED) ASC,
                c.paterno ASC,
                c.materno ASC,
                c.nombre ASC
        ";

        return $this->conexion->query($sql);
    }

    public function buscar($texto)
    {

        $texto = trim($texto);

        if (function_exists('mb_strtolower')) {
            $texto = mb_strtolower($texto, 'UTF-8');
        } else {
            $texto = strtolower($texto);
        }

        $q = "%{$texto}%";

        $sql = "
            SELECT
                c.id,
                c.nombre,
                c.paterno,
                c.materno,
                c.correo,
                c.telefono,
                c.ine_frente,
                c.ine_reverso,
                c.comprobante_domicilio,
                c.direccion,
                c.foto,
                c.fecha_registro,
                c.estado,
                c.genero,
                c.id_grupo,
                g.cve_grupo,

                CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM prestamos p
                        WHERE p.id_cliente = c.id
                    )
                    THEN 0
                    ELSE 1
                END AS puede_eliminarse

            FROM clientes c
            INNER JOIN grupos g
                ON c.id_grupo = g.id
            WHERE
                LOWER(g.cve_grupo) LIKE ?
                OR LOWER(c.nombre) LIKE ?
                OR LOWER(c.paterno) LIKE ?
                OR LOWER(c.materno) LIKE ?
                OR LOWER(c.correo) LIKE ?
                OR c.telefono LIKE ?
                OR LOWER(CONCAT(
                    c.nombre,
                    ' ',
                    c.paterno,
                    ' ',
                    c.materno
                )) LIKE ?
            ORDER BY
                CAST(SUBSTRING_INDEX(g.cve_grupo, '-', -1) AS UNSIGNED) ASC,
                c.paterno ASC,
                c.materno ASC,
                c.nombre ASC
        ";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "sssssss",
            $q,
            $q,
            $q,
            $q,
            $q,
            $q,
            $q
        );

        $stmt->execute();

        return $stmt->get_result();
    }

    public function obtenerPorId($id)
    {

        $sql = "
            SELECT
                c.*,
                g.cve_grupo
            FROM clientes c
            INNER JOIN grupos g
                ON c.id_grupo = g.id
            WHERE c.id = ?
        ";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function obtenerGrupoPorClave($cveGrupo)
    {

        $stmt = $this->conexion->prepare("
            SELECT *
            FROM grupos
            WHERE cve_grupo = ?
        ");

        $stmt->bind_param("s", $cveGrupo);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function obtenerGrupos()
    {

        return $this->conexion->query("
            SELECT
                id,
                cve_grupo,
                paterno,
                materno,
                telefono
            FROM grupos
            ORDER BY cve_grupo ASC
        ");
    }

    public function actualizar($id, $data)
    {

        $stmt = $this->conexion->prepare("
            UPDATE clientes
            SET
                nombre = ?,
                paterno = ?,
                materno = ?,
                correo = ?,
                telefono = ?,
                direccion = ?,
                ine_frente = ?,
                ine_reverso = ?,
                comprobante_domicilio = ?,
                estado = ?,
                foto = ?,
                genero = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssssssssssi",
            $data['nombre'],
            $data['paterno'],
            $data['materno'],
            $data['correo'],
            $data['telefono'],
            $data['direccion'],
            $data['ine_frente'],
            $data['ine_reverso'],
            $data['comprobante_domicilio'],
            $data['estado'],
            $data['foto'],
            $data['genero'],
            $id
        );

        return $stmt->execute();
    }

    public function tienePrestamos($id)
    {

        $stmt = $this->conexion->prepare("
            SELECT COUNT(*) AS total
            FROM prestamos
            WHERE id_cliente = ?
        ");

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $resultado = $stmt->get_result()->fetch_assoc();

        return $resultado['total'] > 0;
    }

    public function eliminar($id)
    {

        $stmt = $this->conexion->prepare("
            DELETE FROM clientes
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
