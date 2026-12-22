<?php
// Iniciar sesión SOLO si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si ya está logueado, redirigir al inicio (ANTES del header)
if(isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

include 'includes/header.php';

$error = "";
$exito = "";
$nombre = $email = $telefono = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $confirmar_contrasena = $_POST['confirmar_contrasena'] ?? '';

    if(empty($nombre) || empty($email) || empty($contrasena)) {
        $error = "Por favor completa todos los campos obligatorios (*)";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo electrónico no es válido";
    } elseif(strlen($contrasena) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } elseif($contrasena != $confirmar_contrasena) {
        $error = "Las contraseñas no coinciden";
    } else {
        $check = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0) {
            $error = "Este correo electrónico ya está registrado";
        } else {
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, email, telefono, contrasena) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nombre, $email, $telefono, $contrasena_hash);
            
            if($stmt->execute()) {
                $exito = "Cuenta creada exitosamente. Ya puedes iniciar sesión.";
                $nombre = $email = $telefono = "";
            } else {
                $error = "Error al crear la cuenta. Intenta de nuevo.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>

<!-- Resto del HTML igual... -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
                    <i class="bi bi-person-plus fs-1"></i>
                    <h2 class="mb-0">Crear cuenta</h2>
                    <p class="mb-0">Únete a PetCare Connect</p>
                </div>
                <div class="card-body p-4">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if($exito): ?>
                        <div class="alert alert-success"><?php echo $exito; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre completo *</label>
                            <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($nombre); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Correo electrónico *</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Teléfono (opcional)</label>
                            <input type="tel" name="telefono" class="form-control" value="<?php echo htmlspecialchars($telefono); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contraseña *</label>
                            <input type="password" name="contrasena" class="form-control" required>
                            <div class="form-text">Mínimo 6 caracteres</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Confirmar contraseña *</label>
                            <input type="password" name="confirmar_contrasena" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="bi bi-check-circle"></i> Registrarse
                        </button>
                    </form>
                    
                    <hr class="my-4">
                    <p class="text-center mb-0">
                        ¿Ya tienes cuenta? <a href="login.php" class="text-primary fw-bold">Iniciar sesión</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>