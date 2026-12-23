<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'includes/conexion.php';

// Este archivo recibe las acciones de votar y comentar desde JavaScript.
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['ok' => false, 'error' => 'Debes iniciar sesión']);
    exit;
}

$usuario_id = (int) $_SESSION['usuario_id'];
$datos = json_decode(file_get_contents('php://input'), true);

if (!is_array($datos)) {
    $datos = [];
}

$accion = $datos['accion'] ?? '';

// Guardar o cambiar un voto.
if ($accion === 'votar') {
    $tipo = $datos['tipo'] ?? 'post';
    if ($tipo !== 'comentario') {
        $tipo = 'post';
    }

    $id = (int) ($datos['id'] ?? 0);
    $valor = (int) ($datos['valor'] ?? 1);
    if ($valor !== -1) {
        $valor = 1;
    }

    if ($id <= 0) {
        echo json_encode(['ok' => false, 'error' => 'ID inválido']);
        exit;
    }

    // Buscar si esta persona ya había votado por este elemento.
    $consulta = $conexion->prepare(
        'SELECT id_voto, valor FROM foro_votos WHERE usuario_id = ? AND tipo = ? AND id_referencia = ?'
    );
    $consulta->bind_param('isi', $usuario_id, $tipo, $id);
    $consulta->execute();
    $voto_anterior = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    // Elegir la tabla y el campo según el tipo de elemento.
    if ($tipo === 'comentario') {
        $tabla = 'foro_comentarios';
        $campo_id = 'id_comentario';
    } else {
        $tabla = 'foro_posts';
        $campo_id = 'id_post';
    }

    if ($voto_anterior) {
        if ((int) $voto_anterior['valor'] === $valor) {
            // Si repite el mismo voto, lo quitamos.
            $conexion->query('DELETE FROM foro_votos WHERE id_voto = ' . (int) $voto_anterior['id_voto']);
            $cambio_votos = -$valor;
        } else {
            // Si vota al contrario, cambiamos su voto.
            $conexion->query(
                'UPDATE foro_votos SET valor = ' . $valor . ' WHERE id_voto = ' . (int) $voto_anterior['id_voto']
            );
            $cambio_votos = $valor - (int) $voto_anterior['valor'];
        }
    } else {
        // Si todavía no votó, guardamos el voto.
        $consulta = $conexion->prepare(
            'INSERT INTO foro_votos (usuario_id, tipo, id_referencia, valor) VALUES (?, ?, ?, ?)'
        );
        $consulta->bind_param('isii', $usuario_id, $tipo, $id, $valor);
        $consulta->execute();
        $consulta->close();
        $cambio_votos = $valor;
    }

    $conexion->query(
        "UPDATE $tabla SET votos = votos + ($cambio_votos) WHERE $campo_id = $id"
    );
    $resultado = $conexion->query("SELECT votos FROM $tabla WHERE $campo_id = $id");
    $fila = $resultado->fetch_assoc();

    echo json_encode(['ok' => true, 'nuevos_votos' => (int) ($fila['votos'] ?? 0)]);
    exit;
}

// Guardar un comentario.
if ($accion === 'comentar') {
    $id_post = (int) ($datos['id_post'] ?? 0);
    $contenido = trim($datos['contenido'] ?? '');

    if ($id_post <= 0 || $contenido === '') {
        echo json_encode(['ok' => false, 'error' => 'Escribe un comentario']);
        exit;
    }

    if (mb_strlen($contenido) > 1000) {
        echo json_encode(['ok' => false, 'error' => 'El comentario es demasiado largo']);
        exit;
    }

    $nombre_usuario = $_SESSION['usuario_nombre'];
    $consulta = $conexion->prepare(
        'INSERT INTO foro_comentarios (id_post, usuario_id, autor_nombre, contenido) VALUES (?, ?, ?, ?)'
    );
    $consulta->bind_param('iiss', $id_post, $usuario_id, $nombre_usuario, $contenido);

    if (!$consulta->execute()) {
        echo json_encode(['ok' => false, 'error' => 'No se pudo guardar el comentario']);
        exit;
    }
    $consulta->close();

    $conexion->query(
        'UPDATE foro_posts SET num_comentarios = num_comentarios + 1 WHERE id_post = ' . $id_post
    );

    echo json_encode(['ok' => true]);
    exit;
}

echo json_encode(['ok' => false, 'error' => 'Acción desconocida']);
