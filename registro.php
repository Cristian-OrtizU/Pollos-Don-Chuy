<?php
session_start();
include "db.php"; // tu archivo de conexión

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir datos
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $contraseña = $_POST["contraseña"];

    // Validar campos vacíos (básico)
    if (empty($nombre) || empty($correo) || empty($contraseña)) {
        $_SESSION["error"] = "Todos los campos son obligatorios.";
        header("Location: login.php");
        exit();
    }

    // Validar correo (simple)
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["error"] = "Correo no válido.";
        header("Location: login.php");
        exit();
    }

    // Encriptar contraseña (recomendado)
    $hash = password_hash($contraseña, PASSWORD_DEFAULT);

    // Verificar si el correo ya existe
    $sql_check = "SELECT id FROM usuarios WHERE correo = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $correo);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $_SESSION["error"] = "El correo ya está registrado.";
        header("Location: login.php");
        exit();
    }

    // Insertar usuario con rol CLIENTE
    $rol = "CLIENTE";
    $sql = "INSERT INTO usuarios (nombre, correo, contraseña, rol) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nombre, $correo, $hash, $rol);

    if ($stmt->execute()) {
        $_SESSION["mensaje"] = "Usuario registrado correctamente, ya puedes iniciar sesión.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION["error"] = "Error al registrar usuario. Intenta nuevamente.";
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>