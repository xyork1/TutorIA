<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Panel Operativo del Estudiante</h6>
                <div>
                    <a href="<?= base_url('profile') ?>" class="btn btn-sm btn-primary">Mi perfil</a>
                    <?php $perfilId = (int) session()->get('perfil_id'); ?>
                    <?php if ($perfilId > 0): ?>
                        <a href="<?= base_url('perfil_evolutivo/' . $perfilId) ?>" class="btn btn-sm btn-info">Mi perfil IA</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Promedio acumulado</strong><p class="mb-0 text-gray-600">Consulta tu promedio del periodo actual y acumulado académico.</p></div></div>
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Asistencia</strong><p class="mb-0 text-gray-600">Porcentaje de asistencia actual por asignatura.</p></div></div>
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Avance de calificaciones</strong><p class="mb-0 text-gray-600">Visualiza el progreso de tus calificaciones en el periodo.</p></div></div>
                </div>
                <div class="mt-3 small text-muted">Integración con IA: perfil evolutivo, alertas predictivas y recomendaciones de recursos.</div>
            </div>
        </div>
    </div>
</div>
