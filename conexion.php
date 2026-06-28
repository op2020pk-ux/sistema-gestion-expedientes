<?php
$host = 'localhost';
$db   = 'ST_database'; // Aqui cambias la BD que creastes si es diferente.
$user = 'root';
$pass = ''; // Cambiar si tu WampServer tiene contraseña

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>