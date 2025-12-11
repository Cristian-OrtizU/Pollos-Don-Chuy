<?php
session_start();
require 'db.php'; 

$data = json_decode(file_get_contents('php://input'), true);

$id_usuario = $_SESSION['usuario_id'] ?? null;
$direccion = $data['direccion'] ?? '';
$forma_de_pago = $data['forma_pago'] ?? '';
$telefono = $data['telefono'] ?? '';

if (!$id_usuario || empty($direccion) || empty($telefono) || empty($forma_de_pago)) {
    echo json_encode(['mensaje' => '❌ Faltan datos para completar la dirección']);
    exit();
}

// Guardar en sesión
$_SESSION['direccion'] = $direccion;
$_SESSION['formaPago'] = $forma_de_pago;
$_SESSION['telefono'] = $telefono;

// Actualizar la base de datos
$sql = "UPDATE pedidos SET direccion = ?, forma_de_pago = ?, telefono = ? WHERE id_usuario = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $direccion, $forma_de_pago, $telefono, $id_usuario);

if (!$stmt->execute()) {
    echo json_encode(['mensaje' => '❌ Error en SQL', 'error' => $stmt->error]);
    exit();
}

echo json_encode(['mensaje' => '✅ Dirección guardada correctamente']);
$stmt->close();
$conn->close();
?>
