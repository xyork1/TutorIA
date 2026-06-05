<?php
namespace App\Libraries;

class AIClient
{
    protected $apiUrl;
    protected $apiKey;
    protected $model;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY') ?: env('AI_API_KEY') ?: null;
        $this->model = env('GEMINI_MODEL') ?: 'gemini-flash-latest';
        $this->apiUrl = env('GEMINI_API_URL') ?: 'https://generativelanguage.googleapis.com/v1beta/models/' . $this->model . ':generateContent';
    }

    /**
     * Generate profile summary and recommendations using external AI API.
     * If no API configured, returns a simple heuristic fallback.
     * @param array $payload
     * @return array{
     *     summary: string,
     *     strong_points: array<int, string>,
     *     weak_points: array<int, string>,
    *     recommendations: array<int, array{
    *         tema:string,
    *         video_title:string,
    *         video_url:string,
    *         reading_title:string,
    *         reading_url:string
    *     }>
     * }
     */
    public function generateProfile(array $payload): array
    {
        // If API not configured, return a deterministic fallback
        if (empty($this->apiUrl) || empty($this->apiKey)) {
            return $this->fallbackProfile($payload);
        }

        $prompt = $this->buildPrompt($payload);

        $body = json_encode([
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'systemInstruction' => [
                'parts' => [
                    [
                        'text' => 'Responde únicamente con JSON válido. En cada recomendación incluye video_url y reading_url como URLs directas completas. No devuelvas URLs vacías ni páginas de búsqueda.',
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.4,
                'maxOutputTokens' => 900,
            ],
        ]);

        $url = $this->apiUrl;
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'X-goog-api-key: ' . $this->apiKey,
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $resp = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($resp === false || $err) {
            return $this->fallbackProfile($payload);
        }

        $decoded = json_decode($resp, true);
        if (! is_array($decoded)) {
            return $this->fallbackProfile($payload);
        }

        // Expecting the API to return structured keys.
        if (isset($decoded['summary']) && isset($decoded['recommendations'])) {
            return [
                'summary' => (string) $decoded['summary'],
                'strong_points' => $this->normalizeTextList($decoded['strong_points'] ?? []),
                'weak_points' => $this->normalizeTextList($decoded['weak_points'] ?? []),
                'recommendations' => $this->normalizeRecommendations((array) $decoded['recommendations']),
            ];
        }

        if (isset($decoded['candidates'][0]['content']['parts'])) {
            $parts = $decoded['candidates'][0]['content']['parts'];
            $text = '';
            foreach ($parts as $part) {
                if (isset($part['text'])) {
                    $text .= $part['text'];
                }
            }
            $parsed = $this->parseGeminiText($text);
            if (! empty($parsed)) {
                return $parsed;
            }
        }

        // Try to parse common shapes (e.g., text choices)
        if (isset($decoded['choices'][0]['text'])) {
            $text = trim($decoded['choices'][0]['text']);
            // Primitive split: first paragraph summary, then recommendations lines starting with '-'
            $parts = preg_split("/\r?\n\r?\n/", $text, 2);
            $summary = $parts[0] ?? $text;
            $recs = [];
            if (isset($parts[1])) {
                foreach (preg_split("/\r?\n/", $parts[1]) as $line) {
                    $line = trim($line, " -\t\n\r");
                    if ($line === '') continue;
                    $recs[] = ['tipo' => 'Lectura', 'titulo' => $line, 'url' => ''];
                }
            }
            return [
                'summary' => $summary,
                'strong_points' => [],
                'weak_points' => [],
                'recommendations' => $this->normalizeRecommendations($recs),
            ];
        }

        return $this->fallbackProfile($payload);
    }

    protected function parseGeminiText(string $text): array
    {
        $text = trim($text);
        if ($text === '') {
            return [];
        }

        $jsonStart = strpos($text, '{');
        $jsonEnd = strrpos($text, '}');
        if ($jsonStart !== false && $jsonEnd !== false && $jsonEnd > $jsonStart) {
            $maybeJson = substr($text, $jsonStart, $jsonEnd - $jsonStart + 1);
            $decoded = json_decode($maybeJson, true);
            if (is_array($decoded) && isset($decoded['summary'], $decoded['recommendations'])) {
                return [
                    'summary' => (string) $decoded['summary'],
                    'strong_points' => $this->normalizeTextList($decoded['strong_points'] ?? []),
                    'weak_points' => $this->normalizeTextList($decoded['weak_points'] ?? []),
                    'recommendations' => $this->normalizeRecommendations((array) $decoded['recommendations']),
                ];
            }
        }

        $parts = preg_split("/\r?\n\r?\n/", $text, 2);
        $summary = $parts[0] ?? $text;
        $recs = [];
        if (isset($parts[1])) {
            foreach (preg_split("/\r?\n/", $parts[1]) as $line) {
                $line = trim($line, " -\t\n\r");
                if ($line === '') {
                    continue;
                }
                $recs[] = ['tipo' => 'Lectura', 'titulo' => $line, 'url' => ''];
            }
        }

        return ['summary' => $summary, 'recommendations' => $recs];
    }

    protected function buildPrompt(array $payload): string
    {
        $student = $payload['student'] ?? [];
        $grades = $payload['grades'] ?? [];

        $lines = [];
        $lines[] = "Genera un resumen evolutivo académico breve con esta estructura JSON exacta:";
        $lines[] = '{"summary":"...","strong_points":["..."],"weak_points":["..."],"recommendations":[{"tema":"...","video_title":"...","video_url":"...","reading_title":"...","reading_url":"..."}]}' ;
        $lines[] = "Los puntos fuertes y débiles deben basarse en la mejor nota obtenida por curso, no en el promedio.";
        $lines[] = "Cada recomendación debe incluir un video de YouTube y una lectura disponible en Google Académico, con URL completa.";
        $lines[] = "La IA tiene libertad para elegir los recursos, pero no debe devolver páginas de búsqueda, homepages genéricas ni enlaces rotos.";
        $lines[] = "Si no encuentras un recurso válido, omite esa recomendación antes que devolver enlaces vacíos.";
        $lines[] = "Todos los recursos deben ser gratuitos y 100% en español.";
        $lines[] = "Incluye al menos 3 puntos fuertes, 3 puntos débiles y 5 recomendaciones accionables.";
        $lines[] = "Nombre: " . ($student['nombre'] ?? 'N/A') . ' ' . ($student['apellido'] ?? '');
        $lines[] = "Identificador: " . ($student['estudiante_id'] ?? 'N/A');
        $lines[] = "Mejor nota por curso:";
        foreach ($grades as $g) {
            $lines[] = sprintf("- %s: mejor nota %.2f", $g['curso_nombre'] ?? ('Curso ' . ($g['curso_id'] ?? '')), floatval($g['mejor_nota'] ?? $g['promedio'] ?? 0));
        }
        $lines[] = "Instrucciones: producir JSON con keys 'summary' (string), 'strong_points', 'weak_points' y 'recommendations' (array of objects con tema, video_title, video_url, reading_title, reading_url).";

        return implode("\n", $lines);
    }

    protected function fallbackProfile(array $payload): array
    {
        $grades = $payload['grades'] ?? [];
        $summary = "Perfil generado localmente: revisar desempeño por curso.";
        $strongPoints = [];
        $weakPoints = [];
        $recs = [];
        usort($grades, function ($a, $b) { return ($this->gradeScore($b) <=> $this->gradeScore($a)); });
        $best = array_slice($grades, 0, 3);
        foreach ($best as $g) {
            $strongPoints[] = ($g['curso_nombre'] ?? ('Curso ' . ($g['curso_id'] ?? ''))) . ' con mejor nota ' . number_format($this->gradeScore($g), 2);
        }

        usort($grades, function ($a, $b) { return ($this->gradeScore($a) <=> $this->gradeScore($b)); });
        $top = array_slice($grades, 0, 3);
        foreach ($top as $g) {
            $weakPoints[] = ($g['curso_nombre'] ?? ('Curso ' . ($g['curso_id'] ?? ''))) . ' con mejor nota ' . number_format($this->gradeScore($g), 2);
            $recs[] = [
                'tema' => 'Refuerzo de ' . (string) ($g['curso_nombre'] ?? ('Curso ' . ($g['curso_id'] ?? ''))),
                'video_title' => '',
                'video_url' => '',
                'reading_title' => '',
                'reading_url' => '',
            ];
        }

        if (empty($recs)) {
            $recs[] = [
                'tema' => 'Estrategias de estudio generales',
                'video_title' => '',
                'video_url' => '',
                'reading_title' => '',
                'reading_url' => '',
            ];
        }

        return [
            'summary' => $summary,
            'strong_points' => $strongPoints,
            'weak_points' => $weakPoints,
            'recommendations' => $this->normalizeRecommendations($recs),
        ];
    }

    protected function normalizeRecommendations(array $recommendations): array
    {
        $normalized = [];

        foreach ($recommendations as $recommendation) {
            if (! is_array($recommendation)) {
                continue;
            }

            $topic = trim((string) ($recommendation['tema'] ?? $recommendation['titulo'] ?? $recommendation['title'] ?? 'Recomendación'));
            $videoCandidate = (string) ($recommendation['video_url'] ?? $recommendation['video_title'] ?? $recommendation['url'] ?? $topic);
            $readingCandidate = (string) ($recommendation['reading_url'] ?? $recommendation['reading_title'] ?? $recommendation['url'] ?? $topic);

            $normalized[] = [
                'tema' => $topic,
                'video_title' => trim((string) ($recommendation['video_title'] ?? '')),
                'video_url' => $this->enforceYouTubeUrl($videoCandidate, $topic),
                'reading_title' => trim((string) ($recommendation['reading_title'] ?? '')),
                'reading_url' => $this->enforceScholarUrl($readingCandidate, $topic),
            ];
        }

        return $normalized;
    }

    protected function safeUrl($url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }

        if (preg_match('/(youtube\.com\/results|google\.com\/search)/i', $url)) {
            return '';
        }

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
    }

    protected function extractFirstUrl(string $text): string
    {
        if ($text === '') {
            return '';
        }

        if (preg_match('/https?:\/\/[^\s"\'"<>]+/i', $text, $matches)) {
            return $this->safeUrl($matches[0]);
        }

        return '';
    }

    protected function enforceYouTubeUrl($url, string $topic = ''): string
    {
        $url = $this->extractFirstUrl((string) $url) ?: $this->safeUrl($url);
        if ($url !== '' && preg_match('/youtube\.com\/watch|youtu\.be\/|youtube\.com\/shorts/i', $url)) {
            return $url;
        }

        return '';
    }

    protected function enforceScholarUrl($url, string $topic = ''): string
    {
        $url = $this->extractFirstUrl((string) $url) ?: $this->safeUrl($url);
        if ($url !== '' && preg_match('/scholar\.google\./i', $url)) {
            return $url;
        }

        return '';
    }

    protected function gradeScore(array $grade): float
    {
        if (isset($grade['mejor_nota']) && is_numeric($grade['mejor_nota'])) {
            return (float) $grade['mejor_nota'];
        }

        if (isset($grade['promedio']) && is_numeric($grade['promedio'])) {
            return (float) $grade['promedio'];
        }

        return 0.0;
    }

    protected function normalizeTextList($value): array
    {
        if (! is_array($value)) {
            $value = [$value];
        }

        $items = [];
        foreach ($value as $item) {
            $text = trim((string) $item);
            if ($text !== '') {
                $items[] = $text;
            }
        }

        return $items;
    }
}