<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

$mensaje = "";
$error = "";
$usuario_id = (int)$_SESSION['usuario_id'];

// Obtener datos actuales con prepared statement
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if (empty($nombre)) {
        $error = "El nombre no puede estar vacío.";
    } else {
        // Guardar mascotas seleccionadas como JSON
        $mascotas_json = json_encode($_POST['mascotas'] ?? []);

        $update = $conexion->prepare("UPDATE usuarios SET nombre_completo=?, telefono=?, mascotas=? WHERE id_usuario=?");
        $update->bind_param("sssi", $nombre, $telefono, $mascotas_json, $usuario_id);

        if ($update->execute()) {
            $mensaje = "Perfil actualizado correctamente";
            $_SESSION['usuario_nombre'] = $nombre;
        } else {
            $error = "Error al actualizar datos.";
        }
        $update->close();

        // Procesar foto de perfil - CORRECCIÓN: manejar upload separado
        if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == 0) {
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
                    $update_foto = $conexion->prepare("UPDATE usuarios SET foto_perfil=? WHERE id_usuario=?");
                    $update_foto->bind_param("si", $ruta, $usuario_id);
                    $update_foto->execute();
                    $update_foto->close();
                    $mensaje = "Perfil y foto actualizados correctamente";
                } else {
                    $error = "Error al mover la foto.";
                }
            } else {
                $error = "Formato no válido o archivo muy grande (max 2MB). Solo JPG, PNG, GIF.";
            }
        }

        // Recargar datos
        $stmt2 = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
        $stmt2->bind_param("i", $usuario_id);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        $usuario = $result2->fetch_assoc();
        $stmt2->close();
    }
}

// Decodificar mascotas guardadas
$mascotas_seleccionadas = [];
if (!empty($usuario['mascotas'])) {
    $mascotas_seleccionadas = json_decode($usuario['mascotas'], true) ?? [];
}

$lista_mascotas = [
    '🐶 Perro', '🐱 Gato', '🐰 Conejo', '🐹 Hámster',
    '🐦 Ave', '🐟 Pez', '🐢 Tortuga', '🐭 Ratón', '🦜 Loro'
];
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="text-center mb-4" style="color: #ff7a45;">
                    <i class="bi bi-person-circle"></i> Mi Perfil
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

                <form method="POST" enctype="multipart/form-data" id="perfilForm">
                    <!-- Foto de perfil -->
                    <div class="text-center mb-4">
                        <?php if (!empty($usuario['foto_perfil'])): ?>
                            <img src="<?php echo htmlspecialchars($usuario['foto_perfil']); ?>"
                                 alt="Foto perfil"
                                 id="fotoPreview"
                                 style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #ff7a45;">
                        <?php else: ?>
                            <div id="fotoPreviewDiv" style="width: 120px; height: 120px; background: #ff7a45; border-radius: 50%;
                                        display: inline-flex; align-items: center; justify-content: center;">
                                <i class="bi bi-person fs-1 text-white"></i>
                            </div>
                        <?php endif; ?>
                        <div class="mt-2">
                            <!-- CORRECCIÓN: Botón separado para subir foto -->
                            <label class="btn btn-sm btn-outline-primary" style="cursor: pointer;">
                                <i class="bi bi-camera"></i> Cambiar Foto
                                <input type="file" name="foto_perfil" id="fotoInput" accept="image/*" style="display:none">
                            </label>
                            <small class="d-block text-muted mt-1">JPEG, PNG, GIF (max 2MB)</small>
                        </div>
                    </div>

                    <!-- Datos básicos -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nombre completo</label>
                            <input type="text" name="nombre" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['nombre_completo'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>" disabled>
                            <small class="text-muted">No se puede cambiar el email</small>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Teléfono</label>
                            <input type="text" name="telefono" class="form-control"
                                   value="<?php echo htmlspecialchars($usuario['telefono'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Mascotas -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">¿Qué mascotas tienes? (selecciona hasta 9)</label>
                        <div class="row g-3 mt-1">
                            <?php foreach ($lista_mascotas as $mascota): ?>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="mascotas[]"
                                           value="<?php echo htmlspecialchars($mascota); ?>"
                                           id="mascota_<?php echo md5($mascota); ?>"
                                           <?php echo in_array($mascota, $mascotas_seleccionadas) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fs-5"
                                           for="mascota_<?php echo md5($mascota); ?>">
                                        <?php echo $mascota; ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-save"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// CORRECCIÓN: Manejar la subida de foto por separado
document.getElementById('fotoInput')?.addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const formData = new FormData();
        formData.append('foto_perfil', this.files[0]);
        formData.append('subir_foto', '1');
        
        fetch('subir_foto_perfil.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.error);
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>