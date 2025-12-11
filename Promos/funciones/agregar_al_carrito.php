<?php
session_start();
include("db.php");

if (!isset($_SESSION['usuario_id'])) {
    echo "Debes iniciar sesión para comprar.";
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$id_producto = intval($_GET['id'] ?? 0);

if ($id_producto <= 0) {
    echo "ID de producto inválido.";
    exit();
}

// Verificar si el usuario ya tiene un pedido pendiente (sin fecha de entrega)
$query = "SELECT id FROM pedidos WHERE id_usuario = ? AND fecha_entrega IS NULL ORDER BY fecha_pedido DESC LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $id_pedido = $result->fetch_assoc()['id'];
} else {
    // Crear nuevo pedido
    $nombre = $_SESSION["usuario_nombre"] ?? "Cliente";
    $correo = $_SESSION["usuario_correo"] ?? "correo@cliente.com";
    $telefono = $_SESSION["telefono"] ?? "";
    $direccion = $_SESSION["direccion"] ?? "";
    $forma_pago = $_SESSION["formaPago"] ?? "efectivo";

    $insertPedido = "INSERT INTO pedidos (id_usuario, nombre_cliente, correo_cliente, telefono, direccion, forma_de_pago) 
                     VALUES (?, ?, ?, ?, ?, ?)";
    $stmt2 = $conn->prepare($insertPedido);
    $stmt2->bind_param("isssss", $id_usuario, $nombre, $correo, $telefono, $direccion, $forma_pago);

    if (!$stmt2->execute()) {
        echo "Error al crear el pedido: " . $stmt2->error;
        exit();
    }
    $id_pedido = $stmt2->insert_id;
}

// Obtener precio del producto
$queryProducto = "SELECT precio, nombre FROM productos WHERE id = ?";
$stmt3 = $conn->prepare($queryProducto);
$stmt3->bind_param("i", $id_producto);
$stmt3->execute();
$result3 = $stmt3->get_result();

if ($result3->num_rows > 0) {
    $producto = $result3->fetch_assoc();
    $precio = $producto['precio'];
    $nombre_producto = $producto['nombre'];

    // Verificar si el producto ya está en el carrito
    $queryCheck = "SELECT cantidad FROM detalle_pedido WHERE id_pedido = ? AND id_producto = ?";
    $stmtCheck = $conn->prepare($queryCheck);
    $stmtCheck->bind_param("ii", $id_pedido, $id_producto);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        $cantidad = $resultCheck->fetch_assoc()['cantidad'] + 1;
        $nuevo_subtotal = $precio * $cantidad;
        $update = $conn->prepare("UPDATE detalle_pedido SET cantidad = ?, subtotal = ? WHERE id_pedido = ? AND id_producto = ?");
        $update->bind_param("idii", $cantidad, $nuevo_subtotal, $id_pedido, $id_producto);
        $update->execute();
    } else {
        $cantidad = 1;
        $subtotal = $precio * $cantidad;
        $insert = $conn->prepare("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("iiidd", $id_pedido, $id_producto, $cantidad, $precio, $subtotal);
        $insert->execute();
    }

    // Actualizar sesión carrito
    $_SESSION['carrito'][$id_producto] = [
        'nombre' => $nombre_producto,
        'cantidad' => $cantidad,
        'precio' => $precio
    ];

    echo "✅ Producto agregado al carrito.";
} else {
    echo "❌ El producto no existe.";
}
?>
