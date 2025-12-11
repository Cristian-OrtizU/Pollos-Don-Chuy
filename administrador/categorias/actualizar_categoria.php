<?php
include("../../db.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];

$imagen = null;

// Si hay una nueva imagen
if (isset($_FILES['imagen']) && $_FILES['imagen']['size'] > 0) {
  $result = mysqli_query($conn, "SELECT imagen FROM categorias WHERE id=$id");
  $row = mysqli_fetch_assoc($result);
  if ($row && $row['imagen']) {
    $rutaAnterior = '../imgs/' . $row['imagen'];
    if (file_exists($rutaAnterior)) {
      unlink($rutaAnterior); // elimina la imagen anterior
    }
  }

  // Renombrar imagen para evitar conflictos
  $imgName = time() . '_' . basename($_FILES['imagen']['name']);
  $tmpName = $_FILES['imagen']['tmp_name'];
  $ruta = '../imgs/' . $imgName;

  if (move_uploaded_file($tmpName, $ruta)) {
    $imagen = $imgName;
  } else {
    echo "Error al subir la imagen.";
    exit;
  }
}

// Construir query
if ($imagen) {
  $query = "UPDATE categorias SET nombre='$nombre', imagen='$imagen' WHERE id=$id";
} else {
  $query = "UPDATE categorias SET nombre='$nombre' WHERE id=$id";
}

if (mysqli_query($conn, $query)) {
  echo "Categoría actualizada correctamente.";
} else {
  echo "Error al actualizar categoría: " . mysqli_error($conn);
}

?>

