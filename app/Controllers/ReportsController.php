<?php

namespace App\Controllers;

use App\Libraries\PdfGenerator;
use RuntimeException;
use Throwable;

class ReportsController extends BaseController
{
    public function notes(int $studentId)
    {
        $studentId = $this->resolveStudentAccessId($studentId);
        if ($studentId === null) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $reportData = $this->buildStudentReportData($studentId, $this->selectedPeriodId());

        if ($reportData === null) {
            return redirect()->to(base_url('estudiantes'))->with('error', 'Estudiante no encontrado.');
        }

        return view('reports/student_notes', [
            'student' => $reportData['student'],
            'groupedCourses' => $reportData['groupedCourses'],
            'periods' => $reportData['periods'],
            'selectedPeriod' => $reportData['selectedPeriod'],
            'periodLabel' => $reportData['periodLabel'],
        ]);
    }

    public function absences(int $studentId)
    {
        $studentId = $this->resolveStudentAccessId($studentId);
        if ($studentId === null) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $reportData = $this->buildStudentReportData($studentId, $this->selectedPeriodId());

        if ($reportData === null) {
            return redirect()->to(base_url('estudiantes'))->with('error', 'Estudiante no encontrado.');
        }

        return view('reports/student_absences', [
            'student' => $reportData['student'],
            'groupedAbsences' => $reportData['groupedAbsences'],
            'periods' => $reportData['periods'],
            'selectedPeriod' => $reportData['selectedPeriod'],
            'periodLabel' => $reportData['periodLabel'],
        ]);
    }

    public function reports(int $studentId)
    {
        $studentId = $this->resolveStudentAccessId($studentId);
        if ($studentId === null) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $reportData = $this->buildStudentReportData($studentId, $this->selectedPeriodId());

        if ($reportData === null) {
            return redirect()->to(base_url('estudiantes'))->with('error', 'Estudiante no encontrado.');
        }

        return view('reports/student_reports', [
            'student' => $reportData['student'],
            'profiles' => $reportData['profiles'],
            'latestProfile' => $reportData['profiles'][0] ?? null,
            'history' => $this->buildProfileHistory($reportData['profiles'], $this->loadStudentRecommendations($studentId)),
            'periods' => $reportData['periods'],
            'selectedPeriod' => $reportData['selectedPeriod'],
            'periodLabel' => $reportData['periodLabel'],
        ]);
    }

    public function show(int $studentId)
    {
        return redirect()->to(base_url('estudiantes/notas/' . $studentId));
    }

    public function pdf(int $studentId)
    {
        $studentId = $this->resolveStudentAccessId($studentId);
        if ($studentId === null) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $periodId = (int) $this->request->getGet('periodo_id');
        $reportData = $this->buildStudentReportData($studentId, $periodId);

        if ($reportData === null) {
            return redirect()->to(base_url('estudiantes'))->with('error', 'Estudiante no encontrado.');
        }

        $lines = $this->buildStudentPdfLines($reportData);
        $pdf = (new PdfGenerator())->renderLines('Reporte académico', $lines);

        if (ob_get_level()) {
            ob_end_clean();
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="reporte_estudiante_' . $studentId . '.pdf"')
            ->setHeader('Content-Transfer-Encoding', 'binary')
            ->setHeader('Pragma', 'public')
            ->setHeader('Expires', '0')
            ->setBody($pdf);
    }

    private function buildStudentReportData(int $studentId, int $periodId = 0): ?array
    {
        $db = db_connect();

        $student = $db->table('estudiantes e')
            ->select('e.*, u.email')
            ->join('usuarios u', 'u.usuario_id = e.usuario_id', 'left')
            ->where('e.estudiante_id', $studentId)
            ->get()
            ->getRowArray();

        if (! $student) {
            return null;
        }

        // Only include periods where the student has detalle_curso records (via cursos.periodo_id)
        $periods = $db->table('periodos_academicos p')
            ->select('p.periodo_id, p.nombre_periodo, p.fecha_inicio, p.fecha_fin')
            ->join('cursos c', 'c.periodo_id = p.periodo_id', 'inner')
            ->join('detalle_curso dc', 'dc.curso_id = c.curso_id', 'inner')
            ->where('dc.estudiante_id', $studentId)
            ->groupBy('p.periodo_id')
            ->orderBy('p.periodo_id', 'DESC')
            ->get()
            ->getResultArray();

        if ($periodId <= 0 && ! empty($periods)) {
            $periodId = (int) ($periods[0]['periodo_id'] ?? 0);
        }

        $periodLabel = 'Todos los periodos';
        if ($periodId > 0) {
            foreach ($periods as $period) {
                if ((int) $period['periodo_id'] === $periodId) {
                    $periodLabel = $period['nombre_periodo'];
                    break;
                }
            }
        }

        $builder = $db->table('detalle_curso dc');
        $builder->select('dc.detalle_curso_id, dc.curso_id, dc.descripcion_actividad, dc.valor_nota, dc.porcentaje_peso, dc.promedio_final, dc.fecha_inscripcion, dc.fecha_registro, c.grupo, c.periodo_id, a.nombre_asignatura, p.nombre_periodo');
        $builder->join('cursos c', 'c.curso_id = dc.curso_id', 'left');
        $builder->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left');
        $builder->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left');
        $builder->where('dc.estudiante_id', $studentId);

        if ($periodId > 0) {
            $builder->where('c.periodo_id', $periodId);
        }

        $rows = $builder->orderBy('c.periodo_id', 'DESC')
            ->orderBy('a.nombre_asignatura', 'ASC')
            ->orderBy('c.grupo', 'ASC')
            ->orderBy('dc.fecha_registro', 'ASC')
            ->get()
            ->getResultArray();

        $groupedCourses = [];
        foreach ($rows as $row) {
            $courseId = (int) ($row['curso_id'] ?? 0);
            if (! isset($groupedCourses[$courseId])) {
                $groupedCourses[$courseId] = [
                    'curso_id' => $courseId,
                    'grupo' => $row['grupo'] ?? '',
                    'nombre_asignatura' => $row['nombre_asignatura'] ?? 'Sin asignatura',
                    'nombre_periodo' => $row['nombre_periodo'] ?? 'Sin periodo',
                    'items' => [],
                ];
            }

            $groupedCourses[$courseId]['items'][] = $row;
        }

        $absencesBuilder = $db->table('asistencia_detail ad');
        $absencesBuilder->select('ad.asistencia_detalle_id, ad.fecha_falta, ad.justificada, ad.observacion, ad.soporte_excusa_url, c.curso_id, c.grupo, a.nombre_asignatura, p.nombre_periodo');
        $absencesBuilder->join('cursos c', 'c.curso_id = ad.curso_id', 'left');
        $absencesBuilder->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left');
        $absencesBuilder->join('periodos_academicos p', 'p.periodo_id = c.periodo_id', 'left');
        $absencesBuilder->where('ad.estudiante_id', $studentId);

        if ($periodId > 0) {
            $absencesBuilder->where('c.periodo_id', $periodId);
        }

        $absenceRows = $absencesBuilder->orderBy('ad.fecha_falta', 'DESC')
            ->orderBy('a.nombre_asignatura', 'ASC')
            ->orderBy('c.grupo', 'ASC')
            ->get()
            ->getResultArray();

        $groupedAbsences = [];
        foreach ($absenceRows as $row) {
            $courseId = (int) ($row['curso_id'] ?? 0);
            if (! isset($groupedAbsences[$courseId])) {
                $groupedAbsences[$courseId] = [
                    'curso_id' => $courseId,
                    'grupo' => $row['grupo'] ?? '',
                    'nombre_asignatura' => $row['nombre_asignatura'] ?? 'Sin asignatura',
                    'nombre_periodo' => $row['nombre_periodo'] ?? 'Sin periodo',
                    'items' => [],
                ];
            }

            $groupedAbsences[$courseId]['items'][] = $row;
        }

        $profiles = [];
        try {
            $profiles = $db->table('perfil_evolutivo_ia')
                ->where('estudiante_id', $studentId)
                ->orderBy('fecha_analisis', 'DESC')
                ->get()
                ->getResultArray();
        } catch (Throwable) {
        }

        return [
            'student' => $student,
            'groupedCourses' => $groupedCourses,
            'groupedAbsences' => $groupedAbsences,
            'profiles' => $profiles,
            'periods' => $periods,
            'selectedPeriod' => $periodId,
            'periodLabel' => $periodLabel,
        ];
    }

    private function loadStudentRecommendations(int $studentId): array
    {
        try {
            return db_connect()->table('recomendaciones_ia')
                ->where('estudiante_id', $studentId)
                ->orderBy('fecha_sugerencia', 'DESC')
                ->get()
                ->getResultArray();
        } catch (Throwable) {
            return [];
        }
    }

    private function buildProfileHistory(array $profiles, array $recommendations): array
    {
        $history = [];

        foreach ($profiles as $profile) {
            $key = (string) ($profile['fecha_analisis'] ?? '');
            if ($key === '') {
                continue;
            }

            $history[$key] = [
                'date' => $key,
                'profile' => $profile,
                'recommendations' => [],
            ];
        }

        foreach ($recommendations as $recommendation) {
            $key = (string) ($recommendation['fecha_sugerencia'] ?? '');
            if ($key === '') {
                continue;
            }

            if (! isset($history[$key])) {
                $history[$key] = [
                    'date' => $key,
                    'profile' => null,
                    'recommendations' => [],
                ];
            }

            $topic = trim((string) ($recommendation['titulo_recurso'] ?? 'Recomendación'));
            if ($topic === '') {
                $topic = 'Recomendación';
            }

            if (! isset($history[$key]['recommendations'][$topic])) {
                $history[$key]['recommendations'][$topic] = [
                    'tema' => $topic,
                    'video_url' => '',
                    'reading_url' => '',
                ];
            }

            if (($recommendation['tipo_recurso'] ?? '') === 'Video') {
                $history[$key]['recommendations'][$topic]['video_url'] = (string) ($recommendation['url_recurso'] ?? '');
            }

            if (($recommendation['tipo_recurso'] ?? '') === 'Lectura') {
                $history[$key]['recommendations'][$topic]['reading_url'] = (string) ($recommendation['url_recurso'] ?? '');
            }
        }

        foreach ($history as $key => $entry) {
            $recommendationsList = array_values($entry['recommendations']);
            usort($recommendationsList, function ($left, $right) {
                return strcmp((string) $left['tema'], (string) $right['tema']);
            });
            $history[$key]['recommendations'] = $recommendationsList;
        }

        krsort($history);

        return array_values($history);
    }

    public function studentPeriods(int $studentId)
    {
        $db = db_connect();

        $periods = $db->table('periodos_academicos p')
            ->select('p.periodo_id, p.nombre_periodo')
            ->join('cursos c', 'c.periodo_id = p.periodo_id', 'inner')
            ->join('detalle_curso dc', 'dc.curso_id = c.curso_id', 'inner')
            ->where('dc.estudiante_id', $studentId)
            ->groupBy('p.periodo_id')
            ->orderBy('p.periodo_id', 'DESC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON($periods);
    }

    private function selectedPeriodId(): int
    {
        return (int) $this->request->getGet('periodo_id');
    }

    /**
     * Build an array of text lines suitable for PdfGenerator::renderLines()
     * from the report data produced by buildStudentReportData().
     *
     * @param array $reportData
     * @return array<int,string>
     */
    private function buildStudentPdfLines(array $reportData): array
    {
        $lines = [];

        $student = $reportData['student'] ?? [];
        $studentName = trim(($student['nombre'] ?? '') . ' ' . ($student['apellido'] ?? '')) ?: ($student['email'] ?? '');
        $periodLabel = $reportData['periodLabel'] ?? 'Todos los periodos';

        $lines[] = '## Informe académico';
        $lines[] = 'Estudiante: ' . $studentName;
        $lines[] = 'Periodo: ' . $periodLabel;
        $lines[] = '';

        $grouped = $reportData['groupedCourses'] ?? [];
        if (empty($grouped)) {
            $lines[] = 'No hay registros de notas para el periodo seleccionado.';
            return $lines;
        }

        foreach ($grouped as $course) {
            $courseTitle = ($course['nombre_asignatura'] ?? 'Sin asignatura') . ' | Grupo ' . ($course['grupo'] ?? '');
            $lines[] = '## ' . $courseTitle;

            foreach ($course['items'] as $item) {
                $activity = $item['descripcion_actividad'] ?? 'Actividad';
                $date = $item['fecha_inscripcion'] ?? ($item['fecha_registro'] ?? '');
                $value = isset($item['valor_nota']) && $item['valor_nota'] !== null ? $item['valor_nota'] : 'N/A';
                $weight = $item['porcentaje_peso'] ?? '';
                $final = $item['promedio_final'] ?? '';

                $line = ' - ' . $activity . ' | Fecha: ' . $date . ' | Nota: ' . $value;
                if ($weight !== '') {
                    $line .= ' | Peso: ' . $weight . '%';
                }
                if ($final !== '') {
                    $line .= ' | Promedio final: ' . $final;
                }

                $lines[] = $line;
            }

            $lines[] = '';
        }

        return $lines;
    }

    private function resolveStudentAccessId(int $studentId): ?int
    {
        $role = (string) session()->get('user_role');

        if (in_array($role, ['Admin', 'Empleado'], true)) {
            return $studentId > 0 ? $studentId : null;
        }

        if ($role !== 'Estudiante') {
            return null;
        }

        $sessionStudentId = (int) session()->get('perfil_id');
        if ($sessionStudentId > 0) {
            return $sessionStudentId;
        }

        try {
            $db = db_connect();
            $row = $db->table('usuarios u')
                ->select('e.estudiante_id')
                ->join('estudiantes e', 'e.usuario_id = u.usuario_id', 'left')
                ->where('u.email', session()->get('user_email'))
                ->get()
                ->getRowArray();

            $resolved = (int) ($row['estudiante_id'] ?? 0);
            return $resolved > 0 ? $resolved : null;
        } catch (Throwable) {
            return null;
        }
    }

    public function download(int $studentId)
    {
        $studentId = $this->resolveStudentAccessId($studentId);
        if ($studentId === null) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $periodId = (int) $this->request->getGet('periodo_id');
        $reportData = $this->buildStudentReportData($studentId, $periodId);

        if ($reportData === null) {
            return redirect()->to(base_url('estudiantes'))->with('error', 'Estudiante no encontrado.');
        }

        $lines = $this->buildStudentPdfLines($reportData);
        $pdf = (new PdfGenerator())->renderLines('Reporte académico', $lines);

        // Ensure writable/reports exists
        $reportsDir = WRITEPATH . 'reports/';
        if (! is_dir($reportsDir)) {
            mkdir($reportsDir, 0755, true);
        }

        $periodPart = $reportData['selectedPeriod'] > 0 ? 'periodo_' . $reportData['selectedPeriod'] . '_' : '';
        $filename = 'reporte_estudiante_' . $studentId . '_' . $periodPart . date('Ymd_His') . '.pdf';
        $filePath = $reportsDir . $filename;

        file_put_contents($filePath, $pdf);

        // Stream the saved file using native PHP to avoid framework output modification
        if (file_exists($filePath)) {
            if (ob_get_level()) {
                ob_end_clean();
            }

            header('Content-Description: File Transfer');
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filePath));
            flush();
            readfile($filePath);
            exit;
        }
    }
}
