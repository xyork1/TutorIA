<?php echo $this->extend('layouts/admin') ?>

<?php echo $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Cursos</h3>
    <a href="<?= base_url('cursos/nuevo') ?>" class="btn btn-primary">Nuevo curso</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Asignatura</th>
                        <th>Periodo</th>
                        <th>Maestro</th>
                        <th>Grupo</th>
                        <th>Estudiantes</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cursos as $c): ?>
                        <tr>
                            <td><?= esc($c['curso_id']) ?></td>
                            <td><?= esc($c['nombre_asignatura'] ?? '') ?></td>
                            <td><?= esc($c['nombre_periodo'] ?? '') ?></td>
                            <td><?= esc(trim(($c['maestro_nombre'] ?? '') . ' ' . ($c['maestro_apellido'] ?? ''))) ?></td>
                            <td><?= esc($c['grupo']) ?></td>
                            <td><span class="badge badge-primary"><?= esc($c['total_estudiantes'] ?? 0) ?></span></td>
                            <td><?= $c['estado'] == 1 ? 'Activo' : 'Inactivo' ?></td>
                            <td>
                                <a href="<?= base_url('cursos/detalle/' . $c['curso_id']) ?>" class="btn btn-sm btn-info">Ver</a>
                                <a href="<?= base_url('cursos/editar/' . $c['curso_id']) ?>" class="btn btn-sm btn-warning">Editar</a>
                                <form action="<?= base_url('cursos/eliminar/' . $c['curso_id']) ?>" method="post" style="display:inline-block" onsubmit="return confirm('Eliminar curso?');">
                                    <button class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php echo $this->endSection() ?>
