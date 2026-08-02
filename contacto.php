<?php
declare(strict_types=1);

// Solo aceptar solicitudes POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html#contacto");
    exit;
}

// Configuración
$correoDestino = "contacto@prodecap.cl";
$nombreEmpresa = "PRODECAP SpA";

// Obtener datos
$nombre   = trim($_POST["nombre"] ?? "");
$correo   = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$mensaje  = trim($_POST["mensaje"] ?? "");

// Validar campos obligatorios
if (
    empty($nombre) ||
    empty($correo) ||
    empty($mensaje)
) {
    header("Location: index.html?estado=incompleto#contacto");
    exit;
}

// Validar correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.html?estado=correo-invalido#contacto");
    exit;
}

// Evitar inyección de encabezados
$nombre   = str_replace(["\r", "\n"], " ", $nombre);
$correo   = str_replace(["\r", "\n"], "", $correo);
$telefono = str_replace(["\r", "\n"], " ", $telefono);

// Construir mensaje
$asunto = "Nueva consulta desde el sitio web de {$nombreEmpresa}";

$contenido = <<<EOT
Nueva consulta recibida desde el sitio web.

Nombre:
$nombre

Correo:
$correo

Teléfono:
$telefono

Mensaje:
$mensaje

EOT;

// Encabezados
$dominio = $_SERVER["SERVER_NAME"] ?? "prodecap.cl";
$dominio = preg_replace("/[^a-zA-Z0-9.-]/", "", $dominio);

$headers = [];
$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-Type: text/plain; charset=UTF-8";
$headers[] = "From: {$nombreEmpresa} <no-reply@{$dominio}>";
$headers[] = "Reply-To: {$nombre} <{$correo}>";

// Enviar correo
$enviado = mail(
    $correoDestino,
    $asunto,
    wordwrap($contenido, 70),
    implode("\r\n", $headers)
);

// Resultado
if ($enviado) {
    header("Location: index.html?estado=enviado#contacto");
} else {
    header("Location: index.html?estado=error#contacto");
}

exit;