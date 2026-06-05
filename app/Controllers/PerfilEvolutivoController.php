<?php

namespace App\Controllers;

use App\Libraries\AIClient;

class PerfilEvolutivoController extends BaseController
{
    public function show($estudianteId)
    {
        if (! session()->get('is_logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $db = db_connect();
        $profiles = $db->table('perfil_evolutivo_ia')
            ->where('estudiante_id', (int) $estudianteId)
            ->orderBy('fecha_analisis', 'DESC')
            ->get()
            ->getResultArray();

        $recs = $db->table('recomendaciones_ia')
            ->where('estudiante_id', (int) $estudianteId)
            ->orderBy('fecha_sugerencia', 'DESC')
            ->orderBy('recomendacion_id', 'DESC')
            ->get()
            ->getResultArray();

        $history = $this->buildHistory($profiles, $recs);

        $data = [
            'perfil' => $profiles[0] ?? null,
            'history' => $history,
            'estudianteId' => (int) $estudianteId,
        ];

        return view('perfil_evolutivo/show', $data);
    }

    public function generate($estudianteId)
    {
        if (! session()->get('is_logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $db = db_connect();
        $student = $db->table('estudiantes')
            ->where('estudiante_id', (int) $estudianteId)
            ->get()
            ->getRowArray();

        if (! $student) {
            return redirect()->back()->with('error', 'Estudiante no encontrado');
        }

        $grades = $db->table('detalle_curso dc')
            ->select('c.curso_id, c.grupo, a.nombre_asignatura, MAX(dc.valor_nota) AS mejor_nota')
            ->join('cursos c', 'c.curso_id = dc.curso_id', 'left')
            ->join('asignaturas a', 'a.asignatura_id = c.asignatura_id', 'left')
            ->where('dc.estudiante_id', (int) $estudianteId)
            ->groupBy('c.curso_id')
            ->get()
            ->getResultArray();

        $payload = [
            'student' => $student,
            'grades' => array_map(function ($g) {
                $bestScore = isset($g['mejor_nota']) ? floatval($g['mejor_nota']) : 0;

                return [
                    'curso_id' => $g['curso_id'] ?? null,
                    'curso_nombre' => $g['nombre_asignatura'] ?? ($g['grupo'] ?? 'Curso'),
                    'mejor_nota' => $bestScore,
                    'promedio' => $bestScore,
                ];
            }, $grades),
        ];

        $ai = new AIClient();
        $result = $ai->generateProfile($payload);

        $strongPoints = $this->normalizeLines($result['strong_points'] ?? []);
        $weakPoints = $this->normalizeLines($result['weak_points'] ?? []);
        $generatedAt = date('Y-m-d H:i:s');

        $profileData = [
            'estudiante_id' => (int) $estudianteId,
            'resumen_evolutivo' => $result['summary'] ?? '',
            'puntos_fuertes' => implode("\n", $strongPoints),
            'puntos_debiles' => implode("\n", $weakPoints),
            'fecha_analisis' => $generatedAt,
        ];

        $db->table('perfil_evolutivo_ia')->insert($profileData);

        $recs = $result['recommendations'] ?? [];
        foreach ($recs as $r) {
            $topic = trim((string) ($r['tema'] ?? 'Recomendación'));
            $videoUrl = trim((string) ($r['video_url'] ?? ''));
            $readingUrl = trim((string) ($r['reading_url'] ?? ''));

            if ($topic === '') {
                $topic = 'Recomendación';
            }

            $baseRow = [
                'estudiante_id' => (int) $estudianteId,
                'titulo_recurso' => $topic,
                'fecha_sugerencia' => $generatedAt,
            ];

            $db->table('recomendaciones_ia')->insert($baseRow + [
                'tipo_recurso' => 'Video',
                'url_recurso' => $videoUrl,
            ]);
            $db->table('recomendaciones_ia')->insert($baseRow + [
                'tipo_recurso' => 'Lectura',
                'url_recurso' => $readingUrl,
            ]);
        }

        return redirect()->to(base_url('perfil_evolutivo/' . $estudianteId))->with('success', 'Perfil evolutivo generado correctamente.');
    }

    private function buildHistory(array $profiles, array $recommendations): array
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

            // Keep only recommendations that actually have content (video or reading URL)
            $recommendationsList = array_filter($recommendationsList, function ($rec) {
                $video = trim((string) ($rec['video_url'] ?? ''));
                $reading = trim((string) ($rec['reading_url'] ?? ''));

                return $video !== '' || $reading !== '';
            });

            usort($recommendationsList, function ($left, $right) {
                return strcmp((string) $left['tema'], (string) $right['tema']);
            });

            $history[$key]['recommendations'] = array_values($recommendationsList);
        }

        krsort($history);

        return array_values($history);
    }

    private function normalizeLines($value): array
    {
        if (! is_array($value)) {
            $value = [$value];
        }

        $lines = [];
        foreach ($value as $item) {
            $text = trim((string) $item);
            if ($text !== '') {
                $lines[] = $text;
            }
        }

        return $lines;
    }
}
