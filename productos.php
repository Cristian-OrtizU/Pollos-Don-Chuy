<?php include("db.php"); ?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Productos</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <h2>Gestión de Productos</h2>

  <form id="productoForm">
    <input type="hidden" id="id_producto">
    <label>Nombre:</label>
    <input type="text" id="nombre"><br>

    <label>Descripción:</label>
    <input type="text" id="descripcion"><br>

    <label>Precio:</label>
    <input type="number" id="precio" step="0.01"><br>

    <label>Categoría:</label>
    <select id="categoria">
      <?php
        $result = mysqli_query($conn, "SELECT * FROM categorias");
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<option value='".$row['id']."'>".$row['nombre']."</option>";
        }
      ?>
    </select><br>

    <button type="button" onclick="insertarProducto()">Insertar</button>
    <button type="button" onclick="actualizarProducto()">Actualizar</button>
    <button type="button" onclick="eliminarProducto()">Eliminar</button>
  </form>

  <hr>

  <h3>Ver Productos</h3>
  <label>Filtrar por categoría:</label>
  <select id="filtroCategoria" onchange="cargarProductos()">
    <option value="todos">Todos</option>
    <?php
      $result = mysqli_query($conn, "SELECT * FROM categorias");
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='".$row['id']."'>".$row['nombre']."</option>";
      }
    ?>
  </select>

  <table border="1" id="tablaProductos">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Categoría</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

  <script src="script.js"></script>
</body>
</html>
