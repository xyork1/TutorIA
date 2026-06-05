<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Panel Operativo del Administrador</h6>
                <div>
                    <a href="<?= base_url('empleados') ?>" class="btn btn-sm btn-primary">Gestionar usuarios</a>
                    <a href="<?= base_url('roles') ?>" class="btn btn-sm btn-secondary">Gestionar roles</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Total usuarios</strong><p class="mb-0 text-gray-600"><?= ($totalStudents + $totalTeachers + $totalEmployees) ?> usuarios registrados en el sistema.</p></div></div>
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Estado servidores</strong><p class="mb-0 text-gray-600">Monitoreo básico activo. Revisa los logs y la cola de tareas.</p></div></div>
                    <div class="col-md-4 mb-3"><div class="border rounded p-3 h-100"><strong>Seguridad</strong><p class="mb-0 text-gray-600">Accede a los logs de seguridad y revisa alertas críticas.</p></div></div>
                </div>
                <div class="mt-3 small text-muted">Enfocado en garantizar disponibilidad, integraciones y controles de acceso.</div>
            </div>
        </div>
    </div>
</div>
