<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Panel Operativo del Empleado</h6>
                <div>
                    <a href="<?= base_url('estudiantes') ?>" class="btn btn-sm btn-primary">Registrar estudiantes</a>
                    <a href="<?= base_url('maestros') ?>" class="btn btn-sm btn-secondary">Gestionar maestros</a>
                    <a href="<?= base_url('cursos') ?>" class="btn btn-sm btn-info">Gestionar cursos</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Estudiantes</strong><p class="mb-0 text-gray-600"><?= $totalStudents ?> inscritos, <?= $activeStudents ?> activos (<?= $studentsPercent ?>%).</p></div></div>
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Maestros</strong><p class="mb-0 text-gray-600"><?= $totalTeachers ?> registrados, <?= $activeTeachers ?> activos (<?= $teachersPercent ?>%).</p></div></div>
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Cobertura</strong><p class="mb-0 text-gray-600">Cobertura funcional del proyecto al día. Revisa módulos y reportes IA.</p></div></div>
                </div>
                <div class="mt-3 small text-muted">Accesos rápidos para mantener la información académica sincronizada.</div>
            </div>
        </div>
    </div>
</div>
