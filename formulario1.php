<?php
include 'conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO registros (nombre_apellido, cedula, fecha_nacimiento, direccion_personal, empresa_nombre, empresa_actividad, empresa_direccion) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nombre'], $_POST['cedula'], $_POST['fecha_nac'], 
        $_POST['dir_pers'], $_POST['empresa'], $_POST['actividad'], $_POST['dir_lab']
    ]);
    header("Location: formulario2.php?id=" . $pdo->lastInsertId());
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paso 1: Información General</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="navbar">
        <a href="inicio.php" class="navbar-brand">OP Soluciones</a>
        <div class="navbar-links">
            <a href="index.php" class="btn btn-nav">Consultas</a>
            <a href="formulario1.php" class="btn btn-nav active">Datos</a>
            <a href="formulario2.php" class="btn btn-nav">Sección</a>
            <a href="formulario3.php" class="btn btn-nav">Contacto</a>
            <a href="formulario4.php" class="btn btn-nav">Clave</a>
            <a href="formulario5.php" class="btn btn-nav">Reclamos</a>
            <a href="formulario6.php" class="btn btn-nav">Seguridad</a>
        </div>
    </div>

    <div class="container">
        <h1>Registro de Información</h1>
        <form method="POST">
            <fieldset>
                <legend>Datos Personales</legend>
                <div class="form-group">
                    <label>Apellido y nombre:</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="form-group">
                    <label>Documento de identidad (Cédula):</label>
                    <input type="text" name="cedula" required>
                </div>
                <div class="form-group">
                    <label>Fecha de nacimiento:</label>
                    <input type="date" name="fecha_nac" required>
                </div>
                <div class="form-group">
                    <label>Dirección:</label>
                    <input type="text" name="dir_pers" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>Datos Laborales</legend>
                <div class="form-group">
                    <label>Nombre de la empresa:</label>
                    <input type="text" name="empresa">
                </div>
                <div class="form-group">
                    <label>Actividad comercial:</label>
                    <input type="text" name="actividad">
                </div>
                <div class="form-group">
                    <label>Dirección laboral:</label>
                    <input type="text" name="dir_lab">
                </div>
            </fieldset>

            <div class="step-actions">
                <a href="index.php" class="btn btn-danger">⬅ Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar y Continuar ➔</button>
            </div>
        </form>
    </div>
</body>
</html>