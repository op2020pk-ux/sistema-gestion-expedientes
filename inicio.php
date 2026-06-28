<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión Centralizado - Inicio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body, html {
            width: 100%;
            height: 100%;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow: hidden;
            background-color: #0f172a;
        }

        /* Barra de Navegación integrada sutilmente en el Inicio */
        .navbar {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 20px;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            font-size: 1.3rem;
            font-weight: 800;
            color: #38bdf8;
            text-decoration: none;
            letter-spacing: 1px;
        }
        .navbar-links {
            display: flex;
            gap: 10px;
        }
        .btn-nav {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            color: #f8fafc;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.2s ease;
        }
        .btn-nav:hover {
            background: #38bdf8;
            color: #0f172a;
            border-color: #38bdf8;
        }

        /* Contenedor de fondo con tu imagen configurada */
        .welcome-bg {
            position: relative;
            width: 100%;
            height: 100%;
            
            /* CONFIGURADO: Tu archivo de imagen local */
            background-image: url('Fondo_gmail.png'); 
            
            background-size: cover;       /* Cubre toda la pantalla sin deformarse */
            background-position: center;  /* Centra la imagen */
            background-repeat: no-repeat; /* Evita repeticiones */
            
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        /* Capa superpuesta oscura para que los textos blancos resalten espectacular */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.65);
            z-index: 1;
        }

        /* Contenedor del contenido con animación fluida */
        .content {
            position: relative;
            z-index: 2;
            color: #ffffff;
            max-width: 600px;
            animation: fadeIn 1.5s ease-out forwards;
        }

        /* Monograma superior reflectivo */
        .logo-icon {
            width: 85px;
            height: 85px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(56, 189, 248, 0.6);
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            font-weight: bold;
            color: #38bdf8;
            margin-bottom: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(4px);
        }

        h1 {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-shadow: 2px 4px 15px rgba(0, 0, 0, 0.6);
            margin-bottom: 10px;
        }

        p {
            font-size: 1.3rem;
            color: #94a3b8;
            margin-bottom: 40px;
            text-shadow: 1px 1px 8px rgba(0, 0, 0, 0.5);
            font-weight: 400;
        }

        /* Botón ingresar estilo Neo-UI */
        .btn-ingresar {
            display: inline-block;
            background: #38bdf8;
            color: #0f172a;
            padding: 16px 40px;
            font-size: 1.15rem;
            font-weight: bold;
            text-decoration: none;
            border-radius: 50px;
            box-shadow: 0 8px 25px rgba(56, 189, 248, 0.3);
            transition: all 0.3s ease;
        }

        .btn-ingresar:hover {
            background: #0ea5e9;
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(56, 189, 248, 0.5);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="inicio.php" class="navbar-brand">OP Soluciones</a>
        <div class="navbar-links">
            <a href="index.php" class="btn-nav">Consultas</a>
            <a href="formulario1.php" class="btn-nav">Datos</a>
            <a href="formulario2.php" class="btn-nav">Sección</a>
            <a href="formulario3.php" class="btn-nav">Contacto</a>
            <a href="formulario4.php" class="btn-nav">Clave</a>
            <a href="formulario5.php" class="btn-nav">Reclamos</a>
            <a href="formulario6.php" class="btn-nav">Seguridad</a>
            <a href="admin.php" class="btn-nav" style="border-color: #38bdf8;">Configuración / Admin</a>
        </div>
    </div>

    <div class="welcome-bg">
        <div class="overlay"></div>
        <div class="content">
            <div class="logo-icon">OP</div>
            <h1>OP Soluciones</h1>
            <p>Sistema de Gestión Centralizado</p>
            <a href="index.php" class="btn-ingresar">Ingresar al Sistema ➔</a>
        </div>
    </div>

</body>
</html>