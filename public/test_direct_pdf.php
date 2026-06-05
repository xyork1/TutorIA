<?php
// Minimal test PDF generator to rule out viewer issues.
function normalizePdfText(string $text): string
{
    $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
    return $converted !== false ? $converted : utf8_decode($text);
}
function pdfEscape(string $text): string
{
    $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    return preg_replace('/[^\x20-\x7E\n\r\t]/', '', $text) ?? '';
}
function renderSimplePdf(array $lines, string $title): string
{
    $pageWidth = 595; $pageHeight = 842; $margin = 40; $lineHeight = 14;
    $maxLinesPerPage = (int) floor(($pageHeight - ($margin * 2) - 36) / $lineHeight);
    $pages = []; $currentPage = [];
    foreach ($lines as $line) {
        $currentPage[] = pdfEscape(normalizePdfText((string) $line));
        if (count($currentPage) >= $maxLinesPerPage) { $pages[] = $currentPage; $currentPage = []; }
    }
    if (! empty($currentPage)) $pages[] = $currentPage; if (empty($pages)) $pages[] = ['Sin datos'];

    $objects = [1 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>'];
    $nextObjectId = 2; $pageObjectIds = [];
    foreach ($pages as $index => $pageLines) {
        $content = "BT\n/F1 12 Tf\n";
        $y = $pageHeight - $margin;
        if ($index === 0) {
            $content .= "/F1 16 Tf\n";
            $content .= sprintf('1 0 0 1 %d %d Tm (%s) Tj\n', $margin, $y, pdfEscape(normalizePdfText($title)));
            $y -= 24;
            $content .= "/F1 12 Tf\n";
        }
        foreach ($pageLines as $line) {
            $content .= sprintf('1 0 0 1 %d %d Tm (%s) Tj\n', $margin, $y, $line);
            $y -= $lineHeight;
        }
        $content .= "ET";
        $contentObjectId = $nextObjectId++;
        $objects[$contentObjectId] = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "\nendstream";
        $pageObjectId = $nextObjectId++;
        $pageObjectIds[] = $pageObjectId;
        $objects[$pageObjectId] = '<< /Type /Page /Parent 0 0 R /MediaBox [0 0 ' . $pageWidth . ' ' . $pageHeight . '] /Resources << /Font << /F1 1 0 R >> >> /Contents ' . $contentObjectId . ' 0 R >>';
    }
    $pagesObjectId = $nextObjectId++;
    $kids = implode(' ', array_map(function($id){ return $id . ' 0 R'; }, $pageObjectIds));
    $objects[$pagesObjectId] = '<< /Type /Pages /Kids [' . $kids . '] /Count ' . count($pageObjectIds) . ' >>';
    $catalogObjectId = $nextObjectId++;
    $objects[$catalogObjectId] = '<< /Type /Catalog /Pages ' . $pagesObjectId . ' 0 R >>';
    foreach ($pageObjectIds as $pageObjectId) {
        $objects[$pageObjectId] = str_replace('/Parent 0 0 R', '/Parent ' . $pagesObjectId . ' 0 R', $objects[$pageObjectId]);
    }
    ksort($objects);

    $pdf = "%PDF-1.4\n";
    $offsets = [0];
    foreach ($objects as $objectId => $object) {
        $offsets[$objectId] = strlen($pdf);
        $pdf .= $objectId . " 0 obj\n" . $object . "\nendobj\n";
    }

    $xrefPosition = strlen($pdf);
    $pdf .= "xref\n0 " . ($catalogObjectId + 1) . "\n";
    $pdf .= sprintf("%010d 65535 f \n", 0);
    for ($i = 1; $i <= $catalogObjectId; $i++) {
        $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
    }
    $pdf .= "trailer\n<< /Size " . ($catalogObjectId + 1) . " /Root " . $catalogObjectId . " 0 R >>\n";
    $pdf .= "startxref\n" . $xrefPosition . "\n%%EOF";

    return $pdf;
}

$lines = [
    'Prueba sencilla de PDF',
    'Fecha: ' . date('Y-m-d H:i:s'),
    '',
    'Linea 1: Hola mundo',
    'Linea 2: Este PDF debe verse en el navegador y en el lector de PDF.'
];
$pdf = renderSimplePdf($lines, 'TEST PDF');
// Save and output
$file = __DIR__ . '/reports/test_direct_pdf_' . date('Ymd_His') . '.pdf';
@mkdir(__DIR__ . '/reports');
file_put_contents($file, $pdf);
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="test_direct_pdf.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
exit;
