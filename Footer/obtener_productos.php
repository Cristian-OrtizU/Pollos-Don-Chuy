<?php
// funciones/obtener_productos.php

function obtenerProductosDelUsuario($conn, $id_usuario) {
    $sql = "SELECT 
                dp.id_producto, 
                p.nombre, 
                p.descripcion, 
                p.precio, 
                p.imagen, 
                dp.cantidad, 
                dp.subtotal 
            FROM pedidos pe
            INNER JOIN detalle_pedido dp ON pe.id = dp.id_pedido
            INNER JOIN productos p ON p.id = dp.id_producto
            WHERE pe.id_usuario = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado;
}
?>
