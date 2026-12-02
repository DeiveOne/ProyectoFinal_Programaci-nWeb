
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - LexGestión Jurídica</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="libs/bootstrap-5.3.9/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 local -->
    <script src="libs/sweetalert2-11.26.26/sweetalert2.all.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .login-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }
        .bg-brand-sidebar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
        }
        .form-container {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 py-3">

    <div class="container flex-grow-1 d-flex align-items-center">
        <div class="row justify-content-center w-100">
            <div class="col-xl-10 col-lg-12">
                <div class="card login-card overflow-hidden">
                    <div class="row g-0">
                        <!-- Panel Lateral Visual -->
                        <div class="col-md-5 d-none d-md-flex bg-brand-sidebar text-white p-5 flex-column justify-content-between">
                            <div>
                                <span class="badge bg-primary bg-opacity-25 text-primary mb-3 px-3 py-2 rounded-pill fw-semibold">LexGestión Jurídica</span>
                                <h2 class="fw-bold display-6 mt-2">Gestión legal inteligente y segura.</h2>
                                <p class="text-white-50 mt-3">Plataforma centralizada para el control de expedientes, clientes y equipo legal.</p>
                            </div>
                            <div class="text-white-50 small">
                                &copy; 2026 Todos los derechos reservados.
                            </div>
                        </div>

                        <!-- Formularios (Login / Registro dinámicos) -->
                        <div class="col-md-7 p-4 p-md-5 bg-white d-flex align-items-center">
                            <div class="w-100">
                                
                                <!-- Botones para alternar entre Iniciar Sesión y Registrarse -->
                                <div class="btn-group w-100 mb-4" role="group">
                                    <button type="button" class="btn btn-outline-primary active" id="btn-show-login" onclick="cambiarFormulario('login')">Iniciar Sesión</button>
                                    <button type="button" class="btn btn-outline-primary" id="btn-show-register" onclick="cambiarFormulario('register')">Registrarse</button>
                                </div>

                                <!-- FORMULARIO DE LOGIN -->
                                <div id="form-login-container" class="form-container">
                                    <div class="mb-4">
                                        <h3 class="fw-bold text-dark">Bienvenido de nuevo</h3>
                                        <p class="text-muted small">Ingresa tus credenciales para acceder al panel.</p>
                                    </div>

                                    <form action="index.php?route=login" method="POST">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-secondary">Correo Electrónico</label>
                                            <input type="email" class="form-control form-control-lg fs-6" name="email" placeholder="nombre@ejemplo.com" required>
                                        </div>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <label class="form-label small fw-semibold text-secondary">Contraseña</label>
                                                <a href="index.php?route=forgot" class="small text-decoration-none text-primary fw-medium">¿Olvidaste tu contraseña?</a>
                                            </div>
                                            <input type="password" class="form-control form-control-lg fs-6" name="password" placeholder="••••••••" required>
                                        </div>
                                        <div class="d-grid mt-4">
                                            <button type="submit" name="ingresar" class="btn btn-primary btn-lg fw-semibold py-2">Ingresar al Sistema</button>
                                        </div>
                                    </form>
                                </div>

                                <!-- FORMULARIO DE REGISTRO (Oculto por defecto) -->
                                <div id="form-register-container" class="form-container d-none">
                                    <div class="mb-4">
                                        <h3 class="fw-bold text-dark">Crear una cuenta</h3>
                                        <p class="text-muted small">Completa los datos para registrarte en el sistema.</p>
                                    </div>

                                    <form action="index.php?route=login" method="POST">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label small fw-semibold text-secondary">DNI</label>
                                                <input type="text" class="form-control" name="dni" placeholder="Solo números" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label small fw-semibold text-secondary">Tipo de cuenta</label>
                                                <select class="form-select" name="rol" required>
                                                    <option value="Procurador">Procurador</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-secondary">Nombre Completo</label>
                                            <input type="text" class="form-control" name="nombre" placeholder="Ej. Juan Pérez" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-secondary">Correo Electrónico</label>
                                            <input type="email" class="form-control" name="email" placeholder="nombre@ejemplo.com" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-secondary">Contraseña</label>
                                            <input type="password" class="form-control" name="password" placeholder="••••••••" required>
                                        </div>
                                        <div class="d-grid mt-4">
                                            <button type="submit" name="registrar" class="btn btn-dark btn-lg fw-semibold py-2">Registrarse</button>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script para alternar vistas visuales entre Login y Registro -->
    <script>
        function cambiarFormulario(tipo) {
            const loginContainer = document.getElementById('form-login-container');
            const registerContainer = document.getElementById('form-register-container');
            const btnLogin = document.getElementById('btn-show-login');
            const btnRegister = document.getElementById('btn-show-register');

            if (tipo === 'login') {
                loginContainer.classList.remove('d-none');
                registerContainer.classList.add('d-none');
                btnLogin.classList.add('active');
                btnRegister.classList.remove('active');
            } else {
                loginContainer.classList.add('d-none');
                registerContainer.classList.remove('d-none');
                btnLogin.classList.remove('active');
                btnRegister.classList.add('active');
            }
        }
    </script>

    <!-- Alertas dinámicas con SweetAlert2 si PHP procesa un mensaje -->
    <?php if (!empty($mensaje_texto)): ?>
    <script id="alerta-php" data-icon="<?php echo htmlspecialchars($tipo_alerta, ENT_QUOTES, 'UTF-8'); ?>" data-text="<?php echo htmlspecialchars($mensaje_texto, ENT_QUOTES, 'UTF-8'); ?>">
        document.addEventListener('DOMContentLoaded', function() {
            const icono = document.getElementById('alerta-php').dataset.icon;
            const texto = document.getElementById('alerta-php').dataset.text;
            
            Swal.fire({
                icon: icono,
                title: icono === 'success' ? '¡Éxito!' : 'Atención',
                text: texto,
                confirmButtonColor: '#0d6efd'
            });
        });
    </script>
    <?php endif; ?>

    <footer class="app-footer w-100 border-top py-3 text-center small text-secondary">© <?= date('Y') ?> LexGestión Jurídica · Desarrollado por David Enciso y Harol Perez</footer>
</body>
</html>
