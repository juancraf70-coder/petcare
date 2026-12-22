<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: login.php'); exit; }
include 'includes/header.php';

$categorias = $conexion->query("SELECT * FROM foro_categorias ORDER BY nombre");
$error = '';
$ok    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cat    = (int)($_POST['id_categoria'] ?? 0);
    $titulo    = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');

    if ($id_cat <= 0 || $titulo === '' || $contenido === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (mb_strlen($titulo) > 200) {
        $error = 'El título no puede superar 200 caracteres.';
    } else {
        $ruta_imagen = null;
        if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif','webp']) && $_FILES['imagen']['size'] <= 3*1024*1024) {
                if (!is_dir('uploads/foro')) mkdir('uploads/foro', 0755, true);
                $nom = 'foro_' . $_SESSION['usuario_id'] . '_' . time() . '.' . $ext;
                $ruta_imagen = 'uploads/foro/' . $nom;
                move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_imagen);
            } else {
                $error = 'Imagen no válida (máx 3MB, JPG/PNG/GIF/WEBP).';
            }
        }

        if (!$error) {
            $stmt = $conexion->prepare(
                "INSERT INTO foro_posts (id_categoria, usuario_id, autor_nombre, titulo, contenido, imagen)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('iissss', $id_cat, $_SESSION['usuario_id'], $_SESSION['usuario_nombre'], $titulo, $contenido, $ruta_imagen);
            if ($stmt->execute()) {
                header('Location: foro_post.php?id=' . $conexion->insert_id);
                exit;
            } else {
                $error = 'Error al guardar el post.';
            }
            $stmt->close();
        }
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