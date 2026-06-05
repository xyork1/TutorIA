<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 mb-0">Perfil evolutivo del estudiante</h1>
        <p class="mb-0 text-muted">Resumen y recomendaciones generadas por IA</p>
    </div>
    <div>
        <form action="<?= base_url('perfil_evolutivo/generate/' . $estudianteId) ?>" method="post">
            <?= csrf_field() ?>
            <button class="btn btn-primary">Generar / Actualizar perfil IA</button>
        </form>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">Resumen evolutivo</div>
            <div class="card-body">
                <?php if (! empty($perfil['resumen_evolutivo'])): ?>
                    <p><?= nl2br(esc($perfil['resumen_evolutivo'])) ?></p>
                <?php else: ?>
                    <p class="text-muted">Aún no se ha generado un perfil para este estudiante.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Historial de generaciones</div>
            <div class="card-body">
                <?php if (empty($history)): ?>
                    <div class="text-muted">Todavía no hay historial generado.</div>
                <?php else: ?>
                    <div class="accordion" id="perfilHistoryAccordion">
                        <?php foreach ($history as $index => $entry): ?>
                            <?php
                            $profileEntry = $entry['profile'] ?? [];
                            $summary = trim((string) ($profileEntry['resumen_evolutivo'] ?? ''));
                            $dateLabel = ! empty($entry['date']) ? date('d/m/Y H:i', strtotime($entry['date'])) : 'Sin fecha';
                            $collapseId = 'perfil-history-collapse-' . $index;
                            $headingId = 'perfil-history-heading-' . $index;
                            ?>
                            <div class="card mb-2">
                                <div class="card-header" id="<?= esc($headingId) ?>">
                                    <h2 class="mb-0">
                                        <button class="btn btn-link btn-block text-left d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#<?= esc($collapseId) ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="<?= esc($collapseId) ?>">
                                            <span><?= esc($dateLabel) ?></span>
                                            <span class="small text-muted"><?= esc($summary !== '' ? mb_substr($summary, 0, 80) : 'Ver detalles') ?></span>
                                        </button>
                                    </h2>
                                </div>
                                <div id="<?= esc($collapseId) ?>" class="collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="<?= esc($headingId) ?>" data-parent="#perfilHistoryAccordion">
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
