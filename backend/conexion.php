<?php
// conexion.php - conexión a MySQL para XAMPP
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'biblioteca_bohemia';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
// Establecer codificación
$conn->set_charset("utf8");
?>
