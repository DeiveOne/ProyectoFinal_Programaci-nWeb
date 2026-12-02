<?php
$pageTitle = 'Expedientes · LexGestión Jurídica';
$values = array_merge($editing ?? [], $formData ?? []);
$editingId = $editing['num_expediente'] ?? $formData['num_expediente'] ?? null;
$isAdmin = ($_SESSION['rol'] ?? '') === 'Admin';
$selectedProcurators = array_map('intval', $formData['procuradores'] ?? $editing['procuradores'] ?? []);
require dirname(__DIR__) . '/layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Expedientes</h1><p class="text-secondary mb-0">Gestiona asuntos y sus procuradores asignados.</p></div>
    <a class="btn btn-outline-secondary" href="index.php?route=<?= e(($_SESSION['rol'] ?? '') === 'Admin' ? 'dashboard_admin' : 'dashboard_procurador') ?>">Volver al panel</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row g-4">
    <section class="col-lg-4">
        <div class="card p-4">
            <h2 class="h5 mb-3"><?= $editingId ? 'Editar expediente' : 'Registrar expediente' ?></h2>
            <?php if (!$clients): ?><div class="alert alert-warning">Registra primero al menos un cliente.</div><?php endif; ?>
            <?php if ($isAdmin && !$procurators): ?><div class="alert alert-warning">No hay cuentas de Procurador para asignar.</div><?php endif; ?>
            <form method="post" action="index.php?route=matters">
                <?php if ($editingId): ?><input type="hidden" name="num_expediente" value="<?= e($editingId) ?>"><?php endif; ?>
                <label class="form-label" for="fecha_inicio">Fecha de inicio</label><input class="form-control mb-3" type="date" id="fecha_inicio" name="fecha_inicio" value="<?= e($values['fecha_inicio'] ?? '') ?>" required>
                <label class="form-label" for="fecha_archivo">Fecha de archivo o finalización</label><input class="form-control mb-3" type="date" id="fecha_archivo" name="fecha_archivo" value="<?= e($values['fecha_archivo'] ?? '') ?>">
                <label class="form-label" for="estado">Estado</label><select class="form-select mb-3" id="estado" name="estado" required>
                    <option value="En Trámite" <?= ($values['estado'] ?? 'En Trámite') === 'En Trámite' ? 'selected' : '' ?>>En Trámite</option>
                    <option value="Archivado" <?= ($values['estado'] ?? '') === 'Archivado' ? 'selected' : '' ?>>Archivado</option>
                </select>
                <label class="form-label" for="id_cliente">Cliente</label><select class="form-select mb-3" id="id_cliente" name="id_cliente" required>
                    <option value="">Selecciona un cliente</option><?php foreach ($clients as $client): ?><option value="<?= (int)$client['id_cliente'] ?>" <?= (int)($values['id_cliente'] ?? 0) === (int)$client['id_cliente'] ? 'selected' : '' ?>><?= e($client['nombre']) ?></option><?php endforeach; ?>
                </select>
                <?php if ($isAdmin): ?>
                    <label class="form-label" for="procuradores">Procuradores asignados</label><select class="form-select mb-3" id="procuradores" name="procuradores[]" multiple size="4" required>
                        <?php foreach ($procurators as $procurator): ?><option value="<?= (int)$procurator['id_usuario'] ?>" <?= in_array((int)$procurator['id_usuario'], $selectedProcurators, true) ? 'selected' : '' ?>><?= e($procurator['nombre']) ?></option><?php endforeach; ?>
                    </select><div class="form-text mb-3">Puedes seleccionar varios. Mantén Ctrl (Windows) o ⌘ (Mac) al elegir varios.</div>
                <?php else: ?>
                    <div class="mb-3"><span class="form-label d-block">Procuradores asignados</span>
                        <?php if ($editing && $editing['procuradores_nombres']): ?><span class="text-secondary"><?= e(implode(', ', $editing['procuradores_nombres'])) ?></span>
                        <?php elseif ($editing): ?><span class="text-secondary">Sin asignar. Solo Admin puede cambiar esta asignación.</span>
                        <?php else: ?><span class="text-secondary">Este expediente quedará asignado automáticamente a tu cuenta.</span><?php endif; ?>
                    </div>
                <?php endif; ?>
                <button class="btn btn-primary" type="submit" <?= (!$clients || ($isAdmin && !$procurators)) ? 'disabled' : '' ?>><?= $editingId ? 'Guardar cambios' : 'Registrar expediente' ?></button>
                <?php if ($editingId): ?><a class="btn btn-link" href="index.php?route=matters">Cancelar edición</a><?php endif; ?>
            </form>
        </div>
    </section>
    <section class="col-lg-8">
        <div class="card p-4">
            <h2 class="h5 mb-3">Expedientes registrados</h2>
            <form class="row g-2 mb-3" method="get" action="index.php">
                <input type="hidden" name="route" value="matters">
                <div class="col-lg-3"><label class="visually-hidden" for="matter-search">Buscar expediente</label><input class="form-control" id="matter-search" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="N.º de expediente o cliente"></div>
                <div class="col-lg-2"><label class="visually-hidden" for="matter-state">Estado</label><select class="form-select" id="matter-state" name="estado"><option value="">Todos los estados</option><option value="En Trámite" <?= $filters['estado'] === 'En Trámite' ? 'selected' : '' ?>>En trámite</option><option value="Archivado" <?= $filters['estado'] === 'Archivado' ? 'selected' : '' ?>>Archivado</option></select></div>
                <div class="col-lg-2"><label class="visually-hidden" for="matter-from">Inicio desde</label><input class="form-control" id="matter-from" type="date" name="date_from" value="<?= e($filters['date_from']) ?>" aria-label="Fecha de inicio desde"></div>
                <div class="col-lg-2"><label class="visually-hidden" for="matter-to">Inicio hasta</label><input class="form-control" id="matter-to" type="date" name="date_to" value="<?= e($filters['date_to']) ?>" aria-label="Fecha de inicio hasta"></div>
                <?php if ($isAdmin): ?><div class="col-lg-2"><label class="visually-hidden" for="matter-procurator">Procurador</label><select class="form-select" id="matter-procurator" name="procurador_id"><option value="0">Todos los procuradores</option><?php foreach ($procurators as $procurator): ?><option value="<?= (int)$procurator['id_usuario'] ?>" <?= $filters['procurador_id'] === (int)$procurator['id_usuario'] ? 'selected' : '' ?>><?= e($procurator['nombre']) ?></option><?php endforeach; ?></select></div><?php endif; ?>
                <div class="col-auto"><button class="btn btn-outline-primary" type="submit">Filtrar</button> <a class="btn btn-outline-secondary" href="index.php?route=matters">Limpiar</a></div>
            </form>
            <div class="table-responsive"><table class="table table-hover align-middle">
                <thead><tr><th>Expediente</th><th>Cliente</th><th>Inicio</th><th>Archivo</th><th>Estado</th><th>Procuradores</th><th></th></tr></thead>
                <tbody><?php foreach ($matters as $matter): ?><tr>
                    <td>#<?= (int)$matter['num_expediente'] ?></td><td><?= e($matter['cliente_nombre']) ?></td><td><?= e($matter['fecha_inicio']) ?></td><td><?= e($matter['fecha_archivo'] ?: '—') ?></td><td><?= e($matter['estado']) ?></td><td><?= e($matter['procuradores']) ?></td>
                    <?php $editParams = ['route' => 'matters', 'edit' => (int)$matter['num_expediente']] + array_filter($filters, static fn($value) => $value !== '' && $value !== 0); ?>
                    <td><a class="btn btn-sm btn-outline-primary" href="index.php?<?= e(http_build_query($editParams)) ?>">Editar</a></td>
                </tr><?php endforeach; ?><?php if (!$matters): ?><tr><td colspan="7" class="text-center text-secondary py-4">No hay expedientes que coincidan con los filtros o asignados a esta cuenta.</td></tr><?php endif; ?></tbody>
            </table></div>
        </div>
    </section>
</div>
<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
