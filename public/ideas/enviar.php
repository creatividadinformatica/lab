<?php
/**
 * Buzón de ideas del Lab: recibe las ideas que dejan los visitantes en el Lab y en sus experimentos.
 * POST JSON: {idea, nombre, contacto, origen, web}
 *   - web es una trampa para bots: las personas no la ven ni la llenan.
 * Guarda cada idea en private/ideas/ideas.jsonl (fuera de la parte pública) y avisa por correo
 * a la dirección de private/ideas/config.php o, si no existe, a la de private/musca/config.php.
 */
declare(strict_types=1);
date_default_timezone_set('America/Santiago');

function responder(array $data, int $codigo = 200): void
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    responder(['ok' => false, 'error' => 'Método no permitido.'], 405);
}

$privado = dirname(__DIR__, 2) . '/private';
$dir = $privado . '/ideas';
if (!is_dir($dir) && !@mkdir($dir, 0750, true)) {
    responder(['ok' => false, 'error' => 'No pudimos guardar tu idea. Intenta más tarde.'], 500);
}

$in = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($in)) {
    responder(['ok' => false, 'error' => 'Solicitud inválida.'], 400);
}

$limpiar = function ($v, int $max): string {
    $v = trim(preg_replace('/[\x00-\x09\x0B-\x1F\x7F]/u', '', (string) $v) ?? '');
    return mb_substr($v, 0, $max);
};
$idea = $limpiar($in['idea'] ?? '', 1500);
$nombre = $limpiar($in['nombre'] ?? '', 80);
$contacto = $limpiar($in['contacto'] ?? '', 120);
$origen = in_array($in['origen'] ?? '', ['lab', 'musca', 'aquarius', 'antopolis'], true) ? $in['origen'] : 'lab';

// Bot: responde como si todo fuera bien, sin guardar nada.
if (trim((string) ($in['web'] ?? '')) !== '') {
    responder(['ok' => true]);
}
if (mb_strlen($idea) < 10) {
    responder(['ok' => false, 'error' => 'Cuéntanos tu idea con un poco más de detalle.'], 400);
}

// Máximo 5 ideas por hora desde la misma conexión.
$ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '0');
$limites = $dir . '/limites.json';
$fh = fopen($limites, 'c+');
flock($fh, LOCK_EX);
$marcas = json_decode((string) stream_get_contents($fh), true);
$marcas = is_array($marcas) ? $marcas : [];
$ahora = time();
foreach ($marcas as $k => $lista) {
    $marcas[$k] = array_values(array_filter((array) $lista, fn($t) => is_int($t) && $t > $ahora - 3600));
    if (!$marcas[$k]) {
        unset($marcas[$k]);
    }
}
if (count($marcas[$ip] ?? []) >= 5) {
    flock($fh, LOCK_UN);
    responder(['ok' => false, 'error' => 'Ya recibimos varias ideas tuyas. Gracias, vuelve en un rato.'], 429);
}
$marcas[$ip][] = $ahora;
ftruncate($fh, 0);
rewind($fh);
fwrite($fh, json_encode($marcas));
flock($fh, LOCK_UN);
fclose($fh);

$registro = ['fecha' => date('c'), 'origen' => $origen, 'idea' => $idea, 'nombre' => $nombre, 'contacto' => $contacto];
file_put_contents($dir . '/ideas.jsonl', json_encode($registro, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);

// Aviso por correo.
$cfg = [];
foreach ([$dir . '/config.php', $privado . '/musca/config.php'] as $f) {
    if (is_file($f)) {
        $cfg = (array) require $f;
        break;
    }
}
if (!empty($cfg['avisar_correo'])) {
    $titulos = ['lab' => 'el Lab', 'musca' => 'Musca', 'aquarius' => 'Aquarius', 'antopolis' => 'Antópolis'];
    $asunto = 'Nueva idea desde ' . $titulos[$origen];
    $texto = $idea . "\n\n— " . ($nombre !== '' ? $nombre : 'Sin nombre') . ($contacto !== '' ? ' · ' . $contacto : '') . "\n" . date('d-m-Y H:i');
    $cab = 'From: Lab Creatividad Informática <' . ($cfg['remitente'] ?? 'no-responder@creatividadinformatica.cl') . ">\r\nContent-Type: text/plain; charset=utf-8";
    if ($contacto !== '' && filter_var($contacto, FILTER_VALIDATE_EMAIL)) {
        $cab .= "\r\nReply-To: " . $contacto;
    }
    @mail($cfg['avisar_correo'], '=?UTF-8?B?' . base64_encode($asunto) . '?=', $texto, $cab);
}

responder(['ok' => true]);
