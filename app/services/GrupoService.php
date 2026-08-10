<?php

require_once __DIR__ . '/../models/GrupoModel.php';

class GrupoService
{
    private $model;

    public function __construct($conexion)
    {
        $this->model = new GrupoModel($conexion);
    }

    public function listarGrupos()
    {
        return $this->model->obtenerTodos();
    }

    public function buscarGrupos($texto)
    {
        $texto = trim($texto);
        return $this->model->buscar($texto);
    }

    public function obtenerGrupo($id)
    {
        $id = (int)$id;

        if ($id <= 0) {
            return null;
        }

        return $this->model->obtenerPorId($id);
    }

    public function crearGrupo($data)
    {
        $error = $this->validarDatos($data, true);

        if ($error) {
            return [
                'success' => false,
                'message' => $error
            ];
        }

        $data = $this->normalizarDatos($data, true);

        if ($this->model->existeClave($data['cve_grupo'])) {
            return [
                'success' => false,
                'message' => 'La clave de grupo ya está en uso.'
            ];
        }

        if ($this->model->crear($data)) {
            return [
                'success' => true,
                'message' => ''
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al guardar el grupo.'
        ];
    }

    public function actualizarGrupo($id, $data)
    {
        $id = (int)$id;

        if ($id <= 0) {
            return [
                'success' => false,
                'message' => 'ID de grupo inválido.'
            ];
        }

        $grupo = $this->model->obtenerPorId($id);

        if (!$grupo) {
            return [
                'success' => false,
                'message' => 'Grupo no encontrado.'
            ];
        }

        $error = $this->validarDatos($data, false);

        if ($error) {
            return [
                'success' => false,
                'message' => $error
            ];
        }

        $data = $this->normalizarDatos($data, false);

        if ($this->model->actualizar($id, $data)) {
            return [
                'success' => true,
                'message' => ''
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al actualizar el grupo.'
        ];
    }

    public function eliminarGrupo($id)
    {
        $id = (int)$id;

        if ($id <= 0) {
            return [
                'success' => false,
                'message' => 'ID de grupo inválido.',
                'code'    => 'id_invalido'
            ];
        }

        $grupo = $this->model->obtenerPorId($id);

        if (!$grupo) {
            return [
                'success' => false,
                'message' => 'Grupo no encontrado.',
                'code'    => 'no_encontrado'
            ];
        }

        if ($this->model->tieneClientes($id)) {
            return [
                'success' => false,
                'message' => 'El grupo tiene clientes registrados.',
                'code'    => 'tiene_clientes'
            ];
        }

        if ($this->model->eliminar($id)) {
            return [
                'success' => true,
                'message' => ''
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al eliminar el grupo.',
            'code'    => 'error_eliminar'
        ];
    }

    private function validarDatos($data, $validarClave = true)
    {
        $regexNombre = '/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u';

        $paterno = trim($data['paterno'] ?? '');
        $materno = trim($data['materno'] ?? '');
        $telefono = trim($data['telefono'] ?? '');

        if ($validarClave) {
            $cveGrupo = strtoupper(trim($data['cve_grupo'] ?? ''));

            if ($cveGrupo === '') {
                return 'La clave es obligatoria.';
            }

            if (!preg_match('/^GRP-[0-9]{3}$/', $cveGrupo)) {
                return 'Formato incorrecto. Use GRP-001.';
            }

            if ($cveGrupo === 'GRP-000') {
                return 'La clave GRP-000 no es válida.';
            }
        }

        if ($paterno === '' || $materno === '' || $telefono === '') {
            return 'Todos los campos son obligatorios.';
        }

        if (!preg_match($regexNombre, $paterno) || !preg_match($regexNombre, $materno)) {
            return 'Los apellidos solo pueden contener letras.';
        }

        if (mb_strlen($paterno, 'UTF-8') > 40 || mb_strlen($materno, 'UTF-8') > 40) {
            return 'Los apellidos son demasiado largos.';
        }

        if (!preg_match('/^[0-9]{10}$/', $telefono)) {
            return 'El teléfono debe tener 10 dígitos.';
        }

        if ($telefono === '0000000000') {
            return 'Ingrese un teléfono válido.';
        }

        return null;
    }

    private function normalizarDatos($data, $incluirClave = false)
    {
        $data['paterno'] = mb_strtoupper(trim($data['paterno'] ?? ''), 'UTF-8');
        $data['materno'] = mb_strtoupper(trim($data['materno'] ?? ''), 'UTF-8');
        $data['telefono'] = trim($data['telefono'] ?? '');

        if ($incluirClave) {
            $data['cve_grupo'] = strtoupper(trim($data['cve_grupo'] ?? ''));
        }

        return $data;
    }

    public function obtenerSiguienteClave()
    {
        return $this->model->obtenerSiguienteClave();
    }
}
