<?php
session_start();
include 'includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $conexion->real_escape_string($_POST['nombre'] ?? '');
    $email = $conexion->real_escape_string($_POST['email'] ?? '');
    $telefono = $conexion->real_escape_string($_POST['telefono'] ?? '');
    $mensaje = $conexion->real_escape_string($_POST['mensaje'] ?? '');
    
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        header("Location: contactanos.php?error=Todos los campos obligatorios deben estar llenos");
        exit;
    }
    
    $stmt = $conexion->prepare("INSERT INTO contactos (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $telefono, $mensaje);
    
    if ($stmt->execute()) {
        header("Location: contactanos.php?exito=Mensaje enviado correctamente. Te contactaremos pronto.");
    } else {
        header("Location: contactanos.php?error=Error al enviar el mensaje. Intenta de nuevo.");
    }
    $stmt->close();
} else {
    header("Location: contactanos.php");
}
exit;
?>