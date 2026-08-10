<?php

class UsuarioModel
{

    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function existeUsuario($cve_usuario)
    {

        $sql = "SELECT id FROM usuarios WHERE cve_usuario = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("s", $cve_usuario);

        $stmt->execute();

        return $stmt->get_result();
    }

    public function existeCorreo($correo)
    {

        $sql = "SELECT id FROM usuarios WHERE correo = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("s", $correo);

        $stmt->execute();

        return $stmt->get_result();
    }

    public function crear($datos)
    {

        $sql = "INSERT INTO usuarios
        (
            cve_usuario,
            nombre,
            paterno,
            materno,
            correo,
            telefono,
            contrasena,
            tipo,
            estado
        )
        VALUES (?,?,?,?,?,?,?,?,?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "sssssssss",
            $datos['cve_usuario'],
            $datos['nombre'],
            $datos['paterno'],
            $datos['materno'],
            $datos['correo'],
            $datos['telefono'],
            $datos['contrasena'],
            $datos['tipo'],
            $datos['estado']
        );

        return $stmt->execute();
    }

    public function buscarPorUsuario($cve_usuario)
    {

        $sql = "SELECT id, cve_usuario, contrasena, tipo, estado
                FROM usuarios
                WHERE cve_usuario = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("s", $cve_usuario);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function listar($tipoSesion)
    {
        if ($tipoSesion === 'admin') {

            $sql = "SELECT *
                    FROM usuarios
                    ORDER BY
                    FIELD(tipo,'admin','empleado'),
                    CAST(SUBSTRING_INDEX(cve_usuario,'-',-1) AS UNSIGNED)";
        } else {

            $sql = "SELECT *
                    FROM usuarios
                    WHERE tipo != 'admin'
                    ORDER BY
                    FIELD(tipo,'admin','empleado'),
                    CAST(SUBSTRING_INDEX(cve_usuario,'-',-1) AS UNSIGNED)";
        }

        return $this->conexion->query($sql);
    }

    public function buscar($q, $tipoSesion)
    {
        $q = '%' . mb_strtolower($q, 'UTF-8') . '%';

        $sql = "
        SELECT *
        FROM usuarios
        WHERE (
            LOWER(cve_usuario) LIKE ?
            OR LOWER(nombre) LIKE ?
            OR LOWER(paterno) LIKE ?
            OR LOWER(materno) LIKE ?
            OR LOWER(correo) LIKE ?
            OR telefono LIKE ?
            OR LOWER(CONCAT(nombre,' ',paterno,' ',materno)) LIKE ?
        )";

        if ($tipoSesion !== 'admin') {
            $sql .= " AND tipo != 'admin'";
        }

        $sql .= "
        ORDER BY
        FIELD(tipo,'admin','empleado'),
        CAST(SUBSTRING_INDEX(cve_usuario,'-',-1) AS UNSIGNED)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            'sssssss',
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

    public function obtenerPorId(
        $id,
        $tipoSesion,
        $idSesion
    ) {

        if ($tipoSesion === 'admin') {

            $sql = "
                SELECT *
                FROM usuarios
                WHERE id = ?
            ";
        } else {

            $sql = "
                SELECT *
                FROM usuarios
                WHERE id = ?
                AND tipo != 'admin'
            ";
        }

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $usuario = $stmt->get_result()->fetch_assoc();

        if (
            $usuario &&
            $usuario['tipo'] === 'admin' &&
            $usuario['id'] != $idSesion
        ) {
            return null;
        }

        return $usuario;
    }

    public function actualizar($datos)
    {
        $sql = "
            UPDATE usuarios
            SET
                correo = ?,
                telefono = ?,
                nombre = ?,
                paterno = ?,
                materno = ?,
                estado = ?
            WHERE id = ?
        ";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "ssssssi",
            $datos['correo'],
            $datos['telefono'],
            $datos['nombre'],
            $datos['paterno'],
            $datos['materno'],
            $datos['estado'],
            $datos['id']
        );

        return $stmt->execute();
    }

    public function actualizarPassword(
        $id,
        $hash
    ) {

        $sql = "
            UPDATE usuarios
            SET contrasena = ?
            WHERE id = ?
        ";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "si",
            $hash,
            $id
        );

        return $stmt->execute();
    }

    public function obtenerSiguienteClave($tipo)
    {
        if ($tipo === 'admin') {
            $prefijo = 'ADMIN-';
        } elseif ($tipo === 'empleado') {
            $prefijo = 'EMP-';
        } else {
            return '';
        }

        $sql = "
            SELECT cve_usuario
            FROM usuarios
            WHERE cve_usuario REGEXP ?
            ORDER BY CAST(SUBSTRING_INDEX(cve_usuario, '-', -1) AS UNSIGNED) DESC
            LIMIT 1
        ";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return $prefijo . '001';
        }

        if ($tipo === 'admin') {
            $patron = '^ADMIN-[0-9]{3}$';
        } else {
            $patron = '^EMP-[0-9]{3}$';
        }

        $stmt->bind_param("s", $patron);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();

        if (!$usuario) {
            return $prefijo . '001';
        }

        $numero = (int) substr(
            $usuario['cve_usuario'],
            strlen($prefijo)
        );

        $siguiente = $numero + 1;

        return $prefijo . str_pad(
            $siguiente,
            3,
            '0',
            STR_PAD_LEFT
        );
    }
}
