<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Historial de Ventas</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <h2>Historial de Ventas</h2>
  <table border="1">
    <thead><tr><th>Cliente</th><th>Producto</th><th>Fecha</th><th>Hora</th><th>Cantidad</th></tr></thead>
    <tbody>
      <?php
        $result = mysqli_query($conn, "SELECT * FROM pedidos WHERE fecha_pedido <= CURDATE()");
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr><td>{$row['cliente']}</td><td>{$row['producto']}</td><td>{$row['fecha']}</td><td>{$row['hora']}</td><td>{$row['cantidad']}</td></tr>";
        }
      ?>
    </tbody>
  </table>
</body>
</html>
