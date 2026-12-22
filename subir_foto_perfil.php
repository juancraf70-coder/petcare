<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'error' => 'No autenticado']);
    exit;
}

include 'includes/conexion.php';

$usuario_id = (int)$_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto_perfil'])) {
    $archivo = $_FILES['foto_perfil'];
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $nombre_foto = "usuario_" . $usuario_id . "_" . time() . "." . $extension;
    $ruta = "uploads/perfiles/" . $nombre_foto;

    if (!is_dir("uploads/perfiles")) {
        mkdir("uploads/perfiles", 0755, true);
    }

    $tipos_permitidos = ["image/jpeg", "image/png", "image/gif"];
    $extensiones_ok = ["jpg", "jpeg", "png", "gif"];

    if (in_array($archivo['type'], $tipos_permitidos) &&
        in_array($extension, $extensiones_ok) &&
        $archivo['size'] <= 2 * 1024 * 1024) {

        if (move_uploaded_file($archivo['tmp_name'], $ruta)) {
            $update = $conexion->prepare("UPDATE usuarios SET foto_perfil=? WHERE id_usuario=?");
            $update->bind_param("si", $ruta, $usuario_id);
            if ($update->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Error en BD']);
            }
            $update->close();
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al mover archivo']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Formato no válido o archivo muy grande']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No se envió archivo']);
}
?>