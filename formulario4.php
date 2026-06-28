<?php
include 'conexion.php';
$id = $_GET['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $pass_hash = password_hash($_POST['clave'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE registros SET clave_acceso = ? WHERE id = ?");
    $stmt->execute([$pass_hash, $id]);
    header("Location: formulario5.php?id=" . $id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paso 4: Credenciales</title>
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
            <a href="formulario4.php" class="btn btn-nav active">Clave</a>
            <a href="formulario5.php" class="btn btn-nav">Reclamos</a>
            <a href="formulario6.php" class="btn btn-nav">Seguridad</a>
        </div>
    </div>

    <div class="container">
        <h1>Asignación de Seguridad</h1>
        <form method="POST">
            <fieldset>
                <legend>Seguridad de Cuenta</legend>
                <div class="form-group">
                    <label>Nombre de Cuenta:</label>
                    <input type="text" name="nombre" required placeholder="Cree un nombre de usuario">
                </div>
                <div class="form-group">
                    <label>Clave de Acceso (Password):</label>
                    <input type="password" name="clave" required placeholder="••••••••">
                </div>
            </fieldset>

            <div class="step-actions">
                <a href="formulario3.php<?php echo $id ? '?id='.$id : ''; ?>" class="btn btn-nav">⬅ Volver</a>
                <button type="submit" class="btn btn-primary">Configurar Clave ➔</button>
            </div>
        </form>
    </div>
</body>
</html>