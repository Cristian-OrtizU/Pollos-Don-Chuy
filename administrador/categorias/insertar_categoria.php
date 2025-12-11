<?php
include("../../db.php");

$nombre = $_POST['nombre'];

if (empty($nombre)) {
  echo "El nombre de la categoría es obligatorio.";
  exit;
}

if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] != 0) {
  echo "Por favor selecciona una imagen para la categoría.";
  exit;
}

$imagen = $_FILES['imagen']['name'];
$ruta = '../imgs/' . $imagen;
move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);

$stmt = $conn->prepare("INSERT INTO categorias (nombre, imagen) VALUES (?, ?)");
$stmt->bind_param("ss", $nombre, $imagen);
$stmt->execute();

echo "Categoría agregada correctamente.";
?>

