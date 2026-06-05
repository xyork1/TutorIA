<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$profile = $profile ?? [];
$role = $role ?? 'Usuario';
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Mi perfil</h1>
        <p class="mb-0 text-gray-600">Consulta y actualiza tu información personal.</p>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<?php if (service('validation')->getErrors()): ?>
    <div class="alert alert-danger"><?= service('validation')->listErrors() ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <?php $foto = $profile['foto_perfil_url'] ?? null; ?>
                <img class="img-profile rounded-circle mb-3" style="width:96px;height:96px;object-fit:cover;" src="<?= esc($foto ? base_url($foto) : base_url('assets/sb-admin-2/img/undraw_profile.svg')) ?>" alt="Perfil">
                <form action="<?= esc((string) ($formAction ?? '#')) ?>" method="post" enctype="multipart/form-data" class="mt-3">
                    <div class="form-group">
                        <?php if (empty($readonly)): ?>
                            <input type="file" name="foto_perfil" accept="image/*" class="form-control-file">
                        <?php else: ?>
                            <input type="file" class="form-control-file" disabled>
                        <?php endif; ?>
                    </div>
                    <?php if (empty($readonly)): ?>
                        <button type="submit" class="btn btn-sm btn-primary">Subir foto</button>
                    <?php endif; ?>
                </form>
                <h5 class="font-weight-bold text-gray-800 mb-1"><?= esc($profile['nombre'] ?? $profile['email'] ?? 'Usuario') ?></h5>
                <p class="text-gray-600 mb-1"><?= esc($role) ?></p>
                <p class="small text-gray-500 mb-0"><?= esc($profile['email'] ?? 'N/D') ?></p>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información personal</h6>
            </div>
            <div class="card-body">
                <form action="<?= esc((string) ($formAction ?? '#')) ?>" method="post">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Correo electrónico</label>
                            <input type="email" name="email" class="form-control" value="<?= esc(old('email', $profile['email'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nueva contraseña</label>
                            <input type="password" name="password" class="form-control" placeholder="Dejar en blanco para no cambiarla">
                        </div>

                        <?php if ($role === 'Estudiante'): ?>
                            <div class="col-md-4 form-group">
                                <label>Código estudiantil</label>
                                <input type="text" name="codigo_estudiantil" class="form-control" value="<?= esc(old('codigo_estudiantil', $profile['codigo_estudiantil'] ?? '')) ?>" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Nombre</label>
                                <input type="text" name="nombre" class="form-control" value="<?= esc(old('nombre', $profile['nombre'] ?? '')) ?>" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Apellido</label>
                                <input type="text" name="apellido" class="form-control" value="<?= esc(old('apellido', $profile['apellido'] ?? '')) ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Fecha de nacimiento</label>
                                <input type="date" name="fecha_nacimiento" class="form-control" value="<?= esc(old('fecha_nacimiento', $profile['fecha_nacimiento'] ?? '')) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Estado académico</label>
                                <select name="estado_academico" class="form-control" required>
                                    <?php foreach (['Activo', 'Riesgo', 'Prueba', 'Inactivo'] as $estado): ?>
                                        <option value="<?= esc($estado) ?>" <?= old('estado_academico', $profile['estado_academico'] ?? 'Activo') === $estado ? 'selected' : '' ?>><?= esc($estado) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php elseif ($role === 'Maestro'): ?>
                            <div class="col-md-4 form-group">
                                <label>Documento de identidad</label>
                                <input type="text" name="documento_identidad" class="form-control" value="<?= esc(old('documento_identidad', $profile['documento_identidad'] ?? '')) ?>" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Nombre</label>
                                <input type="text" name="nombre" class="form-control" value="<?= esc(old('nombre', $profile['nombre'] ?? '')) ?>" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Apellido</label>
                                <input type="text" name="apellido" class="form-control" value="<?= esc(old('apellido', $profile['apellido'] ?? '')) ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Especialidad</label>
                                <input type="text" name="especialidad" class="form-control" value="<?= esc(old('especialidad', $profile['especialidad'] ?? '')) ?>">
                            </div>
                        <?php elseif ($role === 'Empleado'): ?>
                            <div class="col-md-4 form-group">
                                <label>Documento de identidad</label>
                                <input type="text" name="documento_identidad" class="form-control" value="<?= esc(old('documento_identidad', $profile['documento_identidad'] ?? '')) ?>" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Nombre</label>
                                <input type="text" name="nombre" class="form-control" value="<?= esc(old('nombre', $profile['nombre'] ?? '')) ?>" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Apellido</label>
                                <input type="text" name="apellido" class="form-control" value="<?= esc(old('apellido', $profile['apellido'] ?? '')) ?>" required>
                            </div>
                        <?php else: ?>
                            <div class="col-md-12 form-group">
                                <div class="alert alert-info mb-0">Tu perfil de administrador solo incluye correo, contraseña y estado de acceso.</div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($readonly)): ?>
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">Volver al dashboard</a>
                    <?php else: ?>
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">Volver al dashboard</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
