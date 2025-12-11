<?php
include("../../db.php");

$categoria = $_GET['categoria'] ?? null;
if (!$categoria) {
  echo json_encode([]);
  exit;
}

$sql = "SELECT id, nombre, descripcion, precio, imagen FROM productos WHERE categoria = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $categoria);
$stmt->execute();
$result = $stmt->get_result();

$productos = [];
while ($row = $result->fetch_assoc()) {
  $productos[] = $row;
}

echo json_encode($productos);
?>