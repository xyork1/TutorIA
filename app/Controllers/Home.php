<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (! session()->get('is_logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $stats = $this->loadDashboardStats();
        $role = (string) session()->get('user_role');

        $data = [
            'role' => $role,
            'totalStudents' => $stats['totalStudents'],
            'activeStudents' => $stats['activeStudents'],
            'studentsPercent' => $stats['studentsPercent'],
            'totalTeachers' => $stats['totalTeachers'],
            'activeTeachers' => $stats['activeTeachers'],
            'teachersPercent' => $stats['teachersPercent'],
            'totalEmployees' => $stats['totalEmployees'],
            'activeEmployees' => $stats['activeEmployees'],
            'employeesPercent' => $stats['employeesPercent'],
            'academicAlerts' => $stats['academicAlerts'],
            'alertsPercent' => $stats['alertsPercent'],
            'reportsGenerated' => $stats['reportsGenerated'],
            'reportsPercent' => $stats['reportsPercent'],
            'dashboardTitle' => $this->dashboardTitleFor($role),
            'dashboardLead' => $this->dashboardLeadFor($role),
            'maestroId' => null,
        ];
        try {
            if ($role === 'Maestro') {
                $db = db_connect();
                $m = $db->table('usuarios u')
                    ->select('m.maestro_id')
                    ->join('maestros m', 'm.usuario_id = u.usuario_id', 'left')
                    ->where('u.email', session()->get('user_email'))
                    ->get()->getRowArray();
                $data['maestroId'] = $m['maestro_id'] ?? null;
            }
        } catch (\Throwable $e) {
            // ignore
        }

        return view('dashboard/index', $data);
    }

    private function loadDashboardStats(): array
    {
        try {
            $db = db_connect();

            $totalStudents = (int) $db->table('estudiantes')->countAllResults();
            $activeStudents = (int) $db->table('estudiantes')->where('estado_academico !=', 'Inactivo')->countAllResults();

            $totalTeachers = (int) $db->table('maestros')->countAllResults();
            $activeTeachers = (int) $db->table('maestros m')->join('usuarios u', 'u.usuario_id = m.usuario_id', 'left')->where('u.estado', 1)->countAllResults();

            $totalEmployees = (int) $db->table('personal_administrativo')->countAllResults();
            $activeEmployees = (int) $db->table('personal_administrativo p')->join('usuarios u', 'u.usuario_id = p.usuario_id', 'left')->where('u.estado', 1)->countAllResults();

            $academicAlerts = (int) $db->table('alertas_ia')->countAllResults();
            $reportsGenerated = (int) $db->table('perfil_evolutivo_ia')->countAllResults();
            // Courses: useful for employee panel
            $totalCourses = (int) $db->table('cursos')->countAllResults();
            $assignedCourses = (int) $db->table('cursos')->where('maestro_id IS NOT NULL')->countAllResults();

            return [
                'totalStudents' => $totalStudents,
                'activeStudents' => $activeStudents,
                'studentsPercent' => $this->percent($activeStudents, $totalStudents),
                'totalTeachers' => $totalTeachers,
                'activeTeachers' => $activeTeachers,
                'teachersPercent' => $this->percent($activeTeachers, $totalTeachers),
                'totalEmployees' => $totalEmployees,
                'activeEmployees' => $activeEmployees,
                'employeesPercent' => $this->percent($activeEmployees, $totalEmployees),
                'academicAlerts' => $academicAlerts,
                'alertsPercent' => $this->percent($academicAlerts, max($totalStudents, 1)),
                'reportsGenerated' => $reportsGenerated,
                'reportsPercent' => $this->percent($reportsGenerated, max($totalStudents, 1)),
                'totalCourses' => $totalCourses,
                'assignedCourses' => $assignedCourses,
                'coursesPercent' => $this->percent($assignedCourses, max($totalCourses, 1)),
            ];
        } catch (\Throwable) {
            return [
                'totalStudents' => 0,
                'activeStudents' => 0,
                'studentsPercent' => 0,
                'totalTeachers' => 0,
                'activeTeachers' => 0,
                'teachersPercent' => 0,
                'totalEmployees' => 0,
                'activeEmployees' => 0,
                'employeesPercent' => 0,
                'academicAlerts' => 0,
                'alertsPercent' => 0,
                'reportsGenerated' => 0,
                'reportsPercent' => 0,
            ];
        }
    }

    private function percent(int $part, int $total): int
    {
        if ($total <= 0) {
            return 0;
        }

        return (int) round(($part / $total) * 100);
    }

    private function dashboardTitleFor(string $role): string
    {
        return match ($role) {
            'Admin' => 'Panel de administración',
            'Empleado' => 'Panel operativo del empleado',
            'Maestro' => 'Panel del maestro',
            'Estudiante' => 'Panel del estudiante',
            default => 'Sistema Tutor IA',
        };
    }

    private function dashboardLeadFor(string $role): string
    {
        return match ($role) {
            'Admin' => 'Gestiona usuarios, permisos y módulos administrativos.',
            'Empleado' => 'Registra estudiantes y maestros, consulta información y prepara reportes académicos.',
            'Maestro' => 'Consulta tus grupos, reporta notas e inasistencias y revisa tu información.',
            'Estudiante' => 'Revisa tu información, notas, inasistencias, perfil IA e informes.',
            default => 'Panel académico con seguimiento, alertas y soporte para DataTables en los CRUD.',
        };
    }
}
