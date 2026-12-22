<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

$mensaje = "";
$error = "";
$usuario_id = (int)$_SESSION['usuario_id']; // CORRECCIÓN: casteo a entero

// Obtener pedidos pendientes (sin comprobante) del usuario
// CORRECCIÓN: prepared statement para evitar SQL injection
$stmt = $conexion->prepare("SELECT id_pedido, codigo_pedido, total_general, fecha_pedido 
                             FROM pedidos 
                             WHERE usuario_id = ? AND (comprobante_url IS NULL OR comprobante_url = '')
                             ORDER BY fecha_pedido DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$pedidos = $stmt->get_result();
$stmt->close();

// Procesar subida de comprobante
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subir_comprobante'])) {
    $pedido_id = (int)$_POST['pedido_id'];

    // CORRECCIÓN: verificar que el pedido pertenece al usuario (seguridad)
    $check = $conexion->prepare("SELECT id_pedido FROM pedidos WHERE id_pedido = ? AND usuario_id = ?");
    $check->bind_param("ii", $pedido_id, $usuario_id);
    $check->execute();
    $check_result = $check->get_result();
    $check->close();

    if ($check_result->num_rows === 0) {
        $error = "Pedido no válido.";
    } elseif (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] == 0) {
        $archivo = $_FILES['comprobante'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $nombre_archivo = "comprobante_" . $pedido_id . "_" . time() . "." . $extension;
        $ruta = "comprobantes/" . $nombre_archivo;

        if (!is_dir("comprobantes")) {
            mkdir("comprobantes", 0755, true); // CORRECCIÓN: 0755 más seguro que 0777
        }

        $tipos_permitidos = ["image/jpeg", "image/png", "image/gif", "application/pdf"];
        $extensiones_permitidas = ["jpg", "jpeg", "png", "gif", "pdf"];
        $tamano_maximo = 5 * 1024 * 1024;

        if (in_array($archivo['type'], $tipos_permitidos) &&
            in_array($extension, $extensiones_permitidas) &&
            $archivo['size'] <= $tamano_maximo) {

            if (move_uploaded_file($archivo['tmp_name'], $ruta)) {
                $update = $conexion->prepare("UPDATE pedidos SET comprobante_url = ?, estado = 'pendiente_verificacion' WHERE id_pedido = ? AND usuario_id = ?");
                $update->bind_param("sii", $ruta, $pedido_id, $usuario_id);
                if ($update->execute()) {
                    $mensaje = "Comprobante subido correctamente. Tu pedido está en proceso de verificación.";
                    // Recargar lista
                    $stmt2 = $conexion->prepare("SELECT id_pedido, codigo_pedido, total_general, fecha_pedido 
                                                 FROM pedidos 
                                                 WHERE usuario_id = ? AND (comprobante_url IS NULL OR comprobante_url = '')
                                                 ORDER BY fecha_pedido DESC");
                    $stmt2->bind_param("i", $usuario_id);
                    $stmt2->execute();
                    $pedidos = $stmt2->get_result();
                    $stmt2->close();
                } else {
                    $error = "Error al guardar en la base de datos.";
                }
                $update->close();
            } else {
                $error = "Error al guardar el archivo. Verifique los permisos de la carpeta comprobantes/.";
            }
        } else {
            $error = "Archivo no válido. Solo se permiten imágenes (JPG, PNG, GIF) o PDF de máximo 5MB.";
        }
    } else {
        $errores_php = [1 => "El archivo supera el límite del servidor.", 2 => "Archivo demasiado grande.", 3 => "Subida incompleta.", 4 => "No se seleccionó archivo."];
        $codigo_error = $_FILES['comprobante']['error'] ?? 4;
        $error = $errores_php[$codigo_error] ?? "Error desconocido.";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="text-center mb-4" style="color: #ff7a45;">
                    <i class="bi bi-cloud-upload"></i> Subir Comprobante de Pago
                </h2>

                <?php if ($mensaje): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($mensaje); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($pedidos->num_rows > 0): ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Selecciona el pedido *</label>
                            <select name="pedido_id" class="form-select" required>
                                <option value="">-- Selecciona un pedido --</option>
                                <?php while ($pedido = $pedidos->fetch_assoc()): ?>
                                    <option value="<?php echo $pedido['id_pedido']; ?>">
                                        #<?php echo htmlspecialchars($pedido['codigo_pedido']); ?> -
                                        $<?php echo number_format($pedido['total_general'], 0, ',', '.'); ?> -
                                        <?php echo date('d/m/Y', strtotime($pedido['fecha_pedido'])); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Comprobante de pago *</label>
                            <input type="file" name="comprobante" class="form-control"
                                   accept="image/jpeg,image/png,image/gif,application/pdf" required>
                            <div class="form-text">
                                <i class="bi bi-info-circle"></i>
                                Formatos aceptados: JPG, PNG, GIF, PDF. Tamaño máximo: 5MB.
                            </div>
                        </div>

                        <div class="alert alert-info small">
                            <i class="bi bi-shield-check"></i>
                            <strong>Tu privacidad importa:</strong> El comprobante solo será visible para ti y el administrador.
                        </div>

                        <div class="text-center">
                            <button type="submit" name="subir_comprobante" class="btn btn-primary px-5">
                                <i class="bi bi-cloud-upload"></i> Subir Comprobante
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-info text-center p-4">
                        <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                        <h5>No tienes pedidos pendientes de comprobante</h5>
                        <p class="mb-0">Todos tus pedidos ya tienen comprobante subido o aún no has realizado compras.</p>
                        <a href="mis-pedidos.php" class="btn btn-primary mt-3">Ver mis pedidos</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
