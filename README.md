# Sistema de Gestión de Expedientes - OP Soluciones

Sistema web modular diseñado para la administración integral de expedientes. Este proyecto permite un flujo de trabajo automatizado, desde la captura de datos personales hasta la generación de reportes técnicos y auditoría administrativa.

## 🚀 Características Principales

* **Flujo de Registro (Wizard):** Interfaz paso a paso para la captura eficiente de información:
    * **Pasos 1-6:** Captura de datos personales, laborales, asignación de secciones, validación de estado legal, credenciales de acceso, reporte de incidencias y carga de fotografía oficial.

* **Panel de Administración:**
    * Gestión de usuarios (edición/eliminación).
    * Control de acceso seguro mediante sesiones.
    * Funcionalidad de mantenimiento para vaciado total de base de datos y limpieza de archivos físicos.

* **Sistema de Reportes:** 
    * Generación automática de expedientes individuales y reportes generales en formato PDF.

* **Seguridad:** 
    * Protección de credenciales con `password_hash` (bcrypt) y manejo de subidas de archivos validadas.

* **Seguridad y Acceso Administrativo:**
    * El sistema cuenta con un **Módulo de Auditoría** protegido. Para acceder a las funciones de administración y gestión de expedientes, es necesario autenticarse con la clave maestra: `admin`.

## 🛠️ Tecnologías

* **Backend:** PHP 8.x con PDO.
* **Base de Datos:** MySQL (`ST_database`).
* **Frontend:** CSS3 (Diseño responsivo).
* **Librerías:** FPDF (Reportes), PHPMailer (opcional).

## 📸 Vista Previa
![Sistema de Gestión OP Soluciones](qw.png)

## 📦 Estructura del Proyecto

| Archivo | Función |
| :--- | :--- |
| `conexion.php` | Configuración de conexión PDO. |
| `admin.php` | Panel principal de administración y auditoría. |
| `formulario[1-6].php` | Módulos del flujo de registro. |
| `generar_pdf.php` | Motor de reportes dinámicos. |
| `vaciar_bd.php` | Mantenimiento y limpieza del sistema. |
| `/uploads` | Almacenamiento seguro de fotografías. |

## ⚙️ Instalación

1. Asegúrate de tener un servidor local (ej. XAMPP).
2. Importa el archivo `ST_database.sql` en tu gestor de base de datos (phpMyAdmin).
3. Configura tus credenciales en `conexion.php`.
4. El sistema creará automáticamente la carpeta `/uploads` al subir la primera foto.

## 👤 Autor
* **OP Soluciones** - Desarrollo de Software a medida.
    * **Desarrollado por:** Omar Pinto.
    * **Contacto:** Para mayor información, puedes escribirme al correo: **sistema.edu.op@gmail.com**.