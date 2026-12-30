<?php
// agendar.php - Creates a test event in a Google Calendar (practice project).
// Called from n8n (HTTP Request, POST with JSON). Only accepts calls from this same computer.

header('Content-Type: application/json; charset=utf-8');

// ---- Configuration ----
$CALENDAR_ID = 'YOUR_CALENDAR_ID@group.calendar.google.com'; // ID of the test calendar shared with the service account
$KEY_FILE    = __DIR__ . '/../private/calendar-key.json'; // e.g. C:\xampp\private\calendar-key.json (keep this file OUT of the repository)
$TIMEZONE    = 'America/Costa_Rica';
$DURACION_MIN = 30;

function responder($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function b64url($s) {
    return rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
}

// ---- Localhost only ----
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
    responder(['ok' => false, 'error' => 'Access not allowed'], 403);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['ok' => false, 'error' => 'Use POST'], 405);
}

// ---- Input data ----
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) {
    responder(['ok' => false, 'error' => 'Invalid JSON'], 400);
}
$empresa   = trim($in['empresa'] ?? '');
$fechaHora = trim($in['fecha_hora'] ?? ''); // format: 2026-12-10T10:00:00 (Costa Rica time)
$resumen   = trim($in['resumen'] ?? '');

if ($empresa === '' || $fechaHora === '') {
    responder(['ok' => false, 'error' => 'Missing empresa or fecha_hora'], 400);
}
$empresa = mb_substr($empresa, 0, 120);
$resumen = mb_substr($resumen, 0, 500);

try {
    $tz     = new DateTimeZone($TIMEZONE);
    $inicio = new DateTime($fechaHora, $tz);
    $inicio->setTimezone($tz);
} catch (Exception $e) {
    responder(['ok' => false, 'error' => 'Invalid fecha_hora'], 400);
}
if ($inicio <= new DateTime('now', $tz)) {
    responder(['ok' => false, 'error' => 'The date and time must be in the future'], 400);
}
$fin = (clone $inicio)->modify("+{$DURACION_MIN} minutes");

// ---- Service account key ----
if (!is_readable($KEY_FILE)) {
    responder(['ok' => false, 'error' => 'Service account key not found'], 500);
}
$key = json_decode(file_get_contents($KEY_FILE), true);
if (empty($key['private_key']) || empty($key['client_email'])) {
    responder(['ok' => false, 'error' => 'Invalid service account key'], 500);
}

// ---- Access token (JWT signed with the private key) ----
$ahora  = time();
$header = b64url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
$claims = b64url(json_encode([
    'iss'   => $key['client_email'],
    'scope' => 'https://www.googleapis.com/auth/calendar.events',
    'aud'   => 'https://oauth2.googleapis.com/token',
    'iat'   => $ahora,
    'exp'   => $ahora + 3600,
]));
$firmado = '';
if (!openssl_sign("$header.$claims", $firmado, $key['private_key'], OPENSSL_ALGO_SHA256)) {
    responder(['ok' => false, 'error' => 'Could not sign the token'], 500);
}
$jwt = "$header.$claims." . b64url($firmado);

function http_json($url, $headers, $body, $isForm = false) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_POSTFIELDS     => $isForm ? http_build_query($body) : json_encode($body),
    ]);
    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);
    return [$code, json_decode((string)$res, true), $err];
}

[$code, $tok, $err] = http_json(
    'https://oauth2.googleapis.com/token',
    ['Content-Type: application/x-www-form-urlencoded'],
    ['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt],
    true
);
if ($code !== 200 || empty($tok['access_token'])) {
    responder(['ok' => false, 'error' => 'Could not get access to Google', 'detalle' => $err ?: ($tok['error'] ?? '')], 502);
}

// ---- Create the event ----
$evento = [
    'summary'     => 'Sales call (TEST): ' . $empresa,
    'description' => "Test event created by the assistant.\nCompany: $empresa\n" . ($resumen !== '' ? "Summary: $resumen" : ''),
    'start'       => ['dateTime' => $inicio->format('c'), 'timeZone' => $TIMEZONE],
    'end'         => ['dateTime' => $fin->format('c'),    'timeZone' => $TIMEZONE],
];
[$code, $ev, $err] = http_json(
    'https://www.googleapis.com/calendar/v3/calendars/' . rawurlencode($CALENDAR_ID) . '/events',
    ['Authorization: Bearer ' . $tok['access_token'], 'Content-Type: application/json'],
    $evento
);
if ($code !== 200 || empty($ev['id'])) {
    responder(['ok' => false, 'error' => 'Google did not create the event', 'detalle' => $ev['error']['message'] ?? $err], 502);
}

responder([
    'ok'     => true,
    'evento' => $ev['id'],
    'inicio' => $inicio->format('Y-m-d H:i'),
    'fin'    => $fin->format('Y-m-d H:i'),
    'enlace' => $ev['htmlLink'] ?? '',
]);
