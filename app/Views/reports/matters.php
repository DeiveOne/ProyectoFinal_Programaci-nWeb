<?php
$selectedProcuratorName = 'todos';
foreach ($procurators as $procurator) {
    if ($filters['procurador_id'] === (int)$procurator['id_usuario']) { $selectedProcuratorName = $procurator['nombre']; break; }
}
require dirname(__DIR__) . '/layout/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div><h1 class="h3 mb-1">Informe de expedientes</h1><p class="text-secondary mb-0">Las fechas del periodo corresponden a la fecha de inicio del expediente.</p></div>
    <a class="btn btn-outline-secondary" href="index.php?route=dashboard_admin">Volver al panel</a>
</div>

<?php if (!empty($error)): ?><div class="alert alert-warning"><?= e($error) ?></div><?php endif; ?>

<section class="card border-0 shadow-sm mb-4"><div class="card-body">
    <form method="get" action="index.php" class="row g-3 align-items-end">
        <input type="hidden" name="route" value="reports">
        <div class="col-md-3"><label class="form-label" for="period">Periodo de inicio</label>
            <select class="form-select" id="period" name="period">
                <?php foreach ($periodLabels as $key => $label): ?><option value="<?= e($key) ?>" <?= $filters['period'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 custom-date<?= $filters['period'] === 'custom' ? '' : ' d-none' ?>"><label class="form-label" for="date_from">Desde</label><input class="form-control" type="date" id="date_from" name="date_from" value="<?= e($filters['date_from']) ?>"></div>
        <div class="col-md-3 custom-date<?= $filters['period'] === 'custom' ? '' : ' d-none' ?>"><label class="form-label" for="date_to">Hasta</label><input class="form-control" type="date" id="date_to" name="date_to" value="<?= e($filters['date_to']) ?>"></div>
        <div class="col-md-3"><label class="form-label" for="nombre">Nombre del cliente</label><input class="form-control" type="search" id="nombre" name="nombre" value="<?= e($filters['nombre']) ?>" placeholder="Buscar cliente"></div>
        <div class="col-md-3"><label class="form-label" for="procurador_id">Procurador</label>
            <select class="form-select" id="procurador_id" name="procurador_id"><option value="0">Todos</option>
                <?php foreach ($procurators as $procurator): ?><option value="<?= (int)$procurator['id_usuario'] ?>" <?= $filters['procurador_id'] === (int)$procurator['id_usuario'] ? 'selected' : '' ?>><?= e($procurator['nombre']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><label class="form-label" for="estado">Estado</label><select class="form-select" id="estado" name="estado"><option value="">Todos</option><option value="En Trámite" <?= $filters['estado'] === 'En Trámite' ? 'selected' : '' ?>>En trámite</option><option value="Archivado" <?= $filters['estado'] === 'Archivado' ? 'selected' : '' ?>>Archivado</option></select></div>
        <div class="col-md-3 form-check ms-2 mb-2"><input class="form-check-input" type="checkbox" id="top10" name="top10" value="1" <?= $filters['top10'] ? 'checked' : '' ?>><label class="form-check-label" for="top10">Mostrar los 10 más recientes</label></div>
        <div class="col-12 d-flex flex-wrap gap-2"><button class="btn btn-primary" type="submit">Aplicar filtros</button><a class="btn btn-outline-secondary" href="index.php?route=reports">Limpiar</a><button class="btn btn-outline-danger" id="export-pdf" type="button" <?= !$rows ? 'disabled' : '' ?>>Exportar PDF</button></div>
    </form>
</div></section>

<section class="card border-0 shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Resultados</h2><span class="badge text-bg-primary"><?= count($rows) ?> expediente(s)</span></div>
    <div class="table-responsive"><table class="table table-hover align-middle" id="report-table">
        <thead class="table-light"><tr><th>Expediente</th><th>Cliente</th><th>Fecha de inicio</th><th>Fecha de archivo</th><th>Estado</th><th>Procuradores</th></tr></thead>
        <tbody><?php foreach ($rows as $row): ?><tr><td>#<?= (int)$row['num_expediente'] ?></td><td><?= e($row['cliente_nombre']) ?></td><td><?= e($row['fecha_inicio']) ?></td><td><?= e($row['fecha_archivo'] ?: '—') ?></td><td><?= e($row['estado']) ?></td><td><?= e($row['procuradores']) ?></td></tr><?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-secondary py-4">No hay expedientes que coincidan con estos filtros.</td></tr><?php endif; ?></tbody>
    </table></div>
</div></section>

<script src="pdf_gen/jspdf/dist/jspdf.min.js"></script>
<script src="pdf_gen/js/jspdf.plugin.autotable.min.js"></script>
<script>
(() => {
    const period = document.getElementById('period');
    period.addEventListener('change', () => document.querySelectorAll('.custom-date').forEach(field => field.classList.toggle('d-none', period.value !== 'custom')));
    document.getElementById('export-pdf')?.addEventListener('click', () => {
        const pdf = new jsPDF('l', 'mm', 'a4');
        pdf.setFontSize(15);
        pdf.text('INFORME DE EXPEDIENTES', 14, 15);
        pdf.setFontSize(9);
        pdf.text(<?= json_encode($periodLabels[$filters['period']] . ' | inicio: ' . ($filters['date_from'] ?: 'sin limite') . ' a ' . ($filters['date_to'] ?: 'sin limite') . ' | cliente: ' . ($filters['nombre'] ?: 'todos') . ' | procurador: ' . $selectedProcuratorName . ' | estado: ' . ($filters['estado'] ?: 'todos') . ($filters['top10'] ? ' | top 10 recientes' : ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, 14, 22, { maxWidth: 265 });
        const table = document.getElementById('report-table');
        const headers = Array.from(table.querySelectorAll('thead th')).map(cell => cell.innerText.trim());
        const body = Array.from(table.querySelectorAll('tbody tr')).filter(row => row.querySelectorAll('td').length === headers.length).map(row => Array.from(row.querySelectorAll('td')).map(cell => cell.innerText.trim()));
        pdf.autoTable(headers, body, { margin: { top: 29, left: 14, right: 14 }, styles: { fontSize: 8, overflow: 'linebreak' }, columnStyles: { 5: { cellWidth: 65 } } });
        pdf.save('informe-expedientes.pdf');
    });
})();
</script>
<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
