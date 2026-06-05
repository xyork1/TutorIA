<?php

namespace App\Libraries;

use TCPDF;

class PdfGenerator
{
    private function loadTcpdf(): void
    {
        if (! class_exists(TCPDF::class, false)) {
            require_once FCPATH . 'assets/createpdf/third_party/tcpdf/tcpdf.php';
        }
    }

    /**
     * Render a text-oriented PDF from simple lines.
     *
     * @param array<int, string> $lines
     */
    public function renderLines(string $title, array $lines): string
    {
        $this->loadTcpdf();

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Tutor IA');
        $pdf->SetAuthor('Tutor IA');
        $pdf->SetTitle($title);
        $pdf->SetMargins(15, 18, 15);
        $pdf->SetAutoPageBreak(true, 18);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetFont('dejavusans', '', 10);
        $pdf->AddPage();

        $pdf->SetFont('dejavusans', 'B', 14);
        $pdf->Cell(0, 8, $this->clean($title), 0, 1, 'L');
        $pdf->Ln(1);
        $pdf->SetFont('dejavusans', '', 10);

        foreach ($lines as $line) {
            $text = (string) $line;
            if ($text === '') {
                $pdf->Ln(2);
                continue;
            }

            if (str_starts_with($text, '## ')) {
                $pdf->Ln(1);
                $pdf->SetFont('dejavusans', 'B', 11);
                $pdf->Cell(0, 7, $this->clean(substr($text, 3)), 0, 1, 'L');
                $pdf->SetFont('dejavusans', '', 10);
                continue;
            }

            if (str_starts_with($text, ' - ')) {
                $pdf->MultiCell(0, 5.5, $this->clean($text), 0, 'L', false, 1);
                continue;
            }

            $pdf->MultiCell(0, 5.5, $this->clean($text), 0, 'L', false, 1);
        }

        return $pdf->Output('', 'S');
    }

    private function clean(string $text): string
    {
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text) ?? $text;

        return $text;
    }
}