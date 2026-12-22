<?php
// Iniciar sesión SOLO si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// IMPORTANTE: Esta lógica debe ir ANTES de cualquier salida HTML
// Si ya está logueado, redirigir al inicio
if(isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if(empty($email) || empty($contrasena)) {
        $error = "Por favor ingresa tu correo y contraseña";
    } else {
        include 'includes/conexion.php';
        
        $stmt = $conexion->prepare("SELECT id_usuario, nombre_completo, email, contrasena FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if($resultado->num_rows == 1) {
            $usuario = $resultado->fetch_assoc();
            
            if(password_verify($contrasena, $usuario['contrasena'])) {
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['usuario_nombre'] = $usuario['nombre_completo'];
                $_SESSION['usuario_email'] = $usuario['email'];
                
                // CORRECCIÓN: Redirigir antes de cualquier salida HTML
                header('Location: index.php');
                exit;
            } else {
                $error = "Contraseña incorrecta";
            }
        } else {
            $error = "No existe una cuenta con este correo";
        }
        $stmt->close();
    }
}

// AHORA SÍ, después de toda la lógica PHP, incluimos el header
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
                    <i class="bi bi-box-arrow-in-right fs-1"></i>
                    <h2 class="mb-0">Iniciar sesión</h2>
                    <p class="mb-0">Bienvenido de vuelta a PetCare</p>
                </div>
                <div class="card-body p-4">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Correo electrónico</label>
                            <input type="email" name="email" class="form-control" placeholder="tu-correo@ejemplo.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contraseña</label>
                            <input type="password" name="contrasena" class="form-control" placeholder="●●●●●●●●" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="bi bi-key"></i> Ingresar
                        </button>
                    </form>
                    
                    <hr class="my-4">
                    <p class="text-center mb-0">
                        ¿No tienes cuenta? <a href="registro.php" class="text-primary fw-bold">Crear cuenta gratis</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>