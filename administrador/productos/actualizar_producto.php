<?php
include("../../db.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$categoria = $_POST['categoria_id'];

// Obtener la imagen actual
$sql = "SELECT imagen FROM productos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($imagen_actual);
$stmt->fetch();
$stmt->close();

// Si se sube una nueva imagen, reemplazarla
if (isset($_FILES['imagen']) && $_FILES['imagen']['name'] != '') {
  // Eliminar imagen anterior
  if (file_exists("../imgs/$imagen_actual")) {
    unlink("../imgs/$imagen_actual");
  }

  $imagen = $_FILES['imagen']['name'];
  move_uploaded_file($_FILES['imagen']['tmp_name'], "../imgs/$imagen");
} else {
  $imagen = $imagen_actual;
}

// Corregido: usa la columna 'categoria' en la base de datos
$sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, categoria=?, imagen=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdssi", $nombre, $descripcion, $precio, $categoria, $imagen, $id);
$stmt->execute();

echo "Producto actualizado correctamente";
$stmt->close();
$conn->close();
?>
