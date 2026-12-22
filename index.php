<?php
// Iniciar sesión SOLO si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/header.php';
?>

<!-- Banner principal -->
<div class="row g-0 mb-5">
    <div class="col-12">
        <div class="card bg-dark text-white rounded-4 overflow-hidden" style="border: none;">
            <div class="position-relative">
                <div style="background: linear-gradient(135deg, #ff7a45, #ff5722); height: 400px;"
                     class="d-flex align-items-center justify-content-center">
                    <div class="text-center p-4">
                        <i class="bi bi-paw display-1"></i>
                        <h1 class="display-4 fw-bold mt-3">PetCare Connect</h1>
                        <p class="lead">Todo lo que tu mascota necesita, en un solo lugar</p>
                        <a href="productos.php" class="btn btn-light btn-lg rounded-pill px-4 mt-3">
                            <i class="bi bi-cart"></i> Comprar ahora
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===================================================== -->
<!-- SECCIÓN DE MATERIAL DE CLASE (GUÍA DEL COLEGIO)       -->
<!-- ===================================================== -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <span class="badge bg-primary rounded-pill px-3 py-2">
                        <i class="bi bi-book"></i> Material de Clase - Colegio San Francisco de Asís
                    </span>
                </div>
                <h3 class="mb-3" style="color: #ff7a45;">
                    <i class="bi bi-code-slash"></i> Aprendiendo PHP y Bootstrap
                </h3>
                <p class="text-muted mb-4">Recursos didácticos para recordar conceptos básicos de PHP, Bootstrap y conexión a base de datos</p>
                
                <div class="row g-4 justify-content-center">
                    <!-- Tarjeta 1: index2.php - Conceptos PHP -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                            <div class="card-body text-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                    <i class="bi bi-code-slash fs-1 text-primary"></i>
                                </div>
                                <h5 class="fw-bold">index2.php</h5>
                                <h6 class="text-muted mb-3">Variables, Funciones y Estructuras</h6>
                                <p class="small text-muted">
                                    Variables globales/locales, arreglos indexados/asociativos, condicionales, 
                                    ciclos (for/foreach) y manejo de formularios (POST).
                                </p>
                                <div class="mt-3">
                                    <span class="badge bg-secondary me-1">Variables</span>
                                    <span class="badge bg-secondary me-1">Ámbito</span>
                                    <span class="badge bg-secondary me-1">Arrays</span>
                                    <span class="badge bg-secondary">POST</span>
                                </div>
                                <a href="index2.php" class="btn btn-outline-primary mt-3 w-100">
                                    <i class="bi bi-eye"></i> Ver Ejemplos
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tarjeta 2: prueba.php - Script de ejemplos -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body text-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                    <i class="bi bi-file-code fs-1 text-success"></i>
                                </div>
                                <h5 class="fw-bold">prueba.php</h5>
                                <h6 class="text-muted mb-3">Script completo de ejemplos</h6>
                                <p class="small text-muted">
                                    Script con ejemplos comentados de variables globales/locales, arreglos, 
                                    condicionales con date(), ciclos y detección de eventos POST.
                                </p>
                                <div class="mt-3">
                                    <span class="badge bg-secondary me-1">Global/Local</span>
                                    <span class="badge bg-secondary me-1">date()</span>
                                    <span class="badge bg-secondary">Eventos</span>
                                </div>
                                <a href="prueba.php" class="btn btn-outline-success mt-3 w-100">
                                    <i class="bi bi-play-circle"></i> Ejecutar Script
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tarjeta 3: index7.php - Formulario + BD -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body text-center">
                                <div class="bg-info bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                    <i class="bi bi-database fs-1 text-info"></i>
                                </div>
                                <h5 class="fw-bold">index7.php</h5>
                                <h6 class="text-muted mb-3">Formulario + Base de Datos</h6>
                                <p class="small text-muted">
                                    Conexión a MySQL usando conexion.php, inserción con sentencias preparadas 
                                    (PREPARE/bind_param) y listado de registros con SELECT.
                                </p>
                                <div class="mt-3">
                                    <span class="badge bg-secondary me-1">MySQL</span>
                                    <span class="badge bg-secondary me-1">Prepared</span>
                                    <span class="badge bg-secondary">SELECT</span>
                                </div>
                                <a href="index7.php" class="btn btn-outline-info mt-3 w-100">
                                    <i class="bi bi-database-add"></i> Ver Formulario
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tabla de conceptos clave (según el PDF) -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card bg-white">
                            <div class="card-body">
                                <h6 class="text-center mb-3" style="color: #ff7a45;">
                                    <i class="bi bi-lightbulb"></i> Conceptos clave vistos en clase
                                </h6>
                                <div class="row text-center small">
                                    <div class="col-md-2 col-6 mb-2">
                                        <code>session_start()</code>
                                    </div>
                                    <div class="col-md-2 col-6 mb-2">
                                        <code>$_SESSION</code>
                                    </div>
                                    <div class="col-md-2 col-6 mb-2">
                                        <code>$_POST / $_GET</code>
                                    </div>
                                    <div class="col-md-2 col-6 mb-2">
                                        <code>htmlspecialchars()</code>
                                    </div>
                                    <div class="col-md-2 col-6 mb-2">
                                        <code>password_hash()</code>
                                    </div>
                                    <div class="col-md-2 col-6 mb-2">
                                        <code>Sentencias Preparadas</code>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categorías destacadas -->
<div class="row text-center mb-5">
    <div class="col-12">
        <h2 class="mb-4" style="color: #ff7a45;">Categorías destacadas</h2>
    </div>
    <div class="col-md-2 col-sm-4 col-6 mb-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <div style="font-size: 2.5rem;">🍖</div>
                <small>Alimentos</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6 mb-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <div style="font-size: 2.5rem;">🎾</div>
                <small>Juguetes</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6 mb-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <div style="font-size: 2.5rem;">💊</div>
                <small>Medicinas</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6 mb-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <div style="font-size: 2.5rem;">🧼</div>
                <small>Higiene</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6 mb-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <div style="font-size: 2.5rem;">🛏️</div>
                <small>Accesorios</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4 col-6 mb-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <div style="font-size: 2.5rem;">🚿</div>
                <small>Peluquería</small>
            </div>
        </div>
    </div>
</div>

<!-- Productos destacados -->
<div class="row">
    <div class="col-12">
        <h2 class="mb-4" style="color: #ff7a45;">Productos más vendidos</h2>
    </div>
    
    <?php
    $destacados = $conexion->query("SELECT * FROM productos WHERE activo = 1 ORDER BY id_producto LIMIT 4");
    if($destacados && $destacados->num_rows > 0):
        while($producto = $destacados->fetch_assoc()):
    ?>
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <div style="font-size: 3rem; color: #ff7a45;">
                    <i class="bi bi-box"></i>
                </div>
                <h5 class="mt-2"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                <p class="text-primary fw-bold fs-5">$<?php echo number_format($producto['precio'], 0, ',', '.'); ?></p>
                <a href="productos.php" class="btn btn-sm btn-outline-primary">Ver más</a>
            </div>
        </div>
    </div>
    <?php 
        endwhile;
    else:
    ?>
    <div class="col-12">
        <div class="alert alert-info text-center">No hay productos disponibles.</div>
    </div>
    <?php endif; ?>
</div>

<!-- Testimonios -->
<div class="row mt-5">
    <div class="col-12 text-center mb-4">
        <h2 style="color: #ff7a45;">Lo que dicen nuestros clientes</h2>
        <p class="text-muted">Miles de mascotas felices nos respaldan</p>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <p class="mt-2">"Excelente servicio, mi perro Max ama su nueva comida. Llegó muy rápido."</p>
                <small class="text-muted">- María G.</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <p class="mt-2">"Los productos son de calidad y el envío fue super rápido. Recomendado 100%."</p>
                <small class="text-muted">- Carlos R.</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <p class="mt-2">"Mi gata Luna está feliz con su nuevo rascador. Volveré a comprar."</p>
                <small class="text-muted">- Andrea P.</small>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>