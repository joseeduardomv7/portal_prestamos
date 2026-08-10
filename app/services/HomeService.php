<?php

require_once __DIR__ . '/../models/HomeModel.php';

class HomeService
{
    private HomeModel $model;

    public function __construct($conexion)
    {
        $this->model = new HomeModel($conexion);
    }

    public function obtenerDatosInicio(string $cveUsuario): array
    {
        return $this->model->obtenerResumen($cveUsuario);
    }
}
