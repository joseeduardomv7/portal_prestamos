<?php

require_once __DIR__ . '/../models/ConfiguracionModel.php';

class ConfiguracionService
{
    private $model;

    public function __construct($conexion)
    {
        $this->model = new ConfiguracionModel($conexion);
    }

    public function crearReglaInteres(array $post): array
    {
        $min = $this->decimalNoNegativo($post, 'monto_minimo');
        $max = $this->decimalNoNegativoNullable($post, 'monto_maximo');
        $mesMin = $this->enteroPositivo($post, 'meses_minimo');
        $mesMax = $this->enteroPositivoNullable($post, 'meses_maximo');
        $porcentaje = $this->decimalNoNegativo($post, 'porcentaje');
        $descripcion = trim((string)($post['descripcion'] ?? ''));

        if (
            $min === null || $mesMin === null || $porcentaje === null ||
            ($max !== null && $max < $min) || ($mesMax !== null && $mesMax < $mesMin) ||
            $porcentaje > 100
        ) {
            return ['alerta' => "<div class='alert alert-danger'>Los valores de la regla de interés no son válidos.</div>"];
        }

        if ($this->model->existeInteresSolapado($min, $max, $mesMin, $mesMax)) {
            return ['alerta' => "<div class='alert alert-danger'>La regla se traslapa con otra regla de interés activa.</div>"];
        }

        return $this->model->insertarInteres($min, $max, $mesMin, $mesMax, $porcentaje, $descripcion)
            ? ['alerta' => "<div class='alert alert-success'>Regla de interés creada correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>Error al crear la regla.</div>"];
    }

    public function obtenerIntereses()
    {
        return $this->model->listarIntereses();
    }
    public function obtenerInteres(int $id): ?array
    {
        return $id > 0 ? $this->model->obtenerInteres($id) : null;
    }

    public function editarReglaInteres(int $id, array $post): array
    {
        if ($id <= 0 || !$this->model->obtenerInteres($id))
            return ['alerta' => "<div class='alert alert-danger'>La regla de interés no existe.</div>"];

        $min = $this->decimalNoNegativo($post, 'monto_minimo');
        $max = $this->decimalNoNegativoNullable($post, 'monto_maximo');
        $mesMin = $this->enteroPositivo($post, 'meses_minimo');
        $mesMax = $this->enteroPositivoNullable($post, 'meses_maximo');
        $porcentaje = $this->decimalNoNegativo($post, 'porcentaje');
        $descripcion = trim((string)($post['descripcion'] ?? ''));

        if (
            $min === null || $mesMin === null || $porcentaje === null ||
            ($max !== null && $max < $min) || ($mesMax !== null && $mesMax < $mesMin) || $porcentaje > 100
        )
            return ['alerta' => "<div class='alert alert-danger'>Los valores de la regla de interés no son válidos.</div>"];

        if ($this->model->existeInteresSolapadoExcepto($id, $min, $max, $mesMin, $mesMax))
            return ['alerta' => "<div class='alert alert-danger'>La regla se traslapa con otra regla de interés activa.</div>"];

        return $this->model->actualizarInteres($id, $min, $max, $mesMin, $mesMax, $porcentaje, $descripcion)
            ? ['alerta' => "<div class='alert alert-success'>Regla de interés actualizada correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>Error al actualizar la regla.</div>"];
    }

    public function toggleInteres(int $id): array
    {
        return $id > 0 && $this->model->toggleInteres($id)
            ? ['alerta' => "<div class='alert alert-success'>Estado de la regla actualizado correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>No fue posible actualizar el estado de la regla.</div>"];
    }


    public function crearModalidad(array $post): array
    {
        $nombre = trim((string)($post['nombre'] ?? ''));
        $dias = $this->enteroPositivo($post, 'dias_intervalo');
        $descripcion = trim((string)($post['descripcion'] ?? ''));
        if ($nombre === '' || mb_strlen($nombre, 'UTF-8') > 50 || $dias === null)
            return ['alerta' => "<div class='alert alert-danger'>Todos los campos son obligatorios y deben ser válidos.</div>"];
        if ($this->model->existeModalidad($nombre))
            return ['alerta' => "<div class='alert alert-danger'>Esta modalidad ya existe.</div>"];
        return $this->model->insertarModalidad($nombre, $dias, $descripcion)
            ? ['alerta' => "<div class='alert alert-success'>Modalidad creada correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>Error al crear la modalidad.</div>"];
    }

    public function obtenerModalidades()
    {
        return $this->model->listarModalidades();
    }
    public function obtenerModalidad(int $id): ?array
    {
        return $id > 0 ? $this->model->obtenerModalidad($id) : null;
    }

    public function editarModalidad(int $id, array $post): array
    {
        if ($id <= 0 || !$this->model->obtenerModalidad($id))
            return ['alerta' => "<div class='alert alert-danger'>La modalidad no existe.</div>"];
        $nombre = trim((string)($post['nombre'] ?? ''));
        $dias = $this->enteroPositivo($post, 'dias_intervalo');
        $descripcion = trim((string)($post['descripcion'] ?? ''));
        if ($nombre === '' || mb_strlen($nombre, 'UTF-8') > 50 || $dias === null)
            return ['alerta' => "<div class='alert alert-danger'>Todos los campos son obligatorios y deben ser válidos.</div>"];
        if ($this->model->existeModalidadExcepto($nombre, $id))
            return ['alerta' => "<div class='alert alert-danger'>Esta modalidad ya existe.</div>"];
        return $this->model->actualizarModalidad($id, $nombre, $dias, $descripcion)
            ? ['alerta' => "<div class='alert alert-success'>Modalidad actualizada correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>Error al actualizar la modalidad.</div>"];
    }

    public function toggleModalidad(int $id): array
    {
        return $id > 0 && $this->model->toggleModalidad($id)
            ? ['alerta' => "<div class='alert alert-success'>Estado de la modalidad actualizado correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>No fue posible actualizar el estado de la modalidad.</div>"];
    }


    public function crearReglaMora(array $post): array
    {
        $nombre = trim((string)($post['nombre'] ?? ''));
        $min = $this->enteroNoNegativo($post, 'dias_atraso_minimo');
        $max = $this->enteroNoNegativoNullable($post, 'dias_atraso_maximo');
        $porcentaje = $this->decimalNoNegativo($post, 'porcentaje_interes');
        $monto = $this->decimalNoNegativo($post, 'monto_fijo');
        $descripcion = trim((string)($post['descripcion'] ?? ''));

        if (
            $nombre === '' || mb_strlen($nombre, 'UTF-8') > 100 || $min === null || $porcentaje === null || $monto === null ||
            ($max !== null && $max < $min) || $porcentaje > 100
        )
            return ['alerta' => "<div class='alert alert-danger'>Los valores de la regla de mora no son válidos.</div>"];

        if ($porcentaje == 0 && $monto == 0)
            return ['alerta' => "<div class='alert alert-danger'>La penalización debe tener un porcentaje o un monto fijo mayor que cero.</div>"];

        if ($this->model->existeMoraSolapada($min, $max))
            return ['alerta' => "<div class='alert alert-danger'>La regla se traslapa con otra regla de mora activa.</div>"];

        return $this->model->insertarMora($nombre, $min, $max, $porcentaje, $monto, $descripcion)
            ? ['alerta' => "<div class='alert alert-success'>Regla de mora creada correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>Error al crear la regla.</div>"];
    }

    public function obtenerMoras()
    {
        return $this->model->listarMoras();
    }
    public function obtenerMora(int $id): ?array
    {
        return $id > 0 ? $this->model->obtenerMora($id) : null;
    }

    public function editarReglaMora(int $id, array $post): array
    {
        if ($id <= 0 || !$this->model->obtenerMora($id))
            return ['alerta' => "<div class='alert alert-danger'>La regla de mora no existe.</div>"];
        $nombre = trim((string)($post['nombre'] ?? ''));
        $min = $this->enteroNoNegativo($post, 'dias_atraso_minimo');
        $max = $this->enteroNoNegativoNullable($post, 'dias_atraso_maximo');
        $porcentaje = $this->decimalNoNegativo($post, 'porcentaje_interes');
        $monto = $this->decimalNoNegativo($post, 'monto_fijo');
        $descripcion = trim((string)($post['descripcion'] ?? ''));
        if (
            $nombre === '' || mb_strlen($nombre, 'UTF-8') > 100 || $min === null || $porcentaje === null || $monto === null ||
            ($max !== null && $max < $min) || $porcentaje > 100
        )
            return ['alerta' => "<div class='alert alert-danger'>Los valores de la regla de mora no son válidos.</div>"];
        if ($porcentaje == 0 && $monto == 0)
            return ['alerta' => "<div class='alert alert-danger'>La penalización debe tener un porcentaje o un monto fijo mayor que cero.</div>"];
        if ($this->model->existeMoraSolapadaExcepto($id, $min, $max))
            return ['alerta' => "<div class='alert alert-danger'>La regla se traslapa con otra regla de mora activa.</div>"];
        return $this->model->actualizarMora($id, $nombre, $min, $max, $porcentaje, $monto, $descripcion)
            ? ['alerta' => "<div class='alert alert-success'>Regla de mora actualizada correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>Error al actualizar la regla.</div>"];
    }

    public function toggleMora(int $id): array
    {
        return $id > 0 && $this->model->toggleMora($id)
            ? ['alerta' => "<div class='alert alert-success'>Estado de la regla de mora actualizado correctamente.</div>"]
            : ['alerta' => "<div class='alert alert-danger'>No fue posible actualizar el estado de la regla de mora.</div>"];
    }


    public function obtenerCapitalInicial(): float
    {
        return $this->model->obtenerCapitalInicial();
    }

    public function guardarCapitalInicial(array $post): array
    {
        $capital = $this->decimalNoNegativo($post, 'capital_inicial');
        if ($capital === null) return ['alerta' => "<div class='alert alert-danger'>El capital inicial debe ser un valor no negativo válido.</div>"];
        if (!$this->model->actualizarCapitalInicial($capital))
            return ['alerta' => "<div class='alert alert-danger'>No se puede establecer un capital menor al capital actualmente comprometido por los préstamos.</div>"];
        return ['alerta' => "<div class='alert alert-success'>Capital inicial actualizado correctamente.</div>"];
    }

    private function decimalNoNegativo(array $post, string $campo): ?float
    {
        $v = trim((string)($post[$campo] ?? ''));
        return preg_match('/^\d+(?:\.\d{1,2})?$/', $v) ? (float)$v : null;
    }
    private function decimalNoNegativoNullable(array $post, string $campo): ?float
    {
        $v = trim((string)($post[$campo] ?? ''));
        if ($v === '') return null;
        return preg_match('/^\d+(?:\.\d{1,2})?$/', $v) ? (float)$v : null;
    }
    private function enteroPositivo(array $post, string $campo): ?int
    {
        $v = trim((string)($post[$campo] ?? ''));
        return preg_match('/^[1-9]\d*$/', $v) ? (int)$v : null;
    }
    private function enteroPositivoNullable(array $post, string $campo): ?int
    {
        $v = trim((string)($post[$campo] ?? ''));
        if ($v === '') return null;
        return preg_match('/^[1-9]\d*$/', $v) ? (int)$v : null;
    }
    private function enteroNoNegativo(array $post, string $campo): ?int
    {
        $v = trim((string)($post[$campo] ?? ''));
        return preg_match('/^\d+$/', $v) ? (int)$v : null;
    }
    private function enteroNoNegativoNullable(array $post, string $campo): ?int
    {
        $v = trim((string)($post[$campo] ?? ''));
        if ($v === '') return null;
        return preg_match('/^\d+$/', $v) ? (int)$v : null;
    }
}
