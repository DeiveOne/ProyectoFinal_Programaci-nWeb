<?php
declare(strict_types=1);

final class Report
{
    private PDO $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function procurators(): array
    {
        return $this->db->query("SELECT id_usuario, nombre FROM usuario WHERE rol = 'Procurador' ORDER BY nombre")->fetchAll();
    }

    public function matters(array $filters): array
    {
        $sql = "SELECT a.num_expediente, a.fecha_inicio, a.fecha_archivo, a.estado,
                       c.nombre AS cliente_nombre,
                       COALESCE(GROUP_CONCAT(DISTINCT u.nombre ORDER BY u.nombre SEPARATOR ', '), 'Sin asignar') AS procuradores
                FROM asunto a
                INNER JOIN cliente c ON c.id_cliente = a.id_cliente
                LEFT JOIN asunto_procurador ap ON ap.num_expediente = a.num_expediente
                LEFT JOIN usuario u ON u.id_usuario = ap.id_usuario
                WHERE 1 = 1";
        $params = [];

        if ($filters['date_from'] !== '') {
            $sql .= ' AND a.fecha_inicio >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }
        if ($filters['date_to'] !== '') {
            $sql .= ' AND a.fecha_inicio <= :date_to';
            $params['date_to'] = $filters['date_to'];
        }
        if ($filters['nombre'] !== '') {
            $sql .= ' AND c.nombre LIKE :nombre';
            $params['nombre'] = '%' . $filters['nombre'] . '%';
        }
        if ($filters['estado'] !== '') {
            $sql .= ' AND a.estado = :estado';
            $params['estado'] = $filters['estado'];
        }
        if ($filters['procurador_id'] > 0) {
            $sql .= ' AND EXISTS (SELECT 1 FROM asunto_procurador filtro_ap WHERE filtro_ap.num_expediente = a.num_expediente AND filtro_ap.id_usuario = :procurador_id)';
            $params['procurador_id'] = $filters['procurador_id'];
        }

        $sql .= ' GROUP BY a.num_expediente, a.fecha_inicio, a.fecha_archivo, a.estado, c.nombre ORDER BY a.fecha_inicio DESC, a.num_expediente DESC';
        if ($filters['top10']) { $sql .= ' LIMIT 10'; }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
