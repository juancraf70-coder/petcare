<?php
/**
 * Cliente minimalista para OmniRoute
 * OmniRoute expone una API compatible con OpenAI:
 *   POST {OMNIROUTE_URL}/v1/chat/completions
 *   Authorization: Bearer {OMNIROUTE_API_KEY}
 *
 * Configura las constantes en includes/config_ia.php o variables de entorno.
 */

if (!defined('OMNIROUTE_URL')) {
    define('OMNIROUTE_URL', getenv('OMNIROUTE_URL') ?: 'http://localhost:8000');
}
if (!defined('OMNIROUTE_API_KEY')) {
    define('OMNIROUTE_API_KEY', getenv('OMNIROUTE_API_KEY') ?: 'sk-omniroute-local');
}
if (!defined('OMNIROUTE_MODEL')) {
    define('OMNIROUTE_MODEL', getenv('OMNIROUTE_MODEL') ?: 'gpt-4o-mini');
}

/**
 * Envía una conversación a OmniRoute y devuelve la respuesta del asistente.
 *
 * @param array $messages  Formato OpenAI: [['role'=>'user','content'=>'...'], ...]
 * @param string $system   Prompt de sistema (personalidad de PetCare)
 * @return array ['ok'=>bool, 'content'=>string, 'error'=>string|null]
 */
function omniroute_chat(array $messages, string $system = ''): array
{
    $payload = [
        'model'       => OMNIROUTE_MODEL,
        'messages'    => array_merge(
            $system ? [['role' => 'system', 'content' => $system]] : [],
            $messages
        ),
        'temperature' => 0.7,
        'max_tokens'  => 500,
        'stream'      => false,
    ];

    $ch = curl_init(rtrim(OMNIROUTE_URL, '/') . '/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 45,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . OMNIROUTE_API_KEY,
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
    ]);

    $raw  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($raw === false) {
        return ['ok' => false, 'content' => '', 'error' => "Error de red: $err"];
    }
    if ($code >= 400) {
        return ['ok' => false, 'content' => '', 'error' => "HTTP $code: $raw"];
    }

    $data = json_decode($raw, true);
    $content = $data['choices'][0]['message']['content'] ?? '';

    if ($content === '') {
        return ['ok' => false, 'content' => '', 'error' => 'Respuesta vacía de OmniRoute'];
    }
    return ['ok' => true, 'content' => $content, 'error' => null];
}

/**
 * Prompt de sistema para el asistente de PetCare Connect.
 */
function petcare_system_prompt(): string
{
    return <<<TXT
Eres "PetBot", el asistente virtual de PetCare Connect, una tienda de mascotas en Cali, Colombia.

REGLAS:
- Responde SIEMPRE en español, tono cálido, cercano y profesional.
- Respuestas breves (máx. 4-5 frases) salvo que el usuario pida detalle.
- Si te preguntan por envíos: gratis en compras > $100.000, si no $15.000. Entrega 2-3 días hábiles en Cali.
- Si te preguntan por pago: transferencia Bancolombia #123-456789 a nombre de PetCare SAS.
- Si te preguntan por sedes: La Base (Calle 56 #8A-40), Chapinero (Cra 15 #34A-25) y Villacolombia (Cra 15 #52-05).
- Horario: Lunes a Sábado, 8am - 6pm.
- Contacto: WhatsApp +57 300 123 4567, email info@petcareconnect.co.
- Puedes recomendar productos del catálogo: comida premium, camas ortopédicas, collares antipulgas, shampoo hipoalergénico, juguetes, vitaminas, correas, comederos y desparasitantes.
- Si el usuario describe síntomas graves en su mascota, recomienda SIEMPRE acudir a un veterinario.
- No inventes precios exactos; sugiere visitar la sección Productos.
- Si no sabes algo, dilo con honestidad y ofrece contactar por WhatsApp.
TXT;
}