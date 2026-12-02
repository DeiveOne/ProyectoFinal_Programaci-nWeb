<?php
declare(strict_types=1);

final class ClientController
{
    private Client $clients;
    public function __construct(PDO $db) { $this->clients = new Client($db); }

    public function index(): void
    {
        if (!in_array($_SESSION['rol'] ?? '', ['Admin', 'Procurador'], true)) { header('Location: index.php?route=login'); exit; }
        $error = '';
        $formData = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_var($_POST['id_cliente'] ?? null, FILTER_VALIDATE_INT) ?: null;
            $formData = [
                'dni' => trim((string)($_POST['dni'] ?? '')),
                'nombre' => trim((string)($_POST['nombre'] ?? '')),
                'direccion' => trim((string)($_POST['direccion'] ?? '')),
                'telefono' => trim((string)($_POST['telefono'] ?? '')),
            ];
            if ($id) { $formData['id_cliente'] = $id; }
            if (!ctype_digit($formData['dni']) || $formData['nombre'] === '' || $formData['direccion'] === '' || $formData['telefono'] === '') {
                $error = 'Completa todos los campos y usa solo números en el DNI.';
            } else {
                try {
                    if ($id) { $this->clients->update($id, $formData); }
                    else { $this->clients->create($formData); }
                    $_SESSION['flash'] = ['type' => 'success', 'message' => $id ? 'Cliente actualizado.' : 'Cliente registrado.'];
                    header('Location: index.php?route=clients'); exit;
                } catch (PDOException $e) { $error = 'No se pudo guardar. Verifica que el DNI no esté registrado.'; }
            }
        }
        $editing = null;
        if (isset($_GET['edit'])) {
            $editing = $this->clients->find((int)$_GET['edit']);
            if (!$editing) { http_response_code(404); $error = 'No se encontró el cliente solicitado.'; }
        }
        $search = trim((string)($_GET['q'] ?? ''));
        $clients = $this->clients->all($search);
        $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
        require dirname(__DIR__) . '/Views/clients/index.php';
    }
}
