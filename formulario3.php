<?php
include 'conexion.php';
$id = $_GET['id'] ?? null;
$nombre_previo = "";
if($id) {
    $s = $pdo->prepare("SELECT nombre_apellido FROM registros WHERE id = ?");
    $s->execute([$id]);
    $nombre_previo = $s->fetchColumn();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $stmt = $pdo->prepare("UPDATE registros SET es_mayor = ?, telefono = ?, comentarios = ? WHERE id = ?");
    $stmt->execute([$_POST['es_mayor'], $_POST['telefono'], $_POST['comentarios'], $id]);
    header("Location: formulario4.php?id=" . $id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paso 3: Validación Complementaria</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="navbar">
        <a href="inicio.php" class="navbar-brand">OP Soluciones</a>
        <div class="navbar-links">
            <a href="index.php" class="btn btn-nav">Consultas</a>
            <a href="formulario1.php" class="btn btn-nav">Datos</a>
            <a href="formulario2.php" class="btn btn-nav">Sección</a>
            <a href="formulario3.php" class="btn btn-nav active">Contacto</a>
            <a href="formulario4.php" class="btn btn-nav">Clave</a>
            <a href="formulario5.php" class="btn btn-nav">Reclamos</a>
            <a href="formulario6.php" class="btn btn-nav">Seguridad</a>
        </div>
    </div>

    <div class="container">
        <h1>Datos de Contacto Adicionales</h1>
        <form method="POST">
            <fieldset>
                <legend>Verificación de Datos</legend>
                <div class="form-group">
                    <label>Usuario en proceso:</label>
                    <input type="text" value="<?php echo htmlspecialchars($nombre_previo); ?>" readonly style="opacity:0.7;">
                </div>
                <div class="form-group">
                    <label>¿Es mayor de edad?</label>
                    <label class="radio-group"><input type="radio" name="es_mayor" value="Si" checked> <span>Sí, es mayor</span></label>
                    <label class="radio-group"><input type="radio" name="es_mayor" value="No"> <span>No, es menor</span></label>
                </div>
                <div class="form-group">
                    <label>Número de Teléfono:</label>
                    <input type="text" name="telefono" placeholder="Ej: 0412-1234567" required>
                </div>
                <div class="form-group">
                    <label>Comentarios u Observaciones:</label>
                    <textarea name="comentarios" rows="3" placeholder="Escriba aquí..."></textarea>
                </div>
            </fieldset>

            <div class="step-actions">
                <a href="formulario2.php<?php echo $id ? '?id='.$id : ''; ?>" class="btn btn-nav">⬅ Volver</a>
                <button type="submit" class="btn btn-primary">Continuar ➔</button>
            </div>
        </form>
    </div>
</body>
</html>