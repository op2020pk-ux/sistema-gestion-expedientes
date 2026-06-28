-- 1. Eliminamos la base de datos anterior para no dejar basura si existe
DROP DATABASE IF EXISTS bd_asignacion;

-- 2. Creamos y usamos la base de datos correcta que busca tu PHP
CREATE DATABASE IF NOT EXISTS st_database;
USE st_database;

-- 3. Creamos la tabla registros dentro de st_database
CREATE TABLE IF NOT EXISTS registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_apellido VARCHAR(150),
    cedula VARCHAR(50),
    fecha_nacimiento DATE,
    direccion_personal TEXT,
    empresa_nombre VARCHAR(150),
    empresa_actividad VARCHAR(150),
    empresa_direccion TEXT,
    seccion_ingreso VARCHAR(50),
    es_mayor VARCHAR(2),
    telefono VARCHAR(50),
    comentarios TEXT,
    clave_acceso VARCHAR(255),
    reclamo_direccion TEXT,
    reclamo_informe TEXT,
    foto_ruta VARCHAR(255),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertamos algunos registros de ejemplo en la tabla de 
-- registros para que puedas probar la funcionalidad de tu aplicación.
-- que puedas probar la funcionalidad de tu aplicación.

INSERT INTO registros (
    nombre_apellido, cedula, fecha_nacimiento, direccion_personal, 
    empresa_nombre, empresa_actividad, empresa_direccion, 
    seccion_ingreso, es_mayor, telefono, comentarios, 
    clave_acceso, reclamo_direccion, reclamo_informe, foto_ruta
) VALUES 
('Carlos Mendoza', 'V-15342891', '1985-04-12', 'Av. Bolívar, Sector Centro, Casa 45', 'Inversiones Alpa', 'Distribución de Alimentos', 'Zona Industrial II', 'Almacén', 'SÍ', '0412-5551234', 'Ninguno', '$2y$10$e0myZ...encriptada1', 'N/A', 'N/A', 'uploads/carlos_m.jpg'),
('María Rodríguez', 'V-18923456', '1990-08-22', 'Calle Páez, Urb. Las Mercedes, Apto 2B', 'TecnoMundo C.A.', 'Soporte Técnico', 'Centro Comercial El Limón', 'Soporte', 'SÍ', '0424-5555678', 'Requiere inducción', '$2y$10$e0myZ...encriptada2', 'N/A', 'N/A', 'uploads/maria_r.jpg'),
('José Gregorio Pérez', 'V-12456789', '1978-01-05', 'Barrio San José, Calle 3, Nro 12', 'Recicladora Aragua', 'Reciclaje de Materiales', 'Carretera Nacional', 'Planta', 'SÍ', '0416-5559876', 'Personal obrero', '$2y$10$e0myZ...encriptada3', 'Calle 3 San José', 'Falta de contenedor cercano', 'uploads/jose_p.jpg'),
('Ana Karina Gómez', 'V-22345123', '1995-11-30', 'Residencias El Roble, Torre A, Piso 4', 'Comercializadora Express', 'Ventas al mayor', 'Av. Las Delicias', 'Administración', 'SÍ', '0414-5554321', 'Pasante universitaria', '$2y$10$e0myZ...encriptada4', 'N/A', 'N/A', 'uploads/ana_g.jpg'),
('Luis Eduardo Alejandro', 'V-20111222', '1992-06-15', 'Urb. Los Samanes, Calle Principal', 'Burgers Distribución', 'Alimentos rápidos', 'Sector La Chapa', 'Despacho', 'SÍ', '0412-5550011', 'Horario nocturno', '$2y$10$e0myZ...encriptada5', 'Sector La Chapa', 'Retraso en entrega de insumos', 'uploads/luis_a.jpg'),
('Diana Carolina Lugo', 'V-25678901', '1998-03-25', 'Calle Mariño, Edif. Central, Piso 1', 'Ferretería El Candado', 'Venta de Materiales', 'Av. Intercomunal', 'Atención al Cliente', 'SÍ', '0424-5552233', 'Medio turno', '$2y$10$e0myZ...encriptada6', 'N/A', 'N/A', 'uploads/diana_l.jpg'),
('Manuel Vicente Torres', 'V-14555666', '1982-09-09', 'Sector La Estación, Casa Nro 88', 'Textiles Unidos', 'Manufactura', 'Zona Industrial I', 'Producción', 'SÍ', '0416-5554455', 'Fijo', '$2y$10$e0myZ...encriptada7', 'N/A', 'N/A', 'uploads/manuel_t.jpg'),
('Patricia Estefanía Silva', 'V-27888999', '2001-07-14', 'Urb. Guasimal, Manzana D', 'Innova Software', 'Desarrollo de Sistemas', 'Oficentro Virtual', 'Desarrollo', 'SÍ', '0414-5556677', 'Trabajo remoto', '$2y$10$e0myZ...encriptada8', 'N/A', 'N/A', 'uploads/patricia_s.jpg'),
('Francisco Javier Rivas', 'V-16123456', '1986-12-05', 'Casco Central, Av. 5, entre 3 y 4', 'AutoRepuestos Lara', 'Automotriz', 'Av. Francisco de Miranda', 'Ventas', 'SÍ', '0412-5558899', 'Reingreso', '$2y$10$e0myZ...encriptada9', 'Av. Miranda', 'Falla en el inventario del sistema', 'uploads/francisco_r.jpg'),
('Gabriela Alejandra Díaz', 'V-24111333', '1996-02-18', 'Urb. Caña de Azúcar, Sector 4', 'Logística Todo Terreno', 'Transporte y Carga', 'Variante San Diego', 'Logística', 'SÍ', '0424-5550099', 'Coordinadora', '$2y$10$e0myZ...encriptada10', 'N/A', 'N/A', 'uploads/gabriela_d.jpg');
('Ricardo José Chirinos', 'V-19444555', '1991-10-02', 'Sector El Castaño, Calle Las Flores, Casa 12', 'Suministros Industriales', 'Venta de repuestos', 'Zona Industrial II', 'Despacho', 'SÍ', '0412-5553344', 'Posee licencia de conducir de 5ta', '$2y$10$e0myZ...encriptada11', 'N/A', 'N/A', 'uploads/ricardo_c.jpg'),
('Elena Beatriz Mendoza', 'V-21333444', '1994-05-17', 'Urb. Madre María, Manzana H, Casa 5', 'Inversiones Globales', 'Servicios Comerciales', 'Av. Bolívar Este', 'Atención al Cliente', 'SÍ', '0424-5557788', 'Disponibilidad inmediata', '$2y$10$e0myZ...encriptada12', 'N/A', 'N/A', 'uploads/elena_m.jpg'),
('Alejandro Javier Colmenares', 'V-11222333', '1975-03-20', 'Barrio Bolívar, Calle Principal, Nro 44', 'Materiales Aragua 2000', 'Ferretería y Construcción', 'Carretera Nacional', 'Almacén', 'SÍ', '0416-5551122', 'Ninguno', '$2y$10$e0myZ...encriptada13', 'Carretera Nacional', 'Retraso por corte de energía eléctrica', 'uploads/alejandro_c.jpg'),
('Vanessa Valentina Ortiz', 'V-26555666', '1999-12-12', 'Residencias El Centro, Torre B, Apto 6-D', 'Soluciones Digitales C.A.', 'Desarrollo Web', 'Centro Profesional Plaza', 'Desarrollo', 'SÍ', '0414-5559900', 'Pasante de informática', '$2y$10$e0myZ...encriptada14', 'N/A', 'N/A', 'uploads/vanessa_o.jpg'),
('Yorman Daniel Silva', 'V-23111444', '1996-07-08', 'Sector La Chapa, Calle 4, Casa 23', 'Alimentos Express', 'Distribución de comida', 'Av. Intercomunal', 'Transporte', 'SÍ', '0412-5552211', 'Horario rotativo', '$2y$10$e0myZ...encriptada15', 'N/A', 'N/A', 'uploads/yorman_s.jpg');