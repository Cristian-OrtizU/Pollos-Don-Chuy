<?php
include '../../db.php';

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contraseña = $_POST['contraseña'];

if ($nombre && $correo && $contraseña) {
    $hash = password_hash($contraseña, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (nombre, correo, contraseña, rol) VALUES (?, ?, ?, 'admin')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $nombre, $correo, $hash);

    if ($stmt->execute()) {
        echo 'Usuario agregado correctamente.';
    } else {
        echo 'Error: ' . $stmt->error;
    }

    $stmt->close();
} else {
    echo 'Todos los campos son obligatorios.';
}
?>
