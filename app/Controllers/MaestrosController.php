<?php

namespace App\Controllers;

use App\Libraries\PdfGenerator;
use RuntimeException;
use Throwable;

class MaestrosController extends BaseController
{
    public function index()
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        return view('maestros/index', [
            'teachers' => $this->fetchTeachers(),
        ]);
    }

    public function create()
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $db = db_connect();
        $courses = [];
        try {
            $courses = $db->table('cursos')->select('curso_id, grupo')->orderBy('curso_id')->get()->getResultArray();
        } catch (\Throwable $e) {
        }

        return view('maestros/form', [
            'teacher' => $this->emptyTeacher(),
            'formAction' => base_url('maestros/guardar'),
            'pageTitle' => 'Nuevo maestro',
            'buttonLabel' => 'Guardar maestro',
            'isEdit' => false,
            'courses' => $courses,
        ]);
    }

    public function store()
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        if (! $this->validate($this->teacherRules(true))) {
            return redirect()->back()->withInput();
        }

        try {
            $db = db_connect();
            $db->transStart();

            $userId = $this->insertUser($db, [
                'email' => $this->request->getPost('email'),
                'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
                'rol_id' => $this->getRoleId('Maestro'),
                'estado' => 1,
            ]);

            $db->table('maestros')->insert([
                'usuario_id' => $userId,
                'documento_identidad' => $this->request->getPost('documento_identidad'),
                'nombre' => $this->request->getPost('nombre'),
                'apellido' => $this->request->getPost('apellido'),
                'especialidad' => $this->request->getPost('especialidad'),
            ]);

            $maestroId = (int) $db->insertID();

            $cursoIds = $this->request->getPost('curso_ids') ?? [];
            if (is_array($cursoIds) && count($cursoIds) > 0) {
                // assign selected courses to this teacher
                $db->table('cursos')->whereIn('curso_id', array_map('intval', $cursoIds))->update(['maestro_id' => $maestroId]);
            }

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo guardar el maestro.');
            }

            return redirect()->to(base_url('maestros'))->with('success', 'Maestro creado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->back()->withInput()->with('error', $throwable->getMessage());
        }
    }

    public function edit(int $id)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $teacher = $this->findTeacher($id);

        if ($teacher === null) {
            return redirect()->to(base_url('maestros'))->with('error', 'No se encontró el maestro.');
        }

        $db = db_connect();
        $courses = [];
        try {
            $courses = $db->table('cursos')->select('curso_id, grupo, maestro_id')->orderBy('curso_id')->get()->getResultArray();
            $assigned = $db->table('cursos')->select('curso_id')->where('maestro_id', $id)->get()->getResultArray();
            $assignedIds = array_map(fn($r) => (int) $r['curso_id'], $assigned);
            $teacher['assigned_course_ids'] = $assignedIds;
        } catch (\Throwable $e) {
            $teacher['assigned_course_ids'] = [];
        }

        return view('maestros/form', [
            'teacher' => $teacher,
            'formAction' => base_url('maestros/actualizar/' . $id),
            'pageTitle' => 'Editar maestro',
            'buttonLabel' => 'Actualizar maestro',
            'isEdit' => true,
            'courses' => $courses,
        ]);
    }

    public function update(int $id)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        if (! $this->validate($this->teacherRules(false))) {
            return redirect()->back()->withInput();
        }

        try {
            $db = db_connect();
            $teacher = $this->findTeacher($id);

            if ($teacher === null) {
                return redirect()->to(base_url('maestros'))->with('error', 'No se encontró el maestro.');
            }

            $db->transStart();

            $userData = [
                'email' => $this->request->getPost('email'),
            ];

            if ((string) $this->request->getPost('password') !== '') {
                $userData['password_hash'] = password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT);
            }

            $db->table('usuarios')
                ->where('usuario_id', (int) $teacher['usuario_id'])
                ->update($userData);

            $db->table('maestros')
                ->where('maestro_id', $id)
                ->update([
                    'documento_identidad' => $this->request->getPost('documento_identidad'),
                    'nombre' => $this->request->getPost('nombre'),
                    'apellido' => $this->request->getPost('apellido'),
                    'especialidad' => $this->request->getPost('especialidad'),
                ]);

            $cursoIds = $this->request->getPost('curso_ids') ?? [];
            // clear assignments not selected
            $db->table('cursos')->where('maestro_id', $id)->whereNotIn('curso_id', is_array($cursoIds) ? array_map('intval', $cursoIds) : [0])->update(['maestro_id' => null]);
            if (is_array($cursoIds) && count($cursoIds) > 0) {
                $db->table('cursos')->whereIn('curso_id', array_map('intval', $cursoIds))->update(['maestro_id' => $id]);
            }

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo actualizar el maestro.');
            }

            return redirect()->to(base_url('maestros'))->with('success', 'Maestro actualizado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->back()->withInput()->with('error', $throwable->getMessage());
        }
    }

    public function delete(int $id)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        try {
            $db = db_connect();
            $teacher = $this->findTeacher($id);

            if ($teacher === null) {
                return redirect()->to(base_url('maestros'))->with('error', 'No se encontró el maestro.');
            }

            $db->transStart();

            $db->table('usuarios')
                ->where('usuario_id', (int) $teacher['usuario_id'])
                ->update(['estado' => 0]);

            $db->transComplete();

            if (! $db->transStatus()) {
                throw new RuntimeException('No se pudo inactivar el maestro.');
            }

            return redirect()->to(base_url('maestros'))->with('success', 'Maestro inactivado correctamente.');
        } catch (Throwable $throwable) {
            return redirect()->to(base_url('maestros'))->with('error', $throwable->getMessage());
        }
    }

    private function teacherRules(bool $isCreate): array
    {
        $rules = [
            'email' => 'required|valid_email',
            'documento_identidad' => 'required|min_length[4]|max_length[20]',
            'nombre' => 'required|min_length[2]|max_length[100]',
            'apellido' => 'required|min_length[2]|max_length[100]',
            'especialidad' => 'permit_empty|max_length[150]',
        ];

        $rules['password'] = $isCreate ? 'required|min_length[8]' : 'permit_empty|min_length[8]';

        return $rules;
    }

    private function fetchTeachers(): array
    {
        try {
            $db = db_connect();

            return $db->table('maestros m')
                ->select('m.maestro_id, m.documento_identidad, m.nombre, m.apellido, m.especialidad, u.email, u.estado as usuario_estado')
                ->join('usuarios u', 'u.usuario_id = m.usuario_id', 'left')
                ->orderBy('m.maestro_id', 'DESC')
                ->get()
                ->getResultArray();
        } catch (Throwable) {
            return [];
        }
    }

    private function findTeacher(int $id): ?array
    {
        try {
            $db = db_connect();

            $teacher = $db->table('maestros m')
                ->select('m.*, u.email, u.usuario_id, u.estado as usuario_estado')
                ->join('usuarios u', 'u.usuario_id = m.usuario_id', 'left')
                ->where('m.maestro_id', $id)
                ->get()
                ->getRowArray();

            return $teacher ?: null;
        } catch (Throwable) {
            return null;
        }
    }

    private function emptyTeacher(): array
    {
        return [
            'email' => '',
            'documento_identidad' => '',
            'nombre' => '',
            'apellido' => '',
            'especialidad' => '',
        ];
    }

    private function getRoleId(string $roleName): int
    {
        try {
            $db = db_connect();
            $role = $db->table('roles')->select('rol_id')->where('nombre_rol', $roleName)->get()->getRowArray();

            return (int) ($role['rol_id'] ?? 2);
        } catch (Throwable) {
            return 2;
        }
    }

    public function courses(int $maestroId)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado', 'Maestro'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $teacher = $this->findTeacher($maestroId);
        if ($teacher === null) {
            return redirect()->to(base_url('maestros'))->with('error', 'Maestro no encontrado.');
        }

        $db = db_connect();
        $periodId = (int) $this->request->getGet('periodo_id');

        // Fetch courses for this teacher, optionally filtered by period
        $builder = $db->table('cursos c')
            ->select('c.curso_id, c.grupo, c.periodo_id, a.nombre_asignatura, p.nombre_periodo')
            ->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left')
            ->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left')
            ->where('c.maestro_id', $maestroId);

        if ($periodId > 0) {
            $builder->where('c.periodo_id', $periodId);
        }

        $courses = $builder->orderBy('p.periodo_id', 'DESC')->orderBy('a.nombre_asignatura')->get()->getResultArray();

        // Periods where teacher has courses
        $periods = $db->table('periodos_academicos p')
            ->select('p.periodo_id, p.nombre_periodo')
            ->join('cursos c', 'c.periodo_id = p.periodo_id', 'inner')
            ->where('c.maestro_id', $maestroId)
            ->groupBy('p.periodo_id')
            ->orderBy('p.periodo_id', 'DESC')
            ->get()->getResultArray();

        return view('maestros/courses', [
            'teacher' => $teacher,
            'courses' => $courses,
            'periods' => $periods,
            'selectedPeriod' => $periodId,
        ]);
    }

    public function coursesPdf(int $maestroId)
    {
        $periodId = (int) $this->request->getGet('periodo_id');
        $db = db_connect();
        $teacher = $this->findTeacher($maestroId);
        if ($teacher === null) {
            return redirect()->to(base_url('maestros'))->with('error', 'Maestro no encontrado.');
        }

        $builder = $db->table('cursos c')
            ->select('c.curso_id, c.grupo, c.periodo_id, a.nombre_asignatura, p.nombre_periodo')
            ->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left')
            ->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left')
            ->where('c.maestro_id', $maestroId);

        if ($periodId > 0) $builder->where('c.periodo_id', $periodId);

        $courses = $builder->orderBy('p.periodo_id', 'DESC')->orderBy('a.nombre_asignatura')->get()->getResultArray();

        $lines = [];
        $lines[] = 'Reporte de cursos - Maestro: ' . trim(($teacher['nombre'] ?? '') . ' ' . ($teacher['apellido'] ?? ''));
        $lines[] = '';
        if (empty($courses)) {
            $lines[] = 'No hay cursos para el periodo seleccionado.';
        } else {
            foreach ($courses as $c) {
                $lines[] = 'Curso: ' . ($c['nombre_asignatura'] ?? 'Sin nombre') . ' | Grupo ' . ($c['grupo'] ?? '') . ' | Periodo ' . ($c['nombre_periodo'] ?? '');
            }
        }

        $pdf = (new PdfGenerator())->renderLines('Cursos del maestro', $lines);
        $reportsDir = WRITEPATH . 'reports/'; if (! is_dir($reportsDir)) mkdir($reportsDir, 0755, true);
        $filename = 'cursos_maestro_' . $maestroId . '_' . date('Ymd_His') . '.pdf';
        file_put_contents($reportsDir . $filename, $pdf);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Content-Transfer-Encoding', 'binary')
            ->setHeader('Pragma', 'public')
            ->setHeader('Expires', '0')
            ->setBody($pdf);
    }

    public function courseStudents(int $cursoId)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado', 'Maestro'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $db = db_connect();
        $course = $db->table('cursos c')->select('c.curso_id, c.grupo, a.nombre_asignatura, p.nombre_periodo')
            ->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left')
            ->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left')
            ->where('c.curso_id', $cursoId)
            ->get()->getRowArray();

        if (! $course) return redirect()->back()->with('error', 'Curso no encontrado.');

        $students = $db->table('detalle_curso dc')
            ->select('e.estudiante_id, e.codigo_estudiantil, e.nombre, e.apellido, ROUND(AVG(dc.valor_nota), 2) as promedio_final', false)
            ->join('estudiantes e', 'e.estudiante_id = dc.estudiante_id', 'left')
            ->where('dc.curso_id', $cursoId)
            ->groupBy('e.estudiante_id, e.codigo_estudiantil, e.nombre, e.apellido')
            ->get()->getResultArray();

        // Attach absences for each student in this course
        foreach ($students as &$s) {
            try {
                $s['absences'] = $db->table('asistencia_detail ad')
                    ->select('ad.asistencia_detalle_id, ad.fecha_falta, ad.justificada, ad.observacion, ad.soporte_excusa_url')
                    ->where('ad.curso_id', $cursoId)
                    ->where('ad.estudiante_id', $s['estudiante_id'])
                    ->orderBy('ad.fecha_falta', 'DESC')
                    ->get()->getResultArray();
            } catch (\Throwable $e) {
                $s['absences'] = [];
            }
        }

        return view('maestros/course_students', [
            'course' => $course,
            'students' => $students,
        ]);
    }

    public function addAbsence(int $cursoId, int $estudianteId)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado', 'Maestro'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $rules = [
            'fecha_falta' => 'required|valid_date[Y-m-d]',
            'observacion' => 'permit_empty|max_length[500]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Revisa los datos del formulario.');
        }

        try {
            $db = db_connect();

            // If current user is Maestro, ensure they own the course
            $role = (string) session()->get('user_role');
            if ($role === 'Maestro') {
                $email = session()->get('user_email');
                $m = $db->table('maestros m')->select('m.maestro_id')->join('usuarios u','u.usuario_id = m.usuario_id','left')->where('u.email', $email)->get()->getRowArray();
                $myMaestroId = $m['maestro_id'] ?? null;
                $course = $db->table('cursos')->select('curso_id, maestro_id')->where('curso_id', $cursoId)->get()->getRowArray();
                if (! $course || (int) ($course['maestro_id'] ?? 0) !== (int) $myMaestroId) {
                    return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
                }
            }

            $filePath = null;
            $file = $this->request->getFile('soporte_excusa');
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                $targetDir = FCPATH . 'uploads/absences/';
                if (! is_dir($targetDir)) mkdir($targetDir, 0755, true);
                $newName = $file->getRandomName();
                $file->move($targetDir, $newName);
                $filePath = 'uploads/absences/' . $newName;
            }

            $db->table('asistencia_detail')->insert([
                'estudiante_id' => $estudianteId,
                'curso_id' => $cursoId,
                'fecha_falta' => $this->request->getPost('fecha_falta'),
                'justificada' => $this->request->getPost('justificada') ? 1 : 0,
                'observacion' => $this->request->getPost('observacion') ?: null,
                'soporte_excusa_url' => $filePath,
            ]);

            return redirect()->to(base_url('curso/' . $cursoId . '/estudiantes'))->with('success', 'Inasistencia registrada correctamente.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function updateAbsence(int $asistenciaId)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado', 'Maestro'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $rules = [
            'fecha_falta' => 'required|valid_date[Y-m-d]',
            'observacion' => 'permit_empty|max_length[500]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Revisa los datos del formulario.');
        }

        try {
            $db = db_connect();
            $existing = $db->table('asistencia_detail')->where('asistencia_detalle_id', $asistenciaId)->get()->getRowArray();
            if (! $existing) {
                return redirect()->back()->with('error', 'Registro no encontrado.');
            }

            // Ownership check: if Maestro, ensure the absence belongs to a course they teach
            $role = (string) session()->get('user_role');
            if ($role === 'Maestro') {
                $email = session()->get('user_email');
                $m = $db->table('maestros m')->select('m.maestro_id')->join('usuarios u','u.usuario_id = m.usuario_id','left')->where('u.email', $email)->get()->getRowArray();
                $myMaestroId = $m['maestro_id'] ?? null;
                $course = $db->table('cursos')->select('curso_id, maestro_id')->where('curso_id', $existing['curso_id'])->get()->getRowArray();
                if (! $course || (int) ($course['maestro_id'] ?? 0) !== (int) $myMaestroId) {
                    return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
                }
            }

            $filePath = $existing['soporte_excusa_url'] ?? null;
            $file = $this->request->getFile('soporte_excusa');
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                $targetDir = FCPATH . 'uploads/absences/';
                if (! is_dir($targetDir)) mkdir($targetDir, 0755, true);
                // remove old
                if (! empty($filePath) && is_file(FCPATH . $filePath)) {@unlink(FCPATH . $filePath);} 
                $newName = $file->getRandomName();
                $file->move($targetDir, $newName);
                $filePath = 'uploads/absences/' . $newName;
            }

            $db->table('asistencia_detail')->where('asistencia_detalle_id', $asistenciaId)->update([
                'fecha_falta' => $this->request->getPost('fecha_falta'),
                'justificada' => $this->request->getPost('justificada') ? 1 : 0,
                'observacion' => $this->request->getPost('observacion') ?: null,
                'soporte_excusa_url' => $filePath,
            ]);

            return redirect()->to(base_url('curso/' . $existing['curso_id'] . '/estudiantes'))->with('success', 'Inasistencia actualizada.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function deleteAbsence(int $asistenciaId)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado', 'Maestro'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        try {
            $db = db_connect();
            $existing = $db->table('asistencia_detail')->where('asistencia_detalle_id', $asistenciaId)->get()->getRowArray();
            if (! $existing) {
                return redirect()->back()->with('error', 'Registro no encontrado.');
            }

            // Ownership check: if Maestro, ensure the absence belongs to a course they teach
            $role = (string) session()->get('user_role');
            if ($role === 'Maestro') {
                $email = session()->get('user_email');
                $m = $db->table('maestros m')->select('m.maestro_id')->join('usuarios u','u.usuario_id = m.usuario_id','left')->where('u.email', $email)->get()->getRowArray();
                $myMaestroId = $m['maestro_id'] ?? null;
                $course = $db->table('cursos')->select('curso_id, maestro_id')->where('curso_id', $existing['curso_id'])->get()->getRowArray();
                if (! $course || (int) ($course['maestro_id'] ?? 0) !== (int) $myMaestroId) {
                    return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
                }
            }

            if (! empty($existing['soporte_excusa_url']) && is_file(FCPATH . $existing['soporte_excusa_url'])) {
                @unlink(FCPATH . $existing['soporte_excusa_url']);
            }

            $db->table('asistencia_detail')->where('asistencia_detalle_id', $asistenciaId)->delete();

            return redirect()->to(base_url('curso/' . $existing['curso_id'] . '/estudiantes'))->with('success', 'Inasistencia eliminada.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function absences(int $maestroId)
    {
        if (! in_array((string) session()->get('user_role'), ['Admin', 'Empleado', 'Maestro'], true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $db = db_connect();
        $periodId = (int) $this->request->getGet('periodo_id');

        // list absences for courses taught by this teacher
        $builder = $db->table('asistencia_detail ad')
            ->select('ad.*, e.nombre as estudiante_nombre, e.apellido as estudiante_apellido, c.curso_id, c.grupo, a.nombre_asignatura, c.periodo_id')
            ->join('cursos c', 'c.curso_id = ad.curso_id', 'left')
            ->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left')
            ->join('estudiantes e', 'e.estudiante_id = ad.estudiante_id', 'left')
            ->where('c.maestro_id', $maestroId);

        if ($periodId > 0) $builder->where('c.periodo_id', $periodId);

        $absences = $builder->orderBy('ad.fecha_falta','DESC')->get()->getResultArray();

        $periods = $db->table('periodos_academicos p')->select('p.periodo_id,p.nombre_periodo')->join('cursos c','c.periodo_id=p.periodo_id','inner')->where('c.maestro_id',$maestroId)->groupBy('p.periodo_id')->orderBy('p.periodo_id','DESC')->get()->getResultArray();

        return view('maestros/absences', [
            'absences' => $absences,
            'periods' => $periods,
            'selectedPeriod' => $periodId,
            'maestroId' => $maestroId,
        ]);
    }

    public function myCourses()
    {
        $email = session()->get('user_email');
        if (! $email) return redirect()->to(base_url('dashboard'))->with('error', 'No autenticado.');

        try {
            $db = db_connect();
            $m = $db->table('maestros m')->select('m.maestro_id')->join('usuarios u','u.usuario_id = m.usuario_id','left')->where('u.email', $email)->get()->getRowArray();
            if (! $m) return redirect()->to(base_url('dashboard'))->with('error', 'No se encontró el perfil de maestro.');
            return redirect()->to(base_url('maestros/' . $m['maestro_id'] . '/cursos'));
        } catch (\Throwable $e) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Error interno.');
        }
    }

    public function myAbsences()
    {
        $email = session()->get('user_email');
        if (! $email) return redirect()->to(base_url('dashboard'))->with('error', 'No autenticado.');

        try {
            $db = db_connect();
            $m = $db->table('maestros m')->select('m.maestro_id')->join('usuarios u','u.usuario_id = m.usuario_id','left')->where('u.email', $email)->get()->getRowArray();
            if (! $m) return redirect()->to(base_url('dashboard'))->with('error', 'No se encontró el perfil de maestro.');
            return redirect()->to(base_url('maestros/' . $m['maestro_id'] . '/inasistencias'));
        } catch (\Throwable $e) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Error interno.');
        }
    }

    public function courseStudentsPdf(int $cursoId)
    {
        $db = db_connect();
        $course = $db->table('cursos c')->select('c.curso_id, c.grupo, a.nombre_asignatura, p.nombre_periodo')
            ->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left')
            ->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left')
            ->where('c.curso_id', $cursoId)
            ->get()->getRowArray();

        if (! $course) return redirect()->back()->with('error', 'Curso no encontrado.');

        $students = $db->table('detalle_curso dc')
            ->select('e.estudiante_id, e.codigo_estudiantil, e.nombre, e.apellido, ROUND(AVG(dc.valor_nota), 2) as promedio_final', false)
            ->join('estudiantes e', 'e.estudiante_id = dc.estudiante_id', 'left')
            ->where('dc.curso_id', $cursoId)
            ->groupBy('e.estudiante_id, e.codigo_estudiantil, e.nombre, e.apellido')
            ->get()->getResultArray();
        $lines = [];
        $lines[] = 'Listado de estudiantes - ' . ($course['nombre_asignatura'] ?? '') . ' | Grupo ' . ($course['grupo'] ?? '');
        $lines[] = '';
        foreach ($students as $s) {
            $lines[] = ($s['codigo_estudiantil'] ?? '') . ' - ' . trim(($s['nombre'] ?? '') . ' ' . ($s['apellido'] ?? '')) . ' | Promedio: ' . ($s['promedio_final'] ?? '');
        }

        $pdf = (new PdfGenerator())->renderLines('Estudiantes del curso', $lines);
        $reportsDir = WRITEPATH . 'reports/'; if (! is_dir($reportsDir)) mkdir($reportsDir, 0755, true);
        $filename = 'estudiantes_curso_' . $cursoId . '_' . date('Ymd_His') . '.pdf';
        file_put_contents($reportsDir . $filename, $pdf);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Content-Transfer-Encoding', 'binary')
            ->setHeader('Pragma', 'public')
            ->setHeader('Expires', '0')
            ->setBody($pdf);
    }

    public function coursesDownload(int $maestroId)
    {
        $periodId = (int) $this->request->getGet('periodo_id');
        $db = db_connect();
        $teacher = $this->findTeacher($maestroId);
        if ($teacher === null) {
            return redirect()->to(base_url('maestros'))->with('error', 'Maestro no encontrado.');
        }

        $builder = $db->table('cursos c')
            ->select('c.curso_id, c.grupo, c.periodo_id, a.nombre_asignatura, p.nombre_periodo')
            ->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left')
            ->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left')
            ->where('c.maestro_id', $maestroId);

        if ($periodId > 0) $builder->where('c.periodo_id', $periodId);

        $courses = $builder->orderBy('p.periodo_id', 'DESC')->orderBy('a.nombre_asignatura')->get()->getResultArray();

        $lines = [];
        $lines[] = 'Reporte de cursos - Maestro: ' . trim(($teacher['nombre'] ?? '') . ' ' . ($teacher['apellido'] ?? ''));
        $lines[] = '';
        if (empty($courses)) {
            $lines[] = 'No hay cursos para el periodo seleccionado.';
        } else {
            foreach ($courses as $c) {
                $lines[] = 'Curso: ' . ($c['nombre_asignatura'] ?? 'Sin nombre') . ' | Grupo ' . ($c['grupo'] ?? '') . ' | Periodo ' . ($c['nombre_periodo'] ?? '');
            }
        }

        $pdf = (new PdfGenerator())->renderLines('Cursos del maestro', $lines);
        $reportsDir = WRITEPATH . 'reports/'; if (! is_dir($reportsDir)) mkdir($reportsDir, 0755, true);
        $filename = 'cursos_maestro_' . $maestroId . '_' . date('Ymd_His') . '.pdf';
        file_put_contents($reportsDir . $filename, $pdf);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Content-Transfer-Encoding', 'binary')
            ->setHeader('Pragma', 'public')
            ->setHeader('Expires', '0')
            ->setBody($pdf);
    }

    public function courseStudentsDownload(int $cursoId)
    {
        $db = db_connect();
        $course = $db->table('cursos c')->select('c.curso_id, c.grupo, a.nombre_asignatura, p.nombre_periodo')
            ->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left')
            ->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left')
            ->where('c.curso_id', $cursoId)
            ->get()->getRowArray();

        if (! $course) return redirect()->back()->with('error', 'Curso no encontrado.');

        $students = $db->table('detalle_curso dc')
            ->select('e.estudiante_id, e.codigo_estudiantil, e.nombre, e.apellido, ROUND(AVG(dc.valor_nota), 2) as promedio_final', false)
            ->join('estudiantes e', 'e.estudiante_id = dc.estudiante_id', 'left')
            ->where('dc.curso_id', $cursoId)
            ->groupBy('e.estudiante_id, e.codigo_estudiantil, e.nombre, e.apellido')
            ->get()->getResultArray();

        $lines = [];
        $lines[] = 'Listado de estudiantes - ' . ($course['nombre_asignatura'] ?? '') . ' | Grupo ' . ($course['grupo'] ?? '');
        $lines[] = '';
        foreach ($students as $s) {
            $lines[] = ($s['codigo_estudiantil'] ?? '') . ' - ' . trim(($s['nombre'] ?? '') . ' ' . ($s['apellido'] ?? '')) . ' | Promedio: ' . ($s['promedio_final'] ?? '');
        }

        $pdf = (new PdfGenerator())->renderLines('Estudiantes del curso', $lines);
        $reportsDir = WRITEPATH . 'reports/'; if (! is_dir($reportsDir)) mkdir($reportsDir, 0755, true);
        $filename = 'estudiantes_curso_' . $cursoId . '_' . date('Ymd_His') . '.pdf';
        file_put_contents($reportsDir . $filename, $pdf);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Content-Transfer-Encoding', 'binary')
            ->setHeader('Pragma', 'public')
            ->setHeader('Expires', '0')
            ->setBody($pdf);
    }

    private function insertUser($db, array $data): int
    {
        $db->table('usuarios')->insert($data);

        return (int) $db->insertID();
    }
}
