<?php
include("../../db.php");

$id = intval($_POST['id']); // Sanitiza el id

// Verificar si la categoría tiene productos relacionados
$queryProductos = "SELECT COUNT(*) AS total FROM productos WHERE categoria = ?";
$stmt = mysqli_prepare($conn, $queryProductos);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultProductos = mysqli_stmt_get_result($stmt);
$rowProductos = mysqli_fetch_assoc($resultProductos);

if ($rowProductos['total'] > 0) {
  echo "No se puede eliminar la categoría porque tiene productos relacionados.";
  exit;
}

// Obtener la imagen de la categoría
$queryImagen = "SELECT imagen FROM categorias WHERE id = ?";
$stmtImg = mysqli_prepare($conn, $queryImagen);
mysqli_stmt_bind_param($stmtImg, "i", $id);
mysqli_stmt_execute($stmtImg);
$resultImg = mysqli_stmt_get_result($stmtImg);
$row = mysqli_fetch_assoc($resultImg);

if ($row && $row['imagen']) {
  $rutaImagen = '../imgs/' . $row['imagen'];
  if (file_exists($rutaImagen)) {
    unlink($rutaImagen);
  }
}

// Eliminar la categoría
$queryDelete = "DELETE FROM categorias WHERE id = ?";
$stmtDel = mysqli_prepare($conn, $queryDelete);
mysqli_stmt_bind_param($stmtDel, "i", $id);
if (mysqli_stmt_execute($stmtDel)) {
  echo "Categoría eliminada correctamente.";
} else {
  echo "Error al eliminar categoría: " . mysqli_error($conn);
}
?>