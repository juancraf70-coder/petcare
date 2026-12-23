<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

include 'includes/header.php';

$categorias = $conexion->query("SELECT * FROM foro_categorias ORDER BY nombre");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_categoria = (int) ($_POST['id_categoria'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $ruta_imagen = null;

    // Revisar los campos escritos en el formulario.
    if ($id_categoria <= 0 || $titulo === '' || $contenido === '') {
        $error = 'Todos los campos son obligatorios.';
    }

    if ($error === '' && mb_strlen($titulo) > 200) {
        $error = 'El título no puede superar 200 caracteres.';
    }

    // La imagen es opcional. Si se sube, revisar formato y tamaño.
    if ($error === '' && !empty($_FILES['imagen']['name'])) {
        $archivo = $_FILES['imagen'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $extensiones_validas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if ($archivo['error'] !== 0 || !in_array($extension, $extensiones_validas) || $archivo['size'] > 3 * 1024 * 1024) {
            $error = 'Imagen no válida (máx 3MB, JPG/PNG/GIF/WEBP).';
        } else {
            if (!is_dir('uploads/foro')) {
                mkdir('uploads/foro', 0755, true);
            }

            $nombre_archivo = 'foro_' . $_SESSION['usuario_id'] . '_' . time() . '.' . $extension;
            $ruta_imagen = 'uploads/foro/' . $nombre_archivo;
            move_uploaded_file($archivo['tmp_name'], $ruta_imagen);
        }
    }

    // Si no hubo errores, guardar la publicación en la base de datos.
    if ($error === '') {
        $usuario_id = (int) $_SESSION['usuario_id'];
        $nombre_usuario = $_SESSION['usuario_nombre'];

        $consulta = $conexion->prepare(
            'INSERT INTO foro_posts (id_categoria, usuario_id, autor_nombre, titulo, contenido, imagen)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $consulta->bind_param(
            'iissss',
            $id_categoria,
            $usuario_id,
            $nombre_usuario,
            $titulo,
            $contenido,
            $ruta_imagen
        );

        if ($consulta->execute()) {
            header('Location: foro_post.php?id=' . $conexion->insert_id);
            exit;
        }

        $error = 'Error al guardar la publicación.';
        $consulta->close();
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Nueva publicación</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Categoría *</label>
                        <select name="id_categoria" class="form-select" required>
                            <option value="">-- Selecciona --</option>
                            <?php while($c = $categorias->fetch_assoc()): ?>
                                <option value="<?php echo $c['id_categoria']; ?>">
                                    <?php echo $c['icono'].' '.htmlspecialchars($c['nombre']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Título *</label>
                        <input type="text" name="titulo" class="form-control" maxlength="200" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Contenido *</label>
                        <textarea name="contenido" class="form-control" rows="6" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Imagen (opcional)</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Publicar</button>
                    <a href="foro.php" class="btn btn-outline-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
