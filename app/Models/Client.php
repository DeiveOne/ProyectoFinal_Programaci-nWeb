<?php
declare(strict_types=1);

final class Client
{
    private PDO $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function all(): array
    {
        return $this->db->query('SELECT id_cliente, dni, nombre, direccion, telefono FROM cliente ORDER BY nombre')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id_cliente, dni, nombre, direccion, telefono FROM cliente WHERE id_cliente = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO cliente (dni, nombre, direccion, telefono) VALUES (:dni, :nombre, :direccion, :telefono)');
        $stmt->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare('UPDATE cliente SET dni = :dni, nombre = :nombre, direccion = :direccion, telefono = :telefono WHERE id_cliente = :id');
        $stmt->execute($data);
    }
}