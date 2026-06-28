<?php
session_start();
include 'conexion.php';

// 1. Control de cierre de sesión
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged']);
    header("Location: admin.php");
    exit;
}

// 2. Procesar el formulario de login de administrador
$error_login = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_admin'])) {
    if ($_POST['password_admin'] === 'admin') {
        $_SESSION['admin_logged'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error_login = "Clave de administrador incorrecta.";
    }
}

// Variable para verificar si el administrador ya está autenticado
$isAdmin = $_SESSION['admin_logged'] ?? false;

// 3. Procesar la eliminación independiente de la foto
if (isset($_GET['eliminar_foto_id']) && $isAdmin) {
    $id_foto = $_GET['eliminar_foto_id'];
    // Buscar la ruta de la foto actual para borrarla físicamente
    $stmt = $pdo->prepare("SELECT foto_ruta FROM registros WHERE id = ?");
    $stmt->execute([$id_foto]);
    $foto_actual = $stmt->fetchColumn();
    
    if (!empty($foto_actual) && file_exists($foto_actual)) {
        unlink($foto_actual);
    }
    
    // Limpiar el campo en la base de datos
    $stmt = $pdo->prepare("UPDATE registros SET foto_ruta = '' WHERE id = ?");
    $stmt->execute([$id_foto]);
    
    header("Location: admin.php?id=" . $id_foto);
    exit;
}

// 4. Procesar la actualización completa del registro editado por el Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_registro']) && $isAdmin) {
    $id_editar = $_POST['id_registro'];
    
    // Recoger variables de texto
    $nombre = $_POST['nombre_apellido'];
    $cedula = $_POST['cedula'];
    $fecha_nac = $_POST['fecha_nacimiento'];
    $dir_pers = $_POST['direccion_personal'];
    $empresa = $_POST['empresa_nombre'];
    $actividad = $_POST['empresa_actividad'];
    $dir_lab = $_POST['empresa_direccion'];
    $seccion = $_POST['seccion_ingreso'];
    $es_mayor = $_POST['es_mayor'];
    $telefono = $_POST['telefono'];
    $comentarios = $_POST['comentarios'];
    $reclamo_dir = $_POST['reclamo_direccion'];
    $reclamo_inf = $_POST['reclamo_informe'];

    // Procesar clave de acceso opcional (solo si se escribe una nueva)
    if (!empty($_POST['nueva_clave'])) {
        $pass_hash = password_hash($_POST['nueva_clave'], PASSWORD_DEFAULT);
        $stmt_clave = $pdo->prepare("UPDATE registros SET clave_acceso = ? WHERE id = ?");
        $stmt_clave->execute([$pass_hash, $id_editar]);
    }

    // Procesar nueva foto opcional
    if (isset($_FILES['nueva_foto']) && $_FILES['nueva_foto']['error'] === UPLOAD_ERR_OK) {
        $info_archivo = pathinfo($_FILES['nueva_foto']['name']);
        $extension = strtolower($info_archivo['extension']);
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($extension, $extensiones_permitidas)) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0775, true);
            }
            
            // Borrar foto vieja si existía
            $stmt_old = $pdo->prepare("SELECT foto_ruta FROM registros WHERE id = ?");
            $stmt_old->execute([$id_editar]);
            $foto_vieja = $stmt_old->fetchColumn();
            if (!empty($foto_vieja) && file_exists($foto_vieja)) {
                unlink($foto_vieja);
            }

            // Mover la nueva
            $nombre_archivo = md5(time() . $_FILES['nueva_foto']['name']) . '.' . $extension;
            $ruta_destino = 'uploads/' . $nombre_archivo;
            if (move_uploaded_file($_FILES['nueva_foto']['tmp_name'], $ruta_destino)) {
                $stmt_foto = $pdo->prepare("UPDATE registros SET foto_ruta = ? WHERE id = ?");
                $stmt_foto->execute([$ruta_destino, $id_editar]);
            }
        }
    }

    // Actualizar campos principales en la BD
    $sql_update = "UPDATE registros SET 
        nombre_apellido = ?, cedula = ?, fecha_nacimiento = ?, direccion_personal = ?,
        empresa_nombre = ?, empresa_actividad = ?, empresa_direccion = ?,
        seccion_ingreso = ?, es_mayor = ?, telefono = ?, comentarios = ?,
        reclamo_direccion = ?, reclamo_informe = ? 
        WHERE id = ?";
        
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([
        $nombre, $cedula, $fecha_nac, $dir_pers,
        $empresa, $actividad, $dir_lab,
        $seccion, $es_mayor, $telefono, $comentarios,
        $reclamo_dir, $reclamo_inf, $id_editar
    ]);

    header("Location: admin.php?id=" . $id_editar . "&updated=1");
    exit;
}

// 5. Cargar datos para la barra lateral y filtro
$buscar_cedula = $_GET['buscar_cedula'] ?? '';
if (!empty($buscar_cedula)) {
    $stmt_lista = $pdo->prepare("SELECT id, nombre_apellido, cedula FROM registros WHERE cedula LIKE ? ORDER BY id DESC");
    $stmt_lista->execute(["%$buscar_cedula%"]);
} else {
    $stmt_lista = $pdo->query("SELECT id, nombre_apellido, cedula FROM registros ORDER BY id DESC");
}
$usuarios = $stmt_lista->fetchAll(PDO::FETCH_ASSOC);

// 6. Cargar datos del usuario seleccionado para auditar
$usuario_seleccionado = null;
$id_seleccionado = $_GET['id'] ?? null;
if ($id_seleccionado) {
    $stmt_user = $pdo->prepare("SELECT * FROM registros WHERE id = ?");
    $stmt_user->execute([$id_seleccionado]);
    $usuario_seleccionado = $stmt_user->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Auditoría (Admin) - OP Soluciones</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --danger-color: #dc2626;
            --success-color: #16a34a;
            --bg-color: #f8fafc;
            --border-color: #cbd5e1;
            --text-color: #1e293b;
            --sidebar-width: 320px;
        }
        body { background-color: var(--bg-color); color: var(--text-color); margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        .login-container { max-width: 400px; margin: 100px auto; padding: 30px; background: #fff; border-radius: 8px; border: 1px solid var(--border-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .admin-layout { display: flex; min-height: calc(100vh - 60px); }
        .sidebar { width: var(--sidebar-width); background: #fff; border-right: 1px solid var(--border-color); padding: 20px; display: flex; flex-direction: column; }
        .main-content { flex: 1; padding: 30px; overflow-y: auto; }
        .user-item { padding: 12px; border-bottom: 1px solid #edf2f7; display: block; text-decoration: none; color: var(--text-color); border-radius: 6px; margin-bottom: 5px; }
        .user-item:hover, .user-item.active { background: #eff6ff; color: var(--primary-color); font-weight: bold; }
        .scroll-list { flex: 1; overflow-y: auto; margin-top: 15px; }
        .grid-forms { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        fieldset { border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; background: #fff; margin-bottom: 20px; }
        legend { font-weight: bold; padding: 0 10px; color: var(--primary-color); }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="inicio.php" class="navbar-brand">OP Soluciones 🛡️ (Modo Administrador)</a>
        <div class="navbar-links">
            <a href="index.php" class="btn btn-nav">Volver a Consultas Públicas</a>
        </div>
    </div>

    <div class="container-fluid">
        <?php if (!$isAdmin): ?>
            <div class="login-container">
                <h2 style="text-align: center; margin-bottom: 20px; color: var(--danger-color);">Módulo de Auditoría</h2>
                <p style="text-align:center; font-size:14px; color:gray;">Ingrese la credencial maestra del sistema para gestionar registros y auditorías.</p>
                
                <?php if(!empty($error_login)): ?>
                    <div style="background:#ffeeee; color:var(--danger-color); padding:10px; border-radius:6px; margin-bottom:15px; font-weight:bold; font-size:14px; border:1px solid #fca5a5;">
                        ❌ <?php echo $error_login; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Contraseña de Seguridad Admin:</label>
                        <input type="password" name="password_admin" required placeholder="••••••••" style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid var(--border-color);">
                    </div>
                    <button type="submit" name="login_admin" class="btn btn-danger" style="width:100%; padding:12px; font-weight:bold; margin-top:15px; background:var(--danger-color);">
                        🔓 Desbloquear Consola
                    </button>
                </form>
            </div>

        <?php else: ?>
            <div class="admin-layout">
                
                <div class="sidebar">
                    <h3 style="margin-top: 0;">Expedientes activos</h3>
                    <form method="GET" style="margin-bottom: 10px;">
                        <input type="text" name="buscar_cedula" placeholder="🔍 Filtrar por cédula..." value="<?php echo htmlspecialchars($buscar_cedula); ?>" style="width:100%; padding:8px; border-radius:6px; border:1px solid var(--border-color);">
                    </form>
                    
                    <div class="scroll-list">
                        <?php if(count($usuarios) > 0): ?>
                            <?php foreach($usuarios as $u): ?>
                                <a href="admin.php?id=<?php echo $u['id']; ?>&buscar_cedula=<?php echo htmlspecialchars($buscar_cedula); ?>" class="user-item <?php echo ($id_seleccionado == $u['id']) ? 'active' : ''; ?>">
                                    ID #<?php echo $u['id']; ?> - <?php echo htmlspecialchars($u['nombre_apellido'] ?? 'S/N'); ?><br>
                                    <span style="font-size:11px; color:gray; font-weight:normal;">V-<?php echo htmlspecialchars($u['cedula'] ?? '-'); ?></span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="color:gray; font-size:14px; text-align:center; margin-top:20px;">No se encontraron registros.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="main-content">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: #fff; padding: 20px; border-radius: 8px; border: 1px solid var(--border-color);">
                        <div>
                            <h2 style="color: var(--text-color); margin: 0;">Panel de Auditoría Avanzada</h2>
                            <p style="color: gray; margin: 5px 0 0 0;">Sesión activa como Administrador Principal</p>
                        </div>
                        <div>
                            <form action="vaciar_bd.php" method="POST" style="display: inline-block;" onsubmit="
                                let clave = prompt('⚠️ ¡ZONA DE PELIGRO! ⚠️\nEsta acción eliminará de forma PERMANENTE todos los expedientes del sistema.\n\nPor favor, introduzca la clave única de confirmación:');
                                if (clave === null) { 
                                    return false; 
                                } else if (clave !== 'admin') { 
                                    alert('❌ Clave incorrecta. Operación de vaciado cancelada.'); 
                                    return false; 
                                }
                                return true;
                            ">
                                <button type="submit" name="solicitar_vaciado" class="btn btn-danger" style="background-color: #b91c1c; color: white; padding: 10px 15px; border-radius: 6px; font-weight: bold; margin-right: 10px; font-size: 14px; border: none; cursor: pointer;">
                                    🗑️ Vaciar Base de Datos
                                </button>
                            </form>

                            <a href="admin.php?logout=1" class="btn btn-nav" style="background: #475569; color: white; padding: 10px 15px; border-radius: 6px; text-decoration: none; font-size: 14px; display: inline-block;">
                                ❌ Cerrar Sesión Admin
                            </a>
                        </div>
                    </div>

                    <?php if (isset($_GET['updated'])): ?>
                        <div style="background:#def7ec; color:var(--success-color); padding:15px; border-radius:8px; margin-bottom:20px; font-weight:bold; border:1px solid #a7f3d0;">
                            ✅ ¡El expediente de usuario ha sido auditado y guardado con éxito!
                        </div>
                    <?php endif; ?>

                    <?php if ($usuario_seleccionado): ?>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id_registro" value="<?php echo $usuario_seleccionado['id']; ?>">
                            
                            <h3 style="margin-bottom:20px; color:var(--primary-color);">Modificando Expediente ID #<?php echo $usuario_seleccionado['id']; ?></h3>

                            <div class="grid-forms">
                                <div>
                                    <fieldset>
                                        <legend>Datos Personales y Laborales (Paso 1)</legend>
                                        <div class="form-group">
                                            <label>Nombre y Apellido:</label>
                                            <input type="text" name="nombre_apellido" value="<?php echo htmlspecialchars($usuario_seleccionado['nombre_apellido'] ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Cédula:</label>
                                            <input type="text" name="cedula" value="<?php echo htmlspecialchars($usuario_seleccionado['cedula'] ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Fecha Nacimiento:</label>
                                            <input type="date" name="fecha_nacimiento" value="<?php echo htmlspecialchars($usuario_seleccionado['fecha_nacimiento'] ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Dirección Personal:</label>
                                            <input type="text" name="direccion_personal" value="<?php echo htmlspecialchars($usuario_seleccionado['direccion_personal'] ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group" style="margin-top:10px;">
                                            <label>Empresa:</label>
                                            <input type="text" name="empresa_nombre" value="<?php echo htmlspecialchars($usuario_seleccionado['empresa_nombre'] ?? ''); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Actividad Comercial:</label>
                                            <input type="text" name="empresa_actividad" value="<?php echo htmlspecialchars($usuario_seleccionado['empresa_actividad'] ?? ''); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Dirección Empresa:</label>
                                            <input type="text" name="empresa_direccion" value="<?php echo htmlspecialchars($usuario_seleccionado['empresa_direccion'] ?? ''); ?>">
                                        </div>
                                    </fieldset>

                                    <fieldset>
                                        <legend>Asignación y Contacto (Paso 2 y 3)</legend>
                                        <div class="form-group">
                                            <label>Sección de Ingreso Actual:</label>
                                            <select name="seccion_ingreso" style="width:100%; padding:8px; border-radius:6px; border:1px solid var(--border-color);">
                                                <option value="Niños" <?php echo ($usuario_seleccionado['seccion_ingreso'] == 'Niños') ? 'selected' : ''; ?>>Niños</option>
                                                <option value="Adolescentes" <?php echo ($usuario_seleccionado['seccion_ingreso'] == 'Adolescentes') ? 'selected' : ''; ?>>Adolescentes</option>
                                                <option value="Mayores" <?php echo ($usuario_seleccionado['seccion_ingreso'] == 'Mayores') ? 'selected' : ''; ?>>Mayores</option>
                                            </select>
                                        </div>
                                        <div class="form-group" style="margin-top:10px;">
                                            <label>¿Es mayor de edad?</label><br>
                                            <input type="radio" name="es_mayor" value="Si" <?php echo ($usuario_seleccionado['es_mayor'] == 'Si') ? 'checked' : ''; ?>> Sí
                                            <input type="radio" name="es_mayor" value="No" <?php echo ($usuario_seleccionado['es_mayor'] == 'No') ? 'checked' : ''; ?> style="margin-left:15px;"> No
                                        </div>
                                        <div class="form-group" style="margin-top:10px;">
                                            <label>Teléfono:</label>
                                            <input type="text" name="telefono" value="<?php echo htmlspecialchars($usuario_seleccionado['telefono'] ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Comentarios Internos:</label>
                                            <textarea name="comentarios" rows="3"><?php echo htmlspecialchars($usuario_seleccionado['comentarios'] ?? ''); ?></textarea>
                                        </div>
                                    </fieldset>
                                </div>

                                <div>
                                    <fieldset style="border-color: #fcd34d;">
                                        <legend style="color:#d97706;">Seguridad de Acceso (Paso 4)</legend>
                                        <p style="font-size:12px; color:gray; margin:0 0 10px 0;">Las contraseñas se almacenan encriptadas. Si deja este espacio en blanco, se conservará la contraseña actual.</p>
                                        <div class="form-group">
                                            <label>Asignar Nueva Clave de Acceso:</label>
                                            <input type="password" name="nueva_clave" placeholder="Escriba aquí para cambiarla obligatoriamente">
                                        </div>
                                    </fieldset>

                                    <fieldset style="border-color: #fca5a5;">
                                        <legend style="color:var(--danger-color);">Informes y Reportes Técnicos (Paso 5)</legend>
                                        <div class="form-group">
                                            <label>Ubicación de Incidencia:</label>
                                            <input type="text" name="reclamo_direccion" value="<?php echo htmlspecialchars($usuario_seleccionado['reclamo_direccion'] ?? ''); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Informe de Reporte:</label>
                                            <textarea name="reclamo_informe" rows="3"><?php echo htmlspecialchars($usuario_seleccionado['reclamo_informe'] ?? ''); ?></textarea>
                                        </div>
                                    </fieldset>

                                    <fieldset style="border-color: #a7f3d0;">
                                        <legend style="color:var(--success-color);">Fotografía Oficial de Identidad (Paso 6)</legend>
                                        <div style="text-align: center; background: #f8fafc; padding: 15px; border-radius: 6px;">
                                            <?php if(!empty($usuario_seleccionado['foto_ruta']) && file_exists($usuario_seleccionado['foto_ruta'])): ?>
                                                <img src="<?php echo $usuario_seleccionado['foto_ruta']; ?>" style="max-width:140px; max-height:140px; border-radius:6px; box-shadow:0 2px 4px rgba(0,0,0,0.1); display:block; margin:0 auto 10px auto;">
                                                <a href="admin.php?eliminar_foto_id=<?php echo $usuario_seleccionado['id']; ?>" class="btn" style="background:#ef4444; color:white; padding:5px 10px; font-size:11px; text-decoration:none; border-radius:4px; font-weight:bold;" onclick="return confirm('¿Eliminar esta foto del servidor físico?');">❌ Eliminar Foto Física</a>
                                            <?php else: ?>
                                                <span style="color:gray; font-size:13px; display:block; padding:20px 0;">⚠️ Este usuario no posee captura fotográfica adjuntada.</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="form-group" style="margin-top:15px;">
                                            <label>Subir nueva fotografía (Reemplazará la actual si existe):</label>
                                            <input type="file" name="nueva_foto" accept="image/*" style="border:1px dashed var(--border-color); padding:10px; width:100%; background:#fff;">
                                        </div>
                                    </fieldset>

                                    <div style="margin-top: 20px; text-align: right;">
                                        <button type="submit" name="actualizar_registro" class="btn btn-success" style="padding: 12px 30px; font-size: 16px;">💾 Guardar Cambios como Admin</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    <?php else: ?>
                        <div style="text-align: center; padding: 60px 20px; color: gray; border: 2px dashed var(--border-color); border-radius: 8px;">
                            <span style="font-size: 40px;">⬅️</span>
                            <p style="margin-top: 10px;">Por favor, seleccione un usuario de la barra lateral izquierda o use el filtro por cédula para auditar o corregir su información.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        <?php endif; ?>
    </div>
</body>
</html>