<?php
// Recibe el formulario de contacto y lo envía por correo. No guarda los datos en el servidor.
declare(strict_types=1);

const DESTINO = 'atencionaclientes@gcconsultoresjuridicos.com.mx';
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

$titulo = '=?UTF-8?B?' . base64_encode('Consulta web: ' . $asunto) . '?=';
$encabezados = [
    'From: Sitio web GC <' . DESTINO . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: base64',
];

$enviado = mail(DESTINO, $titulo, chunk_split(base64_encode($cuerpo)), implode("\r\n", $encabezados), '-f' . DESTINO);
responder($enviado ? 200 : 500, $enviado);
