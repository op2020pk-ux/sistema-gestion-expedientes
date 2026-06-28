<?php
// 1. Incluir la librería FPDF
require('fpdf/fpdf.php');

// 2. Verificar si viene un ID por la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No se especificó el ID del registro.");
}

$id_registro = $_GET['id'];

// 3. Conectarse a la base de datos
try {
    $pdo = new PDO("mysql:host=localhost;dbname=st_database;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Consultar los datos del registro seleccionado
    $stmt = $pdo->prepare("SELECT * FROM registros WHERE id = ?");
    $stmt->execute([$id_registro]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$usuario) {
        die("Error: El registro no existe en la base de datos.");
    }
} catch (PDOException $e) {
    die("Error de base de datos: " . $e->getMessage());
}

// 4. Crear el PDF con los datos reales
$pdf = new FPDF();
$pdf->AddPage();

// Título del Reporte
$pdf->SetFont('Arial', 'B', 18);
$pdf->Cell(0, 15, 'REPORTE DE REGISTRO LABORAL', 0, 1, 'C');
$pdf->Ln(10);

// Datos del Formulario (Formato Ficha)
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Nombre y Apellido: ', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode($usuario['nombre_apellido']), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, utf8_decode('Cédula: '), 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $usuario['cedula'], 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Fecha de Nacimiento: ', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $usuario['fecha_nacimiento'], 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, utf8_decode('Dirección Personal: '), 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode($usuario['direccion_personal']), 0, 1);

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Empresa / Actividad: ', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode($usuario['empresa_nombre'] . ' - ' . $usuario['empresa_actividad']), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Seccion de Ingreso: ', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode($usuario['seccion_ingreso']), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, utf8_decode('Teléfono: '), 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $usuario['telefono'], 0, 1);

// 5. Mostrar el PDF en el navegador
$pdf->Output();
?>