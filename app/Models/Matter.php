<?php
declare(strict_types=1);

final class Matter
{
    private PDO $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function all(): array
    {
        $sql = "SELECT a.num_expediente, a.fecha_inicio, a.fecha_archivo, a.estado, a.id_cliente,
                       c.nombre AS cliente_nombre,
                       COALESCE(GROUP_CONCAT(DISTINCT u.nombre ORDER BY u.nombre SEPARATOR ', '), 'Sin asignar') AS procuradores
                FROM asunto a
                INNER JOIN cliente c ON c.id_cliente = a.id_cliente
                LEFT JOIN asunto_procurador ap ON ap.num_expediente = a.num_expediente
                LEFT JOIN usuario u ON u.id_usuario = ap.id_usuario
                GROUP BY a.num_expediente, a.fecha_inicio, a.fecha_archivo, a.estado, a.id_cliente, c.nombre
                ORDER BY a.num_expediente DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function clients(): array
    {
        return $this->db->query('SELECT id_cliente, nombre FROM cliente ORDER BY nombre')->fetchAll();
    }

    public function procurators(): array
    {
        return $this->db->query("SELECT id_usuario, nombre FROM usuario WHERE rol = 'Procurador' ORDER BY nombre")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT num_expediente, fecha_inicio, fecha_archivo, estado, id_cliente FROM asunto WHERE num_expediente = :id');
        $stmt->execute(['id' => $id]);
        $matter = $stmt->fetch();
        if (!$matter) { return null; }
        $assigned = $this->db->prepare('SELECT u.id_usuario, u.nombre FROM asunto_procurador ap INNER JOIN usuario u ON u.id_usuario = ap.id_usuario WHERE ap.num_expediente = :id ORDER BY u.nombre');
        $assigned->execute(['id' => $id]);
        $rows = $assigned->fetchAll();
        $matter['procuradores'] = array_map('intval', array_column($rows, 'id_usuario'));
        $matter['procuradores_nombres'] = array_column($rows, 'nombre');
        return $matter;
    }

    public function procuratorIdsExist(array $ids): bool
    {
        if (!$ids) { return false; }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuario WHERE rol = 'Procurador' AND id_usuario IN ($marks)");
        $stmt->execute($ids);
        return (int)$stmt->fetchColumn() === count(array_unique($ids));
    }

    public function save(?int $id, array $data, array $procurators, bool $manageAssignments = true): int
    {
        $this->db->beginTransaction();
        try {
            $isNew = $id === null;
            if ($isNew) {
                $stmt = $this->db->prepare('INSERT INTO asunto (fecha_inicio, fecha_archivo, estado, id_cliente) VALUES (:fecha_inicio, :fecha_archivo, :estado, :id_cliente)');
                $stmt->execute($data);
                $id = (int)$this->db->lastInsertId();
            } else {
                $data['id'] = $id;
                $stmt = $this->db->prepare('UPDATE asunto SET fecha_inicio = :fecha_inicio, fecha_archivo = :fecha_archivo, estado = :estado, id_cliente = :id_cliente WHERE num_expediente = :id');
                $stmt->execute($data);
            }

            if ($isNew || $manageAssignments) {
                if (!$isNew) {
                    $clear = $this->db->prepare('DELETE FROM asunto_procurador WHERE num_expediente = :id');
                    $clear->execute(['id' => $id]);
                }
                $assign = $this->db->prepare('INSERT INTO asunto_procurador (num_expediente, id_usuario) VALUES (:matter, :user)');
                foreach ($procurators as $userId) {
                    $assign->execute(['matter' => $id, 'user' => $userId]);
                }
            }

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) { $this->db->rollBack(); }
            throw $e;
        }
    }
}