<?php
include 'conexion.php';
$id = $_GET['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $ruta_destino = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $info_archivo = pathinfo($_FILES['foto']['name']);
        $extension = strtolower($info_archivo['extension']);
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($extension, $extensiones_permitidas)) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0775, true);
            }
            $nombre_archivo = md5(time() . $_FILES['foto']['name']) . '.' . $extension;
            $ruta_destino = 'uploads/' . $nombre_archivo;
            move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino);
        } else {
            die("Error: Formato inválido.");
        }
    }
    $stmt = $pdo->prepare("UPDATE registros SET foto_ruta = ? WHERE id = ?");
    $stmt->execute([$ruta_destino, $id]);
    header("Location: index.php?status=success");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paso 6: Finalizar Expediente</title>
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
            <a href="formulario5.php" class="btn btn-nav">Reclamos</a>
            <a href="formulario6.php" class="btn btn-nav active">Seguridad</a>
        </div>
    </div>

    <div class="container">
        <h1>Seguridad e Identidad</h1>
        <form method="POST" enctype="multipart/form-data">
            <fieldset style="border-color: rgba(52, 211, 153, 0.3);">
                <legend style="color:var(--success-color);">Carga de Fotografía Oficial</legend>
                <div class="form-group">
                    <label>Confirme su Nombre:</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="form-group">
                    <label>Subir Fotografía de Seguridad:</label>
                    <input type="file" name="foto" accept="image/*" required style="border: 1px dashed var(--border-color); padding: 20px; text-align:center;">
                </div>
            </fieldset>

            <div class="step-actions">
                <a href="formulario5.php<?php echo $id ? '?id='.$id : ''; ?>" class="btn btn-nav">⬅ Volver</a>
                <button type="submit" class="btn btn-success">Finalizar Registro ✔</button>
            </div>
        </form>
    </div>
</body>
</html>