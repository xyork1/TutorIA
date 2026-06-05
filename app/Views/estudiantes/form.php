<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$formAction = $formAction ?? '#';
$student = $student ?? [];
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($pageTitle ?? 'Estudiante') ?></h1>
        <p class="mb-0 text-gray-600">Formulario base para el CRUD académico.</p>
    </div>
    <a href="<?= base_url('estudiantes') ?>" class="btn btn-sm btn-secondary shadow-sm">Volver al listado</a>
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
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $student['email'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Contraseña <?= ! empty($isEdit) ? '(opcional)' : '' ?></label>
                    <input type="password" name="password" class="form-control" <?= empty($isEdit) ? 'required' : '' ?>>
                </div>
                <div class="col-md-4 form-group">
                    <label>Código estudiantil</label>
                    <input type="text" name="codigo_estudiantil" class="form-control" value="<?= esc(old('codigo_estudiantil', $student['codigo_estudiantil'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?= esc(old('nombre', $student['nombre'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Apellido</label>
                    <input type="text" name="apellido" class="form-control" value="<?= esc(old('apellido', $student['apellido'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Fecha de nacimiento</label>
                    <input type="date" name="fecha_nacimiento" class="form-control" value="<?= esc(old('fecha_nacimiento', $student['fecha_nacimiento'] ?? '')) ?>">
                </div>
                <div class="col-md-6 form-group">
                    <label>Estado académico</label>
                    <select name="estado_academico" class="form-control" required>
                        <?php foreach (['Activo', 'Riesgo', 'Prueba', 'Inactivo'] as $estado): ?>
                            <option value="<?= esc($estado) ?>" <?= old('estado_academico', $student['estado_academico'] ?? 'Activo') === $estado ? 'selected' : '' ?>><?= esc($estado) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= esc($buttonLabel ?? 'Guardar') ?></button>
            <a href="<?= base_url('estudiantes') ?>" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>