<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$student = $student ?? [];
$groupedAbsences = $groupedAbsences ?? [];
$periods = $periods ?? [];
$selectedPeriod = (int) ($selectedPeriod ?? 0);
$periodLabel = $periodLabel ?? 'Todos los periodos';
$studentId = (int) ($student['estudiante_id'] ?? 0);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Mis inasistencias</h3>
        <div class="text-muted">Estudiante: <?= esc($student['nombre'] . ' ' . $student['apellido']) ?> | Periodo: <?= esc($periodLabel) ?></div>
    </div>
    <div class="btn-group">
        <a href="<?= base_url('estudiantes/notas/' . $studentId . ($selectedPeriod ? '?periodo_id=' . $selectedPeriod : '')) ?>" class="btn btn-outline-primary">Ver notas</a>
        <a href="<?= base_url('estudiantes/reportes/' . $studentId) ?>" class="btn btn-outline-secondary">Ver informes</a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="get" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <label for="periodo_id">Periodo académico</label>
                    <select name="periodo_id" id="periodo_id" class="form-control" onchange="this.form.submit()">
                        <?php foreach ($periods as $period): ?>
                            <option value="<?= esc($period['periodo_id']) ?>" <?= (int) $period['periodo_id'] === $selectedPeriod ? 'selected' : '' ?>><?= esc($period['nombre_periodo']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 text-md-right mt-3 mt-md-0">
                    <span class="text-muted">Selecciona un periodo para ver sus cursos e inasistencias.</span>
                </div>
            </div>
        </form>

        <?php if (empty($groupedAbsences)): ?>
            <div class="alert alert-info mb-0">No hay inasistencias registradas para el periodo seleccionado.</div>
        <?php else: ?>
            <div class="accordion" id="accordionInasistencias">
                <?php foreach ($groupedAbsences as $course):
                    $collapseId = 'absence-course-' . (int) $course['curso_id'];
                ?>
                    <div class="card mb-2 border-0">
                        <div class="card-header bg-light" id="heading-<?= esc($collapseId) ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="btn btn-link p-0 text-left" type="button" data-toggle="collapse" data-target="#<?= esc($collapseId) ?>" aria-expanded="false" aria-controls="<?= esc($collapseId) ?>">
                                    <strong><?= esc($course['nombre_asignatura']) ?></strong>
                                    <div class="small text-muted">Grupo <?= esc($course['grupo']) ?></div>
                                </button>
                                <span class="badge badge-danger"><?= count($course['items']) ?> inasistencias</span>
                            </div>
                        </div>
                        <div id="<?= esc($collapseId) ?>" class="collapse" aria-labelledby="heading-<?= esc($collapseId) ?>" data-parent="#accordionInasistencias">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Justificada</th>
                                                <th>Observación</th>
                                                <th>Soporte</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($course['items'] as $absence): ?>
                                                <tr>
                                                    <td><?= esc($absence['fecha_falta'] ?? '') ?></td>
                                                    <td><?= ! empty($absence['justificada']) ? 'Sí' : 'No' ?></td>
                                                    <td><?= esc($absence['observacion'] ?? '') ?></td>
                                                    <td>
                                                        <?php if (! empty($absence['soporte_excusa_url'])): ?>
                                                            <a href="<?= base_url($absence['soporte_excusa_url']) ?>" target="_blank">Ver soporte</a>
                                                        <?php else: ?>
                                                            <span class="text-muted">Sin soporte</span>
                                                        <?php endif; ?>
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
<?= $this->endSection() ?>
