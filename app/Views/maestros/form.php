<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$formAction = $formAction ?? '#';
$teacher = $teacher ?? [];
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($pageTitle ?? 'Maestro') ?></h1>
        <p class="mb-0 text-gray-600">Formulario para el registro y edición de maestros.</p>
    </div>
    <a href="<?= base_url('maestros') ?>" class="btn btn-sm btn-secondary shadow-sm">Volver al listado</a>
</div>

<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<?php if (service('validation')->getErrors()): ?>
    <div class="alert alert-danger"><?= service('validation')->listErrors() ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= esc((string) $formAction) ?>" method="post">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $teacher['email'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Contraseña <?= ! empty($isEdit) ? '(opcional)' : '' ?></label>
                    <input type="password" name="password" class="form-control" <?= empty($isEdit) ? 'required' : '' ?>>
                </div>
                <div class="col-md-4 form-group">
                    <label>Documento de identidad</label>
                    <input type="text" name="documento_identidad" class="form-control" value="<?= esc(old('documento_identidad', $teacher['documento_identidad'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?= esc(old('nombre', $teacher['nombre'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Apellido</label>
                    <input type="text" name="apellido" class="form-control" value="<?= esc(old('apellido', $teacher['apellido'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Especialidad</label>
                    <input type="text" name="especialidad" class="form-control" value="<?= esc(old('especialidad', $teacher['especialidad'] ?? '')) ?>">
                </div>
                <div class="col-md-6 form-group">
                    <label>Cursos asignables</label>
                    <select name="curso_ids[]" class="form-control" multiple size="6">
                        <?php foreach ($courses ?? [] as $course): ?>
                            <?php $cid = (int) ($course['curso_id'] ?? 0); $assigned = in_array($cid, $teacher['assigned_course_ids'] ?? [], true); $label = 'Curso ' . ($course['curso_id'] ?? '') . ' - Grupo ' . ($course['grupo'] ?? ''); ?>
                            <option value="<?= esc((string) $cid) ?>" <?= $assigned ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-muted">Mantén presionada la tecla Ctrl/Cmd para seleccionar varios cursos.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= esc($buttonLabel ?? 'Guardar') ?></button>
            <a href="<?= base_url('maestros') ?>" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
