<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Restablecer contraseña · LexGestión Jurídica</title>
<link rel="stylesheet" href="libs/bootstrap-5.3.9/css/bootstrap.min.css"><link rel="stylesheet" href="assets/estilos.css"></head>
<body class="bg-light"><main class="container py-5"><div class="card mx-auto p-4" style="max-width: 34rem">
    <h1 class="h3 mb-3">Restablecer contraseña</h1>
    <?php if ($mensaje !== ''): ?><div class="alert alert-<?= e($tipo) ?>"><?= e($mensaje) ?></div><?php endif; ?>
    <?php if ($user): ?><form method="post" action="index.php?route=reset"><input type="hidden" name="token" value="<?= e($token) ?>">
        <label class="form-label" for="password">Nueva contraseña</label><input class="form-control mb-3" type="password" name="password" id="password" required minlength="6" autocomplete="new-password">
        <button class="btn btn-success w-100" type="submit">Guardar contraseña</button></form><?php endif; ?>
    <a class="btn btn-link mt-2" href="index.php?route=login">Ir al inicio de sesión</a>
</div></main><footer class="app-footer border-top py-3 text-center small text-secondary">© <?= date('Y') ?> LexGestión Jurídica · Desarrollado por David Enciso y Harol Perez</footer></body></html>
