<?php
declare(strict_types=1);

final class Client
{
    private PDO $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function all(string $search = ''): array
    {
        $stmt = $this->db->prepare('SELECT id_cliente, dni, nombre, direccion, telefono FROM cliente WHERE (:search_empty = \'\' OR nombre LIKE :name_pattern OR dni LIKE :dni_pattern OR telefono LIKE :phone_pattern OR direccion LIKE :address_pattern) ORDER BY nombre');
        $pattern = '%' . $search . '%';
        $stmt->execute(['search_empty' => $search, 'name_pattern' => $pattern, 'dni_pattern' => $pattern, 'phone_pattern' => $pattern, 'address_pattern' => $pattern]);
        return $stmt->fetchAll();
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
        unset($data['id_cliente']);
        $data['id'] = $id;
        $stmt = $this->db->prepare('UPDATE cliente SET dni = :dni, nombre = :nombre, direccion = :direccion, telefono = :telefono WHERE id_cliente = :id');
        $stmt->execute($data);
    }
}
