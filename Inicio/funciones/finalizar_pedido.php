<?php
session_start();
include "db.php";

// Verificar sesión
$usuario_id = $_SESSION["usuario_id"] ?? 0;
if ($usuario_id == 0) {
    header("Location: login.php");
    exit();
}

// Obtener datos del usuario
$queryUser = "SELECT nombre, correo FROM usuarios WHERE id = ?";
$stmtUser = $conn->prepare($queryUser);
$stmtUser->bind_param("i", $usuario_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$user = $resultUser->fetch_assoc();

if (!$user) {
    die("Error: Usuario no encontrado.");
}

$nombre_cliente = $user["nombre"];
$correo_cliente = $user["correo"];

// Obtener datos de sesión (dirección, teléfono y forma de pago)
$telefono = $_SESSION['telefono'] ?? '';
$direccion = $_SESSION['direccion'] ?? '';
$formaPago = $_SESSION['formaPago'] ?? '';

// Validar datos
if (empty($telefono) || empty($direccion) || empty($formaPago)) {
    die("Error: Faltan datos de dirección, teléfono o forma de pago.");
}

// Insertar el pedido con estado 'pendiente'
$query = "INSERT INTO pedidos (id_usuario, nombre_cliente, correo_cliente, telefono, direccion, forma_de_pago, estado) 
          VALUES (?, ?, ?, ?, ?, ?, 'pendiente')";
$stmt = $conn->prepare($query);
$stmt->bind_param("isssss", 
    $usuario_id, 
    $nombre_cliente, 
    $correo_cliente, 
    $telefono, 
    $direccion, 
    $formaPago
);
$stmt->execute();

$id_pedido = $stmt->insert_id;

// Insertar detalle_pedido (debes tener datos de productos en algún lado, por ejemplo, en una tabla temporal o en la sesión)
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    $_SESSION['error'] = "⚠️ No hay productos en el carrito.";
    header("Location: ../vistas/index.php"); // Ajusta la ruta a la página donde se muestra el carrito
    exit();
}


foreach ($_SESSION['carrito'] as $item) {
    $id_producto = $item['id_producto'];
    $cantidad = $item['cantidad'];
    
    // Obtener precio actual del producto
    $queryPrecio = "SELECT precio FROM productos WHERE id = ?";
    $stmtPrecio = $conn->prepare($queryPrecio);
    $stmtPrecio->bind_param("i", $id_producto);
    $stmtPrecio->execute();
    $resultPrecio = $stmtPrecio->get_result();
    $producto = $resultPrecio->fetch_assoc();
    
    if (!$producto) {
        die("Error: Producto no encontrado.");
    }
    
    $precio_unitario = $producto['precio'];
    $subtotal = $precio_unitario * $cantidad;

    // Insertar en detalle_pedido
    $queryDetalle = "INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario, subtotal)
                     VALUES (?, ?, ?, ?, ?)";
    $stmtDetalle = $conn->prepare($queryDetalle);
    $stmtDetalle->bind_param("iiidd", $id_pedido, $id_producto, $cantidad, $precio_unitario, $subtotal);
    $stmtDetalle->execute();
}

// Limpiar carrito de sesión
unset($_SESSION['carrito']);
unset($_SESSION['direccion']);
unset($_SESSION['formaPago']);
unset($_SESSION['telefono']);

header("Location: ../vistas/index.php");
exit();
?>
