<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

$usuario_id = (int)$_SESSION['usuario_id']; // CORRECCIÓN: casteo a entero

// Obtener todos los pedidos del usuario con prepared statement
$stmt = $conexion->prepare("SELECT id_pedido, codigo_pedido, nombre_cliente, total_general, 
                                    total_envio, estado, fecha_pedido, comprobante_url
                             FROM pedidos 
                             WHERE usuario_id = ?
                             ORDER BY fecha_pedido DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$pedidos = $stmt->get_result();
$stmt->close();

// Mapeo de estados según el PDF
$estados_config = [
    'pendiente_pago'          => ['texto' => 'Pendiente de pago',    'icono' => '⏳', 'badge' => 'secondary'],
    'pendiente_verificacion'  => ['texto' => 'En proceso',           'icono' => '⏳', 'badge' => 'warning'],
    'validado'                => ['texto' => 'Validado',             'icono' => '✅', 'badge' => 'info'],
    'en_despacho'             => ['texto' => 'En despacho',          'icono' => '🚚', 'badge' => 'primary'],
    'entregado'               => ['texto' => 'Entregado',            'icono' => '📦', 'badge' => 'success'],
    'cancelado'               => ['texto' => 'Cancelado',            'icono' => '❌', 'badge' => 'danger'],
];
?>

<h2 class="mb-4" style="color: #ff7a45;">
    <i class="bi bi-bag"></i> Mis Pedidos
</h2>

<?php if ($pedidos->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Comprobante</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($pedido = $pedidos->fetch_assoc()):
                    $estado_key = $pedido['estado'] ?? 'pendiente_pago';
                    $config = $estados_config[$estado_key] ?? $estados_config['pendiente_pago'];
                    $tiene_comprobante = !empty($pedido['comprobante_url']);
                ?>
                <tr>
                    <td><strong>#<?php echo htmlspecialchars($pedido['codigo_pedido']); ?></strong></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></td>
                    <td><strong>$<?php echo number_format($pedido['total_general'], 0, ',', '.'); ?></strong></td>
                    <td>
                        <span class="badge bg-<?php echo $config['badge']; ?> fs-6">
                            <?php echo $config['icono'] . ' ' . $config['texto']; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($tiene_comprobante): ?>
                            <span class="text-success"><i class="bi bi-check-circle"></i> Subido</span>
                        <?php else: ?>
                            <a href="subir_comprobante.php" class="btn btn-sm btn-warning">
                                <i class="bi bi-cloud-upload"></i> Subir
                            </a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <!-- CORRECCIÓN: botón "Ver detalle" solo habilitado si tiene comprobante (según PDF) -->
                        <?php if ($tiene_comprobante): ?>
                            <button type="button" class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalPedido<?php echo $pedido['id_pedido']; ?>">
                                <i class="bi bi-eye"></i> Ver detalle
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-sm btn-secondary" disabled
                                    title="Debes subir el comprobante de pago">
                                <i class="bi bi-lock"></i> Ver detalle
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- Modal detalle del pedido -->
                <?php if ($tiene_comprobante):
                    // Obtener detalles del pedido
                    $stmt_det = $conexion->prepare("SELECT nombre_producto, cantidad, precio_unitario, subtotal 
                                                    FROM detalle_pedido WHERE id_pedido = ?");
                    $stmt_det->bind_param("i", $pedido['id_pedido']);
                    $stmt_det->execute();
                    $detalles = $stmt_det->get_result();
                    $stmt_det->close();
                ?>
                <div class="modal fade" id="modalPedido<?php echo $pedido['id_pedido']; ?>"
                     tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header" style="background: #ff7a45; color: white;">
                                <h5 class="modal-title">
                                    <i class="bi bi-receipt"></i>
                                    Pedido #<?php echo htmlspecialchars($pedido['codigo_pedido']); ?>
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?><br>
                                        <strong>Estado:</strong>
                                        <span class="badge bg-<?php echo $config['badge']; ?>">
                                            <?php echo $config['icono'] . ' ' . $config['texto']; ?>
                                        </span>
                                    </div>
                                    <div class="col-md-6 text-md-end">
                                        <strong>Total productos:</strong>
                                        $<?php echo number_format($pedido['total_general'] - $pedido['total_envio'], 0, ',', '.'); ?><br>
                                        <strong>Envío:</strong>
                                        <?php echo $pedido['total_envio'] == 0 ? '<span class="text-success">GRATIS</span>' : '$' . number_format($pedido['total_envio'], 0, ',', '.'); ?><br>
                                        <strong class="fs-5">Total: $<?php echo number_format($pedido['total_general'], 0, ',', '.'); ?></strong>
                                    </div>
                                </div>

                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Producto</th>
                                            <th class="text-center">Cant.</th>
                                            <th class="text-end">Precio unit.</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($det = $detalles->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($det['nombre_producto']); ?></td>
                                            <td class="text-center"><?php echo $det['cantidad']; ?></td>
                                            <td class="text-end">$<?php echo number_format($det['precio_unitario'], 0, ',', '.'); ?></td>
                                            <td class="text-end">$<?php echo number_format($det['subtotal'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info text-center p-5">
        <i class="bi bi-bag-x display-1 d-block mb-3"></i>
        <h4>Aún no tienes pedidos</h4>
        <a href="productos.php" class="btn btn-primary mt-2">Ver productos</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
