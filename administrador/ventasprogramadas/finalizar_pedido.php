<?php 
require_once '../../db.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Actualizar el estado a finalizado y la fecha de entrega
    $sql = "UPDATE pedidos SET estado='finalizado', fecha_entrega=NOW() WHERE id=$id";
    if ($conexion->query($sql) === TRUE) {
        echo "¡Pedido finalizado!";
    } else {
        echo "Error al finalizar el pedido: " . $conexion->error;
    }
} else {
    echo "ID de pedido no recibido.";
}

$conexion->close();
?>