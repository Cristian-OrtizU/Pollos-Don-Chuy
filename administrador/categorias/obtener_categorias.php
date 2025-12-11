<?php 
include("../../db.php");

$query = "SELECT * FROM categorias";
$result = mysqli_query($conn, $query);

$categorias = array();
while ($row = mysqli_fetch_assoc($result)) {
  $categorias[] = $row;
}

echo json_encode($categorias);
?>