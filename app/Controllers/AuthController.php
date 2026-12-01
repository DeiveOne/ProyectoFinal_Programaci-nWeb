<?php
declare(strict_types=1);

final class AuthController
{
    private User $users;

    public function __construct(PDO $db) { $this->users = new User($db); }

    public function login(): void
    {
        $mensaje_texto = '';
        $tipo_alerta = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
            $dni = trim((string)($_POST['dni'] ?? ''));
            $nombre = trim((string)($_POST['nombre'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if (!ctype_digit($dni)) {
                $mensaje_texto = 'El DNI debe contener únicamente números.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $mensaje_texto = 'El formato de correo electrónico no es válido.';
            } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $nombre)) {
                $mensaje_texto = 'El nombre solo debe contener letras.';
            } elseif (strlen($password) < 6) {
                $mensaje_texto = 'La contraseña debe tener al menos 6 caracteres.';
            } else {
                try {
                    $this->users->createProcurador($dni, $nombre, $email, password_hash($password, PASSWORD_DEFAULT));
                    $mensaje_texto = '¡Registro exitoso! Ya puedes iniciar sesión.';
                    $tipo_alerta = 'success';
                } catch (PDOException $e) {
                    $mensaje_texto = 'El correo o DNI ya se encuentran registrados.';
                }
            }
            $tipo_alerta = $tipo_alerta ?: 'error';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ingresar'])) {
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $usuario = $this->users->findByEmail($email);
            if ($usuario && password_verify($password, $usuario['password'])) {
                session_regenerate_id(true);
                $_SESSION['id_usuario'] = (int)$usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['rol'] = $usuario['rol'];
                $destination = $usuario['rol'] === 'Admin' ? 'index.php?route=dashboard_admin' : 'index.php?route=dashboard_procurador';
                header('Location: ' . $destination);
                exit;
            }
            $mensaje_texto = 'Credenciales incorrectas o el correo no existe.';
            $tipo_alerta = 'error';
        }
        require dirname(__DIR__) . '/Views/auth/login.php';
    }

    public function forgot(): void
    {
        $mensaje = '';
        $tipo = '';
        $recoveryLink = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string)($_POST['email'] ?? ''));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $mensaje = 'Ingresa un correo electrónico válido.';
                $tipo = 'danger';
            } else {
                $user = $this->users->findByEmail($email);
                if ($user) {
                    $token = bin2hex(random_bytes(32));
                    $expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));
                    $this->users->setRecoveryToken($email, hash('sha256', $token), $expires);
                    $app = require dirname(__DIR__, 2) . '/config/app.php';
                    $recoveryLink = rtrim($app['base_url'], '/') . '/index.php?route=reset&token=' . rawurlencode($token);
                    $mensaje = 'Enlace de restablecimiento generado. Esta versión muestra el enlace en pantalla y no envía correo.';
                    $tipo = 'success';
                } else {
                    $mensaje = 'No se encontró una cuenta con ese correo.';
                    $tipo = 'danger';
                }
            }
        }
        require dirname(__DIR__) . '/Views/auth/forgot.php';
    }

    public function reset(): void
    {
        $token = trim((string)($_GET['token'] ?? $_POST['token'] ?? ''));
        $user = $token !== '' ? $this->users->findByRecoveryToken(hash('sha256', $token)) : null;
        $mensaje = '';
        $tipo = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = (string)($_POST['password'] ?? '');
            if (!$user) {
                $mensaje = 'El enlace de recuperación no es válido o ha vencido.';
                $tipo = 'danger';
            } elseif (strlen($password) < 6) {
                $mensaje = 'La contraseña debe tener al menos 6 caracteres.';
                $tipo = 'danger';
            } else {
                $this->users->updatePassword((int)$user['id_usuario'], password_hash($password, PASSWORD_DEFAULT));
                $mensaje = 'Contraseña actualizada. Ya puedes iniciar sesión.';
                $tipo = 'success';
                $user = null;
            }
        } elseif (!$user) {
            $mensaje = $token === '' ? 'Falta el token de recuperación.' : 'El enlace de recuperación no es válido o ha vencido.';
            $tipo = 'danger';
        }
        require dirname(__DIR__) . '/Views/auth/reset.php';
    }
}