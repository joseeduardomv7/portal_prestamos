<?php
class NotaModel
{
    private mysqli $db;
    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function crear(?int $clienteId, ?int $prestamoId, int $usuarioId, string $nota): bool
    {
        $s = $this->db->prepare("INSERT INTO notas (cliente_id,prestamo_id,usuario_id,nota) VALUES (?,?,?,?)");
        $s->bind_param('iiis', $clienteId, $prestamoId, $usuarioId, $nota);
        return $s->execute();
    }
    public function listar(?int $clienteId = null, ?int $prestamoId = null): mysqli_result
    {
        $sql = "
            SELECT
                n.*,
                c.nombre AS cliente_nombre,
                c.paterno AS cliente_paterno,
                c.materno AS cliente_materno,
                g.cve_grupo
            FROM notas n
            LEFT JOIN clientes c
                ON c.id = n.cliente_id
            LEFT JOIN grupos g
                ON g.id = c.id_grupo
            WHERE 1 = 1
        ";

        if ($clienteId !== null) {
            $sql .= " AND n.cliente_id = ?";
        }

        if ($prestamoId !== null) {
            $sql .= " AND n.prestamo_id = ?";
        }

        $sql .= " ORDER BY n.fecha_registro DESC, n.id DESC";

        $s = $this->db->prepare($sql);

        if ($clienteId !== null && $prestamoId !== null) {
            $s->bind_param('ii', $clienteId, $prestamoId);
        } elseif ($clienteId !== null) {
            $s->bind_param('i', $clienteId);
        } elseif ($prestamoId !== null) {
            $s->bind_param('i', $prestamoId);
        }

        $s->execute();

        return $s->get_result();
    }
    public function obtener(int $id): ?array
    {
        $s = $this->db->prepare("SELECT * FROM notas WHERE id=?");
        $s->bind_param('i', $id);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
    public function eliminar(int $id): bool
    {
        $s = $this->db->prepare("DELETE FROM notas WHERE id=?");
        $s->bind_param('i', $id);
        return $s->execute();
    }
    public function clienteExiste(int $id): bool
    {
        $s = $this->db->prepare("SELECT id FROM clientes WHERE id=?");
        $s->bind_param('i', $id);
        $s->execute();
        $s->store_result();
        return $s->num_rows === 1;
    }
    public function prestamoExiste(int $id): bool
    {
        $s = $this->db->prepare("SELECT id,id_cliente FROM prestamos WHERE id=?");
        $s->bind_param('i', $id);
        $s->execute();
        $s->store_result();
        return $s->num_rows === 1;
    }
}
