<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $contraseña = $_POST["contraseña"];

    if (empty($usuario) || empty($contraseña)) {
        $_SESSION["error"] = "Por favor, complete todos los campos.";
        header("Location: login.php");
        exit();
    }

    $sql = "SELECT id, nombre, correo, contraseña, rol FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($contraseña, $row["contraseña"])) {
        $_SESSION["usuario_id"] = $row["id"];
        $_SESSION["usuario_nombre"] = $row["nombre"];
        $_SESSION["usuario_correo"] = $row["correo"]; // <- AGREGA ESTA LÍNEA
        $_SESSION["usuario_rol"] = $row["rol"];

        if (strtolower($row["rol"]) === "admin") {
            header("Location: administrador/admin.php");
            exit();
        } else {
            header("Location: /PROYECTO/Inicio/vistas/index.php");
            exit();
        }
    } else {
        $_SESSION["error"] = "⚠️ Contraseña incorrecta.";
        header("Location: login.php");
        exit();
    }
} else {
    $_SESSION["error"] = "⚠️ Usuario no registrado.";
    header("Location: login.php");
    exit();
}

}
?>
