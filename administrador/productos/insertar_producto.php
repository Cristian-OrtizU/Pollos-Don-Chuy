<?php
include("../../db.php");

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$categoria = $_POST['categoria_id'];

if (isset($_FILES['imagen'])) {
  $imagen = $_FILES['imagen']['name'];
  $ruta = '../imgs/' . $imagen;
  move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);

  $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria, imagen) 
                          VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("ssdss", $nombre, $descripcion, $precio, $categoria, $imagen);
  $stmt->execute();

  echo "Producto agregado correctamente";
  $stmt->close();
}

$conn->close();
?>
