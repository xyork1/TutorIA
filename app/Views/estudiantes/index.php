<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Estudiantes</h1>
        <p class="mb-0 text-gray-600">Listado CRUD con tabla para búsqueda, orden y paginación.</p>
    </div>
    <a href="<?= base_url('estudiantes/nuevo') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Nuevo estudiante
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Registro de estudiantes</h6>
        <span class="badge badge-info"><?= count($students ?? []) ?> registros</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="studentsTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Fecha de nacimiento</th>
                        <th>Estado académico</th>
                        <th>Estado usuario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students ?? [] as $student): ?>
                        <tr>
                            <td><?= esc($student['codigo_estudiantil']) ?></td>
                            <td><?= esc($student['nombre'] . ' ' . $student['apellido']) ?></td>
                            <td><?= esc($student['email'] ?? 'N/D') ?></td>
                            <td><?= esc($student['fecha_nacimiento'] ?? 'N/D') ?></td>
                            <td><span class="badge badge-<?= ($student['estado_academico'] ?? '') === 'Riesgo' ? 'warning' : (($student['estado_academico'] ?? '') === 'Inactivo' ? 'secondary' : 'success') ?>"><?= esc($student['estado_academico']) ?></span></td>
                            <td><span class="badge badge-<?= (int) ($student['usuario_estado'] ?? 1) === 1 ? 'success' : 'dark' ?>"><?= (int) ($student['usuario_estado'] ?? 1) === 1 ? 'Activo' : 'Inactivo' ?></span></td>
                            <td class="text-nowrap">
                                <a href="<?= base_url('estudiantes/editar/' . $student['estudiante_id']) ?>" class="btn btn-sm btn-info">Editar</a>
                                <a href="<?= base_url('estudiantes/reporte/' . $student['estudiante_id']) ?>" class="btn btn-sm btn-primary">Ver reporte</a>
                                <form action="<?= base_url('estudiantes/eliminar/' . $student['estudiante_id']) ?>" method="post" class="d-inline" onsubmit="return confirm('¿Inactivar este estudiante?')">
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
        $('#studentsTable').DataTable({
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                paginate: { previous: 'Anterior', next: 'Siguiente' },
                zeroRecords: 'No se encontraron registros'
            }
        });

        $('.btn-open-pdf-modal').on('click', function () {
            var studentId = $(this).data('student-id');
            var studentName = $(this).data('student-name');
            $('#pdfStudentId').val(studentId);
            $('#pdfStudentName').val(studentName);
            $('#pdfPeriodSelect').html('<option value="">Cargando...</option>');
            $('#pdfReportForm').attr('action', '<?= base_url('estudiantes/reporte-pdf/') ?>' + studentId);

            // Fetch periods linked to this student
            $.getJSON('<?= base_url('estudiantes/periodos-vinculados') ?>/' + studentId)
                .done(function (data) {
                    var opts = '<option value="">-- Selecciona un periodo --</option>';
                    if (!data || data.length === 0) {
                        opts = '<option value="0">Todos los periodos</option>';
                    } else {
                        $.each(data, function (i, p) {
                            opts += '<option value="' + p.periodo_id + '">' + p.nombre_periodo + '</option>';
                        });
                    }
                    $('#pdfPeriodSelect').html(opts);
                    $('#pdfReportModal').modal('show');
                })
                .fail(function () {
                    alert('Error cargando periodos. Intenta de nuevo.');
                    $('#pdfPeriodSelect').html('<option value="">-- Selecciona un periodo --</option>');
                    $('#pdfReportModal').modal('show');
                });
        });
    });
</script>
<?= $this->endSection() ?>