<?php

require_once __DIR__ . '/../models/NotaModel.php';

class NotaService
{
    private NotaModel $model;

    public function __construct(mysqli $db)
    {
        $this->model = new NotaModel($db);
    }

    public function crear(array $post, int $usuarioId): array
    {
        $cliente = !empty($post['cliente_id'])
            ? (int)$post['cliente_id']
            : null;

        $prestamo = !empty($post['prestamo_id'])
            ? (int)$post['prestamo_id']
            : null;

        $nota = trim((string)($post['nota'] ?? ''));

        if ($cliente === null && $prestamo === null) {
            return [
                'success' => false,
                'message' => 'Debes asociar la nota a un cliente o préstamo.'
            ];
        }

        if ($cliente !== null && !$this->model->clienteExiste($cliente)) {
            return [
                'success' => false,
                'message' => 'El cliente no existe.'
            ];
        }

        if ($prestamo !== null && !$this->model->prestamoExiste($prestamo)) {
            return [
                'success' => false,
                'message' => 'El préstamo no existe.'
            ];
        }

        if ($nota === '') {
            return [
                'success' => false,
                'message' => 'La nota es obligatoria.'
            ];
        }

        if (mb_strlen($nota) > 5000) {
            return [
                'success' => false,
                'message' => 'La nota no puede superar los 5000 caracteres.'
            ];
        }

        $ok = $this->model->crear(
            $cliente,
            $prestamo,
            $usuarioId,
            $nota
        );

        return [
            'success' => $ok,
            'message' => $ok ? '' : 'No se pudo guardar la nota.'
        ];
    }

    public function listar(?int $clienteId, ?int $prestamoId)
    {
        return $this->model->listar($clienteId, $prestamoId);
    }

    public function eliminar(int $id): bool
    {
        return $this->model->eliminar($id);
    }
}
