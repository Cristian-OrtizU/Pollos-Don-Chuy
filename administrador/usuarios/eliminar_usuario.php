<?php
include '../../db.php';

$id = $_POST['id'];

if ($id) {
    $sql = "DELETE FROM usuarios WHERE id=? AND rol='admin'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        echo 'Usuario eliminado correctamente.';
    } else {
        echo 'Error: ' . $stmt->error;
    }

    $stmt->close();
} else {
    echo 'No se recibió el ID.';
}
?>
