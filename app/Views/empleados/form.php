<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$formAction = $formAction ?? '#';
$employee = $employee ?? [];
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($pageTitle ?? 'Empleado') ?></h1>
        <p class="mb-0 text-gray-600">Formulario para el registro y edición de empleados administrativos.</p>
    </div>
    <a href="<?= base_url('empleados') ?>" class="btn btn-sm btn-secondary shadow-sm">Volver al listado</a>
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
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $employee['email'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Contraseña <?= ! empty($isEdit) ? '(opcional)' : '' ?></label>
                    <input type="password" name="password" class="form-control" <?= empty($isEdit) ? 'required' : '' ?>>
                </div>
                <div class="col-md-4 form-group">
                    <label>Documento de identidad</label>
                    <input type="text" name="documento_identidad" class="form-control" value="<?= esc(old('documento_identidad', $employee['documento_identidad'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?= esc(old('nombre', $employee['nombre'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Apellido</label>
                    <input type="text" name="apellido" class="form-control" value="<?= esc(old('apellido', $employee['apellido'] ?? '')) ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= esc($buttonLabel ?? 'Guardar') ?></button>
            <a href="<?= base_url('empleados') ?>" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
