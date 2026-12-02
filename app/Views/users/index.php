<?php
$pageTitle = 'Usuarios · LexGestión Jurídica';
$values = array_merge($editing ?? [], $formData ?? []);
$editingId = $editing['id_usuario'] ?? $formData['id_usuario'] ?? null;
require dirname(__DIR__) . '/layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Usuarios</h1><p class="text-secondary mb-0">Administra las cuentas del gabinete. Las cuentas no se eliminan.</p></div>
    <a class="btn btn-outline-secondary" href="index.php?route=dashboard_admin">Volver al panel</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row g-4">
    <section class="col-lg-4"><div class="card p-4">
        <h2 class="h5 mb-3"><?= $editingId ? 'Editar cuenta' : 'Crear cuenta' ?></h2>
        <form method="post" action="index.php?route=users">
            <?php if ($editing || isset($formData['id_usuario'])): ?><input type="hidden" name="id_usuario" value="<?= e($editing['id_usuario'] ?? $formData['id_usuario'] ?? '') ?>"><?php endif; ?>
            <label class="form-label" for="dni">DNI</label><input class="form-control mb-3" id="dni" name="dni" value="<?= e($values['dni'] ?? '') ?>" required>
            <label class="form-label" for="nombre">Nombre completo</label><input class="form-control mb-3" id="nombre" name="nombre" value="<?= e($values['nombre'] ?? '') ?>" required>
            <label class="form-label" for="email">Correo</label><input class="form-control mb-3" type="email" id="email" name="email" value="<?= e($values['email'] ?? '') ?>" required>
            <label class="form-label" for="rol">Rol</label><select class="form-select mb-3" id="rol" name="rol" required>
                <option value="Procurador" <?= ($values['rol'] ?? 'Procurador') === 'Procurador' ? 'selected' : '' ?>>Procurador</option>
                <option value="Admin" <?= ($values['rol'] ?? '') === 'Admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
            <label class="form-label" for="password">Contraseña <?= $editingId ? '(opcional; déjala vacía para conservarla)' : '' ?></label><input class="form-control mb-3" type="password" id="password" name="password" <?= $editingId ? '' : 'required minlength="6"' ?> autocomplete="new-password">
            <button class="btn btn-primary" type="submit"><?= $editingId ? 'Guardar cambios' : 'Crear cuenta' ?></button>
            <?php if ($editingId): ?><a class="btn btn-link" href="index.php?route=users">Cancelar edición</a><?php endif; ?>
        </form>
    </div></section>
    <section class="col-lg-8"><div class="card p-4">
        <h2 class="h5 mb-3">Cuentas registradas</h2>
        <form class="row g-2 mb-3" method="get" action="index.php">
            <input type="hidden" name="route" value="users">
            <div class="col"><label class="visually-hidden" for="user-search">Buscar cuenta</label><input class="form-control" id="user-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Nombre, DNI o correo"></div>
            <div class="col-auto"><label class="visually-hidden" for="user-role">Filtrar por rol</label><select class="form-select" id="user-role" name="role"><option value="">Todos los roles</option><option value="Admin" <?= $roleFilter === 'Admin' ? 'selected' : '' ?>>Admin</option><option value="Procurador" <?= $roleFilter === 'Procurador' ? 'selected' : '' ?>>Procurador</option></select></div>
            <div class="col-auto"><button class="btn btn-outline-primary" type="submit">Filtrar</button> <a class="btn btn-outline-secondary" href="index.php?route=users">Limpiar</a></div>
        </form>
        <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>ID</th><th>DNI</th><th>Nombre</th><th>Correo</th><th>Rol</th><th></th></tr></thead><tbody>
        <?php foreach ($users as $user): ?><tr><td><?= (int)$user['id_usuario'] ?></td><td><?= e($user['dni']) ?></td><td><?= e($user['nombre']) ?></td><td><?= e($user['email']) ?></td><td><?= e($user['rol']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="index.php?route=users&edit=<?= (int)$user['id_usuario'] ?>">Editar</a></td></tr><?php endforeach; ?>
        <?php if (!$users): ?><tr><td colspan="6" class="text-center text-secondary py-4">No hay cuentas que coincidan con estos filtros.</td></tr><?php endif; ?>
        </tbody></table></div>
    </div></section>
</div>
<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
