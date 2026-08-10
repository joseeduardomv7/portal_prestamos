<?php
require_once __DIR__ . '/../models/PrestamoModel.php';

class PrestamoService
{
    private $model;
    private $db;
    public function __construct($conexion)
    {
        $this->db = $conexion;
        $this->model = new PrestamoModel($conexion);
    }
    public function obtenerClientes()
    {
        return $this->model->listarClientes();
    }
    public function obtenerParentescos()
    {
        return $this->model->listarParentescos();
    }
    public function obtenerModalidades()
    {
        return $this->model->listarModalidades();
    }
    public function obtenerListado(string $q = '')
    {
        $q = trim($q);
        return $q !== '' ? $this->model->buscarGruposConPrestamos('%' . mb_strtolower($q, 'UTF-8') . '%') : $this->model->listarGruposConPrestamos();
    }
    public function obtenerClientesConPrestamos(int $id, string $q = '')
    {
        return $this->model->listarClientesConPrestamos($id, trim($q));
    }
    public function obtenerPrestamo($id): ?array
    {
        $id = (int)$id;
        return $id > 0 ? $this->model->obtenerPrestamo($id) : null;
    }
    public function obtenerPrestamosCliente($id, string $fecha = '')
    {
        $id = (int)$id;

        if ($id <= 0) {
            throw new InvalidArgumentException('Cliente inválido.');
        }

        return $this->model->listarPrestamosCliente(
            $id,
            trim($fecha)
        );
    }
    public function obtenerClientesPorGrupo(int $grupoId)
    {
        if ($grupoId <= 0) {
            return false;
        }

        return $this->model->listarClientesPorGrupo($grupoId);
    }

    public function crearPrestamo(array $post, int $usuarioId): int
    {
        $clienteId = $this->intPos($post, 'cliente');
        $grupoId = $this->intPos($post, 'grupo_id');
        $monto = $this->decPos($post, 'monto');
        $meses = $this->intPos($post, 'meses');

        $parentesco = $this->intPos(
            $post,
            'parentesco'
        );

        $modalidadId = $this->intPos(
            $post,
            'modalidad'
        );

        $fecha = $this->fecha(
            $post['fecha_inicio'] ?? ''
        );

        if (
            $clienteId === null ||
            $monto === null ||
            $meses === null ||
            $parentesco === null ||
            $modalidadId === null ||
            $fecha === null
        ) {
            throw new InvalidArgumentException(
                'Todos los campos del préstamo son obligatorios y deben ser válidos.'
            );
        }

        if (
            !$this->model->usuarioActivo(
                $usuarioId
            )
        ) {
            throw new RuntimeException(
                'El usuario responsable no está disponible.'
            );
        }

        $cliente = $this->model->obtenerClienteParaPrestamo(
            $clienteId
        );

        if (
            !$cliente ||
            $cliente['estado'] !== 'activo'
        ) {
            throw new RuntimeException(
                'El cliente no está disponible.'
            );
        }

        if ($grupoId !== null) {

            if (
                !$this->model->clientePerteneceAlGrupo(
                    $clienteId,
                    $grupoId
                )
            ) {
                throw new RuntimeException(
                    'El cliente seleccionado no pertenece al grupo indicado.'
                );
            }
        }

        if (
            empty($cliente['ine_frente']) ||
            empty($cliente['ine_reverso'])
        ) {
            throw new RuntimeException(
                'No es posible crear el préstamo: el cliente no tiene la INE completa.'
            );
        }

        if (
            !$this->model->parentescoExiste(
                $parentesco
            )
        ) {
            throw new InvalidArgumentException(
                'El parentesco seleccionado no es válido.'
            );
        }

        $regla = $this->model->obtenerReglaInteres(
            $monto,
            $meses
        );

        if (!$regla) {
            throw new RuntimeException(
                'No existe una regla de interés activa para el monto y plazo solicitados.'
            );
        }


        $modalidad = $this->model->obtenerModalidadActiva(
            $modalidadId
        );

        if (!$modalidad) {
            throw new RuntimeException(
                'La modalidad seleccionada no está activa.'
            );
        }

        $calc = $this->calcular(
            $monto,
            $meses,
            (float)$regla['porcentaje'],
            (int)$modalidad['dias_intervalo']
        );

        $this->db->begin_transaction();

        try {

            $capital = $this->model
                ->obtenerCapitalDisponibleBloqueado();

            if (
                $monto > $capital + 0.005
            ) {
                throw new RuntimeException(
                    'El capital disponible es insuficiente para otorgar este préstamo.'
                );
            }

            $id = $this->model->insertarPrestamo([

                'id_cliente' => $clienteId,

                'cve_usuario' => $usuarioId,

                'monto_prestado' => $monto,

                'interes_porcentaje' =>
                $calc['interes'],

                'monto_total' =>
                $calc['monto_total'],

                'saldo' =>
                $calc['monto_total'],

                'no_pagos' =>
                $calc['no_pagos'],

                'parentesco_id' =>
                $parentesco,

                'modalidad_id' =>
                (int)$modalidad['id'],

                'modalidad' =>
                $modalidad['nombre'],

                'modalidad_intervalo' =>
                $calc['dias_intervalo'],

                'fecha_inicio' =>
                $fecha->format('Y-m-d')
            ]);

            $f = $fecha;

            for (
                $i = 1;
                $i <= $calc['no_pagos'];
                $i++
            ) {

                $f = $f->modify(
                    '+' .
                        $calc['dias_intervalo'] .
                        ' days'
                );

                $m =
                    $i === $calc['no_pagos']
                    ? $calc['ultimo_pago']
                    : $calc['pago_regular'];

                if (
                    !$this->model->insertarPago(
                        $id,
                        $m,
                        $f->format('Y-m-d')
                    )
                ) {
                    throw new RuntimeException(
                        'No se pudo generar el calendario de pagos.'
                    );
                }
            }

            $this->db->commit();

            return $id;
        } catch (Throwable $e) {

            $this->db->rollback();

            throw $e;
        }
    }

    private function calcular(float $monto, int $meses, float $interes, int $dias): array
    {
        $no = max(1, intdiv($meses * 30, $dias));
        $total = round($monto * (1 + $interes / 100), 2);
        $regular = round($total / $no, 2);
        return ['interes' => $interes, 'monto_total' => $total, 'no_pagos' => $no, 'dias_intervalo' => $dias, 'pago_regular' => $regular, 'ultimo_pago' => round($total - ($regular * ($no - 1)), 2)];
    }
    private function decPos(array $p, string $c): ?float
    {
        $v = trim((string)($p[$c] ?? ''));
        return preg_match('/^\d+(?:\.\d{1,2})?$/', $v) && (float)$v > 0 ? (float)$v : null;
    }
    private function intPos(array $p, string $c): ?int
    {
        $v = trim((string)($p[$c] ?? ''));
        return preg_match('/^[1-9]\d*$/', $v) ? (int)$v : null;
    }
    private function fecha(string $v): ?DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $v);
        $e = DateTimeImmutable::getLastErrors();
        return !$d || ($e !== false && ($e['warning_count'] || $e['error_count'])) ? null : $d;
    }
}
