<?php
include 'conexion.php';
$id = $_GET['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $stmt = $pdo->prepare("UPDATE registros SET seccion_ingreso = ? WHERE id = ?");
    $stmt->execute([$_POST['seccion'], $id]);
    header("Location: formulario3.php?id=" . $id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paso 2: Selección de Sección</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="navbar">
        <a href="inicio.php" class="navbar-brand">OP Soluciones</a>
        <div class="navbar-links">
            <a href="index.php" class="btn btn-nav">Consultas</a>
            <a href="formulario1.php" class="btn btn-nav">Datos</a>
            <a href="formulario2.php" class="btn btn-nav active">Sección</a>
            <a href="formulario3.php" class="btn btn-nav">Contacto</a>
            <a href="formulario4.php" class="btn btn-nav">Clave</a>
            <a href="formulario5.php" class="btn btn-nav">Reclamos</a>
            <a href="formulario6.php" class="btn btn-nav">Seguridad</a>
        </div>
    </div>

    <div class="container">
        <h1>Área de Admisión</h1>
        <form method="POST">
            <fieldset>
                <legend>Asignación de Grupo</legend>
                <label style="margin-bottom:15px; display:block; color:var(--text-muted);">Seleccione la sección correspondiente para el ingreso:</label>
                
                <label class="radio-group">
                    <input type="radio" name="seccion" value="Niños" checked>
                    <span>Sección Niños</span>
                </label>
                <label class="radio-group">
                    <input type="radio" name="seccion" value="Adolescentes">
                    <span>Sección Adolescentes</span>
                </label>
                <label class="radio-group">
                    <input type="radio" name="seccion" value="Mayores">
                    <span>Sección Mayores</span>
                </label>
            </fieldset>

            <div class="step-actions">
                <a href="formulario1.php<?php echo $id ? '?id='.$id : ''; ?>" class="btn btn-nav">⬅ Volver</a>
                <button type="submit" class="btn btn-primary">Siguiente Paso ➔</button>
            </div>
        </form>
    </div>
</body>
</html>