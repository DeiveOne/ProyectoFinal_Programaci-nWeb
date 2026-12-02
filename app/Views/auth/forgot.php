<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Recuperar contraseña · LexGestión Jurídica</title>
<link rel="stylesheet" href="libs/bootstrap-5.3.9/css/bootstrap.min.css"><link rel="stylesheet" href="assets/estilos.css"></head>
<body class="bg-light"><main class="container py-5"><div class="card mx-auto p-4" style="max-width: 34rem">
    <h1 class="h3 mb-3">Recuperar contraseña</h1><p class="text-secondary">Indica el correo asociado a tu cuenta.</p>
    <?php if ($mensaje !== ''): ?><div class="alert alert-<?= e($tipo) ?>"><?= e($mensaje) ?></div><?php endif; ?>
    <?php if ($recoveryLink !== ''): ?><p class="mb-3"><a href="<?= e($recoveryLink) ?>" class="text-break">Abrir enlace de restablecimiento</a></p><?php endif; ?>
    <form method="post" action="index.php?route=forgot"><label class="form-label" for="email">Correo electrónico</label><input class="form-control mb-3" type="email" name="email" id="email" required>
        <button class="btn btn-primary w-100" type="submit">Generar enlace</button></form>
    <a class="btn btn-link mt-2" href="index.php?route=login">Volver al inicio de sesión</a>
</div></main><footer class="app-footer border-top py-3 text-center small text-secondary">© <?= date('Y') ?> LexGestión Jurídica · Desarrollado por David Enciso y Harol Perez</footer></body></html>
