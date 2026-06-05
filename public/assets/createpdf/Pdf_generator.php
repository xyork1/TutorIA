<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

/**
 * PDF_Generator
 * Librería para generar boletines académicos en PDF
 * Diseño profesional institucional
 * 
 * @author Sistema TutoPro
 * @version 1.0
 */
class PDF_Generator extends TCPDF {

    private $CI;
    private $header_height = 40;
    private $footer_height = 20;
    
    private $color_header = array(25, 68, 130);      // Azul institucional
    private $color_success = array(75, 175, 79);     // Verde
    private $color_warning = array(255, 193, 7);     // Amarillo
    private $color_danger = array(244, 67, 54);      // Rojo
    private $color_text = array(50, 50, 50);         // Gris oscuro

    public function __construct()
    {
        parent::__construct(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $this->CI =& get_instance();
        
        // Configuración básica del PDF
        $this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $this->SetMargins(15, 60, 15);
        $this->SetAutoPageBreak(true, 40);
        $this->SetFont('helvetica', '', 9);
        
        // Información del documento
        $this->SetCreator('Sistema TutoPro');
        $this->SetAuthor('Institución Educativa San Pedro Claver');
    }

    /**
     * Encabezado personalizado
     */
    public function Header()
    {
        $this->SetY(10);
        
        // Fondo azul del encabezado
        $this->SetFillColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Rect(0, 0, 210, 35, 'F');
        
        // Título y datos institucionales (blanco)
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 8, 'INSTITUCIÓN EDUCATIVA SAN PEDRO CLAVER', 0, 1, 'C');
        
        $this->SetFont('helvetica', '', 9);
        $this->Cell(0, 6, 'Boletín Académico de Calificaciones', 0, 1, 'C');
        $this->Cell(0, 6, 'NIT: 890.208.055-2 | Resolución 5143 del 17 de junio de 2011', 0, 1, 'C');
        
        $this->SetY(37);
    }

    /**
     * Pie de página personalizado
     */
    public function Footer()
    {
        $this->SetY(-25);
        
        $this->SetFont('helvetica', '', 8);
        $this->SetTextColor(128, 128, 128);
        
        // Línea separadora
        $this->SetDrawColor(200, 200, 200);
        $this->Line(15, $this->GetY() - 2, 195, $this->GetY() - 2);
        
        // Información de pie
        $this->Cell(0, 4, 'Este documento fue generado automáticamente por el Sistema TutoPro', 0, 1, 'C');
        $this->Cell(0, 4, 'Fecha: ' . date('d/m/Y H:i:s') . ' | Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'C');
    }

    /**
     * Generar boletín académico completo
     * 
     * @param object $boletin
     * @param array $detalles
     * @return string PDF content
     */
    public function generar_boletin($boletin, $detalles)
    {
        // Nueva página
        $this->AddPage('P', 'A4');
        
        // Sección 1: Datos del Estudiante
        $this->_seccion_datos_estudiante($boletin);
        
        // Sección 2: Información del Período
        $this->_seccion_periodo($boletin);
        
        // Sección 3: Tabla de Calificaciones
        $this->_seccion_calificaciones($boletin, $detalles);
        
        // Sección 4: Resumen Académico
        $this->_seccion_resumen($boletin);
        
        // Sección 5: Observaciones y Recomendaciones
        if ($boletin->observaciones || $boletin->recomendaciones) {
            $this->_seccion_observaciones($boletin);
        }
        
        // Sección 6: Firmas y Sellos
        $this->_seccion_firmas($boletin);
        
        // Retornar contenido del PDF
        return $this->Output('', 'S');
    }

    /**
     * Sección de datos del estudiante
     * 
     * @param object $boletin
     */
    private function _seccion_datos_estudiante($boletin)
    {
        $this->SetFont('helvetica', 'B', 11);
        $this->SetTextColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Cell(0, 7, 'DATOS DEL ESTUDIANTE', 0, 1);
        
        // Línea separadora
        $this->SetDrawColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        
        $this->SetFont('helvetica', '', 10);
        $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
        $this->Ln(2);
        
        // Tabla de datos
        $left_col = 15;
        $right_col = 110;
        $col_width = 40;
        $y_start = $this->GetY();
        
        // Fila 1: Nombre y Código
        $this->SetFont('helvetica', 'B', 9);
        $this->SetXY($left_col, $y_start);
        $this->Cell(20, 6, 'Nombre:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $nombre = (isset($boletin->nombre_estudiante) ? $boletin->nombre_estudiante : '') . ' ' . (isset($boletin->apellido_estudiante) ? $boletin->apellido_estudiante : '');
        $this->Cell(50, 6, trim($nombre), 0, 0, 'L');
        
        $this->SetFont('helvetica', 'B', 9);
        $this->SetX($right_col);
        $this->Cell(30, 6, 'Código:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $codigo = isset($boletin->codigo_estudiante) ? $boletin->codigo_estudiante : 'N/A';
        $this->Cell(50, 6, $codigo, 0, 1, 'L');
        
        // Fila 2: Grado y Email
        $y_current = $this->GetY();
        $this->SetFont('helvetica', 'B', 9);
        $this->SetXY($left_col, $y_current);
        $this->Cell(20, 6, 'Grado:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $grado = isset($boletin->grado_estudiante) ? $boletin->grado_estudiante : 'N/A';
        $nivel = isset($boletin->nivel_grado) ? $boletin->nivel_grado : '';
        $grado_texto = $grado . ($nivel ? ' (' . $nivel . ')' : '');
        $this->Cell(50, 6, $grado_texto, 0, 0, 'L');
        
        $this->SetFont('helvetica', 'B', 9);
        $this->SetX($right_col);
        $this->Cell(30, 6, 'Email:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $email_val = isset($boletin->email_estudiante) ? trim($boletin->email_estudiante) : '';
        $email = $email_val !== '' ? $email_val : 'N/A';
        $this->Cell(50, 6, $email, 0, 1, 'L');
        
        // Fila 3: Acudiente y Teléfono
        $y_current = $this->GetY();
        $this->SetFont('helvetica', 'B', 9);
        $this->SetXY($left_col, $y_current);
        $this->Cell(20, 6, 'Acudiente:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $acudiente_val = isset($boletin->acudiente) ? trim($boletin->acudiente) : '';
        $acudiente = $acudiente_val !== '' ? $acudiente_val : 'No registrado';
        $this->Cell(50, 6, substr($acudiente, 0, 35), 0, 0, 'L');
        
        $this->SetFont('helvetica', 'B', 9);
        $this->SetX($right_col);
        $this->Cell(30, 6, 'Teléfono:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $tel_val = isset($boletin->telefono_acudiente) ? trim($boletin->telefono_acudiente) : '';
        $tel = $tel_val !== '' ? $tel_val : 'No registrado';
        $this->Cell(50, 6, $tel, 0, 1, 'L');
        
        $this->Ln(5);
    }

    /**
     * Sección de información del período
     * 
     * @param object $boletin
     */
    private function _seccion_periodo($boletin)
    {
        $this->SetFont('helvetica', 'B', 11);
        $this->SetTextColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Cell(0, 7, 'PERÍODO ACADÉMICO', 0, 1);
        
        $this->SetDrawColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        
        $this->SetFont('helvetica', '', 10);
        $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
        $this->Ln(2);
        
        $left_col = 15;
        $right_col = 110;
        $y_start = $this->GetY();
        
        $this->SetFont('helvetica', 'B', 9);
        $this->SetXY($left_col, $y_start);
        $this->Cell(30, 6, 'Período:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $periodo = (isset($boletin->periodo_nombre) ? $boletin->periodo_nombre : 'N/A') . ' - ' . (isset($boletin->anio_academico) ? $boletin->anio_academico : 'N/A');
        $this->Cell(40, 6, $periodo, 0, 0, 'L');
        
        $this->SetFont('helvetica', 'B', 9);
        $this->SetX($right_col);
        $this->Cell(30, 6, 'Generado:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $fecha_gen = isset($boletin->fecha_generacion) ? date('d/m/Y H:i', strtotime($boletin->fecha_generacion)) : date('d/m/Y H:i');
        $this->Cell(50, 6, $fecha_gen, 0, 1, 'L');
        
        $y_current = $this->GetY();
        $this->SetFont('helvetica', 'B', 9);
        $this->SetXY($left_col, $y_current);
        $this->Cell(30, 6, 'Vigencia:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $desde = isset($boletin->fecha_inicio) && $boletin->fecha_inicio ? date('d/m/Y', strtotime($boletin->fecha_inicio)) : 'N/A';
        $hasta = isset($boletin->fecha_fin) && $boletin->fecha_fin ? date('d/m/Y', strtotime($boletin->fecha_fin)) : 'N/A';
        $this->Cell(40, 6, 'Del ' . $desde . ' al ' . $hasta, 0, 0, 'L');
        
        $this->SetFont('helvetica', 'B', 9);
        $this->SetX($right_col);
        $this->Cell(30, 6, 'Estado:', 0, 0, 'L');
        $this->SetFont('helvetica', '', 9);
        $estado = ucfirst($boletin->estado);
        $this->Cell(50, 6, $estado, 0, 1, 'L');
        
        $this->Ln(5);
    }

    /**
     * Sección de calificaciones
     * 
     * @param object $boletin
     * @param array $detalles
     */
    private function _seccion_calificaciones($boletin, $detalles)
    {
        $this->SetFont('helvetica', 'B', 11);
        $this->SetTextColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Cell(0, 7, 'CALIFICACIONES POR ASIGNATURA', 0, 1);
        
        $this->SetDrawColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->Ln(2);
        
        // Encabezados de tabla
        $this->SetFillColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('helvetica', 'B', 9);
        
        $this->Cell(70, 7, 'ASIGNATURA', 1, 0, 'L', true);
        $this->Cell(20, 7, 'NOTA', 1, 0, 'C', true);
        $this->Cell(30, 7, 'DESEMPEÑO', 1, 0, 'C', true);
        $this->Cell(40, 7, 'ESTADO', 1, 1, 'C', true);
        
        // Datos de asignaturas
        $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
        $this->SetFont('helvetica', '', 9);
        
        $y_pos = $this->GetY();
        $altura_fila = 6;
        
        foreach ($detalles as $detalle) {
            // Color de fila alternada
            $fill = (floor(($this->GetY() - $y_pos) / $altura_fila) % 2 == 0) ? true : false;
            
            if ($fill) {
                $this->SetFillColor(240, 240, 240);
            }
            
            // Determinar color de la nota
            if ($detalle->nota_final >= 4.5) {
                $color_nota = $this->color_success;
            } elseif ($detalle->nota_final >= 4.0) {
                $color_nota = array(76, 175, 80);
            } elseif ($detalle->nota_final >= 3.0) {
                $color_nota = $this->color_warning;
            } else {
                $color_nota = $this->color_danger;
            }
            
            $this->Cell(70, $altura_fila, substr($detalle->asignatura_nombre, 0, 40), 1, 0, 'L', $fill);
            
            $this->SetTextColor($color_nota[0], $color_nota[1], $color_nota[2]);
            $this->SetFont('helvetica', 'B', 9);
            $this->Cell(20, $altura_fila, number_format($detalle->nota_final, 2), 1, 0, 'C', $fill);
            
            $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
            $this->SetFont('helvetica', '', 9);
            $this->Cell(30, $altura_fila, $detalle->desempenio, 1, 0, 'C', $fill);
            
            $estado_texto = $detalle->aprobado ? 'APROBADO' : 'NO APROBADO';
            $estado_color = $detalle->aprobado ? $this->color_success : $this->color_danger;
            
            $this->SetTextColor($estado_color[0], $estado_color[1], $estado_color[2]);
            $this->SetFont('helvetica', 'B', 8);
            $this->Cell(40, $altura_fila, $estado_texto, 1, 1, 'C', $fill);
            
            $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
            $this->SetFont('helvetica', '', 9);
        }
        
        $this->Ln(5);
    }

    /**
     * Sección de resumen académico
     * 
     * @param object $boletin
     */
    private function _seccion_resumen($boletin)
    {
        $this->SetFont('helvetica', 'B', 11);
        $this->SetTextColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Cell(0, 7, 'RESUMEN ACADÉMICO', 0, 1);
        
        $this->SetDrawColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->Ln(2);
        
        $this->SetFont('helvetica', '', 9);
        $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
        
        // Tabla de resumen
        $left_col = 15;
        $mid_col = 65;
        $right_col = 115;
        
        // Fila 1
        $this->SetXY($left_col, $this->GetY());
        $this->SetFont('helvetica', 'B', 9);
        $this->Cell(25, 6, 'Promedio:', 0, 0, 'L');
        
        $this->SetFont('helvetica', '', 9);
        $this->SetTextColor(0, 102, 204);
        $this->Cell(20, 6, number_format($boletin->promedio_general, 2), 0, 0, 'C');
        
        $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
        $this->SetFont('helvetica', 'B', 9);
        $this->SetX($mid_col);
        $this->Cell(25, 6, 'Desempeño:', 0, 0, 'L');
        
        $this->SetFont('helvetica', '', 9);
        $color_desp = $this->_obtener_color_desempenio($boletin->desempenio_general);
        $this->SetTextColor($color_desp[0], $color_desp[1], $color_desp[2]);
        $this->Cell(30, 6, $boletin->desempenio_general, 0, 0, 'C');
        
        $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
        $this->SetFont('helvetica', 'B', 9);
        $this->SetX($right_col);
        $this->Cell(25, 6, 'Asistencia:', 0, 0, 'L');
        
        $this->SetFont('helvetica', '', 9);
        $this->Cell(20, 6, $boletin->asistencia . '%', 0, 1, 'C');
        
        // Fila 2
        $y_current = $this->GetY();
        $this->SetXY($left_col, $y_current);
        $this->SetFont('helvetica', 'B', 9);
        $this->Cell(25, 6, 'Conducta:', 0, 0, 'L');
        
        $this->SetFont('helvetica', '', 9);
        $this->SetTextColor(0, 102, 204);
        $conducta = $boletin->promedio_conducta ?: 'N/A';
        $this->Cell(20, 6, $conducta, 0, 0, 'C');
        
        $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
        $this->SetFont('helvetica', 'B', 9);
        $this->SetX($mid_col);
        $this->Cell(25, 6, 'Inasistencias:', 0, 0, 'L');
        
        $this->SetFont('helvetica', '', 9);
        $this->Cell(30, 6, $boletin->inasistencias . ' días', 0, 1, 'L');
        
        $this->Ln(5);
    }

    /**
     * Sección de observaciones y recomendaciones
     * 
     * @param object $boletin
     */
    private function _seccion_observaciones($boletin)
    {
        if ($boletin->observaciones) {
            $this->SetFont('helvetica', 'B', 10);
            $this->SetTextColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
            $this->Cell(0, 6, 'OBSERVACIONES', 0, 1);
            
            $this->SetDrawColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
            $this->Line(15, $this->GetY(), 195, $this->GetY());
            
            $this->SetFont('helvetica', '', 9);
            $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
            $this->Ln(1);
            
            $this->MultiCell(0, 4, $boletin->observaciones, 0, 'L');
            $this->Ln(3);
        }
        
        if ($boletin->recomendaciones) {
            $this->SetFont('helvetica', 'B', 10);
            $this->SetTextColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
            $this->Cell(0, 6, 'RECOMENDACIONES', 0, 1);
            
            $this->SetDrawColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
            $this->Line(15, $this->GetY(), 195, $this->GetY());
            
            $this->SetFont('helvetica', '', 9);
            $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
            $this->Ln(1);
            
            $this->MultiCell(0, 4, $boletin->recomendaciones, 0, 'L');
            $this->Ln(3);
        }
    }

    /**
     * Sección de firmas y sellos
     * 
     * @param object $boletin
     */
    private function _seccion_firmas($boletin)
    {
        // Espacio para firmas
        $this->SetFont('helvetica', 'B', 10);
        $this->SetTextColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Cell(0, 6, 'FIRMA Y VALIDACIÓN', 0, 1);
        
        $this->SetDrawColor($this->color_header[0], $this->color_header[1], $this->color_header[2]);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->Ln(8);
        
        // Tabla de firmas
        $y_firma = $this->GetY();
        
        // Columna 1: Generador
        $this->SetFont('helvetica', '', 8);
        $this->SetTextColor($this->color_text[0], $this->color_text[1], $this->color_text[2]);
        $this->SetXY(15, $y_firma);
        $this->Cell(50, 25, '', 1, 0, 'C');
        
        $this->SetXY(15, $y_firma + 26);
        $this->SetFont('helvetica', 'B', 9);
        $nombre_gen = isset($boletin->nombre_generador) ? $boletin->nombre_generador : 'Sistema';
        $apellido_gen = isset($boletin->apellido_generador) ? $boletin->apellido_generador : 'TutoPro';
        $generador = $nombre_gen . ' ' . $apellido_gen;
        $this->Cell(50, 4, substr($generador, 0, 25), 0, 1, 'C');
        
        $this->SetFont('helvetica', '', 8);
        $this->SetXY(15, $y_firma + 31);
        $this->Cell(50, 3, 'Generador del Boletín', 0, 1, 'C');
        
        // Columna 2: Director Académico
        $this->SetXY(70, $y_firma);
        $this->Cell(50, 25, '', 1, 0, 'C');
        
        $this->SetXY(70, $y_firma + 26);
        $this->SetFont('helvetica', 'B', 9);
        $this->Cell(50, 4, 'Director Académico', 0, 1, 'C');
        
        $this->SetFont('helvetica', '', 8);
        $this->SetXY(70, $y_firma + 31);
        $this->Cell(50, 3, 'Visto Bueno', 0, 1, 'C');
        
        // Columna 3: Rector/Rectora
        $this->SetXY(125, $y_firma);
        $this->Cell(50, 25, '', 1, 0, 'C');
        
        $this->SetXY(125, $y_firma + 26);
        $this->SetFont('helvetica', 'B', 9);
        $this->Cell(50, 4, 'Rector(a)', 0, 1, 'C');
        
        $this->SetFont('helvetica', '', 8);
        $this->SetXY(125, $y_firma + 31);
        $this->Cell(50, 3, 'Sello Institucional', 0, 1, 'C');
        
        $this->Ln(40);
        
        // Nota legal
        $this->SetFont('helvetica', '', 7);
        $this->SetTextColor(128, 128, 128);
        $this->SetFillColor(240, 240, 240);
        
        $nota = 'NOTA LEGAL: Este boletín académico es un documento oficial de la Institución. Su falsificación o alteración constituye un delito penal. ' .
                'La información contenida en este documento es confidencial y para uso exclusivo del estudiante y su acudiente.';
        
        $this->MultiCell(0, 3, $nota, 1, 'J', true);
    }

    /**
     * Obtener color según desempeño
     * 
     * @param string $desempenio
     * @return array RGB
     */
    private function _obtener_color_desempenio($desempenio)
    {
        switch ($desempenio) {
            case 'Superior':
                return array(0, 153, 76);   // Verde oscuro
            case 'Alto':
                return array(102, 204, 0); // Verde claro
            case 'Básico':
                return array(255, 193, 7); // Amarillo
            case 'Bajo':
                return array(244, 67, 54); // Rojo
            default:
                return array(128, 128, 128); // Gris
        }
    }
}
