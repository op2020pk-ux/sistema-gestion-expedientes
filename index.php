<?php
include 'conexion.php';
$buscar = $_GET['buscar'] ?? '';
if (!empty($buscar)) {
    $stmt = $pdo->prepare("SELECT * FROM registros WHERE nombre_apellido LIKE ?");
    $stmt->execute(["%$buscar%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM registros ORDER BY id DESC");
}
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Consultas - OP Soluciones</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="navbar">
        <a href="inicio.php" class="navbar-brand">OP Soluciones</a>
        <div class="navbar-links">
            <a href="index.php" class="btn btn-nav active">Consultas</a>
            <a href="formulario1.php" class="btn btn-nav">Datos</a>
            <a href="formulario2.php" class="btn btn-nav">Sección</a>
            <a href="formulario3.php" class="btn btn-nav">Contacto</a>
            <a href="formulario4.php" class="btn btn-nav">Clave</a>
            <a href="formulario5.php" class="btn btn-nav">Reclamos</a>
            <a href="formulario6.php" class="btn btn-nav">Seguridad</a>
        </div>
    </div>

    <div class="container">
        <h1>Registros del Sistema</h1>
        
        <form method="GET" action="index.php" style="display:flex; gap:12px; margin-bottom:30px;">
            <input type="text" name="buscar" placeholder="Buscar registros por nombre..." value="<?php echo htmlspecialchars($buscar); ?>">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <?php if(!empty($buscar)): ?>
                <a href="index.php" class="btn btn-danger">Limpiar</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre y Apellido</th>
                    <th>Cédula</th>
                    <th>Sección</th>
                    <th>Teléfono</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($resultados) > 0): ?>
                    <?php foreach($resultados as $row): ?>
                        <tr>
                            <td><strong><?php echo $row['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['nombre_apellido'] ?? 'No registrado'); ?></td>
                            <td><?php echo htmlspecialchars($row['cedula'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['seccion_ingreso'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['telefono'] ?? '-'); ?></td>
                            <td>
                                <?php if(!empty($row['foto_ruta'])): ?>
                                    <a href="<?php echo $row['foto_ruta']; ?>" target="_blank" style="color:var(--primary-color);">Ver Archivo</a>
                                </php>
                                <?php else: ?>
                                    <span style="color:var(--text-muted);">Sin foto</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:var(--text-muted);">No hay información registrada aún.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>