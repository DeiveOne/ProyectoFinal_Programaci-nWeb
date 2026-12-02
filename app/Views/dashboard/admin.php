
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - LexGestión Jurídica</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="libs/bootstrap-5.3.9/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="libs/sweetalert2-11.26.26/sweetalert2.all.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .card-kpi {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }
        .card-kpi:hover {
            transform: translateY(-3px);
        }
        .border-left-primary { border-left: 4px solid #3b82f6; }
        .border-left-success { border-left: 4px solid #10b981; }
        .border-left-warning { border-left: 4px solid #f59e0b; }
        .border-left-secondary { border-left: 4px solid #64748b; }
        .custom-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>

    <!-- Barra de Navegación Moderna -->
    <nav class="navbar navbar-expand-lg navbar-custom py-3 px-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-dark fs-5" href="#">⚖️ LexGestión Jurídica</a>
            <div class="d-flex align-items-center">
                <span class="text-secondary small me-3">
                    Admin: <strong class="text-dark"><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong>
                </span>
                <a href="index.php?route=logout" class="btn btn-outline-danger btn-sm px-3 rounded-pill fw-medium">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Encabezado de Bienvenida -->
        <div class="row mb-4 align-items-center">
            <div class="col-md-12">
                <h2 class="fw-bold text-dark fs-3">Panel de Control General</h2>
                <p class="text-muted mb-0">Resumen operativo y supervisión de accesos del sistema.</p>
            </div>
        </div>

        <!-- Tarjetas de Estadísticas (KPIs) con bordes laterales estilizados -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card card-kpi border-left-primary p-4 bg-white">
                    <span class="text-muted small fw-semibold text-uppercase">Total Clientes</span>
                    <h2 class="fw-bold text-dark mt-2 mb-0"><?php echo $total_clientes; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-kpi border-left-success p-4 bg-white">
                    <span class="text-muted small fw-semibold text-uppercase">Total Expedientes</span>
                    <h2 class="fw-bold text-dark mt-2 mb-0"><?php echo $total_asuntos; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-kpi border-left-warning p-4 bg-white">
                    <span class="text-muted small fw-semibold text-uppercase">En Trámite</span>
                    <h2 class="fw-bold text-dark mt-2 mb-0"><?php echo $asuntos_tramite; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-kpi border-left-secondary p-4 bg-white">
                    <span class="text-muted small fw-semibold text-uppercase">Archivados</span>
                    <h2 class="fw-bold text-dark mt-2 mb-0"><?php echo $asuntos_archivados; ?></h2>
                </div>
            </div>
        </div>

        <!-- Accesos Rápidos Estilizados -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card custom-card p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-2">Gestión Operativa del Gabinete</h5>
                    <p class="text-muted small mb-3">Accede directamente a los módulos de administración y control:</p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="index.php?route=clients" class="btn btn-dark px-4 fw-medium">Administrar Clientes</a>
                        <a href="index.php?route=matters" class="btn btn-light border px-4 fw-medium text-dark">Administrar Expedientes</a>
                        <a href="index.php?route=users" class="btn btn-danger px-4 fw-medium">Gestionar Usuarios y Procuradores</a>
                        <a href="index.php?route=reports" class="btn btn-outline-primary px-4 fw-medium">Informes de Expedientes</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Supervisión de Usuarios -->
        <div class="row">
            <div class="col-md-12">
                <div class="card custom-card p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3">Usuarios con Acceso al Sistema</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small uppercase">
                                <tr>
                                    <th class="py-3">ID</th>
                                    <th class="py-3">DNI</th>
                                    <th class="py-3">Nombre</th>
                                    <th class="py-3">Correo Electrónico</th>
                                    <th class="py-3">Rol</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $u): ?>
                                    <tr>
                                        <td class="fw-semibold text-secondary">#<?php echo $u['id_usuario']; ?></td>
                                        <td><?php echo htmlspecialchars($u['dni']); ?></td>
                                        <td class="fw-medium text-dark"><?php echo htmlspecialchars($u['nombre']); ?></td>
                                        <td class="text-muted"><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo ($u['rol'] == 'Admin') ? 'danger' : 'primary'; ?> bg-opacity-10 text-<?php echo ($u['rol'] == 'Admin') ? 'danger' : 'primary'; ?> px-3 py-2 rounded-pill fw-semibold">
                                                <?php echo htmlspecialchars($u['rol']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="border-top py-3 text-center small text-secondary">© <?= date('Y') ?> LexGestión Jurídica · Desarrollado por David Enciso y Harol Perez</footer>
</body>
</html>
