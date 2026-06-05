<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Panel Operativo del Maestro</h6>
                <div>
                    <?php if (! empty($maestroId)): ?>
                        <a href="<?= base_url('maestros/' . $maestroId . '/cursos') ?>" class="btn btn-sm btn-primary">Mis cursos</a>
                        <a href="<?= base_url('maestros/' . $maestroId . '/notas') ?>" class="btn btn-sm btn-secondary">Registrar notas</a>
                    <?php else: ?>
                        <a href="<?= base_url('maestros') ?>" class="btn btn-sm btn-primary">Ver mis datos</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Cursos asignados</strong><p class="mb-0 text-gray-600">Accede a la lista de cursos y grupos asignados.</p></div></div>
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Alumnos por grupo</strong><p class="mb-0 text-gray-600">Número de estudiantes por grupo y estado de evaluación.</p></div></div>
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Notas pendientes</strong><p class="mb-0 text-gray-600">Resumen de calificaciones pendientes por evaluar.</p></div></div>
                </div>
                <div class="mt-3 small text-muted">Herramientas para registrar notas, inasistencias y revisar soportes de excusa.</div>
            </div>
        </div>
    </div>
</div>
