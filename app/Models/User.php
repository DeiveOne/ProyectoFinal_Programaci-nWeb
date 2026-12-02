<?php
declare(strict_types=1);

final class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT id_usuario, dni, nombre, email, password, rol FROM usuario WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function createProcurador(string $dni, string $nombre, string $email, string $passwordHash): void
    {
        $stmt = $this->db->prepare('INSERT INTO usuario (dni, nombre, email, password, rol) VALUES (:dni, :nombre, :email, :password, :rol)');
        $stmt->execute(['dni' => $dni, 'nombre' => $nombre, 'email' => $email, 'password' => $passwordHash, 'rol' => 'Procurador']);
    }

    public function all(string $search = '', string $role = ''): array
    {
        $stmt = $this->db->prepare('SELECT id_usuario, dni, nombre, email, rol FROM usuario WHERE (:search_empty = \'\' OR nombre LIKE :name_pattern OR dni LIKE :dni_pattern OR email LIKE :email_pattern) AND (:role_empty = \'\' OR rol = :role_filter) ORDER BY nombre');
        $pattern = '%' . $search . '%';
        $stmt->execute(['search_empty' => $search, 'name_pattern' => $pattern, 'dni_pattern' => $pattern, 'email_pattern' => $pattern, 'role_empty' => $role, 'role_filter' => $role]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id_usuario, dni, nombre, email, rol FROM usuario WHERE id_usuario = :id');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $dni, string $nombre, string $email, string $passwordHash, string $role): void
    {
        $stmt = $this->db->prepare('INSERT INTO usuario (dni, nombre, email, password, rol) VALUES (:dni, :nombre, :email, :password, :rol)');
        $stmt->execute(['dni' => $dni, 'nombre' => $nombre, 'email' => $email, 'password' => $passwordHash, 'rol' => $role]);
    }

    public function update(int $id, string $dni, string $nombre, string $email, string $role, ?string $passwordHash): void
    {
        if ($passwordHash === null) {
            $stmt = $this->db->prepare('UPDATE usuario SET dni = :dni, nombre = :nombre, email = :email, rol = :rol WHERE id_usuario = :id');
            $stmt->execute(['dni' => $dni, 'nombre' => $nombre, 'email' => $email, 'rol' => $role, 'id' => $id]);
            return;
        }
        $stmt = $this->db->prepare('UPDATE usuario SET dni = :dni, nombre = :nombre, email = :email, rol = :rol, password = :password WHERE id_usuario = :id');
        $stmt->execute(['dni' => $dni, 'nombre' => $nombre, 'email' => $email, 'rol' => $role, 'password' => $passwordHash, 'id' => $id]);
    }

    public function countAdmins(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM usuario WHERE rol = 'Admin'")->fetchColumn();
    }

    public function setRecoveryToken(string $email, string $tokenHash, string $expiresAt): void
    {
        $stmt = $this->db->prepare('UPDATE usuario SET token_recuperacion = :token, expira_token = :expires WHERE email = :email');
        $stmt->execute(['token' => $tokenHash, 'expires' => $expiresAt, 'email' => $email]);
    }

    public function findByRecoveryToken(string $tokenHash): ?array
    {
        $stmt = $this->db->prepare('SELECT id_usuario FROM usuario WHERE token_recuperacion = :token AND expira_token > NOW()');
        $stmt->execute(['token' => $tokenHash]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $stmt = $this->db->prepare('UPDATE usuario SET password = :password, token_recuperacion = NULL, expira_token = NULL WHERE id_usuario = :id');
        $stmt->execute(['password' => $passwordHash, 'id' => $id]);
    }
}
