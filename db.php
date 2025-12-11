<?php
$host = "localhost";
$user = "root";
$pass = ""; // Ajusta si tienes contraseña
$db = "CHICKEN"; // Aquí confirmamos que usa la base correcta

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error){
    die("❌ Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8"); // Compatibilidad con caracteres especiales
?>
