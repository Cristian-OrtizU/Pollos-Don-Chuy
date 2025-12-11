<?php
include("../../db.php");

$id = $_POST['id'];

// Obtener imagen actual
$sql = "SELECT imagen FROM productos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($imagen_actual);
$stmt->fetch();
$stmt->close();

// Eliminar imagen
if (file_exists("../imgs/$imagen_actual")) {
  unlink("../imgs/$imagen_actual");
}

// Eliminar producto
$sql = "DELETE FROM productos WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

echo "Producto eliminado correctamente";
$stmt->close();
$conn->close();
?>