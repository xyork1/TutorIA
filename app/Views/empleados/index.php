<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Empleados</h1>
        <p class="mb-0 text-gray-600">Listado CRUD con tabla para empleados administrativos.</p>
    </div>
    <a href="<?= base_url('empleados/nuevo') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Nuevo empleado
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Registro de empleados</h6>
        <span class="badge badge-info"><?= count($employees ?? []) ?> registros</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="employeesTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Estado usuario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees ?? [] as $emp): ?>
                        <tr>
                            <td><?= esc($emp['documento_identidad']) ?></td>
                            <td><?= esc($emp['nombre'] . ' ' . $emp['apellido']) ?></td>
                            <td><?= esc($emp['email'] ?? 'N/D') ?></td>
                            <td><span class="badge badge-<?= (int) ($emp['usuario_estado'] ?? 1) === 1 ? 'success' : 'dark' ?>"><?= (int) ($emp['usuario_estado'] ?? 1) === 1 ? 'Activo' : 'Inactivo' ?></span></td>
                            <td class="text-nowrap">
                                <a href="<?= base_url('empleados/editar/' . $emp['empleado_id']) ?>" class="btn btn-sm btn-info">Editar</a>
                                <form action="<?= base_url('empleados/eliminar/' . $emp['empleado_id']) ?>" method="post" class="d-inline" onsubmit="return confirm('¿Inactivar este empleado?')">
                                    <button type="submit" class="btn btn-sm btn-danger">Inactivar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(function () {
        $('#employeesTable').DataTable({
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                paginate: { previous: 'Anterior', next: 'Siguiente' },
                zeroRecords: 'No se encontraron registros'
            }
        });
    });
</script>
<?= $this->endSection() ?>
