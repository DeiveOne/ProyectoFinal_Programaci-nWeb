<?php
declare(strict_types=1);

final class UserController
{
    private User $users;
    public function __construct(PDO $db) { $this->users = new User($db); }

    public function index(): void
    {
        if (($_SESSION['rol'] ?? null) !== 'Admin') { header('Location: index.php?route=login'); exit; }
        $error = '';
        $formData = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_var($_POST['id_usuario'] ?? null, FILTER_VALIDATE_INT) ?: null;
            $formData = [
                'dni' => trim((string)($_POST['dni'] ?? '')),
                'nombre' => trim((string)($_POST['nombre'] ?? '')),
                'email' => trim((string)($_POST['email'] ?? '')),
                'rol' => trim((string)($_POST['rol'] ?? '')),
            ];
            if ($id) { $formData['id_usuario'] = $id; }
            $password = (string)($_POST['password'] ?? '');
            if (!ctype_digit($formData['dni']) || $formData['nombre'] === '' || !filter_var($formData['email'], FILTER_VALIDATE_EMAIL) || !in_array($formData['rol'], ['Admin', 'Procurador'], true)) {
                $error = 'Revisa el DNI, el nombre, el correo y el rol.';
            } elseif ((!$id && strlen($password) < 6) || ($id && $password !== '' && strlen($password) < 6)) {
                $error = 'La contraseña debe tener al menos 6 caracteres.';
            } else {
                try {
                    if ($id) {
                        $current = $this->users->find($id);
                        if (!$current) { throw new RuntimeException('No existe la cuenta solicitada.'); }
                        if ($current['rol'] === 'Admin' && $formData['rol'] !== 'Admin' && $this->users->countAdmins() <= 1) {
                            throw new RuntimeException('No puedes quitar el rol Admin a la última cuenta administradora.');
                        }
                        $hash = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null;
                        $this->users->update($id, $formData['dni'], $formData['nombre'], $formData['email'], $formData['rol'], $hash);
                    } else {
                        $this->users->create($formData['dni'], $formData['nombre'], $formData['email'], password_hash($password, PASSWORD_DEFAULT), $formData['rol']);
                    }
                    $_SESSION['flash'] = ['type' => 'success', 'message' => $id ? 'Cuenta actualizada.' : 'Cuenta creada.'];
                    header('Location: index.php?route=users'); exit;
                } catch (PDOException $e) { $error = 'No se pudo guardar. Verifica que el DNI y el correo sean únicos.'; }
                  catch (RuntimeException $e) { $error = $e->getMessage(); }
            }
        }
        $editing = null;
        if (isset($_GET['edit'])) {
            $editing = $this->users->find((int)$_GET['edit']);
            if (!$editing) { http_response_code(404); $error = 'No se encontró la cuenta solicitada.'; }
        }
        $search = trim((string)($_GET['q'] ?? ''));
        $roleFilter = (string)($_GET['role'] ?? '');
        if (!in_array($roleFilter, ['', 'Admin', 'Procurador'], true)) { $roleFilter = ''; }
        $users = $this->users->all($search, $roleFilter);
        $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
        require dirname(__DIR__) . '/Views/users/index.php';
    }
}
