<?php
session_start();
include 'conexion.php';

// Verificar que solo el administrador pueda vaciar la base de datos por seguridad
$isAdmin = $_SESSION['admin_logged'] ?? false;

if (!$isAdmin) {
    die("Error: No tienes permisos de administrador para realizar esta acción masiva.");
}

$mensaje = "";

// Solo se ejecuta si viene correctamente enviado desde el formulario de admin.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['solicitar_vaciado'])) {
    try {
        // 1. Borrar físicamente los archivos de imagen subidos en la carpeta 'uploads'
        // Esto evita dejar imágenes "huérfanas" en el servidor físico.
        if (is_dir('uploads')) {
            $archivos = glob('uploads/*'); 
            foreach ($archivos as $archivo) {
                if (is_file($archivo)) {
                    unlink($archivo); 
                }
            }
        }

        // 2. Ejecutar el comando SQL para vaciar la tabla y reiniciar el AUTO_INCREMENT a 1
        $sql = "TRUNCATE TABLE registros";
        $pdo->exec($sql);

        // Mensaje de éxito estilizado, profesional y bonito
        $mensaje = "<div class='alert alert-success' style='background: #def7ec; color: #16a34a; padding: 25px; border-radius: 8px; font-weight: bold; border: 1px solid #a7f3d0; text-align: center; font-size: 16px; line-height: 1.6;'>
                        ✨ ¡SU REGISTRO DE DATOS HA SIDO BORRADO EXITOSAMENTE! ✨<br>
                        <span style='font-size: 13px; font-weight: normal; color: #4b5563;'>La base de datos se encuentra completamente limpia y el contador de ID ha sido reiniciado a 1.</span>
                    </div>";
    } catch (PDOException $e) {
        $mensaje = "<div class='alert alert-danger' style='background: #ffeeee; color: #dc2626; padding: 15px; border-radius: 6px; font-weight: bold; border: 1px solid #fca5a5;'>Error al vaciar la base de datos: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mantenimiento - Estado de la Base de Datos</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
        .vaciado-box { max-width: 550px; margin: 80px auto; padding: 40px; background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .btn { display: inline-block; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; text-align: center; cursor: pointer; border: none; }
        .btn-nav { background: #2563eb; color: white; transition: background 0.2s; }
        .btn-nav:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="inicio.php" class="navbar-brand">OP Soluciones 🛡️ (Mantenimiento)</a>
        <div class="navbar-links">
            <a href="admin.php" class="btn btn-nav">Volver al Panel Admin</a>
        </div>
    </div>

    <div class="container">
        <div class="vaciado-box">
            <?php if (!empty($mensaje)): ?>
                <?php echo $mensaje; ?>
                <div style="margin-top: 30px;">
                    <a href="admin.php" class="btn btn-nav" style="width: 80%;">Volver al Panel Principal</a>
                </div>
            <?php else: ?>
                <h2 style="color: #dc2626; margin-bottom: 15px;">⚠️ Acceso Restringido</h2>
                <p style="color: gray; margin-bottom: 25px;">Por favor, use el botón de vaciado de la consola de administración ingresando la credencial correspondiente.</p>
                <a href="admin.php" class="btn btn-nav">Regresar al Panel</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>