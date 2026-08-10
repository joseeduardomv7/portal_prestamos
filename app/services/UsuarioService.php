<?php

require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioService
{

    private $model;

    public function __construct($conexion)
    {

        $this->model = new UsuarioModel($conexion);
    }

    public function registrar($post)
    {
        $cve_usuario = strtoupper(trim($post['cve_usuario'] ?? ''));
        $correo = trim($post['correo'] ?? '');
        $telefono = trim($post['telefono'] ?? '');
        $nombre = trim($post['nombre'] ?? '');
        $paterno = trim($post['paterno'] ?? '');
        $materno = trim($post['materno'] ?? '');
        $tipo = $post['tipo'] ?? '';
        $estado = $post['estado'] ?? 'activo';

        if (!in_array($tipo, ['admin', 'empleado'], true)) {
            return [
                'success' => false,
                'message' => 'El tipo de usuario seleccionado no es válido.'
            ];
        }

        if ($tipo === 'admin') {

            if (!preg_match('/^ADMIN-[0-9]{3}$/', $cve_usuario)) {
                return [
                    'success' => false,
                    'message' => 'Para un Administrador, la clave debe tener el formato ADMIN-001.'
                ];
            }
        } elseif ($tipo === 'empleado') {

            if (!preg_match('/^EMP-[0-9]{3}$/', $cve_usuario)) {
                return [
                    'success' => false,
                    'message' => 'Para un Empleado, la clave debe tener el formato EMP-001.'
                ];
            }
        }

        if (
            $cve_usuario === 'ADMIN-000' ||
            $cve_usuario === 'EMP-000'
        ) {
            return [
                'success' => false,
                'message' => 'La numeración 000 no es válida para una clave de usuario.'
            ];
        }

        if ($this->model->existeUsuario($cve_usuario)->num_rows > 0) {

            return [
                'success' => false,
                'message' => 'La clave de usuario ya existe.'
            ];
        }

        if (!empty($correo)) {

            if ($this->model->existeCorreo($correo)->num_rows > 0) {

                return [
                    'success' => false,
                    'message' => 'El correo ya está registrado.'
                ];
            }
        }

        $contrasena = password_hash(
            $post['contrasena'],
            PASSWORD_DEFAULT
        );

        $resultado = $this->model->crear([
            'cve_usuario' => $cve_usuario,
            'correo' => $correo,
            'telefono' => $telefono,
            'nombre' => $nombre,
            'paterno' => $paterno,
            'materno' => $materno,
            'contrasena' => $contrasena,
            'tipo' => $tipo,
            'estado' => $estado
        ]);

        if ($resultado) {

            return [
                'success' => true,
                'message' => 'Usuario creado correctamente.'
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al crear el usuario.'
        ];
    }

    public function listarUsuarios()
    {
        return $this->model->listar($_SESSION['tipo']);
    }

    public function buscarUsuarios($q)
    {
        return $this->model->buscar(
            $q,
            $_SESSION['tipo']
        );
    }

    public function obtenerUsuario($id)
    {
        return $this->model->obtenerPorId(
            $id,
            $_SESSION['tipo'],
            $_SESSION['id']
        );
    }

    public function actualizar($post)
    {
        $resultado = $this->model->actualizar([
            'id' => (int)$post['id'],
            'nombre' => trim($post['nombre']),
            'paterno' => trim($post['paterno']),
            'materno' => trim($post['materno']),
            'correo' => trim($post['correo']),
            'telefono' => trim($post['telefono']),
            'estado' => $post['estado']
        ]);

        if ($resultado) {

            if (!empty($post['nueva_contrasena'])) {

                $hash = password_hash(
                    $post['nueva_contrasena'],
                    PASSWORD_DEFAULT
                );

                $this->model->actualizarPassword(
                    (int)$post['id'],
                    $hash
                );
            }

            return [
                'success' => true
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al actualizar'
        ];
    }

    public function obtenerSiguienteClave($tipo)
    {
        if ($tipo !== 'admin' && $tipo !== 'empleado') {
            return '';
        }

        return $this->model->obtenerSiguienteClave($tipo);
    }
}
