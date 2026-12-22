<?php
// Iniciar sesión SOLO si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir conexión si existe (opcional)
if (file_exists('includes/conexion.php')) {
    include_once 'includes/conexion.php';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare Connect - Tienda de Mascotas</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/foro.css">
    <style>
        .navbar-brand i, .nav-link i {
            margin-right: 5px;
        }
        .navbar-brand {
            font-weight: bold;
            color: #ff7a45 !important;
        }
        .btn-primary {
            background-color: #ff7a45;
            border-color: #ff7a45;
        }
        .btn-primary:hover {
            background-color: #e86a3a;
            border-color: #e86a3a;
        }
        .text-primary {
            color: #ff7a45 !important;
        }
        .bg-primary {
            background-color: #ff7a45 !important;
        }
        footer {
            background-color: #f8f9fa;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-paw"></i> PetCare Connect
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="productos.php"><i class="bi bi-grid"></i> Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="quienes-somos.php"><i class="bi bi-heart"></i> Quiénes Somos</a></li>
                    <li class="nav-item"><a class="nav-link" href="contactanos.php"><i class="bi bi-envelope"></i> Contáctanos</a></li>
                    <?php if(isset($_SESSION['usuario_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="mi-perfil.php"><i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Perfil'); ?></a></li>
                        <li class="nav-item"><a class="nav-link" href="mis-pedidos.php"><i class="bi bi-bag"></i> Mis Pedidos</a></li>
                        <li class="nav-item"><a class="nav-link" href="cerrar_sesion.php"><i class="bi bi-box-arrow-right"></i> Salir</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Ingresar</a></li>
                        <li class="nav-item"><a class="nav-link" href="registro.php"><i class="bi bi-person-plus"></i> Registrarse</a></li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="foro.php">
                        <i class="bi bi-chat-square-text"></i> Foro
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="carrito.php">
                            <i class="bi bi-cart"></i> Carrito
                            <?php 
                            $total_items = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0;
                            if($total_items > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $total_items; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="container my-4">