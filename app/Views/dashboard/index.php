<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$totalStudents = (int) ($totalStudents ?? 0);
$activeStudents = (int) ($activeStudents ?? 0);
$studentsPercent = (int) ($studentsPercent ?? 0);
$totalTeachers = (int) ($totalTeachers ?? 0);
$activeTeachers = (int) ($activeTeachers ?? 0);
$teachersPercent = (int) ($teachersPercent ?? 0);
$totalEmployees = (int) ($totalEmployees ?? 0);
$activeEmployees = (int) ($activeEmployees ?? 0);
$employeesPercent = (int) ($employeesPercent ?? 0);
$academicAlerts = (int) ($academicAlerts ?? 0);
$alertsPercent = (int) ($alertsPercent ?? 0);
$reportsGenerated = (int) ($reportsGenerated ?? 0);
$reportsPercent = (int) ($reportsPercent ?? 0);
$totalCourses = (int) ($totalCourses ?? 0);
$assignedCourses = (int) ($assignedCourses ?? 0);
$coursesPercent = (int) ($coursesPercent ?? 0);
$dashboardTitle = $dashboardTitle ?? 'Sistema Tutor IA';
$dashboardLead = $dashboardLead ?? 'Panel académico con seguimiento, alertas y soporte para tabla en los CRUD.';
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($dashboardTitle) ?></h1>
        <p class="mb-0 text-gray-600"><?= esc($dashboardLead) ?></p>
    </div>
    <?php $role = $role ?? session()->get('user_role'); ?>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Estudiantes</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalStudents ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-user-graduate fa-2x text-gray-300"></i></div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between small text-gray-600 mb-1"><span>Activos</span><span><?= $activeStudents ?> (<?= $studentsPercent ?>%)</span></div>
                    <div class="progress progress-sm mr-2"><div class="progress-bar bg-primary" role="progressbar" style="width: <?= $studentsPercent ?>%"></div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Maestros</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalTeachers ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i></div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between small text-gray-600 mb-1"><span>Activos</span><span><?= $activeTeachers ?> (<?= $teachersPercent ?>%)</span></div>
                    <div class="progress progress-sm mr-2"><div class="progress-bar bg-success" role="progressbar" style="width: <?= $teachersPercent ?>%"></div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Cursos</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalCourses ?? 0 ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-book fa-2x text-gray-300"></i></div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between small text-gray-600 mb-1"><span>Asignados a docentes</span><span><?= ($assignedCourses ?? 0) ?> (<?= ($coursesPercent ?? 0) ?>%)</span></div>
                    <div class="progress progress-sm mr-2"><div class="progress-bar bg-warning" role="progressbar" style="width: <?= min($coursesPercent ?? 0, 100) ?>%"></div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Informes IA</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $reportsGenerated ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-file-pdf fa-2x text-gray-300"></i></div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between small text-gray-600 mb-1"><span>Promedio por estudiante</span><span><?php $avg = $totalStudents ? round($reportsGenerated / max($totalStudents,1), 2) : 0; echo $avg; ?></span></div>
                    <div class="progress progress-sm mr-2"><div class="progress-bar bg-info" role="progressbar" style="width: <?= min(($reportsPercent ?? 0), 100) ?>%"></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php // Load role-specific operational panel partials (keeps page modular and safe)
    $panelView = 'dashboard/panels/empleado';
    if ($role === 'Admin') {
        $panelView = 'dashboard/panels/admin';
    } elseif ($role === 'Maestro') {
        $panelView = 'dashboard/panels/maestro';
    } elseif ($role === 'Estudiante') {
        $panelView = 'dashboard/panels/estudiante';
    }
    echo view($panelView, get_defined_vars());
?>

<style>
    .admin-action-btn {
        min-width: 220px;
        margin-bottom: .5rem;
    }
</style>
<?= $this->endSection() ?>