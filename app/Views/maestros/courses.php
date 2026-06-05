<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$teacher = $teacher ?? [];
$courses = $courses ?? [];
$periods = $periods ?? [];
$selectedPeriod = $selectedPeriod ?? null;
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Cursos de: <?= esc($teacher['nombre'] . ' ' . $teacher['apellido']) ?></h1>
        <p class="mb-0 text-gray-600">Seleccione un periodo para filtrar los cursos del maestro.</p>
    </div>
    <div>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">Volver al panel</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="form-inline mb-3">
            <label class="mr-2">Periodo:</label>
            <select name="periodo_id" class="form-control mr-2">
                <option value="">Todos los periodos</option>
                <?php foreach ($periods ?? [] as $p): ?>
                    <option value="<?= esc($p['periodo_id']) ?>" <?= (isset($selectedPeriod) && $selectedPeriod == $p['periodo_id']) ? 'selected' : '' ?>><?= esc($p['nombre_periodo']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Filtrar</button>
            <a href="<?= base_url('maestros/' . $teacher['maestro_id'] . '/cursos-pdf' . (isset($selectedPeriod) && $selectedPeriod ? '?periodo_id=' . $selectedPeriod : '')) ?>" class="btn btn-sm btn-success ml-3">Descargar PDF</a>
        </form>

        <?php if (empty($courses)): ?>
            <div class="alert alert-info">No hay cursos asignados a este maestro en el periodo seleccionado.</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($courses as $c): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= esc($c['nombre_asignatura']) ?></strong>
                            <div class="small text-muted">Grupo <?= esc($c['grupo']) ?> — Periodo <?= esc($c['nombre_periodo']) ?></div>
                        </div>
                        <div>
                            <a href="<?= base_url('curso/' . $c['curso_id'] . '/estudiantes') ?>" class="btn btn-sm btn-info">Ver estudiantes</a>
                            <a href="<?= base_url('curso/' . $c['curso_id'] . '/estudiantes-pdf') ?>" class="btn btn-sm btn-primary">Descargar lista PDF</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// no extra scripts
</script>
<?= $this->endSection() ?>