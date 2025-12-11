<?php
include '../../db.php';

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contraseña = $_POST['contraseña'];

if ($id && $nombre && $correo) {
    if ($contraseña) {
        // Si se proporcionó nueva contraseña, actualizarla también
        $hash = password_hash($contraseña, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nombre=?, correo=?, contraseña=? WHERE id=? AND rol='admin'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssi', $nombre, $correo, $hash, $id);
    } else {
        // Sin nueva contraseña
        $sql = "UPDATE usuarios SET nombre=?, correo=? WHERE id=? AND rol='admin'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssi', $nombre, $correo, $id);
    }

    if ($stmt->execute()) {
        echo 'Usuario actualizado correctamente.';
    } else {
        echo 'Error: ' . $stmt->error;
    }

    $stmt->close();
} else {
    echo 'Faltan datos obligatorios.';
}
?>