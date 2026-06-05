<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistema Tutor IA">
    <meta name="author" content="Tutor IA">
    <title><?= esc($title ?? 'Sistema Tutor IA') ?></title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/sb-admin-2/img/logo.png') ?>">
    <link href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
</head>
<body id="page-top">
<div id="wrapper">
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('/') ?>">
            <div class="sidebar-brand-icon rotate-n-15">
                <img src="<?= base_url('assets/sb-admin-2/img/logo.png') ?>" alt="Tutor IA" style="width: 2rem; height: 2rem; object-fit: contain;">
            </div>
            <div class="sidebar-brand-text mx-3">Tutor IA</div>
        </a>
        <hr class="sidebar-divider my-0">
        <li class="nav-item <?= url_is('/') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <hr class="sidebar-divider">
        <?php $role = (string) session()->get('user_role'); ?>
        <?php $studentId = (int) session()->get('perfil_id'); ?>
        <?php if ($role === 'Estudiante' && $studentId <= 0): ?>
            <?php
            try {
                $db = db_connect();
                $studentRow = $db->table('usuarios u')
                    ->select('e.estudiante_id')
                    ->join('estudiantes e', 'e.usuario_id = u.usuario_id', 'left')
                    ->where('u.email', session()->get('user_email'))
                    ->get()
                    ->getRowArray();
                $studentId = (int) ($studentRow['estudiante_id'] ?? 0);
            } catch (\Throwable) {
                $studentId = 0;
            }
            ?>
        <?php endif; ?>

        <?php if (in_array($role, ['Admin', 'Empleado'], true)): ?>
            <li class="nav-item <?= url_is('estudiantes*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('estudiantes') ?>">
                    <i class="fas fa-fw fa-user-graduate"></i>
                    <span>Estudiantes</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if ($role === 'Estudiante' && $studentId > 0): ?>
            <li class="nav-item <?= url_is('profile*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('profile') ?>">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Mi perfil</span>
                </a>
            </li>
            <li class="nav-item <?= url_is('estudiantes/notas*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('estudiantes/notas/' . $studentId) ?>">
                    <i class="fas fa-fw fa-clipboard-list"></i>
                    <span>Mis notas</span>
                </a>
            </li>
            <li class="nav-item <?= url_is('estudiantes/inasistencias*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('estudiantes/inasistencias/' . $studentId) ?>">
                    <i class="fas fa-fw fa-user-times"></i>
                    <span>Mis inasistencias</span>
                </a>
            </li>
            <li class="nav-item <?= url_is('estudiantes/reportes*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('estudiantes/reportes/' . $studentId) ?>">
                    <i class="fas fa-fw fa-brain"></i>
                    <span>Perfil evolutivo IA</span>
                </a>
            </li>
        <?php endif; ?>
        
        <?php if (in_array(session()->get('user_role'), ['Admin', 'Empleado'], true)): ?>
            <li class="nav-item <?= url_is('maestros*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('maestros') ?>">
                    <i class="fas fa-fw fa-chalkboard-teacher"></i>
                    <span>Maestros</span>
                </a>
            </li>
        <?php endif; ?>
        <?php if (session()->get('user_role') === 'Empleado'): ?>
            <li class="nav-item <?= url_is('cursos*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('cursos') ?>">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Cursos</span>
                </a>
            </li>
        <?php endif; ?>
            <?php if (in_array(strtolower((string) session()->get('user_role')), ['maestro'], true)): ?>
            <li class="nav-item <?= url_is('maestro/cursos*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('maestro/cursos') ?>">
                    <i class="fas fa-fw fa-book-open"></i>
                    <span>Mis cursos</span>
                </a>
            </li>
            <li class="nav-item <?= url_is('maestro/inasistencias*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('maestro/inasistencias') ?>">
                    <i class="fas fa-fw fa-user-times"></i>
                    <span>Inasistencias</span>
                </a>
            </li>
        <?php endif; ?>
        <?php if (session()->get('user_role') === 'Admin'): ?>
            <li class="nav-item <?= url_is('empleados*') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('empleados') ?>">
                    <i class="fas fa-fw fa-users-cog"></i>
                    <span>Empleados</span>
                </a>
            </li>
        <?php endif; ?>
        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
                <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Buscar...">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button"><i class="fas fa-search fa-sm"></i></button>
                        </div>
                    </div>
                </form>
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= esc(session()->get('user_display_name') ?? 'Usuario') ?></span>
                            <?php $userPhoto = session()->get('user_photo') ?? null; ?>
                            <img class="img-profile rounded-circle" src="<?= esc($userPhoto ? base_url($userPhoto) : base_url('assets/sb-admin-2/img/undraw_profile.svg')) ?>">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <div class="dropdown-item text-gray-600 small">Nombre: <?= esc(session()->get('user_display_name') ?? 'Usuario') ?></div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= base_url('profile') ?>">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Mi perfil
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="<?= base_url('logout') ?>" method="post" class="px-3 py-1">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm btn-block">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-1"></i>
                                    Cerrar sesión
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/sb-admin-2/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/js/sb-admin-2.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>