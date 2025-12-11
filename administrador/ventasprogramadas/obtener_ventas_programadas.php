<?php
require_once '../../db.php';

$nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';

if ($nombre !== '') {
    $query = "SELECT * FROM pedidos WHERE nombre_cliente LIKE ?";
    $stmt = $conexion->prepare($query);
    $like_nombre = "%$nombre%";
    $stmt->bind_param("s", $like_nombre);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $query = "SELECT * FROM pedidos";
    $resultado = $conexion->query($query);
}

$pedidos = array();

while ($row = $resultado->fetch_assoc()) {
    $pedidos[] = $row;
}

echo json_encode($pedidos);

$conexion->close();
?>

