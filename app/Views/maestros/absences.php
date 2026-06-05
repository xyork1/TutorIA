<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$absences = $absences ?? [];
$periods = $periods ?? [];
$selectedPeriod = $selectedPeriod ?? null;
$maestroId = $maestroId ?? null;
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Inasistencias</h1>
        <p class="mb-0 text-gray-600">Listado de inasistencias registradas para tus cursos.</p>
    </div>
    <div>
        <a href="<?= base_url('maestro/cursos') ?>" class="btn btn-outline-secondary">Volver a cursos</a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="get" class="form-inline mb-3">
            <label class="mr-2">Periodo:</label>
            <select name="periodo_id" class="form-control mr-2">
                <option value="">Todos los periodos</option>
                <?php foreach ($periods as $p): ?>
                    <option value="<?= esc($p['periodo_id']) ?>" <?= (isset($selectedPeriod) && $selectedPeriod == $p['periodo_id']) ? 'selected' : '' ?>><?= esc($p['nombre_periodo']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Filtrar</button>
        </form>

        <?php if (empty($absences)): ?>
            <div class="alert alert-info">No hay inasistencias registradas.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Estudiante</th>
                            <th>Curso</th>
                            <th>Observación</th>
                            <th>Soporte</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($absences as $a): ?>
                            <tr>
                                <td><?= esc($a['fecha_falta']) ?><?= $a['justificada'] ? ' (Justificada)' : '' ?></td>
                                <td><?= esc($a['estudiante_nombre'] . ' ' . $a['estudiante_apellido']) ?></td>
                                <td><?= esc($a['nombre_asignatura'] . ' - Grupo ' . $a['grupo']) ?></td>
                                <td><?= esc($a['observacion']) ?></td>
                                <td><?php if (! empty($a['soporte_excusa_url'])): ?><a href="<?= base_url($a['soporte_excusa_url']) ?>" target="_blank">Ver</a><?php else: ?>-<?php endif; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-link text-warning edit-absence-btn" data-asistencia-id="<?= $a['asistencia_detalle_id'] ?>" data-fecha="<?= esc($a['fecha_falta']) ?>" data-justificada="<?= $a['justificada'] ?>" data-observacion="<?= esc($a['observacion'] ?? '') ?>">Editar</button>
                                    <form method="post" action="<?= base_url('asistencia/' . $a['asistencia_detalle_id'] . '/eliminar') ?>" style="display:inline" onsubmit="return confirm('Eliminar inasistencia?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-link text-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function(){
    $('.edit-absence-btn').on('click', function(){
        var btn = $(this);
        var id = btn.data('asistencia-id');
        var fecha = btn.data('fecha');
        var just = btn.data('justificada');
        var obs = btn.data('observacion');
        // create simple edit form modal
        var modal = $('#absenceEditModal');
        if (! modal.length) {
            // fallback: redirect to course view
            window.location = '<?= base_url('dashboard') ?>';
            return;
        }
        $('#edit_fecha_falta').val(fecha);
        $('#edit_justificada').prop('checked', just == 1 || just === '1');
        $('#edit_observacion').val(obs);
        var action = '<?= base_url('') ?>asistencia/' + id + '/actualizar';
        $('#absenceEditForm').attr('action', action);
        modal.modal('show');
    });
});
</script>
// Edit modal markup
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