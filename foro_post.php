<?php
// READ: mostramos una publicación concreta y sus comentarios.
session_start();

// El enlace del foro manda el identificador en la URL: foro_post.php?id=5
$id_post = (int) ($_GET['id'] ?? 0);
if ($id_post <= 0) {
    header('Location: foro.php');
    exit;
}

include 'includes/header.php';

// Buscar la publicación y los datos de su categoría.
$consulta = $conexion->prepare(
    "SELECT p.*, c.nombre AS cat_nombre, c.icono AS cat_icono, c.color AS cat_color, c.slug AS cat_slug
     FROM foro_posts p JOIN foro_categorias c ON c.id_categoria = p.id_categoria
     WHERE p.id_post = ?"
);
$consulta->bind_param('i', $id_post);
$consulta->execute();
$post = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$post) {
    echo "<div class='alert alert-danger'>Publicación no encontrada.</div>";
    include 'includes/footer.php';
    exit;
}

// Buscar los comentarios de esta publicación.
$consulta = $conexion->prepare(
    'SELECT * FROM foro_comentarios WHERE id_post = ? ORDER BY votos DESC, created_at ASC'
);
$consulta->bind_param('i', $id_post);
$consulta->execute();
$comentarios = $consulta->get_result();
$consulta->close();
?>

<a href="foro.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Volver al foro</a>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <span class="badge mb-2" style="background: <?php echo htmlspecialchars($post['cat_color']); ?>">
            <?php echo $post['cat_icono'].' '.htmlspecialchars($post['cat_nombre']); ?>
        </span>
        <h2><?php echo htmlspecialchars($post['titulo']); ?></h2>
        <small class="text-muted">
            por <strong><?php echo htmlspecialchars($post['autor_nombre']); ?></strong>
            · <?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?>
        </small>
        <hr>
        <p style="white-space: pre-wrap;"><?php echo htmlspecialchars($post['contenido']); ?></p>
        <?php if (!empty($post['imagen']) && file_exists($post['imagen'])): ?>
            <img src="<?php echo htmlspecialchars($post['imagen']); ?>" class="img-fluid rounded mb-3" alt="Imagen del post">
        <?php endif; ?>
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-success btn-vote" data-tipo="post" data-id="<?php echo $post['id_post']; ?>" data-valor="1">
                <i class="bi bi-arrow-up"></i> Upvote
            </button>
            <span class="fw-bold votos-<?php echo $post['id_post']; ?>"><?php echo (int)$post['votos']; ?></span>
            <button class="btn btn-sm btn-outline-danger btn-vote" data-tipo="post" data-id="<?php echo $post['id_post']; ?>" data-valor="-1">
                <i class="bi bi-arrow-down"></i> Downvote
            </button>
        </div>
    </div>
</div>

<h4><i class="bi bi-chat-dots"></i> Comentarios (<?php echo $comentarios->num_rows; ?>)</h4>

<?php if (isset($_SESSION['usuario_id'])): ?>
    <form id="formComentario" class="mb-4">
        <input type="hidden" name="id_post" value="<?php echo $post['id_post']; ?>">
        <textarea name="contenido" class="form-control mb-2" rows="3" placeholder="Escribe tu comentario..." required maxlength="1000"></textarea>
        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Comentar</button>
    </form>
<?php else: ?>
    <div class="alert alert-warning">
        <a href="login.php">Inicia sesión</a> para comentar.
    </div>
<?php endif; ?>

<div id="listaComentarios">
<?php while ($c = $comentarios->fetch_assoc()): ?>
    <div class="card mb-2">
        <div class="card-body py-2">
            <div class="d-flex">
                <div class="vote-box text-center me-3">
                    <button class="btn btn-sm btn-vote" data-tipo="comentario" data-id="<?php echo $c['id_comentario']; ?>" data-valor="1">
                        <i class="bi bi-arrow-up-circle"></i>
                    </button>
                    <div class="fw-bold small votos-<?php echo $c['id_comentario']; ?>"><?php echo (int)$c['votos']; ?></div>
                    <button class="btn btn-sm btn-vote" data-tipo="comentario" data-id="<?php echo $c['id_comentario']; ?>" data-valor="-1">
                        <i class="bi bi-arrow-down-circle"></i>
                    </button>
                </div>
                <div class="flex-grow-1">
                    <small class="text-muted">
                        <strong><?php echo htmlspecialchars($c['autor_nombre']); ?></strong>
                        · <?php echo date('d/m/Y H:i', strtotime($c['created_at'])); ?>
                    </small>
                    <p class="mb-0" style="white-space: pre-wrap;"><?php echo htmlspecialchars($c['contenido']); ?></p>
                </div>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>

<script>
// Los votos se procesan en el mismo archivo que los votos del listado.
document.querySelectorAll('.btn-vote').forEach(function(boton) {
    boton.addEventListener('click', function() {
        const id = this.dataset.id;
        fetch('foro_guardar.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                accion: 'votar',
                tipo: this.dataset.tipo,
                id: id,
                valor: this.dataset.valor
            })
        }).then(function(respuesta) {
            return respuesta.json();
        }).then(function(datos) {
            if (datos.ok) {
                document.querySelector('.votos-' + id).textContent = datos.nuevos_votos;
            } else {
                alert(datos.error || 'Inicia sesión');
            }
        });
    });
});

// El formulario se envía sin recargar. Foro_guardar.php guarda el comentario;
// si todo sale bien, recargamos para mostrar la nueva fila de la base de datos.
const form = document.getElementById('formComentario');
if (form) {
    form.addEventListener('submit', function(evento) {
        evento.preventDefault();
        const datos_formulario = new FormData(form);

        fetch('foro_guardar.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                accion: 'comentar',
                id_post: datos_formulario.get('id_post'),
                contenido: datos_formulario.get('contenido')
            })
        }).then(function(respuesta) {
            return respuesta.json();
        }).then(function(datos) {
            if (datos.ok) {
                location.reload();
            } else {
                alert(datos.error);
            }
        });
    });
}
</script>

<?php include 'includes/footer.php'; ?>
