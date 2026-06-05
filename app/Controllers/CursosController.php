<?php

namespace App\Controllers;

class CursosController extends BaseController
{
    private const FIXED_ACTIVITIES = 4;
    private const FIXED_WEIGHT = 25.0;

    public function index()
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado'], true)) {
            return redirect()->to('dashboard');
        }

        $db = db_connect();
        $builder = $db->table('cursos c');
        // Use escape=false so COUNT(DISTINCT ...) isn't treated as column names to be escaped
        $builder->select("c.*, a.nombre_asignatura, p.nombre_periodo, m.nombre as maestro_nombre, m.apellido as maestro_apellido, COUNT(DISTINCT d.estudiante_id) as total_estudiantes", false);
        $builder->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left');
        $builder->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left');
        $builder->join('maestros m', 'm.maestro_id = c.maestro_id', 'left');
        $builder->join('detalle_curso d', 'd.curso_id = c.curso_id', 'left');
        $builder->groupBy('c.curso_id');
        $query = $builder->get();
        $data['cursos'] = $query->getResultArray();

        return view('cursos/index', $data);
    }

    public function create()
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado'], true)) {
            return redirect()->to('dashboard');
        }

        $db = db_connect();
        $data['asignaturas'] = $db->table('asignaturas')->get()->getResultArray();
        $data['periodos'] = $db->table('periodos_academicos')->get()->getResultArray();
        $data['maestros'] = $db->table('maestros')->get()->getResultArray();
        $data['estudiantes'] = $db->table('estudiantes')->get()->getResultArray();
        $data['curso'] = null;
        $data['estudiantes_asignados'] = [];

        return view('cursos/form', $data);
    }

    public function store()
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado'], true)) {
            return redirect()->to('dashboard');
        }

        $db = db_connect();
        $data = [
            'asignatura_id' => $this->request->getPost('asignatura_id'),
            'periodo_id' => $this->request->getPost('periodo_id'),
            'maestro_id' => $this->request->getPost('maestro_id') ?: null,
            'grupo' => $this->request->getPost('grupo'),
            'estado' => 1,
        ];
        $db->table('cursos')->insert($data);
        $curso_id = $db->insertID();

        // Asignar estudiantes
        $estudiantes_ids = $this->request->getPost('estudiantes');
        if ($estudiantes_ids && is_array($estudiantes_ids)) {
            foreach ($estudiantes_ids as $estudiante_id) {
                $this->ensureFixedActivities($db, (int) $curso_id, (int) $estudiante_id);
            }
        }

        session()->setFlashdata('success', 'Curso creado correctamente.');
        return redirect()->to('cursos');
    }

    public function edit($id)
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado'], true)) {
            return redirect()->to('dashboard');
        }

        $db = db_connect();
        $curso = $db->table('cursos')->where('curso_id', $id)->get()->getRowArray();
        if (!$curso) {
            session()->setFlashdata('error', 'Curso no encontrado.');
            return redirect()->to('cursos');
        }
        $data['curso'] = $curso;
        $data['asignaturas'] = $db->table('asignaturas')->get()->getResultArray();
        $data['periodos'] = $db->table('periodos_academicos')->get()->getResultArray();
        $data['maestros'] = $db->table('maestros')->get()->getResultArray();
        $data['estudiantes'] = $db->table('estudiantes')->get()->getResultArray();
        
        // Obtener estudiantes ya asignados
        $asignados = $db->table('detalle_curso')
            ->select('estudiante_id')
            ->distinct()
            ->where('curso_id', $id)
            ->get()
            ->getResultArray();
        $data['estudiantes_asignados'] = array_column($asignados, 'estudiante_id');

        return view('cursos/form', $data);
    }

    public function update($id)
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado'], true)) {
            return redirect()->to('dashboard');
        }

        $db = db_connect();
        $data = [
            'asignatura_id' => $this->request->getPost('asignatura_id'),
            'periodo_id' => $this->request->getPost('periodo_id'),
            'maestro_id' => $this->request->getPost('maestro_id') ?: null,
            'grupo' => $this->request->getPost('grupo'),
        ];
        $db->table('cursos')->where('curso_id', $id)->update($data);

        // Actualizar estudiantes asignados
        $nuevos_estudiantes = $this->request->getPost('estudiantes') ?? [];
        
        // Obtener estudiantes actuales
        $actuales = $db->table('detalle_curso')->select('estudiante_id')->distinct()->where('curso_id', $id)->get()->getResultArray();
        $actuales_ids = array_column($actuales, 'estudiante_id');
        
        // Estudiantes a eliminar (estaban antes, ya no)
        $a_eliminar = array_diff($actuales_ids, $nuevos_estudiantes);
        foreach ($a_eliminar as $est_id) {
            $db->table('detalle_curso')->where('curso_id', $id)->where('estudiante_id', $est_id)->delete();
        }
        
        // Estudiantes a añadir (nuevos)
        $a_anadir = array_diff($nuevos_estudiantes, $actuales_ids);
        foreach ($a_anadir as $est_id) {
            $this->ensureFixedActivities($db, (int) $id, (int) $est_id);
        }

        session()->setFlashdata('success', 'Curso actualizado correctamente.');
        return redirect()->to('cursos');
    }

    public function delete($id)
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado'], true)) {
            return redirect()->to('dashboard');
        }

        $db = db_connect();
        $db->table('cursos')->where('curso_id', $id)->delete();
        session()->setFlashdata('success', 'Curso eliminado.');
        return redirect()->to('cursos');
    }

    public function show($id)
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado', 'Maestro'], true)) {
            return redirect()->to('dashboard');
        }

        $db = db_connect();
        $builder = $db->table('cursos c');
        $builder->select('c.*, a.nombre_asignatura, p.nombre_periodo, m.nombre as maestro_nombre, m.apellido as maestro_apellido');
        $builder->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left');
        $builder->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left');
        $builder->join('maestros m', 'm.maestro_id = c.maestro_id', 'left');
        $builder->where('c.curso_id', $id);
        $curso = $builder->get()->getRowArray();
        if (!$curso) {
            session()->setFlashdata('error', 'Curso no encontrado.');
            return redirect()->to('cursos');
        }

        $studentIds = $db->table('detalle_curso')
            ->select('estudiante_id')
            ->distinct()
            ->where('curso_id', $id)
            ->get()
            ->getResultArray();

        foreach ($studentIds as $row) {
            $studentId = (int) ($row['estudiante_id'] ?? 0);
            if ($studentId > 0) {
                $this->ensureFixedActivities($db, (int) $id, $studentId);
                $this->recalculateStudentAverage($db, (int) $id, $studentId);
            }
        }

        $detBuilder = $db->table('detalle_curso d');
        $detBuilder->select('d.*, e.nombre as estudiante_nombre, e.apellido as estudiante_apellido');
        $detBuilder->join('estudiantes e', 'e.estudiante_id = d.estudiante_id', 'left');
        $detBuilder->where('d.curso_id', $id);
        $detBuilder->orderBy('d.estudiante_id', 'ASC');
        $detBuilder->orderBy('d.detalle_curso_id', 'ASC');
        $detalles = $detBuilder->get()->getResultArray();

        $studentSearch = trim((string) $this->request->getGet('q'));
        $focusStudentId = (int) $this->request->getGet('student_id');
        $enrolledIds = array_values(array_unique(array_filter(array_map(static fn ($row) => (int) ($row['estudiante_id'] ?? 0), $detalles))));

        $availableBuilder = $db->table('estudiantes e');
        $availableBuilder->select('e.estudiante_id, e.codigo_estudiantil, e.nombre, e.apellido, e.estado_academico, u.email');
        $availableBuilder->join('usuarios u', 'u.usuario_id = e.usuario_id', 'left');

        if (! empty($enrolledIds)) {
            $availableBuilder->whereNotIn('e.estudiante_id', $enrolledIds);
        }

        if ($studentSearch !== '') {
            $availableBuilder->groupStart()
                ->like('e.codigo_estudiantil', $studentSearch)
                ->orLike('e.nombre', $studentSearch)
                ->orLike('e.apellido', $studentSearch)
                ->orLike('u.email', $studentSearch)
                ->groupEnd();
        }

        $availableStudents = $availableBuilder
            ->orderBy('e.nombre', 'ASC')
            ->orderBy('e.apellido', 'ASC')
            ->limit(10)
            ->get()
            ->getResultArray();

        $data['curso'] = $curso;
        $data['detalles'] = $detalles;
        $data['availableStudents'] = $availableStudents;
        $data['studentSearch'] = $studentSearch;
        $data['focusStudentId'] = $focusStudentId;

        return view('cursos/show', $data);
    }

    public function addActivityNote($id)
    {
        return redirect()->to(base_url('cursos/detalle/' . $id))->with('error', 'Las actividades son fijas (4 por estudiante). Edita una de las 4 actividades existentes.');
    }

    public function updateActivityNote($cursoId, $detalleId)
    {
        $role = session()->get('user_role');
        if (! in_array($role, ['Empleado', 'Maestro'], true)) {
            return redirect()->to('dashboard');
        }

        $detalleId = (int) $detalleId;
        $studentId = (int) $this->request->getPost('estudiante_id');
        $actividad = trim((string) $this->request->getPost('descripcion_actividad'));
        $fechaInscripcion = trim((string) $this->request->getPost('fecha_inscripcion'));
        $valorNota = $this->request->getPost('valor_nota');
        $porcentajePeso = self::FIXED_WEIGHT;

        if ($detalleId <= 0 || $studentId <= 0 || $actividad === '') {
            return redirect()->to(base_url('cursos/detalle/' . $cursoId))->with('error', 'Debes completar la actividad y el estudiante.');
        }

        $db = db_connect();

        $existing = $db->table('detalle_curso')
            ->where('detalle_curso_id', $detalleId)
            ->where('curso_id', $cursoId)
            ->where('estudiante_id', $studentId)
            ->get()
            ->getRowArray();

        if (! $existing) {
            return redirect()->to(base_url('cursos/detalle/' . $cursoId))->with('error', 'Registro de actividad no encontrado.');
        }

        if ($fechaInscripcion === '') {
            $fechaInscripcion = date('Y-m-d');
        }

        $valorNota = is_numeric($valorNota) ? (float) $valorNota : 0;
        $porcentajePeso = (float) $porcentajePeso;

        $db->table('detalle_curso')
            ->where('detalle_curso_id', $detalleId)
            ->update([
                'fecha_inscripcion' => $fechaInscripcion,
                'descripcion_actividad' => $actividad,
                'valor_nota' => $valorNota,
                'porcentaje_peso' => $porcentajePeso,
            ]);

        $promedioFinal = $this->recalculateStudentAverage($db, (int) $cursoId, (int) $studentId);

        return redirect()->to(base_url('cursos/detalle/' . $cursoId))->with('success', 'Nota actualizada. Promedio final recalculado: ' . number_format($promedioFinal, 2));
    }

    public function deleteActivityNote($cursoId, $detalleId)
    {
        return redirect()->to(base_url('cursos/detalle/' . $cursoId))->with('error', 'No se pueden eliminar actividades. El esquema usa 4 actividades fijas por estudiante.');
    }

    public function addStudent($id)
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado'], true)) {
            return redirect()->to('dashboard');
        }

        $studentId = (int) $this->request->getPost('estudiante_id');
        if ($studentId <= 0) {
            return redirect()->to(base_url('cursos/detalle/' . $id))->with('error', 'Debes seleccionar un estudiante válido.');
        }

        $db = db_connect();

        $courseExists = $db->table('cursos')->where('curso_id', $id)->countAllResults();
        if (! $courseExists) {
            return redirect()->to(base_url('cursos'))->with('error', 'Curso no encontrado.');
        }

        $studentExists = $db->table('estudiantes')->where('estudiante_id', $studentId)->countAllResults();
        if (! $studentExists) {
            return redirect()->to(base_url('cursos/detalle/' . $id))->with('error', 'Estudiante no encontrado.');
        }

        $already = $db->table('detalle_curso')
            ->where('curso_id', $id)
            ->where('estudiante_id', $studentId)
            ->countAllResults();

        if ($already > 0) {
            return redirect()->to(base_url('cursos/detalle/' . $id))->with('error', 'El estudiante ya está agregado a este curso.');
        }

        $this->ensureFixedActivities($db, (int) $id, (int) $studentId);

        return redirect()->to(base_url('cursos/detalle/' . $id))->with('success', 'Estudiante agregado al curso correctamente.');
    }

    public function removeStudent($id)
    {
        $role = session()->get('user_role');
        if (!in_array($role, ['Empleado'], true)) {
            return redirect()->to('dashboard');
        }

        $studentId = (int) $this->request->getPost('estudiante_id');
        if ($studentId <= 0) {
            return redirect()->to(base_url('cursos/detalle/' . $id))->with('error', 'Debes seleccionar un estudiante válido.');
        }

        $db = db_connect();

        $db->table('detalle_curso')
            ->where('curso_id', $id)
            ->where('estudiante_id', $studentId)
            ->delete();

        return redirect()->to(base_url('cursos/detalle/' . $id))->with('success', 'Estudiante desvinculado del curso correctamente.');
    }

    private function ensureFixedActivities($db, int $courseId, int $studentId): void
    {
        $existing = $db->table('detalle_curso')
            ->select('detalle_curso_id, descripcion_actividad')
            ->where('curso_id', $courseId)
            ->where('estudiante_id', $studentId)
            ->orderBy('detalle_curso_id', 'ASC')
            ->get()
            ->getResultArray();

        $count = count($existing);

        for ($i = 1; $i <= self::FIXED_ACTIVITIES; $i++) {
            if ($i <= $count) {
                $row = $existing[$i - 1];
                $descripcion = trim((string) ($row['descripcion_actividad'] ?? ''));
                $update = [
                    'porcentaje_peso' => self::FIXED_WEIGHT,
                ];
                if ($descripcion === '') {
                    $update['descripcion_actividad'] = 'Actividad ' . $i;
                }
                $db->table('detalle_curso')->where('detalle_curso_id', (int) $row['detalle_curso_id'])->update($update);
                continue;
            }

            $db->table('detalle_curso')->insert([
                'estudiante_id' => $studentId,
                'curso_id' => $courseId,
                'fecha_inscripcion' => date('Y-m-d'),
                'descripcion_actividad' => 'Actividad ' . $i,
                'valor_nota' => 0,
                'porcentaje_peso' => self::FIXED_WEIGHT,
                'promedio_final' => 0,
            ]);
        }
    }

    private function recalculateStudentAverage($db, int $courseId, int $studentId): float
    {
        $rows = $db->table('detalle_curso')
            ->select('detalle_curso_id, valor_nota')
            ->where('curso_id', $courseId)
            ->where('estudiante_id', $studentId)
            ->orderBy('detalle_curso_id', 'ASC')
            ->limit(self::FIXED_ACTIVITIES)
            ->get()
            ->getResultArray();

        if (empty($rows)) {
            return 0.0;
        }

        $sum = 0.0;
        $count = 0;
        foreach ($rows as $row) {
            $nota = is_numeric($row['valor_nota'] ?? null) ? (float) $row['valor_nota'] : 0.0;
            $sum += $nota;
            $count++;
        }

        $average = $count > 0 ? round($sum / $count, 2) : 0.0;

        $db->table('detalle_curso')
            ->where('curso_id', $courseId)
            ->where('estudiante_id', $studentId)
            ->update(['promedio_final' => $average]);

        return $average;
    }
}
