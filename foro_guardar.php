<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'includes/conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['ok'=>false, 'error'=>'Debes iniciar sesión']);
    exit;
}
$uid = (int)$_SESSION['usuario_id'];

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$accion = $input['accion'] ?? '';

if ($accion === 'votar') {
    $tipo = $input['tipo'] === 'comentario' ? 'comentario' : 'post';
    $id   = (int)($input['id'] ?? 0);
    $valor = ((int)($input['valor'] ?? 0)) === -1 ? -1 : 1;

    if ($id <= 0) { echo json_encode(['ok'=>false,'error'=>'ID inválido']); exit; }

    // Verificar voto previo
    $stmt = $conexion->prepare("SELECT id_voto, valor FROM foro_votos WHERE usuario_id=? AND tipo=? AND id_referencia=?");
    $stmt->bind_param('isi', $uid, $tipo, $id);
    $stmt->execute();
    $prev = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $tabla = $tipo === 'post' ? 'foro_posts' : 'foro_comentarios';
    $campo_id = $tipo === 'post' ? 'id_post' : 'id_comentario';

    if ($prev) {
        if ((int)$prev['valor'] === $valor) {
            // Quitar voto (toggle)
            $conexion->query("DELETE FROM foro_votos WHERE id_voto = {$prev['id_voto']}");
            $delta = -$valor;
        } else {
            // Cambiar voto
            $conexion->query("UPDATE foro_votos SET valor = $valor WHERE id_voto = {$prev['id_voto']}");
            $delta = $valor - (int)$prev['valor'];
        }
    } else {
        $stmt = $conexion->prepare("INSERT INTO foro_votos (usuario_id, tipo, id_referencia, valor) VALUES (?,?,?,?)");
        $stmt->bind_param('isii', $uid, $tipo, $id, $valor);
        $stmt->execute();
        $stmt->close();
        $delta = $valor;
    }

    // Actualizar contador con signo
    $conexion->query("UPDATE $tabla SET votos = votos + ($delta) WHERE $campo_id = $id");

    $res = $conexion->query("SELECT votos FROM $tabla WHERE $campo_id = $id");
    $nuevos = (int)($res->fetch_assoc()['votos'] ?? 0);

    echo json_encode(['ok'=>true, 'nuevos_votos'=>$nuevos]);
    exit;
}

if ($accion === 'comentar') {
    $id_post   = (int)($input['id_post'] ?? 0);
    $contenido = trim($input['contenido'] ?? '');

    if ($id_post <= 0 || $contenido === '') {
        echo json_encode(['ok'=>false,'error'=>'Comentario vacío']); exit;
    }
    if (mb_strlen($contenido) > 1000) {
        echo json_encode(['ok'=>false,'error'=>'Comentario demasiado largo']); exit;
    }

    $stmt = $conexion->prepare(
        "INSERT INTO foro_comentarios (id_post, usuario_id, autor_nombre, contenido) VALUES (?,?,?,?)"
    );
    $stmt->bind_param('iiss', $id_post, $uid, $_SESSION['usuario_nombre'], $contenido);
    if (!$stmt->execute()) {
        echo json_encode(['ok'=>false,'error'=>'Error al guardar']); exit;
    }
    $stmt->close();

    $conexion->query("UPDATE foro_posts SET num_comentarios = num_comentarios + 1 WHERE id_post = $id_post");

    echo json_encode(['ok'=>true]);
    exit;
}

echo json_encode(['ok'=>false, 'error'=>'Acción desconocida']);