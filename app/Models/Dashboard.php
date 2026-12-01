<?php
declare(strict_types=1);

final class Dashboard
{
    private PDO $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function metrics(): array
    {
        return [
            'total_clientes' => (int)$this->db->query('SELECT COUNT(*) FROM cliente')->fetchColumn(),
            'total_asuntos' => (int)$this->db->query('SELECT COUNT(*) FROM asunto')->fetchColumn(),
            'asuntos_tramite' => (int)$this->db->query("SELECT COUNT(*) FROM asunto WHERE estado = 'En Trámite'")->fetchColumn(),
            'asuntos_archivados' => (int)$this->db->query("SELECT COUNT(*) FROM asunto WHERE estado = 'Archivado'")->fetchColumn(),
        ];
    }

    public function users(): array
    {
        return $this->db->query('SELECT id_usuario, dni, nombre, email, rol FROM usuario ORDER BY nombre')->fetchAll();
    }
}