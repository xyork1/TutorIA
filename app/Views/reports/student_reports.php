<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$student = $student ?? [];
$profiles = $profiles ?? [];
$latestProfile = $latestProfile ?? null;
$history = $history ?? [];
$periods = $periods ?? [];
$selectedPeriod = (int) ($selectedPeriod ?? 0);
$periodLabel = $periodLabel ?? 'Todos los periodos';
$studentId = (int) ($student['estudiante_id'] ?? 0);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Mis informes</h3>
        <div class="text-muted">Estudiante: <?= esc($student['nombre'] . ' ' . $student['apellido']) ?></div>
    </div>
    <div class="btn-group">
        <a href="<?= base_url('estudiantes/notas/' . $studentId . ($selectedPeriod ? '?periodo_id=' . $selectedPeriod : '')) ?>" class="btn btn-outline-primary">Ver notas</a>
        <a href="<?= base_url('estudiantes/inasistencias/' . $studentId . ($selectedPeriod ? '?periodo_id=' . $selectedPeriod : '')) ?>" class="btn btn-outline-primary">Ver inasistencias</a>
        <a href="<?= base_url('estudiantes/reporte-pdf-descargar/' . $studentId . ($selectedPeriod ? '?periodo_id=' . $selectedPeriod : '')) ?>" class="btn btn-primary">Descargar PDF</a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="get" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <label for="periodo_id">Periodo académico</label>
                    <select name="periodo_id" id="periodo_id" class="form-control" onchange="this.form.submit()">
                        <option value="">Todos los periodos</option>
                        <?php foreach ($periods as $period): ?>
                            <option value="<?= esc($period['periodo_id']) ?>" <?= (int) $period['periodo_id'] === $selectedPeriod ? 'selected' : '' ?>><?= esc($period['nombre_periodo']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 text-md-right mt-3 mt-md-0">
                    <span class="text-muted">Aquí puedes revisar tu perfil evolutivo IA y descargar tu informe en PDF.</span>
                </div>
            </div>
        </form>

        <?php if (empty($latestProfile)): ?>
            <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center mb-0">
                <span>No hay registros de perfil IA.</span>
                <form action="<?= base_url('perfil_evolutivo/generate/' . $studentId) ?>" method="post" class="mt-2 mt-md-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-primary">Generar perfil IA</button>
                </form>
            </div>
        <?php else: ?>
            <div class="card mb-3 border-left-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div class="mb-3 mb-md-0">
                            <div class="text-muted small">Último análisis</div>
                            <h6 class="mb-1"><?= esc($latestProfile['fecha_analisis'] ?? $latestProfile['fecha'] ?? '') ?></h6>
                        </div>
                        <form action="<?= base_url('perfil_evolutivo/generate/' . $studentId) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Actualizar perfil IA</button>
                        </form>
                    </div>
                    <p class="mb-0 mt-3"><?= nl2br(esc($latestProfile['resumen_evolutivo'] ?? $latestProfile['resumen'] ?? $latestProfile['nota'] ?? 'Sin detalle')) ?></p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Historial de recomendaciones</div>
                <div class="card-body">
                    <?php if (empty($history)): ?>
                        <div class="text-muted">No hay historial de recomendaciones guardado.</div>
                    <?php else: ?>
                        <div class="accordion" id="recomendacionesHistoryAccordion">
                            <?php foreach ($history as $index => $entry): ?>
                                <?php
                                $profileEntry = $entry['profile'] ?? [];
                                $summary = trim((string) ($profileEntry['resumen_evolutivo'] ?? ''));
                                $dateLabel = ! empty($entry['date']) ? date('d/m/Y H:i', strtotime($entry['date'])) : 'Sin fecha';
                                $collapseId = 'history-collapse-' . $index;
                                $headingId = 'history-heading-' . $index;
                                ?>
                                <div class="card mb-2">
                                    <div class="card-header" id="<?= esc($headingId) ?>">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link btn-block text-left d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#<?= esc($collapseId) ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="<?= esc($collapseId) ?>">
                                                <span><?= esc(($student['nombre'] ?? 'Estudiante') . ' ' . ($student['apellido'] ?? '')) ?> - <?= esc($dateLabel) ?></span>
                                                <span class="small text-muted"><?= esc($summary !== '' ? mb_substr($summary, 0, 80) : 'Ver detalles') ?></span>
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="<?= esc($collapseId) ?>" class="collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="<?= esc($headingId) ?>" data-parent="#recomendacionesHistoryAccordion">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <div class="text-muted small mb-1">Resumen</div>
                                                <div><?= nl2br(esc($profileEntry['resumen_evolutivo'] ?? 'Sin resumen registrado')) ?></div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <div class="border rounded p-3 h-100">
                                                        <div class="font-weight-bold mb-2">Puntos fuertes</div>
                                                        <?php if (! empty($profileEntry['puntos_fuertes'])): ?>
                                                            <ul class="mb-0">
                                                                <?php foreach (preg_split('/\r?\n/', (string) $profileEntry['puntos_fuertes']) as $line): ?>
                                                                    <?php $line = trim($line); if ($line === '') continue; ?>
                                                                    <li><?= esc($line) ?></li>
                                                                <?php endforeach; ?>
                                                            </ul>
                                                        <?php else: ?>
                                                            <div class="text-muted">Sin datos.</div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <div class="border rounded p-3 h-100">
                                                        <div class="font-weight-bold mb-2">Puntos débiles</div>
                                                        <?php if (! empty($profileEntry['puntos_debiles'])): ?>
                                                            <ul class="mb-0">
                                                                <?php foreach (preg_split('/\r?\n/', (string) $profileEntry['puntos_debiles']) as $line): ?>
                                                                    <?php $line = trim($line); if ($line === '') continue; ?>
                                                                    <li><?= esc($line) ?></li>
                                                                <?php endforeach; ?>
                                                            </ul>
                                                        <?php else: ?>
                                                            <div class="text-muted">Sin datos.</div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="border rounded p-3">
                                                <div class="font-weight-bold mb-3">Recomendaciones</div>
                                                <?php if (empty($entry['recommendations'])): ?>
                                                    <div class="text-muted">No hay recomendaciones para esta generación.</div>
                                                <?php else: ?>
                                                    <div class="list-group">
                                                        <?php foreach ($entry['recommendations'] as $recommendation): ?>
                                                            <div class="list-group-item">
                                                                <div class="font-weight-bold mb-2"><?= esc($recommendation['tema'] ?? 'Recomendación') ?></div>
                                                                <div class="row">
                                                                    <div class="col-md-6 mb-2 mb-md-0">
                                                                        <div class="small text-muted mb-1">Video</div>
                                                                        <?php if (! empty($recommendation['video_url'])): ?>
                                                                            <a href="<?= esc($recommendation['video_url']) ?>" target="_blank" rel="noopener noreferrer">Abrir video</a>
                                                                        <?php else: ?>
                                                                            <div class="text-muted">Sin enlace disponible.</div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="small text-muted mb-1">Lectura</div>
                                                                        <?php if (! empty($recommendation['reading_url'])): ?>
                                                                            <a href="<?= esc($recommendation['reading_url']) ?>" target="_blank" rel="noopener noreferrer">Abrir lectura</a>
                                                                        <?php else: ?>
                                                                            <div class="text-muted">Sin enlace disponible.</div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">Acciones</div>
            <div class="card-body">
                <a href="<?= base_url('estudiantes') ?>" class="btn btn-outline-secondary btn-block mb-2">Volver a estudiantes</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
