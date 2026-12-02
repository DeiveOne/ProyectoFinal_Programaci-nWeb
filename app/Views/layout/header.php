<?php
$dashboardRoute = ($_SESSION['rol'] ?? '') === 'Admin' ? 'dashboard_admin' : 'dashboard_procurador';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'LexGestión Jurídica') ?></title>
    <link rel="stylesheet" href="libs/bootstrap-5.3.9/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-3">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php?route=<?= e($dashboardRoute) ?>">⚖️ LexGestión Jurídica</a>
        <div class="d-flex align-items-center gap-3">
            <span class="small text-secondary"><?= e($_SESSION['nombre'] ?? '') ?> · <?= e($_SESSION['rol'] ?? '') ?></span>
            <a class="btn btn-outline-danger btn-sm" href="index.php?route=logout">Cerrar sesión</a>
        </div>
    </div>
</nav>
<main class="container py-4">
