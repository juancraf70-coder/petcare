<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once 'includes/omniroute.php';

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

// Leer JSON del body
$input = json_decode(file_get_contents('php://input'), true);
$userMsg = trim($input['message'] ?? '');

if ($userMsg === '') {
    echo json_encode(['ok' => false, 'error' => 'Mensaje vacío']);
    exit;
}
if (mb_strlen($userMsg) > 800) {
    echo json_encode(['ok' => false, 'error' => 'Mensaje demasiado largo (máx 800 caracteres)']);
    exit;
}

// Recuperar historial de la sesión (últimos 8 turnos para no saturar)
if (!isset($_SESSION['chat_history']) || !is_array($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
}

$_SESSION['chat_history'][] = ['role' => 'user', 'content' => $userMsg];

// Limitar a los últimos 8 mensajes
$history = array_slice($_SESSION['chat_history'], -8);

$resp = omniroute_chat($history, petcare_system_prompt());

if (!$resp['ok']) {
    // Fallback amigable si OmniRoute falla
    echo json_encode([
        'ok'      => true,
        'reply'   => "Lo siento, en este momento no puedo responder. Escríbenos por WhatsApp al 300 123 4567 y te ayudamos enseguida. 🐾",
        'warning' => $resp['error'],
    ]);
    exit;
}

$_SESSION['chat_history'][] = ['role' => 'assistant', 'content' => $resp['content']];

echo json_encode(['ok' => true, 'reply' => $resp['content']], JSON_UNESCAPED_UNICODE);