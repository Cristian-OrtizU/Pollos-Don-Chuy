<?php
require_once '../../db.php';

$fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : '';
$fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : '';

$sql = "SELECT p.id, p.nombre_cliente, p.fecha_entrega, 
               SUM(dp.cantidad) AS productos_comprados,
               SUM(dp.subtotal) AS total
        FROM pedidos p
        INNER JOIN detalle_pedido dp ON p.id = dp.id_pedido
        WHERE p.estado='finalizado'";

if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $sql .= " AND DATE(p.fecha_entrega) BETWEEN '$fecha_inicio' AND '$fecha_fin'";
}

$sql .= " GROUP BY p.id, p.nombre_cliente, p.fecha_entrega ORDER BY p.fecha_entrega DESC";

$resultado = $conexion->query($sql);

$ventas = [];
$total_ganancias = 0;

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $ventas[] = $row;
        $total_ganancias += $row['total'];
    }
}

echo json_encode([
    'ventas' => $ventas,
    'ganancias' => $total_ganancias
]);

$conexion->close();
?>
