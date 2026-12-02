<?php
$pageTitle = 'Clientes · LexGestión Jurídica';
$values = array_merge($editing ?? [], $formData ?? []);
$editingId = $editing['id_cliente'] ?? $formData['id_cliente'] ?? null;
require dirname(__DIR__) . '/layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Clientes</h1><p class="text-secondary mb-0">Consulta, registra y actualiza datos de clientes.</p></div>
    <a class="btn btn-outline-secondary" href="index.php?route=<?= e(($_SESSION['rol'] ?? '') === 'Admin' ? 'dashboard_admin' : 'dashboard_procurador') ?>">Volver al panel</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row g-4">
    <section class="col-lg-4">
        <div class="card p-4">
            <h2 class="h5 mb-3"><?= $editingId ? 'Editar cliente' : 'Registrar cliente' ?></h2>
            <form method="post" action="index.php?route=clients">
                <?php if ($editing || isset($formData['id_cliente'])): ?><input type="hidden" name="id_cliente" value="<?= e($editing['id_cliente'] ?? $formData['id_cliente'] ?? '') ?>"><?php endif; ?>
                <label class="form-label" for="dni">DNI</label><input class="form-control mb-3" id="dni" name="dni" value="<?= e($values['dni'] ?? '') ?>" required>
                <label class="form-label" for="nombre">Nombre completo</label><input class="form-control mb-3" id="nombre" name="nombre" value="<?= e($values['nombre'] ?? '') ?>" required>
                <label class="form-label" for="direccion">Dirección</label><input class="form-control mb-3" id="direccion" name="direccion" value="<?= e($values['direccion'] ?? '') ?>" required>
                <label class="form-label" for="telefono">Teléfono</label><input class="form-control mb-3" id="telefono" name="telefono" value="<?= e($values['telefono'] ?? '') ?>" required>
                <button class="btn btn-primary" type="submit"><?= $editingId ? 'Guardar cambios' : 'Registrar cliente' ?></button>
                <?php if ($editingId): ?><a class="btn btn-link" href="index.php?route=clients">Cancelar edición</a><?php endif; ?>
            </form>
        </div>
    </section>
    <section class="col-lg-8">
        <div class="card p-4">
            <h2 class="h5 mb-3">Clientes registrados</h2>
            <form class="row g-2 mb-3" method="get" action="index.php">
                <input type="hidden" name="route" value="clients">
                <div class="col"><label class="visually-hidden" for="client-search">Buscar cliente</label><input class="form-control" id="client-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Nombre, DNI, teléfono o dirección"></div>
                <div class="col-auto"><button class="btn btn-outline-primary" type="submit">Buscar</button> <a class="btn btn-outline-secondary" href="index.php?route=clients">Limpiar</a></div>
            </form>
            <div class="table-responsive"><table class="table table-hover align-middle">
                <thead><tr><th>ID</th><th>DNI</th><th>Nombre</th><th>Dirección</th><th>Teléfono</th><th></th></tr></thead>
                <tbody><?php foreach ($clients as $client): ?><tr>
                    <td><?= (int)$client['id_cliente'] ?></td><td><?= e($client['dni']) ?></td><td><?= e($client['nombre']) ?></td><td><?= e($client['direccion']) ?></td><td><?= e($client['telefono']) ?></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="index.php?route=clients&edit=<?= (int)$client['id_cliente'] ?>">Editar</a></td>
                </tr><?php endforeach; ?><?php if (!$clients): ?><tr><td colspan="6" class="text-center text-secondary py-4">No hay clientes que coincidan con la búsqueda.</td></tr><?php endif; ?></tbody>
            </table></div>
        </div>
    </section>
</div>
<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
