<?php echo $this->extend('layouts/admin') ?>

<?php echo $this->section('content') ?>
<?php
$curso = $curso ?? [];
$detalles = $detalles ?? [];
$availableStudents = $availableStudents ?? [];
$studentSearch = $studentSearch ?? '';
$cursoNombre = (string) ($curso['nombre_asignatura'] ?? 'Curso');
$cursoGrupo = (string) ($curso['grupo'] ?? '');
$cursoPeriodo = (string) ($curso['nombre_periodo'] ?? '');
$cursoMaestro = trim((string) ($curso['maestro_nombre'] ?? '') . ' ' . (string) ($curso['maestro_apellido'] ?? ''));
$studentSearchValue = (string) $studentSearch;
$isMaestro = session()->get('user_role') === 'Maestro';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Detalle del curso: <?= htmlspecialchars((string) $cursoNombre, ENT_QUOTES, 'UTF-8') ?> - Grupo <?= htmlspecialchars((string) $cursoGrupo, ENT_QUOTES, 'UTF-8') ?></h3>
    <div>
        <?php if (session()->get('user_role') === 'Empleado'): ?>
        <button type="button" class="btn btn-primary mr-2" data-toggle="modal" data-target="#modalAgregarEstudiante">
            <i class="fas fa-user-plus"></i> Agregar estudiante
        </button>
        <?php endif; ?>
        <a href="<?= $isMaestro ? base_url('maestro/cursos') : base_url('cursos') ?>" class="btn btn-secondary" onclick="if (history.length > 1) { history.back(); return false; }">Volver</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Asignatura:</strong> <?= htmlspecialchars((string) $cursoNombre, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Periodo:</strong> <?= htmlspecialchars((string) $cursoPeriodo, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Maestro:</strong> <?= htmlspecialchars((string) $cursoMaestro, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Grupo:</strong> <?= htmlspecialchars((string) $cursoGrupo, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
</div>

<div class="modal fade" id="modalAgregarEstudiante" tabindex="-1" role="dialog" aria-labelledby="modalAgregarEstudianteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAgregarEstudianteLabel">Agregar estudiante al curso</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="get" action="<?= base_url('cursos/detalle/' . ($curso['curso_id'] ?? 0)) ?>" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" placeholder="Buscar por documento, código, nombre o apellido" value="<?= htmlspecialchars((string) $studentSearchValue, ENT_QUOTES, 'UTF-8') ?>">
                        <div class="input-group-append">
                            <button class="btn btn-outline-primary" type="submit">Buscar</button>
                        </div>
                    </div>
                </form>

                <?php if (empty($availableStudents)): ?>
                    <div class="alert alert-info mb-0">No hay estudiantes disponibles para mostrar.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Estudiante</th>
                                    <th>Código / documento</th>
                                    <th>Estado</th>
                                    <th>Email</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($availableStudents as $student): ?>
                                    <?php
                                    $studentNombre = trim((string) ($student['nombre'] ?? '') . ' ' . (string) ($student['apellido'] ?? ''));
                                    $studentCodigo = (string) ($student['codigo_estudiantil'] ?? '');
                                    $studentEstado = (string) ($student['estado_academico'] ?? '');
                                    $studentEmail = (string) ($student['email'] ?? '');
                                    $studentIdValue = (string) ($student['estudiante_id'] ?? '');
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars((string) $studentNombre, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string) $studentCodigo, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string) $studentEstado, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string) $studentEmail, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-right">
                                            <form method="post" action="<?= base_url('cursos/detalle/' . ($curso['curso_id'] ?? 0) . '/agregar-estudiante') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="estudiante_id" value="<?= htmlspecialchars((string) $studentIdValue, ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="btn btn-sm btn-success">Agregar</button>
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
    </div>
</div>

<div class="card">
    <div class="card-header"><strong>NOTAS</strong></div>
    <div class="card-body">
        <?php if (empty($detalles)): ?>
            <div class="alert alert-info">No hay estudiantes inscritos en este curso.</div>
        <?php else: ?>
            <?php
            // Agrupar detalles por estudiante
            $estudiantes_agrupados = [];
            foreach ($detalles as $d) {
                $estudiante_nombre = trim(($d['estudiante_nombre'] ?? '') . ' ' . ($d['estudiante_apellido'] ?? ''));
                $estudiante_id = $d['estudiante_id'] ?? 'unknown';
                if (!isset($estudiantes_agrupados[$estudiante_id])) {
                    $estudiantes_agrupados[$estudiante_id] = [
                        'nombre' => $estudiante_nombre,
                        'actividades' => []
                    ];
                }
                $estudiantes_agrupados[$estudiante_id]['actividades'][] = $d;
            }
            // If a specific student is requested, filter to that student only
            $focusStudentId = $focusStudentId ?? 0;
            if ($focusStudentId > 0) {
                $estudiantes_agrupados = array_filter($estudiantes_agrupados, function($k) use ($focusStudentId) { return (string)$k === (string)$focusStudentId; }, ARRAY_FILTER_USE_KEY);
            }
            ?>
            <div class="accordion" id="accordionEstudiantes">
                <?php foreach ($estudiantes_agrupados as $est_id => $estudiante): ?>
                    <?php
                    $estudianteNombre = (string) ($estudiante['nombre'] ?? '');
                    $estIdValue = (string) $est_id;
                    $sumNotas = 0.0;
                    $countNotas = 0;
                    $actividadesFijas = array_slice($estudiante['actividades'], 0, 4);
                    foreach ($actividadesFijas as $actividadTmp) {
                        if (isset($actividadTmp['valor_nota']) && is_numeric($actividadTmp['valor_nota'])) {
                            $sumNotas += (float) $actividadTmp['valor_nota'];
                            $countNotas++;
                        }
                    }
                    $promedioCurso = $countNotas > 0 ? number_format($sumNotas / $countNotas, 2) : '0.00';
                    ?>
                    <div class="card border-0 mb-2" data-student-id="<?= htmlspecialchars((string)$estIdValue, ENT_QUOTES, 'UTF-8') ?>">
                        <div class="card-header bg-light p-0" id="heading-<?= $estIdValue ?>">
                            <div class="d-flex align-items-center justify-content-between p-3">
                                <button class="btn btn-link text-left p-0" type="button" data-toggle="collapse" data-target="#collapse-<?= $estIdValue ?>" aria-expanded="false" aria-controls="collapse-<?= $estIdValue ?>">
                                    <i class="fas fa-user-circle"></i> <?= htmlspecialchars((string) $estudianteNombre, ENT_QUOTES, 'UTF-8') ?>
                                    <small class="text-muted ml-2">4 actividades fijas (25% c/u) | Promedio final: <?= htmlspecialchars((string) $promedioCurso, ENT_QUOTES, 'UTF-8') ?></small>
                                </button>
                                <div class="d-flex align-items-center">
                                    <?php if (session()->get('user_role') === 'Empleado'): ?>
                                    <form method="post" action="<?= base_url('cursos/detalle/' . ($curso['curso_id'] ?? 0) . '/desvincular-estudiante') ?>" onsubmit="return confirm('¿Desvincular este estudiante del curso? Se eliminarán sus registros de detalle_curso.');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="estudiante_id" value="<?= htmlspecialchars((string) $estIdValue, ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Desvincular</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div id="collapse-<?= $estIdValue ?>" class="collapse" aria-labelledby="heading-<?= $estIdValue ?>" data-parent="#accordionEstudiantes">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>Actividad</th>
                                                <th>Fecha inscripción</th>
                                                <th>Valor nota</th>
                                                <th>% Peso</th>
                                                <th>Promedio final</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($actividadesFijas as $act): ?>
                                                <?php
                                                        $detalleId = (string) ($act['detalle_curso_id'] ?? '');
                                                $actividadDescripcion = (string) ($act['descripcion_actividad'] ?? '');
                                                $actividadFecha = (string) ($act['fecha_inscripcion'] ?? '');
                                                $actividadNota = (string) ($act['valor_nota'] ?? '');
                                                $actividadPeso = (string) ($act['porcentaje_peso'] ?? '');
                                                $actividadPromedio = (string) ($act['promedio_final'] ?? '');
                                                $actividadRegistro = (string) ($act['fecha_registro'] ?? '');
                                                ?>
                                                <tr>
                                                    <td><?= htmlspecialchars((string) $actividadDescripcion, ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars((string) $actividadFecha, ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars((string) $actividadNota, ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars((string) $actividadPeso, ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars((string) $actividadPromedio, ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td>
                                                                <small class="d-block mb-1"><?= htmlspecialchars((string) $actividadRegistro, ENT_QUOTES, 'UTF-8') ?></small>
                                                                <div class="btn-group btn-group-sm" role="group">
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-outline-primary btn-editar-nota"
                                                                        data-toggle="modal"
                                                                        data-target="#modalEditarNota"
                                                                        data-detalle-id="<?= htmlspecialchars((string) $detalleId, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-estudiante-id="<?= htmlspecialchars((string) $estIdValue, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-estudiante-nombre="<?= htmlspecialchars((string) $estudianteNombre, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-actividad="<?= htmlspecialchars((string) $actividadDescripcion, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-fecha="<?= htmlspecialchars((string) $actividadFecha, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-nota="<?= htmlspecialchars((string) $actividadNota, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-peso="<?= htmlspecialchars((string) $actividadPeso, ENT_QUOTES, 'UTF-8') ?>"
                                                                    >Editar</button>
                                                                </div>
                                                            </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="modalEditarNota" tabindex="-1" role="dialog" aria-labelledby="modalEditarNotaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditarNotaLabel">Editar actividad y nota</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" id="formEditarNota" action="">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="estudiante_id" id="editarNotaEstudianteId">
                    <div class="alert alert-info py-2" id="editarNotaEstudianteNombre">Selecciona una actividad.</div>
                    <div class="form-group">
                        <label>Actividad</label>
                        <input type="text" name="descripcion_actividad" id="editarDescripcionActividad" class="form-control" required maxlength="100">
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Fecha</label>
                                <input type="date" name="fecha_inscripcion" id="editarFechaInscripcion" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Valor nota</label>
                                <input type="number" step="0.01" min="0" max="10" name="valor_nota" id="editarValorNota" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>% Peso</label>
                                <input type="number" value="25" class="form-control" readonly>
                            </div>
                        </div>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchTerm = <?= json_encode($studentSearch) ?>;
    if (searchTerm && searchTerm.trim() !== '') {
        $('#modalAgregarEstudiante').modal('show');
    }

    $('#modalEditarNota').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var detalleId = button.data('detalle-id') || '';
        var studentId = button.data('estudiante-id') || '';
        var studentName = button.data('estudiante-nombre') || '';
        var actividad = button.data('actividad') || '';
        var fecha = button.data('fecha') || '';
        var nota = button.data('nota') || '';
        var peso = button.data('peso') || '';

        $('#editarNotaEstudianteId').val(studentId);
        $('#editarNotaEstudianteNombre').text(studentName ? ('Editando actividad de: ' + studentName) : 'Selecciona una actividad.');
        $('#editarDescripcionActividad').val(actividad);
        $('#editarFechaInscripcion').val(fecha);
        $('#editarValorNota').val(nota);

        $('#formEditarNota').attr('action', '<?= base_url('cursos/detalle/' . ($curso['curso_id'] ?? 0)) ?>/actualizar-nota/' + detalleId);
    });
    // If a focus student id was provided, open its collapse
    var focusId = <?= json_encode($focusStudentId ?? 0) ?>;
    if (focusId && focusId > 0) {
        var collapseSelector = '#collapse-' + focusId;
        $(collapseSelector).collapse('show');
        // scroll into view
        var el = document.querySelector(collapseSelector);
        if (el) el.scrollIntoView({behavior:'smooth', block:'start'});
    }
});
</script>

<?php echo $this->endSection() ?>
