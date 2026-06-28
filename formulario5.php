<?php
include 'conexion.php';
$id = $_GET['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $stmt = $pdo->prepare("UPDATE registros SET reclamo_direccion = ?, reclamo_informe = ? WHERE id = ?");
    $stmt->execute([$_POST['direccion'], $_POST['informe'], $id]);
    header("Location: formulario6.php?id=" . $id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paso 5: Reporte de Fallas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="navbar">
        <a href="inicio.php" class="navbar-brand">OP Soluciones</a>
        <div class="navbar-links">
            <a href="index.php" class="btn btn-nav">Consultas</a>
            <a href="formulario1.php" class="btn btn-nav">Datos</a>
            <a href="formulario2.php" class="btn btn-nav">Sección</a>
            <a href="formulario3.php" class="btn btn-nav">Contacto</a>
            <a href="formulario4.php" class="btn btn-nav">Clave</a>
            <a href="formulario5.php" class="btn btn-nav active">Reclamos</a>
            <a href="formulario6.php" class="btn btn-nav">Seguridad</a>
        </div>
    </div>

    <div class="container">
        <h1>Módulo de Reclamos e Incidencias</h1>
        <form method="POST">
            <fieldset style="border-color: rgba(248, 113, 113, 0.3);">
                <legend style="color:var(--danger-color);">Reporte Técnico</legend>
                <div class="form-group">
                    <label>Nombre Completo:</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="form-group">
                    <label>Dirección Física del Incidente:</label>
                    <input type="text" name="direccion" required>
                </div>
                <div class="form-group">
                    <label>Informe detallado del problema:</label>
                    <textarea name="informe" rows="4" required placeholder="Describa la falla detalladamente..."></textarea>
                </div>
            </fieldset>

            <div class="step-actions">
                <a href="formulario4.php<?php echo $id ? '?id='.$id : ''; ?>" class="btn btn-nav">⬅ Volver</a>
                <button type="submit" class="btn btn-danger">Enviar Reclamo ➔</button>
            </div>
        </form>
    </div>
</body>
</html>