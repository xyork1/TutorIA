<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$student = $student ?? [];
$groupedCourses = $groupedCourses ?? [];
$periods = $periods ?? [];
$selectedPeriod = (int) ($selectedPeriod ?? 0);
$periodLabel = $periodLabel ?? 'Todos los periodos';
$studentId = (int) ($student['estudiante_id'] ?? 0);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Mis notas</h3>
        <div class="text-muted">Estudiante: <?= esc($student['nombre'] . ' ' . $student['apellido']) ?> | Periodo: <?= esc($periodLabel) ?></div>
    </div>
    <div class="btn-group">
        <a href="<?= base_url('estudiantes/inasistencias/' . $studentId . ($selectedPeriod ? '?periodo_id=' . $selectedPeriod : '')) ?>" class="btn btn-outline-primary">Ver inasistencias</a>
        <a href="<?= base_url('estudiantes/reportes/' . $studentId) ?>" class="btn btn-outline-secondary">Ver informes</a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="get" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-8">
                        <label for="periodo_id">Periodo académico</label>
                        <div class="input-group">
                            <select name="periodo_id" id="periodo_id" class="form-control" onchange="this.form.submit()">
                                <?php foreach ($periods as $period): ?>
                                    <option value="<?= esc($period['periodo_id']) ?>" <?= (int) $period['periodo_id'] === $selectedPeriod ? 'selected' : '' ?>><?= esc($period['nombre_periodo']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (in_array(session()->get('user_role'), ['Admin', 'Empleado', 'Estudiante'], true)): ?>
                                <div class="input-group-append ml-2">
                                    <a href="<?= base_url('estudiantes/reporte-pdf-descargar/' . $studentId . ($selectedPeriod ? '?periodo_id=' . $selectedPeriod : '')) ?>" class="btn btn-primary" target="_blank">Descargar PDF</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-right mt-3 mt-md-0">
                        <span class="text-muted">Selecciona un periodo para ver sus cursos y actividades.</span>
                    </div>
                </div>
        </form>

        <?php if (empty($groupedCourses)): ?>
            <div class="alert alert-info mb-0">No hay notas registradas para el periodo seleccionado.</div>
        <?php else: ?>
            <div class="accordion" id="accordionNotas">
                <?php foreach ($groupedCourses as $course):
                    $collapseId = 'note-course-' . (int) $course['curso_id'];
                    $sum = 0.0;
                    $count = 0;
                    foreach ($course['items'] as $item) {
                        if (isset($item['valor_nota']) && is_numeric($item['valor_nota'])) {
                            $sum += (float) $item['valor_nota'];
                            $count++;
                        }
                    }
                    $avg = $count > 0 ? number_format($sum / $count, 2) : '0.00';
                ?>
                    <div class="card mb-2 border-0">
                        <div class="card-header bg-light" id="heading-<?= esc($collapseId) ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="btn btn-link p-0 text-left" type="button" data-toggle="collapse" data-target="#<?= esc($collapseId) ?>" aria-expanded="false" aria-controls="<?= esc($collapseId) ?>">
                                    <strong><?= esc($course['nombre_asignatura']) ?></strong>
                                    <div class="small text-muted">Grupo <?= esc($course['grupo']) ?> | Promedio del curso: <?= esc($avg) ?></div>
                                </button>
                                <span class="badge badge-primary"><?= count($course['items']) ?> actividades</span>
                            </div>
                        </div>
                        <div id="<?= esc($collapseId) ?>" class="collapse" aria-labelledby="heading-<?= esc($collapseId) ?>" data-parent="#accordionNotas">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Actividad</th>
                                                <th>Fecha inscripción</th>
                                                <th>Valor nota</th>
                                                <th>% Peso</th>
                                                <th>Promedio final</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($course['items'] as $item): ?>
                                                <tr>
                                                    <td><?= esc($item['descripcion_actividad'] ?? '') ?></td>
                                                    <td><?= esc($item['fecha_inscripcion'] ?? '') ?></td>
                                                    <td><?= esc($item['valor_nota'] ?? '') ?></td>
                                                    <td><?= esc($item['porcentaje_peso'] ?? '') ?></td>
                                                    <td><?= esc($item['promedio_final'] ?? '') ?></td>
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
<?= $this->endSection() ?>
