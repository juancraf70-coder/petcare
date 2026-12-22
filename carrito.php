<?php
session_start();
include 'includes/header.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Procesar actualizar cantidades
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    foreach($_POST['cantidad'] as $key => $cantidad) {
        $cantidad = (int)$cantidad;
        if($cantidad <= 0) {
            unset($_SESSION['carrito'][$key]);
        } else {
            $_SESSION['carrito'][$key]['cantidad'] = $cantidad;
        }
    }
    $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    header('Location: carrito.php');
    exit;
}

// Procesar eliminar item
if (isset($_POST['eliminar'])) {
    unset($_SESSION['carrito'][(int)$_POST['eliminar']]);
    $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    header('Location: carrito.php');
    exit;
}

$total_productos = 0;
foreach($_SESSION['carrito'] as $item) {
    $total_productos += $item['precio'] * $item['cantidad'];
}

$envio = ($total_productos > 100000) ? 0 : 15000;
$total_general = $total_productos + $envio;
?>

<div class="container py-5">
    <h1 class="text-center mb-4"><i class="bi bi-cart"></i> Mi Carrito de Compras</h1>
    
    <?php if(empty($_SESSION['carrito'])): ?>
        <div class="alert alert-info text-center p-5">
            <i class="bi bi-cart-x display-1"></i>
            <h3>Tu carrito está vacío</h3>
            <a href="productos.php" class="btn btn-primary mt-3">Ver productos</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <form method="POST" id="carritoForm">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Producto</th>
                                            <th>Precio</th>
                                            <th>Cantidad</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($_SESSION['carrito'] as $key => $item): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($item['nombre']); ?></strong></td>
                                            <td>$<?php echo number_format($item['precio'], 0, ',', '.'); ?></td>
                                            <td style="width: 130px;">
                                                <div class="input-group input-group-sm">
                                                    <button type="button" class="btn btn-outline-secondary btn-decrement" data-key="<?php echo $key; ?>">-</button>
                                                    <input type="number" name="cantidad[<?php echo $key; ?>]" 
                                                           value="<?php echo $item['cantidad']; ?>"
                                                           class="form-control text-center cantidad-input"
                                                           min="1" max="10" step="1"
                                                           data-key="<?php echo $key; ?>">
                                                    <button type="button" class="btn btn-outline-secondary btn-increment" data-key="<?php echo $key; ?>">+</button>
                                                </div>
                                            </td>
                                            <td class="fw-bold">$<?php echo number_format($item['precio'] * $item['cantidad'], 0, ',', '.'); ?></td>
                                            <td>
                                                <button type="submit" name="eliminar" value="<?php echo $key; ?>" 
                                                        class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar producto?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Total productos:</td>
                                            <td colspan="2" class="fw-bold text-primary">$<?php echo number_format($total_productos, 0, ',', '.'); ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Envío:</td>
                                            <td colspan="2"><?php echo ($envio == 0) ? '<span class="text-success">¡GRATIS! (Compra > $100,000)</span>' : '$' . number_format($envio, 0, ',', '.'); ?></td>
                                        </tr>
                                        <tr class="table-light">
                                            <td colspan="3" class="text-end fw-bold fs-5">Total general:</td>
                                            <td colspan="2" class="fw-bold text-primary fs-4">$<?php echo number_format($total_general, 0, ',', '.'); ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div class="d-flex justify-content-between">
                                    <button type="submit" name="actualizar" value="1" class="btn btn-outline-secondary"><i class="bi bi-arrow-repeat"></i> Actualizar</button>
                                    <a href="productos.php" class="btn btn-outline-primary"><i class="bi bi-plus-circle"></i> Seguir comprando</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white"><h5 class="mb-0"><i class="bi bi-lock"></i> Finalizar compra</h5></div>
                    <div class="card-body">
                        <form action="procesar_pedido.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre completo *</label>
                                <input type="text" name="nombre_cliente" class="form-control" value="<?php echo isset($_SESSION['usuario_nombre']) ? htmlspecialchars($_SESSION['usuario_nombre']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email *</label>
                                <input type="email" name="email_cliente" class="form-control" value="<?php echo isset($_SESSION['usuario_email']) ? htmlspecialchars($_SESSION['usuario_email']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Teléfono</label>
                                <input type="tel" name="telefono" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Dirección de envío *</label>
                                <textarea name="direccion" class="form-control" rows="2" placeholder="Calle, número, barrio, ciudad" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ciudad *</label>
                                <input type="text" name="ciudad" class="form-control" required>
                            </div>
                            <input type="hidden" name="total_productos" value="<?php echo $total_productos; ?>">
                            <input type="hidden" name="total_envio" value="<?php echo $envio; ?>">
                            <input type="hidden" name="total_general" value="<?php echo $total_general; ?>">
                            
                            <div class="alert alert-info small">
                                <strong>Instrucciones:</strong> Realiza la transferencia a Bancolombia #123-456789, guarda el comprobante y confirma el pedido.
                            </div>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold"><i class="bi bi-lock"></i> Confirmar Pedido</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// CORRECCIÓN: Manejo seguro de incremento/decremento
document.addEventListener('DOMContentLoaded', function() {
    // Botones de incremento/decremento
    document.querySelectorAll('.btn-increment, .btn-decrement').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const key = this.dataset.key;
            const input = document.querySelector(`input[name="cantidad[${key}]"]`);
            if (!input) return;
            
            let value = parseInt(input.value);
            if (isNaN(value)) value = 1;
            
            if (this.classList.contains('btn-increment')) {
                value = Math.min(value + 1, 10);
            } else {
                value = Math.max(value - 1, 1);
            }
            
            input.value = value;
            
            // Enviar el formulario automáticamente
            const form = document.getElementById('carritoForm');
            if (form) {
                form.submit();
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>