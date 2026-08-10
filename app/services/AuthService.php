<?php

require_once __DIR__ . '/../models/UsuarioModel.php';

class AuthService
{
    private UsuarioModel $model;

    public function __construct($conexion)
    {
        $this->model = new UsuarioModel($conexion);
    }

    public function login(array $post): array
    {
        $usuarioInput = trim($post['cve_usuario'] ?? '');
        $clave = trim($post['contrasena'] ?? '');

        $usuario = $this->model->buscarPorUsuario($usuarioInput);

        if (
            $usuario &&
            $usuario['estado'] === 'activo' &&
            password_verify($clave, $usuario['contrasena'])
        ) {
            session_regenerate_id(true);

            $_SESSION['cve_usuario'] = $usuario['cve_usuario'];
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['tipo'] = $usuario['tipo'];

            return [
                'success' => true
            ];
        }

        return [
            'success' => false,
            'message' => 'Usuario o contraseña incorrectos'
        ];
    }
}
