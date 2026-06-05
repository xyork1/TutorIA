<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$course = $course ?? [];
$students = $students ?? [];
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Notas del estudiante: <?= esc($course['nombre_asignatura'] . ' - Grupo ' . $course['grupo']) ?></h1>
        <p class="mb-0 text-gray-600">Periodo: <?= esc($course['nombre_periodo'] ?? '') ?></p>
    </div>
    <div>
        <a href="<?= base_url('maestro/cursos') ?>" class="btn btn-outline-secondary">Volver a cursos</a>
        <a href="<?= base_url('curso/' . $course['curso_id'] . '/estudiantes-pdf') ?>" class="btn btn-sm btn-primary">Descargar PDF</a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <?php if (empty($students)): ?>
            <div class="alert alert-info">No hay estudiantes en este curso.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                                                        <th>Promedio final</th>
                                                        <th>Inasistencias</th>
                                                        <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                            <tr>
                                <td><?= esc($s['codigo_estudiantil'] ?? '') ?></td>
                                <td><?= esc($s['nombre'] . ' ' . $s['apellido']) ?></td>
                                <td><?= esc($s['promedio_final'] ?? '') ?></td>
                                                                <td>
                                                                        <?php $count = isset($s['absences']) ? count($s['absences']) : 0; ?>
                                                                        <a href="#" class="badge badge-<?= $count>0? 'danger' : 'secondary' ?>" data-toggle="collapse" data-target="#absences-<?= $s['estudiante_id'] ?>"><?= $count ?> inasist.</a>
                                                                        <div id="absences-<?= $s['estudiante_id'] ?>" class="collapse mt-2">
                                                                                <?php if (empty($s['absences'])): ?>
                                                                                        <div class="small text-muted">Sin inasistencias registradas.</div>
                                                                                <?php else: ?>
                                                                                        <ul class="small mb-0">
                                                                                                    <?php foreach ($s['absences'] as $a): ?>
                                                                                                        <li class="d-flex justify-content-between align-items-center">
                                                                                                            <div>
                                                                                                                <?= esc($a['fecha_falta']) ?><?= $a['justificada'] ? ' (Justificada)' : '' ?> - <?= esc($a['observacion'] ?? '') ?> <?php if (! empty($a['soporte_excusa_url'])): ?><a href="<?= base_url($a['soporte_excusa_url']) ?>" target="_blank">(Soporte)</a><?php endif; ?>
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <button class="btn btn-sm btn-link text-warning edit-absence-btn" data-asistencia-id="<?= $a['asistencia_detalle_id'] ?>" data-fecha="<?= esc($a['fecha_falta']) ?>" data-justificada="<?= $a['justificada'] ?>" data-observacion="<?= esc($a['observacion'] ?? '') ?>">Editar</button>
                                                                                                                <form method="post" action="<?= base_url('asistencia/' . $a['asistencia_detalle_id'] . '/eliminar') ?>" style="display:inline" onsubmit="return confirm('Eliminar inasistencia?');">
                                                                                                                    <?= csrf_field() ?>
                                                                                                                    <button type="submit" class="btn btn-sm btn-link text-danger">Eliminar</button>
                                                                                                                </form>
                                                                                                            </div>
                                                                                                        </li>
                                                                                                    <?php endforeach; ?>
                                                                                        </ul>
                                                                                <?php endif; ?>
                                                                        </div>
                                                                </td>
                                                                <td>
                                                                        <a href="<?= base_url('cursos/detalle/' . $course['curso_id'] . '?student_id=' . $s['estudiante_id']) ?>" class="btn btn-sm btn-outline-primary">Reportar nota</a>
                                                                        <button class="btn btn-sm btn-outline-warning" data-toggle="modal" data-target="#absenceModal" data-student-id="<?= $s['estudiante_id'] ?>" data-student-name="<?= esc($s['nombre'] . ' ' . $s['apellido']) ?>">Registrar inasistencia</button>
                                                                </td>
                                                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal to register absence -->
<div class="modal fade" id="absenceModal" tabindex="-1" role="dialog" aria-labelledby="absenceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data" id="absenceForm">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="absenceModalLabel">Registrar inasistencia</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Estudiante</label>
                        <input type="text" class="form-control" id="absenceStudentName" readonly>
                    </div>
                    <div class="form-group">
                        <label>Fecha de falta</label>
                        <input type="date" name="fecha_falta" class="form-control" required>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="justificada" class="form-check-input" id="justificadaCheck">
                        <label class="form-check-label" for="justificadaCheck">Justificada</label>
                    </div>
                    <div class="form-group">
                        <label>Observación</label>
                        <textarea name="observacion" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Soporte (opcional)</label>
                        <input type="file" name="soporte_excusa" class="form-control-file">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal to edit absence -->
<div class="modal fade" id="absenceEditModal" tabindex="-1" role="dialog" aria-labelledby="absenceEditModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data" id="absenceEditForm">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="absenceEditModalLabel">Editar inasistencia</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Fecha de falta</label>
                        <input type="date" name="fecha_falta" id="edit_fecha_falta" class="form-control" required>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="justificada" id="edit_justificada" class="form-check-input">
                        <label class="form-check-label" for="edit_justificada">Justificada</label>
                    </div>
                    <div class="form-group">
                        <label>Observación</label>
                        <textarea name="observacion" id="edit_observacion" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Reemplazar soporte (opcional)</label>
                        <input type="file" name="soporte_excusa" class="form-control-file">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// no scripts
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
    $('#absenceModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var studentId = button.data('student-id');
        var studentName = button.data('student-name');
        var modal = $(this);
        modal.find('#absenceStudentName').val(studentName);
        // set form action
        var action = '<?= base_url('curso/' . $course['curso_id'] . '/estudiante/') ?>' + studentId + '/inasistencia';
        modal.find('#absenceForm').attr('action', action);
    });
    // edit absence handler
    $('.edit-absence-btn').on('click', function(){
        var btn = $(this);
        var id = btn.data('asistencia-id');
        var fecha = btn.data('fecha');
        var just = btn.data('justificada');
        var obs = btn.data('observacion');
        $('#edit_fecha_falta').val(fecha);
        $('#edit_justificada').prop('checked', just == 1 || just === '1');
        $('#edit_observacion').val(obs);
        var action = '<?= base_url('asistencia/') ?>' + id + '/actualizar';
        $('#absenceEditForm').attr('action', action);
        $('#absenceEditModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>