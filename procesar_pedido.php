<?php
session_start();
include 'includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['carrito'])) {
    
    $codigo_pedido = 'PET-' . strtoupper(uniqid());
    $nombre_cliente = $conexion->real_escape_string($_POST['nombre_cliente']);
    $email_cliente = $conexion->real_escape_string($_POST['email_cliente']);
    $telefono = $conexion->real_escape_string($_POST['telefono'] ?? '');
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    $ciudad = $conexion->real_escape_string($_POST['ciudad']);
    $total_productos = floatval($_POST['total_productos']);
    $total_envio = floatval($_POST['total_envio']);
    $total_general = floatval($_POST['total_general']);
    $usuario_id = $_SESSION['usuario_id'] ?? null;
    
    $sql = "INSERT INTO pedidos (codigo_pedido, usuario_id, nombre_cliente, email_cliente, telefono, direccion, ciudad, total_productos, total_envio, total_general, estado) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente_pago')";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sisssssddd", $codigo_pedido, $usuario_id, $nombre_cliente, $email_cliente, $telefono, $direccion, $ciudad, $total_productos, $total_envio, $total_general);
    
    if($stmt->execute()) {
        $pedido_id = $conexion->insert_id;
        
        $sql_detalle = "INSERT INTO detalle_pedido (id_pedido, id_producto, nombre_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_detalle = $conexion->prepare($sql_detalle);
        
        foreach($_SESSION['carrito'] as $item) {
            $subtotal = $item['precio'] * $item['cantidad'];
            $stmt_detalle->bind_param("iisidd", $pedido_id, $item['id'], $item['nombre'], $item['cantidad'], $item['precio'], $subtotal);
            $stmt_detalle->execute();
        }
        $stmt_detalle->close();
        
        $_SESSION['carrito'] = [];
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Pedido Confirmado - PetCare</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        </head>
        <body class="bg-light">
            <div class="container py-5"><div class="row justify-content-center"><div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-success text-white text-center py-4 rounded-top-4">
                        <i class="bi bi-check-circle-fill display-1"></i>
                        <h2 class="mt-2">Pedido Confirmado</h2>
                        <p class="mb-0">Código: <strong><?php echo $codigo_pedido; ?></strong></p>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-success"><i class="bi bi-envelope-fill"></i> Se ha enviado un correo a <strong><?php echo htmlspecialchars($email_cliente); ?></strong> con los detalles.</div>
                        <h4 class="mb-3">Pasos para finalizar tu compra:</h4>
                        <div class="list-group mb-4">
                            <div class="list-group-item"><div class="d-flex"><div class="me-3"><span class="badge bg-primary rounded-circle p-2">1</span></div><div>Realiza el pago por <strong>$<?php echo number_format($total_general, 0, ',', '.'); ?></strong></div></div></div>
                            <div class="list-group-item"><div class="d-flex"><div class="me-3"><span class="badge bg-primary rounded-circle p-2">2</span></div><div><strong>Bancolombia</strong> Cuenta de ahorros: <strong>123-456789</strong><br>Titular: <strong>PetCare SAS</strong></div></div></div>
                            <div class="list-group-item"><div class="d-flex"><div class="me-3"><span class="badge bg-primary rounded-circle p-2">3</span></div><div>Envía el comprobante a <strong>subir_comprobante.php</strong> o al WhatsApp: <strong>300 123 4567</strong></div></div></div>
                            <div class="list-group-item"><div class="d-flex"><div class="me-3"><span class="badge bg-primary rounded-circle p-2">4</span></div><div>Incluye el código: <strong><?php echo $codigo_pedido; ?></strong></div></div></div>
                        </div>
                        <div class="alert alert-info"><i class="bi bi-truck"></i> Tiempo de entrega: 2-3 días hábiles</div>
                        <div class="alert alert-warning"><i class="bi bi-clock-history"></i> Tienes <strong>24 horas</strong> para enviar el comprobante.</div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="index.php" class="btn btn-primary btn-lg px-4"><i class="bi bi-house"></i> Volver al inicio</a>
                            <a href="subir_comprobante.php" class="btn btn-warning btn-lg px-4"><i class="bi bi-cloud-upload"></i> Subir comprobante</a>
                        </div>
                    </div>
                </div>
            </div></div></div>
        </body>
        </html>
        <?php
    } else {
        echo "<script>alert('Error al procesar el pedido.'); window.location.href='carrito.php';</script>";
    }
    $stmt->close();
    $conexion->close();
} else {
    header('Location: carrito.php');
    exit;
}
?>