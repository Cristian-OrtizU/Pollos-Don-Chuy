<?php
session_start();
include "db.php";

$id_usuario = $_SESSION["usuario_id"] ?? null;
$nombre_cliente = $_SESSION["usuario_nombre"] ?? null;
$correo_cliente = $_SESSION["usuario_correo"] ?? null;
$telefono = $_POST["telefono"] ?? null;
$direccion = $_POST["direccion"] ?? null;
$forma_de_pago = $_POST["forma_de_pago"] ?? null;

if (!$id_usuario || !$nombre_cliente || !$correo_cliente) {
    echo json_encode(["mensaje" => "❌ Error: El usuario no está autenticado."]);
    exit();
}

// Insertar pedido automáticamente con los datos del usuario
$query = "INSERT INTO pedidos (id_usuario, nombre_cliente, correo_cliente, telefono, direccion, forma_de_pago, fecha_pedido) VALUES (?, ?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($query);
$stmt->bind_param("isssss", $id_usuario, $nombre_cliente, $correo_cliente, $telefono, $direccion, $forma_de_pago);

if ($stmt->execute()) {
    echo json_encode(["mensaje" => "✅ Pedido registrado correctamente."]);
} else {
    echo json_encode(["mensaje" => "❌ Error al registrar pedido.", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();

?>