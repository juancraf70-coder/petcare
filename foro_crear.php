<?php
// CREATE: solo las personas con sesión iniciada pueden crear una publicación.
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

include 'includes/header.php';

// Llenamos el selector del formulario con las categorías disponibles.
$categorias = $conexion->query("SELECT * FROM foro_categorias ORDER BY nombre");
$error = '';

// El formulario se procesa cuando llega una petición POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Leemos lo escrito y quitamos espacios al principio y al final.
    $id_categoria = (int) ($_POST['id_categoria'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $ruta_imagen = null;

    // Validar antes de intentar guardar en la base de datos.
    if ($id_categoria <= 0 || $titulo === '' || $contenido === '') {
        $error = 'Todos los campos son obligatorios.';
    }

    if ($error === '' && mb_strlen($titulo) > 200) {
        $error = 'El título no puede superar 200 caracteres.';
    }

    // La imagen es opcional. El formulario usa multipart/form-data
    // para que PHP pueda recibir el archivo en $_FILES.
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

    // Si no hubo errores, INSERT crea una fila nueva en foro_posts.
    // Los signos ? son valores que se agregan de forma segura con bind_param.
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
            // Después de guardar, mostramos la publicación recién creada.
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
