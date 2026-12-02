<?php
declare(strict_types=1);

final class Matter
{
    private PDO $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function all(array $filters = [], ?int $scopeUserId = null): array
    {
        $sql = "SELECT a.num_expediente, a.fecha_inicio, a.fecha_archivo, a.estado, a.id_cliente,
                       c.nombre AS cliente_nombre,
                       COALESCE(GROUP_CONCAT(DISTINCT u.nombre ORDER BY u.nombre SEPARATOR ', '), 'Sin asignar') AS procuradores
                FROM asunto a
                INNER JOIN cliente c ON c.id_cliente = a.id_cliente
                LEFT JOIN asunto_procurador ap ON ap.num_expediente = a.num_expediente
                LEFT JOIN usuario u ON u.id_usuario = ap.id_usuario
                WHERE 1 = 1";
        $params = [];
        $search = trim((string)($filters['q'] ?? ''));
        if ($search !== '') {
            $sql .= ' AND (CAST(a.num_expediente AS CHAR) LIKE :matter_number OR c.nombre LIKE :client_name)';
            $params['matter_number'] = '%' . $search . '%';
            $params['client_name'] = '%' . $search . '%';
        }
        if (($filters['estado'] ?? '') !== '') {
            $sql .= ' AND a.estado = :state';
            $params['state'] = $filters['estado'];
        }
        if (($filters['date_from'] ?? '') !== '') {
            $sql .= ' AND a.fecha_inicio >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }
        if (($filters['date_to'] ?? '') !== '') {
            $sql .= ' AND a.fecha_inicio <= :date_to';
            $params['date_to'] = $filters['date_to'];
        }
        $procuratorFilter = (int)($filters['procurador_id'] ?? 0);
        if ($procuratorFilter > 0) {
            $sql .= ' AND EXISTS (SELECT 1 FROM asunto_procurador filter_ap WHERE filter_ap.num_expediente = a.num_expediente AND filter_ap.id_usuario = :procurator_filter)';
            $params['procurator_filter'] = $procuratorFilter;
        }
        if ($scopeUserId !== null) {
            $sql .= ' AND EXISTS (SELECT 1 FROM asunto_procurador scope_ap WHERE scope_ap.num_expediente = a.num_expediente AND scope_ap.id_usuario = :scope_user)';
            $params['scope_user'] = $scopeUserId;
        }
        $sql .= ' GROUP BY a.num_expediente, a.fecha_inicio, a.fecha_archivo, a.estado, a.id_cliente, c.nombre ORDER BY a.fecha_inicio DESC, a.num_expediente DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function clients(): array
    {
        return $this->db->query('SELECT id_cliente, nombre FROM cliente ORDER BY nombre')->fetchAll();
    }

    public function procurators(): array
    {
        return $this->db->query("SELECT id_usuario, nombre FROM usuario WHERE rol = 'Procurador' ORDER BY nombre")->fetchAll();
    }

    public function find(int $id, ?int $assignedUserId = null): ?array
    {
        $sql = 'SELECT asunto.num_expediente, asunto.fecha_inicio, asunto.fecha_archivo, asunto.estado, asunto.id_cliente FROM asunto WHERE asunto.num_expediente = :id';
        $params = ['id' => $id];
        if ($assignedUserId !== null) {
            $sql .= ' AND EXISTS (SELECT 1 FROM asunto_procurador scope_ap WHERE scope_ap.num_expediente = asunto.num_expediente AND scope_ap.id_usuario = :scope_user)';
            $params['scope_user'] = $assignedUserId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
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
