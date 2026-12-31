<?php
// Recibe el formulario de contacto y lo envía por correo. No guarda los datos en el servidor.
declare(strict_types=1);

const DESTINO = 'atencionaclientes@gcconsultoresjuridicos.com.mx';
const REMITENTE = 'noreply@gcconsultoresjuridicos.com.mx';
const AREAS = ['Derecho Civil', 'Derecho Mercantil', 'Derecho Familiar', 'Derecho Penal', 'Derecho Laboral',
    'Derecho Administrativo', 'Peritajes', 'Inmobiliaria', 'Gestoría', 'Otro asunto'];

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, bool $ok): void {
    http_response_code($codigo);
    echo json_encode(['ok' => $ok]);
    exit;
}

function campo(string $nombre, int $maximo): string {
    $v = $_POST[$nombre] ?? '';
    if (!is_string($v)) responder(400, false);
    $v = trim($v);
    if (strlen($v) > $maximo || !preg_match('//u', $v)) responder(400, false);
    return $v;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') responder(405, false);
// Campo trampa: las personas no lo ven; los programas de spam suelen llenarlo.
if (campo('sitio_web', 200) !== '') responder(200, true);

// Los saltos de línea se eliminan para que nadie pueda agregar encabezados al correo.
$nombre  = preg_replace('/[\r\n\t]+/', ' ', campo('nombre', 200));
$email   = campo('email', 200);
$asunto  = campo('asunto', 60);
$mensaje = campo('mensaje', 6000);

if ($nombre === '' || $mensaje === '' || campo('consentimiento', 10) !== 'si'
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)
    || !in_array($asunto, AREAS, true)) {
    responder(400, false);
}

$fecha = new DateTime('now', new DateTimeZone('America/Mexico_City'));
$cuerpo = "Consulta recibida desde el formulario del sitio web.\n\n"
    . "Nombre: $nombre\nCorreo: $email\nÁrea de consulta: $asunto\n\n"
    . "Descripción del asunto:\n$mensaje\n\n"
    . "La persona marcó: \"He leído el Aviso de Privacidad y consiento el tratamiento de mis datos, "
    . "incluidos los patrimoniales o financieros que proporcione, para atender mi consulta.\"\n"
    . 'Fecha y hora (Ciudad de México): ' . $fecha->format('d/m/Y H:i') . "\n";

// Envío autenticado con ZeptoMail (Zoho CPaaS). La clave va sola en un archivo de texto fuera de public_html.
$archivo = dirname(__DIR__) . '/gc-clave.txt';
$texto = is_file($archivo) ? (string) file_get_contents($archivo) : '';
// Se ignoran el prefijo, los espacios, las comillas y los saltos de línea que queden al pegar.
$token = preg_replace('/[\s\'"]+/', '', preg_replace('/^.*Zoho-enczapikey/is', '', $texto));
if ($token === '') {
    error_log('Formulario: falta la clave en gc-clave.txt');
    responder(500, false);
}

$peticion = curl_init(getenv('GC_CORREO_URL') ?: 'https://cpaas.zoho.com/v1.1/email');
curl_setopt_array($peticion, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json',
        'Authorization: Zoho-enczapikey ' . $token],
    CURLOPT_POSTFIELDS => json_encode([
        'from' => ['address' => REMITENTE, 'name' => 'Sitio web GC'],
        'to' => [['email_address' => ['address' => DESTINO]]],
        'reply_to' => [['address' => $email]],
        'subject' => 'Consulta web: ' . $asunto,
        'textbody' => $cuerpo,
    ]),
]);
$respuesta = curl_exec($peticion);
$codigo = (int) curl_getinfo($peticion, CURLINFO_RESPONSE_CODE);
$enviado = $respuesta !== false && $codigo >= 200 && $codigo < 300;
// Se registra solo el código de error, nunca los datos de la persona.
if (!$enviado) error_log('Formulario: ZeptoMail respondió ' . $codigo . ' ' . curl_error($peticion));
responder($enviado ? 200 : 500, $enviado);
