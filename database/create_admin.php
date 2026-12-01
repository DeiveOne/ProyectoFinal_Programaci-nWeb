<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/Core/Database.php';
$db = Database::connect();
$count = (int)$db->query("SELECT COUNT(*) FROM usuario WHERE rol = 'Admin'")->fetchColumn();
if ($count > 0) {
    fwrite(STDERR, "Ya existe una cuenta Administrador.\n");
    exit(1);
}

function promptValue(string $label): string
{
    fwrite(STDOUT, $label);
    return trim((string)fgets(STDIN));
}

$dni = promptValue('DNI del administrador: ');
$nombre = promptValue('Nombre completo: ');
$email = promptValue('Correo: ');
$password = promptValue('Contraseña (mínimo 6 caracteres): ');
if (!ctype_digit($dni) || $nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    fwrite(STDERR, "Datos inválidos. No se creó la cuenta.\n");
    exit(1);
}

$stmt = $db->prepare("INSERT INTO usuario (dni, nombre, email, password, rol) VALUES (:dni, :nombre, :email, :password, 'Admin')");
$stmt->execute(['dni' => $dni, 'nombre' => $nombre, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
fwrite(STDOUT, "Cuenta Administrador creada.\n");