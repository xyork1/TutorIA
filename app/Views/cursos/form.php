<?php echo $this->extend('layouts/admin') ?>

<?php echo $this->section('content') ?>
<?php
$curso = $curso ?? [];
$asignaturas = $asignaturas ?? [];
$periodos = $periodos ?? [];
$maestros = $maestros ?? [];
$estudiantes = $estudiantes ?? [];
$estudiantes_asignados = $estudiantes_asignados ?? [];
$isEdit = !empty($curso);
?>
<h3><?= $isEdit ? 'Editar curso' : 'Nuevo curso' ?></h3>

<form action="<?= $isEdit ? base_url('cursos/actualizar/' . $curso['curso_id']) : base_url('cursos/guardar') ?>" method="post">
    <div class="form-group">
        <label>Asignatura</label>
        <select name="asignatura_id" class="form-control" required>
            <option value="">Seleccione</option>
            <?php foreach ($asignaturas as $a): ?>
                <option value="<?= $a['asignatura_id'] ?>" <?= $isEdit && $curso['asignatura_id'] == $a['asignatura_id'] ? 'selected' : '' ?>><?= esc($a['nombre_asignatura']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Periodo</label>
        <select name="periodo_id" class="form-control" required>
            <option value="">Seleccione</option>
            <?php foreach ($periodos as $p): ?>
                <option value="<?= $p['periodo_id'] ?>" <?= $isEdit && $curso['periodo_id'] == $p['periodo_id'] ? 'selected' : '' ?>><?= esc($p['nombre_periodo']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Maestro (opcional)</label>
        <select name="maestro_id" class="form-control">
            <option value="">-- Ninguno --</option>
            <?php foreach ($maestros as $m): ?>
                <option value="<?= $m['maestro_id'] ?>" <?= $isEdit && $curso['maestro_id'] == $m['maestro_id'] ? 'selected' : '' ?>><?= esc($m['nombre'] . ' ' . $m['apellido']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Grupo</label>
        <input type="text" name="grupo" class="form-control" value="<?= $isEdit ? esc($curso['grupo']) : '' ?>" required />
    </div>
    
    <div class="form-group">
        <label>Estudiantes inscritos</label>
        <small class="form-text text-muted">Selecciona uno o más estudiantes para inscribir en este curso.</small>
        <select name="estudiantes[]" class="form-control" multiple size="8">
            <?php foreach ($estudiantes as $e): ?>
                <option value="<?= $e['estudiante_id'] ?>" <?= in_array($e['estudiante_id'], $estudiantes_asignados ?? []) ? 'selected' : '' ?>>
                    <?= esc($e['nombre'] . ' ' . $e['apellido']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <button class="btn btn-primary"><?= $isEdit ? 'Actualizar' : 'Guardar' ?></button>
        <a href="<?= base_url('cursos') ?>" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php echo $this->endSection() ?>
