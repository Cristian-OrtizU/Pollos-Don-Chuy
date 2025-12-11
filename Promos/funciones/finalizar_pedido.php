<?php
session_start();
include "db.php";

// Verificar sesión
$usuario_id = $_SESSION["usuario_id"] ?? 0;
if ($usuario_id == 0) {
    header("Location: ../login.html");
    exit();
}

// Obtener datos de la sesión
$telefono = $_SESSION['telefono'] ?? '';
$direccion = $_SESSION['direccion'] ?? '';
$formaPago = $_SESSION['formaPago'] ?? '';

if (empty($telefono) || empty($direccion) || empty($formaPago)) {
    die("Error: Faltan datos de dirección, teléfono o forma de pago.");
}

// Buscar el último pedido pendiente del usuario
$sql = "SELECT id FROM pedidos WHERE id_usuario = ? AND fecha_entrega IS NULL ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$pedido = $result->fetch_assoc();

if (!$pedido) {
    die("⚠️ No hay un pedido pendiente para finalizar.");
}

$id_pedido = $pedido['id'];

// Actualizar el pedido: asignar fecha_entrega y estado
$fecha_entrega = date("Y-m-d H:i:s");
$estado = "finalizado";

$sqlUpdate = "UPDATE pedidos SET fecha_entrega = ?, estado = ?, telefono = ?, direccion = ?, forma_de_pago = ? WHERE id = ?";
$stmtUpdate = $conn->prepare($sqlUpdate);
$stmtUpdate->bind_param("sssssi", $fecha_entrega, $estado, $telefono, $direccion, $formaPago, $id_pedido);

if ($stmtUpdate->execute()) {
    // Limpiar carrito y datos de sesión
    unset($_SESSION['carrito']);

    header("Location: ../vistas/index.php?pedido=finalizado");
    exit();
} else {
    die("❌ Error al finalizar el pedido: " . $stmtUpdate->error);
}
?>
