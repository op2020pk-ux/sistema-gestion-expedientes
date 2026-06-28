<?php
session_start();
include 'conexion.php';
require 'fpdf.php'; // Asegúrate de haber bajado fpdf.php a tu carpeta

// Verificar permisos de administrador
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    die("Acceso denegado. Se requieren privilegios de administrador.");
}

// Inicializar variables de consulta
$where = " WHERE 1=1 ";
$params = [];
$titulo_reporte = "REPORTE GENERAL DE EXPEDIENTES";

// 1. Filtro por Persona Específica (ID único)
if (isset($_GET['id_persona']) && !empty($_GET['id_persona'])) {
    $where .= " AND id = ? ";
    $params[] = $_GET['id_persona'];
    $titulo_reporte = "REPORTE INDIVIDUAL DE EXPEDIENTE";
} 
// 2. Filtro por Rango Cronológico (Día, Mes o Año)
else {
    if (isset($_GET['filtro_tiempo']) && !empty($_GET['filtro_tiempo']) && isset($_GET['fecha_valor']) && !empty($_GET['fecha_valor'])) {
        $tipo = $_GET['filtro_tiempo'];
        $valor = $_GET['fecha_valor'];

        if ($tipo === 'dia') {
            $where .= " AND DATE(fecha_registro) = ? ";
            $params[] = $valor; // Formato: YYYY-MM-DD
            $titulo_reporte = "REPORTE DE INGRESOS DIARIOS (" . date('d-m-Y', strtotime($valor)) . ")";
        } elseif ($tipo === 'mes') {
            $where .= " AND DATE_FORMAT(fecha_registro, '%Y-%m') = ? ";
            $params[] = $valor; // Formato: YYYY-MM
            $titulo_reporte = "REPORTE DE INGRESOS MENSUALES (" . $valor . ")";
        } elseif ($tipo === 'ano') {
            $where .= " AND YEAR(fecha_registro) = ? ";
            $params[] = $valor; // Formato: YYYY
            $titulo_reporte = "REPORTE DE INGRESOS ANUALES (" . $valor . ")";
        }
    }
}

// Consultar los datos filtrados
$sql = "SELECT * FROM registros" . $where . " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($registros) == 0) {
    die("<script>alert('No se encontraron registros con los filtros seleccionados.'); window.close();</script>");
}

// --- CONFIGURACIÓN Y CONSTRUCCIÓN DEL PDF ---
class PDF extends FPDF {
    // Encabezado del reporte
    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor(31, 41, 55); // Color oscuro profesional
        $this->Cell(0, 10, utf8_decode('OP SOLUCIONES - SISTEMA CENTRALIZADO'), 0, 1, 'C');
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 5, utf8_decode('Consola de Auditoría y Reportes Oficiales'), 0, 1, 'C');
        $this->Ln(8);
        $this->Line(10, $this->GetY(), 200, $this->GetY()); // Línea divisoria
        $this->Ln(5);
    }

    // Pie de página
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(156, 163, 175);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb} - Emitido de forma digital el ' . date('d/m/Y H:i'), 0, 0, 'C');
    }
}

// Instanciar la clase FPDF (Vertical, Milímetros, tamaño Carta)
$pdf = new PDF('P', 'mm', 'Letter');
$pdf->AliasNbPages();
$pdf->SetMargins(12, 15, 12);

// Si es reporte individual, lo estructuramos como una Ficha Técnica Estilizada
if (count($registros) === 1) {
    $r = $registros[0];
    $pdf->AddPage();
    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetFillColor(219, 234, 254); // Fondo azul sutil para el título
    $pdf->Cell(0, 10, utf8_decode($titulo_reporte . " (#ID " . $r['id'] . ")"), 1, 1, 'C', true);
    $pdf->Ln(5);

    // Bloque 1: Datos Personales
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->SetTextColor(37, 99, 235);
    $pdf->Cell(0, 7, utf8_decode("1. INFORMACIÓN PERSONAL Y DE CONTACTO"), 0, 1, 'L');
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('Arial', '', 10);
    
    $pdf->Cell(45, 7, utf8_decode("Nombre Completo:"), 1, 0, 'L', false);
    $pdf->Cell(0, 7, utf8_decode($r['nombre_apellido']), 1, 1, 'L');
    
    $pdf->Cell(45, 7, utf8_decode("Cédula de Identidad:"), 1, 0, 'L');
    $pdf->Cell(50, 7, utf8_decode($r['cedula']), 1, 0, 'L');
    $pdf->Cell(45, 7, utf8_decode("Fecha Nacimiento:"), 1, 0, 'L');
    $pdf->Cell(0, 7, utf8_decode(date('d/m/Y', strtotime($r['fecha_nacimiento']))), 1, 1, 'L');

    $pdf->Cell(45, 7, utf8_decode("Teléfono Móvil:"), 1, 0, 'L');
    $pdf->Cell(50, 7, utf8_decode($r['telefono']), 1, 0, 'L');
    $pdf->Cell(45, 7, utf8_decode("Sección Asignada:"), 1, 0, 'L');
    $pdf->Cell(0, 7, utf8_decode($r['seccion_ingreso']), 1, 1, 'L');

    $pdf->Cell(45, 7, utf8_decode("Dirección de Habitación:"), 1, 0, 'L');
    $pdf->Cell(0, 7, utf8_decode($r['direccion_personal']), 1, 1, 'L');
    $pdf->Ln(4);

    // Bloque 2: Datos Laborales
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->SetTextColor(37, 99, 235);
    $pdf->Cell(0, 7, utf8_decode("2. ASIGNACIÓN LABORAL O COMERCIAL"), 0, 1, 'L');
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('Arial', '', 10);

    $pdf->Cell(45, 7, utf8_decode("Empresa / Institución:"), 1, 0, 'L');
    $pdf->Cell(0, 7, utf8_decode(!empty($r['empresa_nombre']) ? $r['empresa_nombre'] : 'No aplica / Ninguna'), 1, 1, 'L');
    $pdf->Cell(45, 7, utf8_decode("Actividad Económica:"), 1, 0, 'L');
    $pdf->Cell(0, 7, utf8_decode(!empty($r['empresa_actividad']) ? $r['empresa_actividad'] : 'N/A'), 1, 1, 'L');
    $pdf->Ln(4);

    // Bloque 3: Reporte de Incidencias
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->SetTextColor(220, 38, 38); // Rojo
    $pdf->Cell(0, 7, utf8_decode("3. HISTORIAL DE RECLAMOS E INCIDENCIAS TÉCNICAS"), 0, 1, 'L');
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('Arial', '', 10);

    $pdf->Cell(45, 7, utf8_decode("Dirección Falla:"), 1, 0, 'L');
    $pdf->Cell(0, 7, utf8_decode(!empty($r['reclamo_direccion']) ? $r['reclamo_direccion'] : 'Sin novedades registradas'), 1, 1, 'L');
    
    $pdf->Cell(45, 14, utf8_decode("Informe Técnico:"), 1, 0, 'L');
    $pdf->MultiCell(0, 7, utf8_decode(!empty($r['reclamo_informe']) ? $r['reclamo_informe'] : 'El usuario no presenta fallas de sistema o requerimientos de soporte pendientes en su zona de habitáculo.'), 1, 'L');
    $pdf->Ln(4);

    // Bloque 4: Observaciones Internas de Auditoría
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->SetTextColor(71, 85, 105);
    $pdf->Cell(0, 7, utf8_decode("4. CONTROL INTERNO DE AUDITORÍA"), 0, 1, 'L');
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->MultiCell(0, 6, utf8_decode("Comentarios registrados: " . (!empty($r['comentarios']) ? $r['comentarios'] : 'Sin comentarios adicionales.')), 1, 'L');

} 
// Si son varios o todos los registros, los organizamos en una Tabla Optimizada horizontal
else {
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, utf8_decode($titulo_reporte), 0, 1, 'C');
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->Cell(0, 5, utf8_decode("Total filas extraídas: " . count($registros)), 0, 1, 'C');
    $pdf->Ln(4);

    // Encabezados de la Tabla
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(37, 99, 235); // Fondo Azul Marino para la cabecera
    $pdf->SetTextColor(255, 255, 255);
    
    $pdf->Cell(12, 7, 'ID', 1, 0, 'C', true);
    $pdf->Cell(55, 7, 'Nombre y Apellido', 1, 0, 'L', true);
    $pdf->Cell(25, 7, 'Cedula', 1, 0, 'C', true);
    $pdf->Cell(26, 7, 'Telefono', 1, 0, 'C', true);
    $pdf->Cell(26, 7, 'Seccion', 1, 0, 'C', true);
    $pdf->Cell(48, 7, 'Fecha Registro', 1, 1, 'C', true);

    // Cuerpo de la Tabla
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('Arial', '', 8.5);
    $fill = false; // Alternar colores de filas
    $pdf->SetFillColor(241, 245, 249); // Gris sutil

    foreach ($registros as $row) {
        $pdf->Cell(12, 6, $row['id'], 1, 0, 'C', $fill);
        $pdf->Cell(55, 6, utf8_decode(substr($row['nombre_apellido'], 0, 32)), 1, 0, 'L', $fill);
        $pdf->Cell(25, 6, utf8_decode($row['cedula']), 1, 0, 'C', $fill);
        $pdf->Cell(26, 6, utf8_decode($row['telefono']), 1, 0, 'C', $fill);
        $pdf->Cell(26, 6, utf8_decode($row['seccion_ingreso']), 1, 0, 'C', $fill);
        $pdf->Cell(48, 6, date('d/m/Y h:i A', strtotime($row['fecha_registro'])), 1, 1, 'C', $fill);
        $fill = !$fill;
    }
}

// Salida directa al navegador para ver/guardar el PDF de forma dinámica
$pdf->Output('I', 'Reporte_OP_Soluciones.pdf');