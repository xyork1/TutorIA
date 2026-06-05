<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'LandingController::index');
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::authenticate');
$routes->post('logout', 'AuthController::logout');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('forgot-password', 'AuthController::sendPasswordReset');

$routes->get('reset-password', 'AuthController::resetPassword');
$routes->post('reset-password', 'AuthController::updatePassword');

$routes->get('dashboard', 'Home::index');

$routes->get('profile', 'ProfileController::index');
$routes->post('profile/update', 'ProfileController::update');

$routes->get('estudiantes', 'EstudiantesController::index');
$routes->get('estudiantes/nuevo', 'EstudiantesController::create');
$routes->post('estudiantes/guardar', 'EstudiantesController::store');
$routes->get('estudiantes/editar/(:num)', 'EstudiantesController::edit/$1');
$routes->post('estudiantes/actualizar/(:num)', 'EstudiantesController::update/$1');
$routes->post('estudiantes/eliminar/(:num)', 'EstudiantesController::delete/$1');

$routes->get('estudiantes/notas/(:num)', 'ReportsController::notes/$1');
$routes->get('estudiantes/inasistencias/(:num)', 'ReportsController::absences/$1');
$routes->get('estudiantes/reportes/(:num)', 'ReportsController::reports/$1');
$routes->get('estudiantes/reporte/(:num)', 'ReportsController::show/$1');
$routes->get('estudiantes/reporte-pdf/(:num)', 'ReportsController::pdf/$1');
$routes->get('estudiantes/reporte-pdf-descargar/(:num)', 'ReportsController::download/$1');
$routes->get('estudiantes/periodos-vinculados/(:num)', 'ReportsController::studentPeriods/$1');

// Rutas para Personal Administrativo (Empleados)
$routes->get('empleados', 'EmpleadosController::index');
$routes->get('empleados/nuevo', 'EmpleadosController::create');
$routes->post('empleados/guardar', 'EmpleadosController::store');
$routes->get('empleados/editar/(:num)', 'EmpleadosController::edit/$1');
$routes->post('empleados/actualizar/(:num)', 'EmpleadosController::update/$1');
$routes->post('empleados/eliminar/(:num)', 'EmpleadosController::delete/$1');

// Rutas para Maestros
$routes->get('maestros', 'MaestrosController::index');
$routes->get('maestros/nuevo', 'MaestrosController::create');
$routes->post('maestros/guardar', 'MaestrosController::store');
$routes->get('maestros/editar/(:num)', 'MaestrosController::edit/$1');
$routes->post('maestros/actualizar/(:num)', 'MaestrosController::update/$1');
$routes->post('maestros/eliminar/(:num)', 'MaestrosController::delete/$1');

// Rutas para Cursos (Empleado y Admin)
$routes->get('cursos', 'CursosController::index');
$routes->get('cursos/nuevo', 'CursosController::create');
$routes->post('cursos/guardar', 'CursosController::store');
$routes->get('cursos/editar/(:num)', 'CursosController::edit/$1');
$routes->post('cursos/actualizar/(:num)', 'CursosController::update/$1');
$routes->post('cursos/eliminar/(:num)', 'CursosController::delete/$1');
$routes->get('cursos/detalle/(:num)', 'CursosController::show/$1');
$routes->post('cursos/detalle/(:num)/agregar-estudiante', 'CursosController::addStudent/$1');
$routes->post('cursos/detalle/(:num)/agregar-nota', 'CursosController::addActivityNote/$1');
$routes->post('cursos/detalle/(:num)/actualizar-nota/(:num)', 'CursosController::updateActivityNote/$1/$2');
$routes->post('cursos/detalle/(:num)/eliminar-nota/(:num)', 'CursosController::deleteActivityNote/$1/$2');
$routes->post('cursos/detalle/(:num)/desvincular-estudiante', 'CursosController::removeStudent/$1');

// Maestros: ver cursos por periodo y descargar reportes
$routes->get('maestros/(:num)/cursos', 'MaestrosController::courses/$1');
$routes->get('maestros/(:num)/cursos-pdf', 'MaestrosController::coursesPdf/$1');
// download endpoints (generate and save PDF)
$routes->get('maestros/(:num)/cursos-descargar', 'MaestrosController::coursesDownload/$1');
// Ver inasistencias del maestro
$routes->get('maestros/(:num)/inasistencias', 'MaestrosController::absences/$1');
// Actualizar y eliminar inasistencias
$routes->post('asistencia/(:num)/actualizar', 'MaestrosController::updateAbsence/$1');
$routes->post('asistencia/(:num)/eliminar', 'MaestrosController::deleteAbsence/$1');
// Short routes for the logged-in maestro
$routes->get('maestro/cursos', 'MaestrosController::myCourses');
$routes->get('maestro/inasistencias', 'MaestrosController::myAbsences');

// Cursos: ver estudiantes de un curso y descargar listado
$routes->get('curso/(:num)/estudiantes', 'MaestrosController::courseStudents/$1');
$routes->get('curso/(:num)/estudiantes-pdf', 'MaestrosController::courseStudentsPdf/$1');
$routes->get('curso/(:num)/estudiantes-descargar', 'MaestrosController::courseStudentsDownload/$1');
// Registrar inasistencias por maestro
$routes->post('curso/(:num)/estudiante/(:num)/inasistencia', 'MaestrosController::addAbsence/$1/$2');

// Perfil evolutivo IA
$routes->get('perfil_evolutivo/(:num)', 'PerfilEvolutivoController::show/$1');
$routes->post('perfil_evolutivo/generate/(:num)', 'PerfilEvolutivoController::generate/$1');
