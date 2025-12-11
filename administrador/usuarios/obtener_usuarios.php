<?php
include '../../db.php';

$sql = "SELECT id, nombre, correo FROM usuarios WHERE rol = 'admin'";
$result = $conn->query($sql);

$usuarios = [];
while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}

echo json_encode($usuarios);
?>
