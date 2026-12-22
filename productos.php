<?php
session_start();
include 'includes/header.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Procesar agregar al carrito
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_carrito'])) {
    header('Content-Type: application/json');
    
    $id_producto = (int)$_POST['id_producto'];
    $cantidad = (int)($_POST['cantidad'] ?? 1);
    
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id_producto = ? AND activo = 1");
    $stmt->bind_param("i", $id_producto);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if($resultado && $producto = $resultado->fetch_assoc()) {
        $encontrado = false;
        foreach($_SESSION['carrito'] as $key => $item) {
            if($item['id'] == $id_producto) {
                $_SESSION['carrito'][$key]['cantidad'] += $cantidad;
                $encontrado = true;
                break;
            }
        }
        if(!$encontrado) {
            $_SESSION['carrito'][] = [
                'id' => $producto['id_producto'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'cantidad' => $cantidad,
                'imagen' => $producto['imagen']
            ];
        }
        echo json_encode(['success' => true, 'mensaje' => 'Producto agregado al carrito']);
    } else {
        echo json_encode(['success' => false, 'mensaje' => 'Producto no encontrado']);
    }
    exit;
}

$productos = $conexion->query("SELECT * FROM productos WHERE activo = 1 ORDER BY categoria, nombre");
?>

<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4" style="color: #ff7a45;">
            <i class="bi bi-grid"></i> Nuestros Productos
        </h1>
        <p class="text-center text-muted mb-5">Encuentra todo lo que necesitas para tu mascota</p>
    </div>
</div>

<div class="row g-4">
    <?php while($producto = $productos->fetch_assoc()): 
        // CORRECCIÓN: Verificar múltiples rutas de imagen
        $ruta_imagen = 'uploads/productos/' . $producto['imagen'];
        if (!file_exists($ruta_imagen)) {
            $ruta_imagen = 'assets/img/' . $producto['imagen'];
        }
        if (!file_exists($ruta_imagen)) {
            $ruta_imagen = 'assets/img/producto_default.jpg';
        }
    ?>
    <div class="col-md-4 col-lg-3">
        <div class="card h-100 shadow">
            <img src="<?php echo htmlspecialchars($ruta_imagen); ?>" 
                 class="card-img-top" 
                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                 style="height: 180px; object-fit: cover; border-radius: 1rem 1rem 0 0;"
                 onerror="this.src='assets/img/producto_default.jpg'">
            <div class="card-body">
                <span class="badge bg-primary mb-2">
                    <?php 
                    $categoria = $producto['categoria'];
                    switch($categoria) {
                        case 'alimento': echo '🍖 Alimento'; break;
                        case 'accesorio': echo '🎾 Accesorio'; break;
                        case 'medicina': echo '💊 Medicina'; break;
                        case 'higiene': echo '🧼 Higiene'; break;
                        case 'juguete': echo '🧸 Juguete'; break;
                        default: echo $categoria;
                    }
                    ?>
                </span>
                <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($producto['descripcion'] ?? '', 0, 80)); ?>...</p>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="h4 text-primary">$<?php echo number_format($producto['precio'], 0, ',', '.'); ?></span>
                    <small class="text-success">Stock: <?php echo $producto['stock']; ?></small>
                </div>
                <div class="d-flex gap-2">
                    <input type="number" class="form-control form-control-sm w-25 text-center cantidad" value="1" min="1" max="<?php echo $producto['stock']; ?>">
                    <button type="button" class="btn btn-primary flex-grow-1 agrega-btn" data-id="<?php echo $producto['id_producto']; ?>">
                        <i class="bi bi-cart-plus"></i> Agregar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const botones = document.querySelectorAll('.agrega-btn');
    botones.forEach(btn => {
        btn.addEventListener('click', function() {
            const idProducto = this.getAttribute('data-id');
            const cantidad = this.closest('.card-body').querySelector('.cantidad').value;
            const formData = new FormData();
            formData.append('id_producto', idProducto);
            formData.append('cantidad', cantidad);
            formData.append('agregar_carrito', '1');
            
            fetch('productos.php', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // CORRECCIÓN: Mostrar notificación más amigable
                    const toast = document.createElement('div');
                    toast.className = 'position-fixed bottom-0 end-0 p-3';
                    toast.style.zIndex = '9999';
                    toast.innerHTML = `
                        <div class="toast show" role="alert">
                            <div class="toast-header bg-success text-white">
                                <i class="bi bi-check-circle me-2"></i>
                                <strong class="me-auto">PetCare</strong>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                            </div>
                            <div class="toast-body">${data.mensaje}</div>
                        </div>
                    `;
                    document.body.appendChild(toast);
                    setTimeout(() => toast.remove(), 3000);
                    // Recargar solo el contador del carrito, no toda la página
                    location.reload();
                } else {
                    alert('✗ ' + data.mensaje);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>