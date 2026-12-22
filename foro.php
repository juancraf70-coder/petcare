<?php
session_start();
include 'includes/header.php';

$cat_slug = $_GET['cat'] ?? '';
$orden    = $_GET['orden'] ?? 'nuevo'; // nuevo | top

$sql = "SELECT p.*, c.nombre AS cat_nombre, c.slug AS cat_slug, c.icono AS cat_icono, c.color AS cat_color
        FROM foro_posts p
        JOIN foro_categorias c ON c.id_categoria = p.id_categoria";
$params = [];
$types  = '';

if ($cat_slug !== '') {
    $sql .= " WHERE c.slug = ?";
    $params[] = $cat_slug;
    $types .= 's';
}

$sql .= ($orden === 'top')
    ? " ORDER BY p.votos DESC, p.created_at DESC"
    : " ORDER BY p.created_at DESC";

$stmt = $conexion->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$posts = $stmt->get_result();

$categorias = $conexion->query("SELECT * FROM foro_categorias ORDER BY nombre");
?>

<div class="row">
    <!-- Sidebar categorías -->
    <div class="col-lg-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <i class="bi bi-people"></i> Comunidad PetCare
            </div>
            <div class="list-group list-group-flush">
                <a href="foro.php" class="list-group-item list-group-item-action <?php echo $cat_slug === '' ? 'active' : ''; ?>">
                    <i class="bi bi-globe"></i> Todos los temas
                </a>
                <?php while ($c = $categorias->fetch_assoc()): ?>
                    <a href="foro.php?cat=<?php echo urlencode($c['slug']); ?>"
                       class="list-group-item list-group-item-action <?php echo $cat_slug === $c['slug'] ? 'active' : ''; ?>">
                        <?php echo $c['icono']; ?> <?php echo htmlspecialchars($c['nombre']); ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="foro_crear.php" class="btn btn-primary w-100 mt-3">
                <i class="bi bi-plus-circle"></i> Crear publicación
            </a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline-primary w-100 mt-3">
                <i class="bi bi-box-arrow-in-right"></i> Inicia sesión para publicar
            </a>
        <?php endif; ?>
    </div>

    <!-- Feed de posts -->
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 style="color:#ff7a45;"><i class="bi bi-chat-square-text"></i> Foro de la comunidad</h2>
            <div class="btn-group">
                <a href="?<?php echo $cat_slug ? 'cat='.urlencode($cat_slug).'&' : ''; ?>orden=nuevo"
                   class="btn btn-sm <?php echo $orden==='nuevo'?'btn-primary':'btn-outline-primary'; ?>">Nuevo</a>
                <a href="?<?php echo $cat_slug ? 'cat='.urlencode($cat_slug).'&' : ''; ?>orden=top"
                   class="btn btn-sm <?php echo $orden==='top'?'btn-primary':'btn-outline-primary'; ?>">Top</a>
            </div>
        </div>

        <?php if ($posts->num_rows === 0): ?>
            <div class="alert alert-info text-center p-4">
                <i class="bi bi-inbox display-4 d-block mb-2"></i>
                Aún no hay publicaciones aquí. ¡Sé el primero en compartir!
            </div>
        <?php else: ?>
            <?php while ($p = $posts->fetch_assoc()): ?>
                <div class="card shadow-sm mb-3 foro-card">
                    <div class="card-body d-flex">
                        <!-- Votos -->
                        <div class="vote-box text-center me-3">
                            <button class="btn btn-sm btn-vote" data-tipo="post" data-id="<?php echo $p['id_post']; ?>" data-valor="1">
                                <i class="bi bi-arrow-up-circle"></i>
                            </button>
                            <div class="fw-bold votos-<?php echo $p['id_post']; ?>"><?php echo (int)$p['votos']; ?></div>
                            <button class="btn btn-sm btn-vote" data-tipo="post" data-id="<?php echo $p['id_post']; ?>" data-valor="-1">
                                <i class="bi bi-arrow-down-circle"></i>
                            </button>
                        </div>
                        <!-- Contenido -->
                        <div class="flex-grow-1">
                            <div class="mb-1">
                                <span class="badge" style="background: <?php echo htmlspecialchars($p['cat_color']); ?>">
                                    <?php echo $p['cat_icono'].' '.htmlspecialchars($p['cat_nombre']); ?>
                                </span>
                                <small class="text-muted ms-2">
                                    por <strong><?php echo htmlspecialchars($p['autor_nombre']); ?></strong>
                                    · <?php echo date('d/m/Y H:i', strtotime($p['created_at'])); ?>
                                </small>
                            </div>
                            <h5 class="mb-1">
                                <a href="foro_post.php?id=<?php echo $p['id_post']; ?>" class="text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($p['titulo']); ?>
                                </a>
                            </h5>
                            <p class="text-muted small mb-2">
                                <?php echo htmlspecialchars(mb_substr($p['contenido'], 0, 180)); ?>...
                            </p>
                            <a href="foro_post.php?id=<?php echo $p['id_post']; ?>" class="small text-decoration-none">
                                <i class="bi bi-chat"></i> <?php echo (int)$p['num_comentarios']; ?> comentarios
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<script>
document.querySelectorAll('.btn-vote').forEach(b => {
    b.addEventListener('click', function() {
        const tipo = this.dataset.tipo, id = this.dataset.id, valor = this.dataset.valor;
        fetch('foro_guardar.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({accion:'votar', tipo, id, valor})
        })
        .then(r => r.json())
        .then(d => {
            if (d.ok) {
                const el = document.querySelector('.votos-' + id);
                if (el) el.textContent = d.nuevos_votos;
            } else {
                alert(d.error || 'Debes iniciar sesión para votar');
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>